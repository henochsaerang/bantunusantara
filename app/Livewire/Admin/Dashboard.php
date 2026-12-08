<?php

namespace App\Livewire\Admin;

use App\Models\Campaign;
use App\Models\Disbursement;
use App\Models\ImpactReport;
use App\Models\User;
use App\Services\CampaignModerationService;
use App\Services\DisbursementService;
use App\Services\ImpactReportService;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Activitylog\Models\Activity;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public string $tab = 'organizations';

    public ?string $rejectType = null;

    public ?int $rejectId = null;

    public string $rejectReason = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->canModerate(), 403);
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['organizations', 'campaigns', 'reports', 'disbursements', 'audit'], true)) {
            $this->tab = $tab;
        }
    }

    public function approveOrganization(int $id, CampaignModerationService $service): void
    {
        $this->guard();

        try {
            $service->approveOrganization(User::findOrFail($id), auth()->user());
        } catch (ValidationException $exception) {
            $this->flashServiceError($exception);

            return;
        }

        $this->dispatch('bn-toast', message: 'Legalitas organisasi berhasil diverifikasi.', type: 'success');
    }

    public function approveCampaign(int $id, CampaignModerationService $service): void
    {
        $this->approveCampaignAs($id, $service, false);
    }

    public function approveCampaignUrgent(int $id, CampaignModerationService $service): void
    {
        $this->approveCampaignAs($id, $service, true);
    }

    public function markCampaignUrgent(int $id, CampaignModerationService $service): void
    {
        $this->guard();

        try {
            $service->markUrgent(Campaign::findOrFail($id), auth()->user());
        } catch (ValidationException $exception) {
            $this->flashServiceError($exception);

            return;
        }

        $this->dispatch('bn-toast', message: 'Kampanye ditandai sebagai darurat.', type: 'success');
    }

    public function closeCampaign(int $id, CampaignModerationService $service): void
    {
        $this->guard();

        try {
            $service->close(Campaign::findOrFail($id), auth()->user());
        } catch (ValidationException $exception) {
            $this->flashServiceError($exception);

            return;
        }

        $this->dispatch('bn-toast', message: 'Kampanye ditutup. Tombol donasi otomatis terkunci.', type: 'info');
    }

    public function verifyReport(int $id, ImpactReportService $service): void
    {
        $this->guard();

        try {
            $service->verify(ImpactReport::findOrFail($id), auth()->user());
        } catch (ValidationException $exception) {
            $this->flashServiceError($exception);

            return;
        }

        $this->dispatch('bn-toast', message: 'Laporan dampak terverifikasi & statistik nasional diperbarui.', type: 'success');
    }

    public function approveDisbursement(int $id, DisbursementService $service): void
    {
        $this->guard();

        try {
            $service->approve(Disbursement::findOrFail($id), auth()->user());
        } catch (ValidationException $exception) {
            $this->flashServiceError($exception);

            return;
        }

        $this->dispatch('bn-toast', message: 'Pencairan dana disetujui.', type: 'success');
    }

    public function markDisbursed(int $id, DisbursementService $service): void
    {
        $this->guard();

        try {
            $service->markDisbursed(Disbursement::findOrFail($id), auth()->user());
        } catch (ValidationException $exception) {
            $this->flashServiceError($exception);

            return;
        }

        $this->dispatch('bn-toast', message: 'Dana ditandai sudah disalurkan. Bukti tersimpan untuk audit.', type: 'success');
    }

    public function openReject(string $type, int $id): void
    {
        $this->guard();

        if (! in_array($type, ['organization', 'campaign', 'report', 'disbursement'], true)) {
            return;
        }

        $this->rejectType = $type;
        $this->rejectId = $id;
        $this->rejectReason = '';
        $this->resetErrorBag();
    }

    public function cancelReject(): void
    {
        $this->rejectType = null;
        $this->rejectId = null;
        $this->rejectReason = '';
    }

    public function confirmReject(
        CampaignModerationService $campaigns,
        ImpactReportService $reports,
        DisbursementService $disbursements,
    ): void {
        $this->guard();

        $this->validate([
            'rejectReason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rejectReason.required' => 'Alasan penolakan wajib diisi.',
            'rejectReason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        try {
            match ($this->rejectType) {
                'organization' => $campaigns->rejectOrganization(User::findOrFail((int) $this->rejectId), auth()->user(), $this->rejectReason),
                'campaign' => $campaigns->rejectCampaign(Campaign::findOrFail((int) $this->rejectId), auth()->user(), $this->rejectReason),
                'report' => $reports->reject(ImpactReport::findOrFail((int) $this->rejectId), auth()->user(), $this->rejectReason),
                'disbursement' => $disbursements->reject(Disbursement::findOrFail((int) $this->rejectId), auth()->user(), $this->rejectReason),
                default => null,
            };
        } catch (ValidationException $exception) {
            $this->flashServiceError($exception);

            return;
        }

        $this->dispatch('bn-toast', message: 'Penolakan dicatat di audit trail.', type: 'info');
        $this->cancelReject();
    }

    public function render(): View
    {
        $organizations = User::query()
            ->role('relawan')
            ->whereNotNull('organization_name')
            ->where('is_verified_organization', false)
            ->latest()
            ->limit(30)
            ->get();

        $pendingCampaigns = Campaign::query()
            ->with(['user', 'media'])
            ->where('status', 'pending')
            ->latest()
            ->limit(30)
            ->get();

        $liveCampaigns = Campaign::query()
            ->with('user')
            ->published()
            ->orderByRaw("case when status = 'urgent' then 0 else 1 end")
            ->latest('verified_at')
            ->limit(20)
            ->get();

        $reports = ImpactReport::query()
            ->with(['campaign', 'reporter', 'media'])
            ->where('verification_status', 'unverified')
            ->latest()
            ->limit(30)
            ->get();

        $disbursements = Disbursement::query()
            ->with(['campaign', 'requester', 'media'])
            ->whereIn('status', ['requested', 'approved'])
            ->latest()
            ->limit(30)
            ->get();

        $activities = Activity::query()
            ->with(['causer', 'subject'])
            ->latest()
            ->limit(80)
            ->get();

        $queues = [
            'organizations' => $organizations->count(),
            'campaigns' => $pendingCampaigns->count(),
            'reports' => $reports->count(),
            'disbursements' => $disbursements->count(),
        ];

        return view('livewire.admin.dashboard', [
            'organizations' => $organizations,
            'pendingCampaigns' => $pendingCampaigns,
            'liveCampaigns' => $liveCampaigns,
            'reports' => $reports,
            'disbursements' => $disbursements,
            'activities' => $activities,
            'queues' => $queues,
        ])->title('Panel Moderator — BantuNusantara');
    }

    private function approveCampaignAs(int $id, CampaignModerationService $service, bool $urgent): void
    {
        $this->guard();

        try {
            $service->approveCampaign(Campaign::findOrFail($id), auth()->user(), $urgent);
        } catch (ValidationException $exception) {
            $this->flashServiceError($exception);

            return;
        }

        $this->dispatch(
            'bn-toast',
            message: $urgent ? 'Kampanye disetujui & ditandai darurat.' : 'Kampanye disetujui dan tayang publik.',
            type: 'success',
        );
    }

    private function flashServiceError(ValidationException $exception): void
    {
        $messages = collect($exception->errors())->flatten();

        foreach ($messages as $message) {
            $this->addError('moderation', $message);
        }

        $this->dispatch('bn-toast', message: $messages->first() ?? 'Aksi gagal diproses.', type: 'error');
    }

    private function guard(): void
    {
        abort_unless(auth()->user()?->canModerate(), 403);
    }
}
