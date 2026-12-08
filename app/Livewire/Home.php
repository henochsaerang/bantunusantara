<?php

namespace App\Livewire;

use App\Models\Campaign;
use App\Support\NationalStats;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
class Home extends Component
{
    #[Url(as: 'kategori', except: 'all')]
    public string $category = 'all';

    #[Url(as: 'status', except: 'all')]
    public string $filter = 'all';

    #[Url(as: 'q', except: '')]
    public string $search = '';

    public string $syncedAt = '';

    public function mount(): void
    {
        $this->syncedAt = now()->toIso8601String();
    }

    public function setFilter(string $filter): void
    {
        if (in_array($filter, ['all', 'urgent', 'verified'], true)) {
            $this->filter = $filter;
        }
    }

    public function setCategory(string $category): void
    {
        if ($category === 'all' || array_key_exists($category, config('bantunusantara.categories', []))) {
            $this->category = $category;
        }
    }

    public function clearFilters(): void
    {
        $this->filter = 'all';
        $this->category = 'all';
        $this->search = '';
    }

    /**
     * @return array<string, string>
     */
    public function getListeners(): array
    {
        return [
            'echo:crisis-global,.ImpactReportVerified' => 'handleImpactVerified',
            'echo:crisis-global,.DonationReceived' => 'handleDonationReceived',
        ];
    }

    public function handleImpactVerified(mixed $payload = []): void
    {
        $payload = is_array($payload) ? $payload : [];
        $this->syncedAt = now()->toIso8601String();

        $post = $payload['post_name'] ?? 'posko lapangan';

        $this->dispatch(
            'bn-toast',
            message: 'Statistik nasional diperbarui: laporan '.$post.' telah diverifikasi moderator.',
            type: 'info',
        );
    }

    public function handleDonationReceived(mixed $payload = []): void
    {
        $payload = is_array($payload) ? $payload : [];
        $this->syncedAt = now()->toIso8601String();

        $amount = (float) data_get($payload, 'donation.amount', 0);
        $title = (string) data_get($payload, 'campaign_title', 'kampanye');

        $this->dispatch(
            'bn-toast',
            message: 'Donasi baru '.rupiah($amount).' diterima untuk '.$title.'.',
            type: 'success',
        );
    }

    public function render(): View
    {
        $term = trim($this->search);

        $campaigns = Campaign::query()
            ->published()
            ->with(['user', 'media'])
            ->withCount([
                'donations as paid_donations_count' => fn ($query) => $query->where('payment_status', 'paid'),
            ])
            ->withSum(
                ['impactReports as fatalities_total' => fn ($query) => $query->where('verification_status', 'verified')],
                'fatalities_count',
            )
            ->withSum(
                ['impactReports as injured_total' => fn ($query) => $query->where('verification_status', 'verified')],
                'injured_count',
            )
            ->withSum(
                ['impactReports as displaced_total' => fn ($query) => $query->where('verification_status', 'verified')],
                'displaced_count',
            )
            ->when($this->category !== 'all', fn ($query) => $query->where('category', $this->category))
            ->when($this->filter === 'urgent', fn ($query) => $query->where('status', 'urgent'))
            ->when($this->filter === 'verified', fn ($query) => $query->whereNotNull('verified_at'))
            ->when($term !== '', function ($query) use ($term): void {
                $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $term).'%';
                $query->where(function ($query) use ($like): void {
                    $query->where('title', 'like', $like)
                        ->orWhere('location_name', 'like', $like)
                        ->orWhereHas('user', fn ($query) => $query->where('organization_name', 'like', $like));
                });
            })
            ->orderByRaw("case when status = 'urgent' then 0 else 1 end")
            ->orderByDesc('verified_at')
            ->limit(24)
            ->get();

        $counts = [
            'all' => Campaign::query()->published()->count(),
            'urgent' => Campaign::query()->published()->where('status', 'urgent')->count(),
            'verified' => Campaign::query()->published()->whereNotNull('verified_at')->count(),
        ];

        return view('livewire.home', [
            'campaigns' => $campaigns,
            'stats' => NationalStats::snapshot(),
            'counts' => $counts,
            'categories' => config('bantunusantara.categories', []),
        ])->title('BantuNusantara — Crisis Command Center & Crowdfunding Transparan');
    }
}
