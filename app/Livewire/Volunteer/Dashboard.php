<?php

namespace App\Livewire\Volunteer;

use App\Events\NewCampaignUpdatePosted;
use App\Models\Campaign;
use App\Models\CampaignUpdate;
use App\Models\Disbursement;
use App\Models\ImpactReport;
use App\Rules\CleanContent;
use App\Services\DisbursementService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    use WithFileUploads;

    public string $tab = 'overview';

    public ?int $editingCampaignId = null;

    /**
     * @var array<string, mixed>
     */
    public array $campaignForm = [];

    /**
     * @var array<string, mixed>
     */
    public array $storyForm = [];

    /**
     * @var array<string, mixed>
     */
    public array $reportForm = [];

    /**
     * @var array<string, mixed>
     */
    public array $disbursementForm = [];

    /**
     * @var array<string, mixed>
     */
    public array $orgForm = [];

    public mixed $cover = null;

    /**
     * @var array<int, mixed>
     */
    public array $storyPhotos = [];

    /**
     * @var array<int, mixed>
     */
    public array $reportDocuments = [];

    /**
     * @var array<int, mixed>
     */
    public array $disbursementProofs = [];

    public function mount(): void
    {
        $user = auth()->user();
        abort_unless($user && ($user->isVolunteer() || $user->isAdmin()), 403);

        $this->campaignForm = $this->defaultCampaignForm();
        $this->storyForm = $this->defaultStoryForm();
        $this->reportForm = $this->defaultReportForm();
        $this->disbursementForm = $this->defaultDisbursementForm();
        $this->orgForm = [
            'organization_name' => $user->organization_name ?? '',
            'legal_permit_number' => $user->legal_permit_number ?? '',
            'phone' => $user->phone ?? '',
        ];
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['overview', 'campaigns', 'live', 'impact', 'disbursement', 'organization'], true)) {
            $this->tab = $tab;
        }
    }

    public function createCampaign(): void
    {
        $this->saveCampaign();
    }

    public function saveCampaign(): void
    {
        $user = auth()->user();

        if (blank($user->organization_name) || blank($user->legal_permit_number)) {
            $this->addError('campaignForm.title', 'Lengkapi profil organisasi (nama lembaga & nomor izin) terlebih dahulu.');
            $this->tab = 'organization';

            return;
        }

        $maxDays = (int) config('bantunusantara.max_campaign_days', 120);

        $data = $this->validate([
            'campaignForm.title' => ['required', 'string', 'min:8', 'max:150'],
            'campaignForm.category' => ['required', Rule::in(array_keys(config('bantunusantara.categories', [])))],
            'campaignForm.location_name' => ['required', 'string', 'min:3', 'max:150'],
            'campaignForm.latitude' => ['required', 'numeric', 'between:-11,6'],
            'campaignForm.longitude' => ['required', 'numeric', 'between:95,141'],
            'campaignForm.description' => ['required', 'string', 'min:80', 'max:8000', new CleanContent],
            'campaignForm.target_amount' => ['required', 'numeric', 'min:1000000', 'max:100000000000'],
            'campaignForm.expired_at' => ['required', 'date', 'after:now', 'before:'.now()->addDays($maxDays)->endOfDay()->toDateTimeString()],
            'cover' => ['nullable', 'image', 'max:'.(int) config('bantunusantara.media.max_image_kb', 4096)],
        ], [
            'campaignForm.title.min' => 'Judul kampanye minimal 8 karakter.',
            'campaignForm.description.min' => 'Deskripsi kampanye minimal 80 karakter agar publik memahami konteks.',
            'campaignForm.target_amount.min' => 'Target dana minimal Rp 1.000.000.',
            'campaignForm.expired_at.after' => 'Tanggal berakhir harus setelah waktu sekarang.',
            'campaignForm.expired_at.before' => 'Masa aktif kampanye maksimal '.$maxDays.' hari.',
            'campaignForm.latitude.between' => 'Latitude harus berada di wilayah Indonesia (-11 s.d. 6).',
            'campaignForm.longitude.between' => 'Longitude harus berada di wilayah Indonesia (95 s.d. 141).',
        ]);

        $campaign = $this->editingCampaignId
            ? $user->campaigns()->whereIn('status', ['pending', 'rejected'])->find($this->editingCampaignId)
            : null;

        if ($this->editingCampaignId && ! $campaign) {
            $this->addError('campaignForm.title', 'Kampanye tidak dapat diedit karena sudah disetujui atau bukan milik Anda.');

            return;
        }

        $payload = [
            'title' => $data['campaignForm']['title'],
            'category' => $data['campaignForm']['category'],
            'location_name' => $data['campaignForm']['location_name'],
            'latitude' => $data['campaignForm']['latitude'],
            'longitude' => $data['campaignForm']['longitude'],
            'description' => $data['campaignForm']['description'],
            'target_amount' => $data['campaignForm']['target_amount'],
            'status' => 'pending',
            'expired_at' => $data['campaignForm']['expired_at'],
            'verified_by' => null,
            'verified_at' => null,
            'rejection_reason' => null,
        ];

        $isEditing = (bool) $campaign;

        if ($campaign) {
            $campaign->update($payload);
        } else {
            $campaign = Campaign::create($payload + ['user_id' => $user->id]);
        }

        if ($this->cover) {
            $campaign->addMedia($this->cover->getRealPath())
                ->usingName('Cover kampanye')
                ->usingFileName('cover-'.Str::slug($campaign->title).'.'.$this->cover->getClientOriginalExtension())
                ->toMediaCollection('cover');
        }

        activity('campaign')
            ->causedBy($user)
            ->performedOn($campaign)
            ->withProperties([
                'category' => $campaign->category,
                'target_amount' => (float) $campaign->target_amount,
                'organization' => $user->organization_name,
                'mode' => $isEditing ? 'update' : 'create',
            ])
            ->event($isEditing ? 'campaign_updated' : 'campaign_submitted')
            ->log($isEditing
                ? 'Kampanye diperbarui relawan dan menunggu verifikasi ulang'
                : 'Kampanye baru diajukan relawan dan menunggu verifikasi');

        $this->editingCampaignId = null;
        $this->reset('cover');
        $this->campaignForm = $this->defaultCampaignForm();
        $this->resetValidation();
        $this->tab = 'campaigns';

        $this->dispatch(
            'bn-toast',
            message: $isEditing
                ? 'Kampanye diperbarui dan dikembalikan ke antrean verifikasi.'
                : 'Kampanye diajukan. Menunggu verifikasi legalitas & moderator.',
            type: 'success',
        );
    }

    public function editCampaign(int $id): void
    {
        $campaign = auth()->user()->campaigns()
            ->whereIn('status', ['pending', 'rejected'])
            ->find($id);

        if (! $campaign) {
            $this->dispatch('bn-toast', message: 'Hanya kampanye berstatus pending/ditolak yang dapat diedit.', type: 'error');

            return;
        }

        $this->editingCampaignId = $campaign->id;
        $this->campaignForm = [
            'title' => $campaign->title,
            'category' => $campaign->category,
            'location_name' => $campaign->location_name,
            'latitude' => (string) $campaign->latitude,
            'longitude' => (string) $campaign->longitude,
            'description' => $campaign->description,
            'target_amount' => (string) $campaign->target_amount,
            'expired_at' => $campaign->expired_at?->format('Y-m-d\TH:i') ?? '',
        ];
        $this->tab = 'campaigns';
        $this->resetValidation();
        $this->dispatch('bn-toast', message: 'Mode edit aktif. Periksa kembali data sebelum mengajukan ulang.', type: 'info');
    }

    public function cancelCampaignEdit(): void
    {
        $this->editingCampaignId = null;
        $this->campaignForm = $this->defaultCampaignForm();
        $this->reset('cover');
        $this->resetValidation();
    }

    public function deleteCampaign(int $id): void
    {
        $campaign = auth()->user()->campaigns()
            ->whereIn('status', ['pending', 'rejected'])
            ->find($id);

        if (! $campaign) {
            $this->dispatch('bn-toast', message: 'Kampanye yang sudah tayang tidak dapat dihapus; ajukan penutupan ke moderator.', type: 'error');

            return;
        }

        $campaign->delete();

        activity('campaign')
            ->causedBy(auth()->user())
            ->performedOn($campaign)
            ->event('campaign_withdrawn')
            ->log('Relawan menarik kampanye yang belum tayang');

        if ($this->editingCampaignId === $id) {
            $this->cancelCampaignEdit();
        }

        $this->dispatch('bn-toast', message: 'Kampanye ditarik dari antrean verifikasi.', type: 'info');
    }

    public function postStory(): void
    {
        $data = $this->validate([
            'storyForm.campaign_id' => ['required', 'integer'],
            'storyForm.title' => ['required', 'string', 'min:5', 'max:150', new CleanContent],
            'storyForm.post_location' => ['required', 'string', 'min:3', 'max:150'],
            'storyForm.content' => ['required', 'string', 'min:20', 'max:5000', new CleanContent],
            'storyForm.source_verification' => ['required', 'string', 'min:5', 'max:150'],
            'storyForm.incident_time' => ['required', 'date', 'before_or_equal:now'],
            'storyForm.is_sensitive' => ['boolean'],
            'storyPhotos' => ['array', 'max:'.(int) config('bantunusantara.media.max_photos', 4)],
            'storyPhotos.*' => ['image', 'max:'.(int) config('bantunusantara.media.max_image_kb', 4096)],
        ], [
            'storyForm.incident_time.before_or_equal' => 'Waktu kejadian tidak boleh melebihi waktu sekarang.',
            'storyForm.content.min' => 'Kronologi minimal 20 karakter.',
            'storyPhotos.max' => 'Maksimal 4 foto per kronologi.',
        ]);

        $campaign = $this->assertOwnedCampaign((int) $data['storyForm']['campaign_id'], true, 'storyForm.campaign_id');

        $update = DB::transaction(function () use ($campaign, $data): CampaignUpdate {
            $update = $campaign->updates()->create([
                'user_id' => auth()->id(),
                'post_location' => $data['storyForm']['post_location'],
                'title' => $data['storyForm']['title'],
                'content' => $data['storyForm']['content'],
                'source_verification' => $data['storyForm']['source_verification'],
                'is_sensitive' => (bool) $data['storyForm']['is_sensitive'],
                'incident_time' => $data['storyForm']['incident_time'],
            ]);

            foreach ($this->storyPhotos as $index => $photo) {
                $extension = $photo->getClientOriginalExtension() ?: 'jpg';
                $update->addMedia($photo->getRealPath())
                    ->usingName('Foto kronologi '.$update->title)
                    ->usingFileName('story-'.$update->id.'-'.($index + 1).'.'.$extension)
                    ->toMediaCollection('story_photos');
            }

            return $update;
        });

        event(new NewCampaignUpdatePosted(
            campaignId: $campaign->id,
            update: [
                'id' => $update->id,
                'title' => $update->title,
                'post_location' => $update->post_location,
                'snippet' => $update->snippet,
                'source' => $update->source_verification,
                'is_sensitive' => $update->is_sensitive,
                'incident_time' => $update->incident_time?->toIso8601String(),
                'author' => auth()->user()->name,
            ],
        ));

        $this->reset('storyPhotos');
        $this->storyForm = $this->defaultStoryForm();
        $this->resetValidation();
        $this->tab = 'live';

        $this->dispatch('bn-toast', message: 'Kronologi lapangan dipublikasikan & disiarkan real-time.', type: 'success');
    }

    public function submitImpactReport(): void
    {
        $data = $this->validate([
            'reportForm.campaign_id' => ['required', 'integer'],
            'reportForm.post_name' => ['required', 'string', 'min:3', 'max:150'],
            'reportForm.reference_source' => ['required', 'string', 'min:5', 'max:150'],
            'reportForm.fatalities_count' => ['required', 'integer', 'min:0', 'max:1000000'],
            'reportForm.injured_count' => ['required', 'integer', 'min:0', 'max:1000000'],
            'reportForm.displaced_count' => ['required', 'integer', 'min:0', 'max:1000000'],
            'reportForm.urgent_needs' => ['required', 'string', 'min:10', 'max:1000', new CleanContent],
            'reportDocuments' => ['required', 'array', 'min:1', 'max:'.(int) config('bantunusantara.media.max_documents', 3)],
            'reportDocuments.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:'.(int) config('bantunusantara.media.max_document_kb', 5120)],
        ], [
            'reportForm.reference_source.required' => 'Sumber otoritatif wajib diisi (contoh: Data Puskesmas / Posko BPBD / PMI).',
            'reportDocuments.required' => 'Dokumen rujukan wajib diunggah agar laporan dapat diverifikasi admin.',
            'reportDocuments.*.mimes' => 'Dokumen harus berupa JPG, PNG, atau PDF.',
        ]);

        $total = (int) $data['reportForm']['fatalities_count']
            + (int) $data['reportForm']['injured_count']
            + (int) $data['reportForm']['displaced_count'];

        if ($total <= 0) {
            $this->addError('reportForm.fatalities_count', 'Minimal salah satu angka dampak harus lebih dari nol.');

            return;
        }

        $campaign = $this->assertOwnedCampaign((int) $data['reportForm']['campaign_id'], true, 'reportForm.campaign_id');

        $report = DB::transaction(function () use ($campaign, $data): ImpactReport {
            $report = $campaign->impactReports()->create([
                'reported_by' => auth()->id(),
                'post_name' => $data['reportForm']['post_name'],
                'reference_source' => $data['reportForm']['reference_source'],
                'fatalities_count' => (int) $data['reportForm']['fatalities_count'],
                'injured_count' => (int) $data['reportForm']['injured_count'],
                'displaced_count' => (int) $data['reportForm']['displaced_count'],
                'urgent_needs' => $data['reportForm']['urgent_needs'],
                'verification_status' => 'unverified',
            ]);

            foreach ($this->reportDocuments as $index => $document) {
                $extension = $document->getClientOriginalExtension() ?: 'jpg';
                $report->addMedia($document->getRealPath())
                    ->usingName('Dokumen rujukan '.$report->post_name)
                    ->usingFileName('dokumen-'.$report->id.'-'.($index + 1).'.'.$extension)
                    ->toMediaCollection('source_documents');
            }

            return $report;
        });

        activity('impact_report')
            ->causedBy(auth()->user())
            ->performedOn($report)
            ->withProperties([
                'campaign' => $campaign->title,
                'post_name' => $report->post_name,
                'reference_source' => $report->reference_source,
            ])
            ->event('impact_report_submitted')
            ->log('Laporan dampak agregat diajukan untuk verifikasi');

        $this->reset('reportDocuments');
        $this->reportForm = $this->defaultReportForm();
        $this->resetValidation();
        $this->tab = 'impact';

        $this->dispatch('bn-toast', message: 'Laporan dampak terkirim. Menunggu verifikasi moderator.', type: 'success');
    }

    public function requestDisbursement(DisbursementService $service): void
    {
        $data = $this->validate([
            'disbursementForm.campaign_id' => ['required', 'integer'],
            'disbursementForm.amount' => ['required', 'numeric', 'min:1000', 'max:100000000000'],
            'disbursementForm.purpose' => ['required', 'string', 'min:5', 'max:150'],
            'disbursementForm.description' => ['required', 'string', 'min:20', 'max:2000'],
            'disbursementProofs' => ['required', 'array', 'min:1', 'max:3'],
            'disbursementProofs.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:'.(int) config('bantunusantara.media.max_document_kb', 5120)],
        ], [
            'disbursementProofs.required' => 'Nota/bukti penyaluran wajib dilampirkan pada pengajuan pencairan.',
        ]);

        $campaign = $this->assertOwnedCampaign((int) $data['disbursementForm']['campaign_id'], false, 'disbursementForm.campaign_id');

        $disbursement = $service->request($campaign, auth()->user(), [
            'amount' => $data['disbursementForm']['amount'],
            'purpose' => $data['disbursementForm']['purpose'],
            'description' => $data['disbursementForm']['description'],
        ]);

        foreach ($this->disbursementProofs as $index => $proof) {
            $extension = $proof->getClientOriginalExtension() ?: 'jpg';
            $disbursement->addMedia($proof->getRealPath())
                ->usingName('Bukti pencairan '.$disbursement->purpose)
                ->usingFileName('bukti-'.$disbursement->id.'-'.($index + 1).'.'.$extension)
                ->toMediaCollection('disbursement_proofs');
        }

        $this->reset('disbursementProofs');
        $this->disbursementForm = $this->defaultDisbursementForm();
        $this->resetValidation();
        $this->tab = 'disbursement';

        $this->dispatch('bn-toast', message: 'Pengajuan pencairan dana terkirim ke moderator.', type: 'success');
    }

    public function saveOrganization(): void
    {
        $user = auth()->user();

        $data = $this->validate([
            'orgForm.organization_name' => ['required', 'string', 'min:3', 'max:150'],
            'orgForm.legal_permit_number' => ['required', 'string', 'min:5', 'max:120'],
            'orgForm.phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
        ], [
            'orgForm.phone.regex' => 'Nomor telepon tidak valid.',
        ]);

        $changed = $user->organization_name !== $data['orgForm']['organization_name']
            || $user->legal_permit_number !== $data['orgForm']['legal_permit_number'];

        $user->organization_name = $data['orgForm']['organization_name'];
        $user->legal_permit_number = $data['orgForm']['legal_permit_number'];
        $user->phone = $data['orgForm']['phone'] ?: null;

        if ($changed) {
            $user->is_verified_organization = false;
            $user->organization_verified_at = null;
            $user->verification_note = 'Data organisasi berubah, menunggu verifikasi ulang admin.';

            $user->campaigns()
                ->whereIn('status', ['approved', 'urgent'])
                ->get()
                ->each(function (Campaign $campaign) use ($user): void {
                    $campaign->update([
                        'status' => 'pending',
                        'verified_by' => null,
                        'verified_at' => null,
                    ]);

                    activity('campaign')
                        ->causedBy($user)
                        ->performedOn($campaign)
                        ->withProperties(['reason' => 'Perubahan data organisasi'])
                        ->event('campaign_pending_reverification')
                        ->log('Kampanye diturunkan dari publikasi karena organisasi diperbarui');
                });
        }

        $user->save();

        activity('organization')
            ->causedBy($user)
            ->performedOn($user)
            ->withProperties([
                'organization_name' => $user->organization_name,
                'legal_permit_number' => $user->legal_permit_number,
                'changed' => $changed,
            ])
            ->event('organization_profile_updated')
            ->log('Relawan memperbarui profil organisasi');

        $this->dispatch(
            'bn-toast',
            message: $changed
                ? 'Profil organisasi diperbarui. Menunggu verifikasi ulang admin.'
                : 'Profil organisasi tersimpan.',
            type: $changed ? 'info' : 'success',
        );
    }

    public function render(): View
    {
        $user = auth()->user();

        $campaigns = $user->campaigns()
            ->with('media')
            ->withCount([
                'donations as paid_donations_count' => fn ($query) => $query->where('payment_status', 'paid'),
                'impactReports as verified_reports_count' => fn ($query) => $query->where('verification_status', 'verified'),
            ])
            ->latest()
            ->get();

        $campaignIds = $campaigns->pluck('id')->all();

        $activeCampaigns = $campaigns
            ->filter(fn (Campaign $campaign) => in_array($campaign->status, ['approved', 'urgent'], true)
                && ! $campaign->is_expired)
            ->values();

        $stories = CampaignUpdate::query()
            ->whereIn('campaign_id', $campaignIds)
            ->with(['campaign', 'media'])
            ->orderByDesc('incident_time')
            ->limit(8)
            ->get();

        $reports = ImpactReport::query()
            ->whereIn('campaign_id', $campaignIds)
            ->with(['campaign', 'media'])
            ->latest()
            ->limit(10)
            ->get();

        $disbursements = Disbursement::query()
            ->whereIn('campaign_id', $campaignIds)
            ->with(['campaign', 'media'])
            ->latest()
            ->limit(8)
            ->get();

        $reserved = (float) Disbursement::query()
            ->whereIn('campaign_id', $campaignIds)
            ->whereIn('status', ['approved', 'disbursed'])
            ->sum('amount');

        $totalDisbursed = (float) Disbursement::query()
            ->whereIn('campaign_id', $campaignIds)
            ->where('status', 'disbursed')
            ->sum('amount');

        $summary = [
            'campaigns' => $campaigns->count(),
            'active' => $activeCampaigns->count(),
            'collected' => (float) $campaigns->sum('collected_amount'),
            'verified_reports' => (int) $campaigns->sum('verified_reports_count'),
            'disbursed' => $totalDisbursed,
            'available' => max(0, (float) $campaigns->sum('collected_amount') - $reserved),
        ];

        $selectedDisbursementCampaign = $campaigns->firstWhere('id', (int) ($this->disbursementForm['campaign_id'] ?? 0));
        $disbursementBalance = $selectedDisbursementCampaign?->availableBalance() ?? 0.0;

        return view('livewire.volunteer.dashboard', [
            'user' => $user,
            'campaigns' => $campaigns,
            'activeCampaigns' => $activeCampaigns,
            'stories' => $stories,
            'reports' => $reports,
            'disbursements' => $disbursements,
            'summary' => $summary,
            'disbursementBalance' => $disbursementBalance,
            'categories' => config('bantunusantara.categories', []),
        ])->title('Dashboard Relawan — BantuNusantara');
    }

    private function assertOwnedCampaign(int $campaignId, bool $mustBeActive, string $errorKey): Campaign
    {
        $query = auth()->user()->campaigns();

        if ($mustBeActive) {
            $query->whereIn('status', ['approved', 'urgent'])->where('expired_at', '>', now());
        }

        /** @var Campaign|null $campaign */
        $campaign = $query->find($campaignId);

        if (! $campaign) {
            throw ValidationException::withMessages([
                $errorKey => 'Kampanye tidak ditemukan atau belum aktif/terverifikasi.',
            ]);
        }

        return $campaign;
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultCampaignForm(): array
    {
        return [
            'title' => '',
            'category' => 'bencana_alam',
            'location_name' => '',
            'latitude' => '',
            'longitude' => '',
            'description' => '',
            'target_amount' => '',
            'expired_at' => now()->addDays(30)->format('Y-m-d\TH:i'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultStoryForm(): array
    {
        return [
            'campaign_id' => '',
            'title' => '',
            'post_location' => '',
            'content' => '',
            'source_verification' => '',
            'incident_time' => now()->format('Y-m-d\TH:i'),
            'is_sensitive' => true,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultReportForm(): array
    {
        return [
            'campaign_id' => '',
            'post_name' => '',
            'reference_source' => '',
            'fatalities_count' => 0,
            'injured_count' => 0,
            'displaced_count' => 0,
            'urgent_needs' => '',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultDisbursementForm(): array
    {
        return [
            'campaign_id' => '',
            'amount' => '',
            'purpose' => '',
            'description' => '',
        ];
    }
}
