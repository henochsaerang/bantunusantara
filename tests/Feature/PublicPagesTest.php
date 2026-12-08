<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\ImpactReport;
use Tests\Support\AppTestCase;

class PublicPagesTest extends AppTestCase
{
    public function test_home_page_shows_verified_campaigns_and_hides_pending_ones(): void
    {
        $owner = $this->makeUser();

        $this->makeCampaign($owner, [
            'title' => 'Kampanye Publik Terverifikasi',
            'slug' => 'kampanye-publik-terverifikasi',
        ]);

        Campaign::factory()->pending()->for($owner)->create([
            'title' => 'Kampanye Rahasia Belum Terverifikasi',
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Kampanye Publik Terverifikasi')
            ->assertDontSee('Kampanye Rahasia Belum Terverifikasi')
            ->assertSee('LIVE TRACKER TERVERIFIKASI')
            ->assertSee('Total Dana Tersalurkan');
    }

    public function test_campaign_detail_only_shows_verified_aggregate_impact(): void
    {
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner, ['title' => 'Kampanye Uji Dampak']);

        ImpactReport::factory()->verified()->for($campaign)->create([
            'reported_by' => $owner->id,
            'reference_source' => 'Data Posko BPBD Uji',
            'fatalities_count' => 4,
            'injured_count' => 18,
            'displaced_count' => 1234,
        ]);

        ImpactReport::factory()->for($campaign)->create([
            'reported_by' => $owner->id,
            'displaced_count' => 987654,
        ]);

        $response = $this->get(route('campaigns.show', $campaign).'?tab=map');

        $response->assertOk()
            ->assertSee('Live Impact Scorecard')
            ->assertSee('Data Posko BPBD Uji')
            ->assertSee('1.234')
            ->assertDontSee('987.654')
            ->assertSee('Hanya angka agregat');
    }

    public function test_guest_cannot_preview_pending_campaign(): void
    {
        $owner = $this->makeUser();
        $campaign = Campaign::factory()->pending()->for($owner)->create();

        $this->get(route('campaigns.show', $campaign))->assertNotFound();
    }

    public function test_expired_campaign_locks_donation_button(): void
    {
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner, [
            'expired_at' => now()->subDay(),
            'status' => 'approved',
        ]);

        $this->get(route('campaigns.show', $campaign))
            ->assertOk()
            ->assertSee('Donasi Ditutup')
            ->assertSee('Masa aktif penggalangan dana telah berakhir');
    }

    public function test_auth_pages_render(): void
    {
        $this->get('/masuk')->assertOk()->assertSee('Masuk ke dashboard');
        $this->get('/daftar')->assertOk()->assertSee('Ajukan organisasi Anda');
    }

    public function test_donor_phone_is_never_rendered_on_public_pages(): void
    {
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner);

        $campaign->donations()->create([
            'donor_name' => 'Budi Santoso',
            'donor_phone' => '081299998888',
            'is_anonymous' => false,
            'amount' => 100000,
            'payment_method' => 'QRIS',
            'payment_status' => 'paid',
            'message' => 'Semoga cepat pulih',
        ]);

        $response = $this->get(route('campaigns.show', $campaign).'?tab=donors');

        $response->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('081299998888');
    }
}
