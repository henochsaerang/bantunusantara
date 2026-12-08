<?php

namespace App\Livewire;

use App\Models\Campaign;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
class CampaignDetail extends Component
{
    public int $campaignId;

    #[Url(except: 'story')]
    public string $tab = 'story';

    public bool $showDonationModal = false;

    public bool $hasNewStories = false;

    public int $realtimeVersion = 0;

    public function mount(Campaign $campaign): void
    {
        $user = auth()->user();
        $isPrivileged = $user && ($user->isAdmin() || $campaign->user_id === $user->id);

        abort_unless(
            in_array($campaign->status, ['approved', 'urgent', 'closed'], true) || $isPrivileged,
            404,
        );

        $this->campaignId = $campaign->id;
    }

    #[Computed]
    public function campaign(): Campaign
    {
        return Campaign::query()
            ->with(['user', 'media'])
            ->withCount([
                'donations as paid_donations_count' => fn ($query) => $query->where('payment_status', 'paid'),
            ])
            ->findOrFail($this->campaignId);
    }

    /**
     * @return array<string, string>
     */
    public function getListeners(): array
    {
        return [
            'echo:campaign.'.$this->campaignId.',.NewCampaignUpdatePosted' => 'handleNewUpdate',
            'echo:campaign.'.$this->campaignId.',.DonationReceived' => 'handleDonationReceived',
            'echo:campaign.'.$this->campaignId.',.ImpactReportVerified' => 'handleImpactVerified',
        ];
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['story', 'map', 'transparency', 'donors'], true)) {
            $this->tab = $tab;
        }

        if ($tab === 'story') {
            $this->hasNewStories = false;
        }
    }

    public function openDonation(): void
    {
        $campaign = $this->campaign;

        if (! $campaign->is_donation_open) {
            $this->dispatch(
                'bn-toast',
                message: $campaign->donation_closed_reason ?? 'Donasi sedang tidak tersedia.',
                type: 'error',
            );

            return;
        }

        $this->showDonationModal = true;
    }

    #[On('close-donation')]
    public function closeDonation(): void
    {
        $this->showDonationModal = false;
    }

    #[On('donation-completed')]
    public function donationCompleted(mixed $payload = []): void
    {
        $this->realtimeVersion++;
    }

    public function handleNewUpdate(mixed $payload = []): void
    {
        $payload = is_array($payload) ? $payload : [];
        $this->realtimeVersion++;
        $this->hasNewStories = $this->tab !== 'story';

        $this->dispatch(
            'bn-toast',
            message: 'Kronologi baru: '.((string) data_get($payload, 'update.title', 'pembaruan lapangan')),
            type: 'info',
        );
    }

    public function handleDonationReceived(mixed $payload = []): void
    {
        $payload = is_array($payload) ? $payload : [];
        $this->realtimeVersion++;

        $this->dispatch(
            'bn-toast',
            message: 'Donasi baru '.rupiah((float) data_get($payload, 'donation.amount', 0)).' — progres dana diperbarui.',
            type: 'success',
        );
    }

    public function handleImpactVerified(mixed $payload = []): void
    {
        $payload = is_array($payload) ? $payload : [];
        $this->realtimeVersion++;

        $this->dispatch(
            'bn-toast',
            message: 'Laporan dampak '.((string) data_get($payload, 'post_name', 'posko')).' telah terverifikasi. Statistik diperbarui.',
            type: 'info',
        );
    }

    public function render(): View
    {
        $campaign = $this->campaign;

        $updates = $campaign->updates()
            ->with(['user', 'media'])
            ->orderByDesc('incident_time')
            ->get();

        $verifiedReports = $campaign->impactReports()
            ->where('verification_status', 'verified')
            ->with('media')
            ->latest('verified_at')
            ->get();

        $campaign->setRelation('verifiedImpactReports', $verifiedReports);
        $impact = $campaign->impactTotals();
        $latestReport = $verifiedReports->first();

        $disbursements = $campaign->disbursements()
            ->with(['requester', 'media'])
            ->latest()
            ->get();

        $donations = $campaign->donations()
            ->paid()
            ->latest()
            ->limit(30)
            ->get();

        $totalDisbursed = (float) $disbursements->where('status', 'disbursed')->sum('amount');
        $reserved = (float) $disbursements->whereIn('status', ['approved', 'disbursed'])->sum('amount');
        $availableBalance = max(0, (float) $campaign->collected_amount - $reserved);

        return view('livewire.campaign-detail', [
            'campaign' => $campaign,
            'updates' => $updates,
            'impact' => $impact,
            'latestReport' => $latestReport,
            'verifiedReports' => $verifiedReports,
            'disbursements' => $disbursements,
            'donations' => $donations,
            'totalDisbursed' => $totalDisbursed,
            'availableBalance' => $availableBalance,
            'isOwner' => auth()->id() === $campaign->user_id,
        ])->title($campaign->title.' — Live Tracker | BantuNusantara');
    }
}
