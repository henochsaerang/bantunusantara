<?php

namespace Tests\Feature;

use App\Events\ImpactReportVerified;
use App\Events\NewCampaignUpdatePosted;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Volunteer\Dashboard as VolunteerDashboard;
use App\Models\Campaign;
use App\Models\ImpactReport;
use App\Models\User;
use App\Services\CampaignModerationService;
use App\Support\NationalStats;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\Support\AppTestCase;

class VolunteerComplianceTest extends AppTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_guest_is_redirected_from_volunteer_dashboard(): void
    {
        $this->get('/volunteer/dashboard')->assertRedirect('/masuk');
    }

    public function test_donor_role_cannot_access_volunteer_dashboard(): void
    {
        $donor = $this->makeUser('donatur', false);

        $this->actingAs($donor)->get('/volunteer/dashboard')->assertForbidden();
    }

    public function test_volunteer_can_create_a_pending_campaign(): void
    {
        $volunteer = $this->makeUser();

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->set('campaignForm.title', 'Bantuan Logistik Posko Uji Coba')
            ->set('campaignForm.category', 'bencana_alam')
            ->set('campaignForm.location_name', 'Kabupaten Uji, Jawa Barat')
            ->set('campaignForm.latitude', '-6.8169')
            ->set('campaignForm.longitude', '107.1425')
            ->set('campaignForm.description', str_repeat('Kami menyalurkan bantuan logistik darurat dengan transparansi penuh. ', 3))
            ->set('campaignForm.target_amount', '250000000')
            ->set('campaignForm.expired_at', now()->addDays(20)->format('Y-m-d\TH:i'))
            ->call('createCampaign')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('campaigns', [
            'user_id' => $volunteer->id,
            'status' => 'pending',
            'title' => 'Bantuan Logistik Posko Uji Coba',
        ]);
    }

    public function test_volunteer_can_edit_pending_campaign_and_withdraw_it(): void
    {
        $volunteer = $this->makeUser();
        $campaign = Campaign::factory()->pending()->for($volunteer)->create([
            'title' => 'Judul Awal Kampanye Uji',
            'slug' => 'judul-awal-kampanye-uji',
        ]);

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->call('editCampaign', $campaign->id)
            ->assertSet('editingCampaignId', $campaign->id)
            ->set('campaignForm.title', 'Judul Kampanye Setelah Diperbarui')
            ->call('saveCampaign')
            ->assertHasNoErrors();

        $campaign->refresh();

        $this->assertSame('Judul Kampanye Setelah Diperbarui', $campaign->title);
        $this->assertSame('pending', $campaign->status);
        $this->assertNull($campaign->verified_at);
        $this->assertDatabaseHas('activity_log', ['event' => 'campaign_updated']);

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->call('deleteCampaign', $campaign->id)
            ->assertHasNoErrors();

        $this->assertSoftDeleted('campaigns', ['id' => $campaign->id]);
        $this->assertDatabaseHas('activity_log', ['event' => 'campaign_withdrawn']);
    }

    public function test_volunteer_cannot_edit_or_delete_an_approved_campaign(): void
    {
        $volunteer = $this->makeUser();
        $campaign = $this->makeCampaign($volunteer);

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->call('deleteCampaign', $campaign->id)
            ->assertDispatched('bn-toast');

        $this->assertDatabaseHas('campaigns', ['id' => $campaign->id, 'deleted_at' => null]);
    }

    public function test_live_story_with_provocative_language_is_rejected(): void
    {
        $volunteer = $this->makeUser();
        $campaign = $this->makeCampaign($volunteer);

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->set('storyForm.campaign_id', (string) $campaign->id)
            ->set('storyForm.title', 'Informasi lapangan terbaru')
            ->set('storyForm.post_location', 'Posko Induk')
            ->set('storyForm.source_verification', 'Posko BPBD Kabupaten')
            ->set('storyForm.content', 'Mari kita bunuh dan usir mereka semua dari wilayah ini.')
            ->set('storyForm.incident_time', now()->subHour()->format('Y-m-d\TH:i'))
            ->call('postStory')
            ->assertHasErrors('storyForm.content');

        $this->assertDatabaseCount('campaign_updates', 0);
    }

    public function test_valid_live_story_is_created_and_broadcast(): void
    {
        Event::fake([NewCampaignUpdatePosted::class]);

        $volunteer = $this->makeUser();
        $campaign = $this->makeCampaign($volunteer);

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->set('storyForm.campaign_id', (string) $campaign->id)
            ->set('storyForm.title', 'Distribusi air bersih tahap kedua')
            ->set('storyForm.post_location', 'Posko Induk')
            ->set('storyForm.source_verification', 'Posko BPBD Kabupaten')
            ->set('storyForm.content', 'Sebanyak 12.000 liter air bersih telah didistribusikan kepada 420 keluarga di posko induk.')
            ->set('storyForm.incident_time', now()->subHour()->format('Y-m-d\TH:i'))
            ->set('storyForm.is_sensitive', true)
            ->call('postStory')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('campaign_updates', [
            'campaign_id' => $campaign->id,
            'is_sensitive' => true,
            'source_verification' => 'Posko BPBD Kabupaten',
        ]);

        Event::assertDispatched(NewCampaignUpdatePosted::class);
    }

    public function test_impact_report_requires_reference_document(): void
    {
        $volunteer = $this->makeUser();
        $campaign = $this->makeCampaign($volunteer);

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->set('reportForm.campaign_id', (string) $campaign->id)
            ->set('reportForm.post_name', 'Posko Induk Uji')
            ->set('reportForm.reference_source', 'Data Puskesmas Uji')
            ->set('reportForm.fatalities_count', 1)
            ->set('reportForm.injured_count', 4)
            ->set('reportForm.displaced_count', 20)
            ->set('reportForm.urgent_needs', 'Tenda darurat dan air bersih')
            ->call('submitImpactReport')
            ->assertHasErrors('reportDocuments');

        $this->assertDatabaseCount('impact_reports', 0);
    }

    public function test_impact_report_is_saved_as_unverified_with_document(): void
    {
        $volunteer = $this->makeUser();
        $campaign = $this->makeCampaign($volunteer);

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->set('reportForm.campaign_id', (string) $campaign->id)
            ->set('reportForm.post_name', 'Posko Induk Uji')
            ->set('reportForm.reference_source', 'Data Puskesmas Uji')
            ->set('reportForm.fatalities_count', 1)
            ->set('reportForm.injured_count', 4)
            ->set('reportForm.displaced_count', 20)
            ->set('reportForm.urgent_needs', 'Tenda darurat dan air bersih')
            ->set('reportDocuments', [UploadedFile::fake()->image('dokumen.jpg')])
            ->call('submitImpactReport')
            ->assertHasNoErrors();

        $report = ImpactReport::query()->firstOrFail();

        $this->assertSame('unverified', $report->verification_status);
        $this->assertTrue($report->hasMedia('source_documents'));
    }

    public function test_disbursement_cannot_exceed_available_balance(): void
    {
        $volunteer = $this->makeUser();
        $campaign = $this->makeCampaign($volunteer, ['collected_amount' => 10_000_000]);

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->set('disbursementForm.campaign_id', (string) $campaign->id)
            ->set('disbursementForm.amount', '15000000')
            ->set('disbursementForm.purpose', 'Logistik darurat')
            ->set('disbursementForm.description', 'Pembelian kebutuhan logistik darurat untuk pengungsi.')
            ->set('disbursementProofs', [UploadedFile::fake()->image('nota.jpg')])
            ->call('requestDisbursement')
            ->assertHasErrors('disbursementForm.amount');

        $this->assertDatabaseCount('disbursements', 0);
    }

    public function test_disbursement_within_balance_is_requested_and_needs_admin_approval(): void
    {
        $volunteer = $this->makeUser();
        $campaign = $this->makeCampaign($volunteer, ['collected_amount' => 50_000_000]);

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->set('disbursementForm.campaign_id', (string) $campaign->id)
            ->set('disbursementForm.amount', '20000000')
            ->set('disbursementForm.purpose', 'Logistik darurat')
            ->set('disbursementForm.description', 'Pembelian kebutuhan logistik darurat untuk pengungsi.')
            ->set('disbursementProofs', [UploadedFile::fake()->image('nota.jpg')])
            ->call('requestDisbursement')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('disbursements', [
            'campaign_id' => $campaign->id,
            'status' => 'requested',
            'amount' => 20_000_000,
        ]);
    }

    public function test_changing_organization_data_requires_reverification(): void
    {
        $volunteer = $this->makeUser();
        $campaign = $this->makeCampaign($volunteer);

        $this->assertTrue($volunteer->is_verified_organization);

        Livewire::actingAs($volunteer)
            ->test(VolunteerDashboard::class)
            ->set('orgForm.organization_name', 'Yayasan Baru Uji')
            ->set('orgForm.legal_permit_number', 'AHU-9999999.AH.01.04.TAHUN 2026')
            ->set('orgForm.phone', '081234567891')
            ->call('saveOrganization')
            ->assertHasNoErrors();

        $volunteer->refresh();

        $this->assertFalse($volunteer->is_verified_organization);
        $this->assertNull($volunteer->organization_verified_at);
        $this->assertStringContainsString('verifikasi ulang', (string) $volunteer->verification_note);
        $this->assertSame('pending', $campaign->fresh()->status);
        $this->assertDatabaseHas('activity_log', ['event' => 'campaign_pending_reverification']);
    }

    public function test_impact_report_schema_does_not_store_victim_identity(): void
    {
        $this->assertFalse(Schema::hasColumn('impact_reports', 'victim_name'));
        $this->assertFalse(Schema::hasColumn('impact_reports', 'nik'));
        $this->assertFalse(Schema::hasColumn('impact_reports', 'home_address'));
    }

    public function test_campaign_approval_requires_verified_organization(): void
    {
        $admin = $this->makeUser('admin', false);
        $unverifiedOwner = $this->makeUser('relawan', false, [
            'organization_name' => 'Yayasan Belum Verifikasi',
            'legal_permit_number' => 'AHU-0000001',
        ]);

        $campaign = $this->makeCampaign($unverifiedOwner, [
            'status' => 'pending',
            'verified_at' => null,
            'verified_by' => null,
        ]);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('approveCampaign', $campaign->id)
            ->assertHasErrors('moderation');

        $this->assertSame('pending', $campaign->fresh()->status);
    }

    public function test_admin_verifies_report_only_with_document_and_broadcasts_event(): void
    {
        Event::fake([ImpactReportVerified::class]);

        $admin = $this->makeUser('admin', false);
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner);
        $report = ImpactReport::factory()->for($campaign)->create([
            'reported_by' => $owner->id,
            'displaced_count' => 777,
        ]);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('verifyReport', $report->id)
            ->assertHasErrors('moderation');

        $this->assertSame('unverified', $report->fresh()->verification_status);

        $this->attachDocument($report);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('verifyReport', $report->id)
            ->assertHasNoErrors();

        $this->assertSame('verified', $report->fresh()->verification_status);
        $this->assertSame($admin->id, $report->fresh()->verified_by);
        $this->assertSame(777, NationalStats::snapshot()['displaced']);

        Event::assertDispatched(ImpactReportVerified::class);

        $this->assertDatabaseHas('activity_log', [
            'event' => 'impact_report_verified',
            'subject_id' => $report->id,
        ]);
    }

    public function test_admin_org_verification_records_audit_trail(): void
    {
        $admin = $this->makeUser('admin', false);
        $organization = $this->makeUser('relawan', false, [
            'organization_name' => 'Yayasan Uji Audit',
            'legal_permit_number' => 'AHU-7777777',
        ]);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('approveOrganization', $organization->id)
            ->assertHasNoErrors();

        $this->assertTrue($organization->fresh()->is_verified_organization);
        $this->assertDatabaseHas('activity_log', [
            'event' => 'organization_verified',
            'subject_id' => $organization->id,
        ]);
    }

    public function test_non_admin_cannot_open_admin_dashboard(): void
    {
        $volunteer = $this->makeUser();

        $this->actingAs($volunteer)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_phone_is_encrypted_in_users_table(): void
    {
        $user = $this->makeUser('relawan', true, ['phone' => '081311112222']);

        $raw = DB::table('users')->where('id', $user->id)->value('phone');

        $this->assertNotSame('081311112222', $raw);
        $this->assertSame('081311112222', $user->fresh()->phone);
    }

    public function test_organization_approval_service_rejects_missing_permit(): void
    {
        $admin = $this->makeUser('admin', false);
        $organization = User::factory()->create([
            'organization_name' => 'Yayasan Tanpa Izin',
            'legal_permit_number' => null,
        ]);
        $organization->assignRole('relawan');

        $this->expectException(ValidationException::class);

        app(CampaignModerationService::class)->approveOrganization($organization, $admin);
    }

    public function test_rejecting_campaign_requires_reason_and_is_logged(): void
    {
        $admin = $this->makeUser('admin', false);
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner, [
            'status' => 'pending',
            'verified_at' => null,
            'verified_by' => null,
        ]);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openReject', 'campaign', $campaign->id)
            ->call('confirmReject')
            ->assertHasErrors('rejectReason');

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('openReject', 'campaign', $campaign->id)
            ->set('rejectReason', 'Dokumen legalitas tidak sesuai dengan nama lembaga.')
            ->call('confirmReject')
            ->assertHasNoErrors();

        $this->assertSame('rejected', $campaign->fresh()->status);
        $this->assertDatabaseHas('activity_log', ['event' => 'campaign_rejected']);
    }

    public function test_admin_can_approve_and_disburse_funds(): void
    {
        $admin = $this->makeUser('admin', false);
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner, ['collected_amount' => 100_000_000]);

        $disbursement = $campaign->disbursements()->create([
            'requested_by' => $owner->id,
            'amount' => 30_000_000,
            'purpose' => 'Logistik darurat',
            'description' => 'Pembelian logistik darurat.',
            'status' => 'requested',
        ]);
        $this->attachDocument($disbursement, 'disbursement_proofs');

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('approveDisbursement', $disbursement->id)
            ->assertHasNoErrors();

        $this->assertSame('approved', $disbursement->fresh()->status);

        Livewire::actingAs($admin)
            ->test(AdminDashboard::class)
            ->call('markDisbursed', $disbursement->id)
            ->assertHasNoErrors();

        $this->assertSame('disbursed', $disbursement->fresh()->status);
        $this->assertNotNull($disbursement->fresh()->disbursed_at);
    }
}
