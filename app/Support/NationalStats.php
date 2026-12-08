<?php

namespace App\Support;

use App\Models\Campaign;
use App\Models\Disbursement;
use App\Models\ImpactReport;
use Illuminate\Support\Carbon;

final class NationalStats
{
    /**
     * Statistik nasional real-time yang tampil pada Crisis Command Center.
     *
     * @return array{
     *     disbursed: float,
     *     raised: float,
     *     displaced: int,
     *     fatalities: int,
     *     injured: int,
     *     posts: int,
     *     active_campaigns: int,
     *     verified_reports: int,
     *     updated_at: Carbon
     * }
     */
    public static function snapshot(): array
    {
        $verifiedReports = ImpactReport::query()->where('verification_status', 'verified');

        return [
            'disbursed' => (float) Disbursement::query()->where('status', 'disbursed')->sum('amount'),
            'raised' => (float) Campaign::query()->published()->sum('collected_amount'),
            'displaced' => (int) (clone $verifiedReports)->sum('displaced_count'),
            'fatalities' => (int) (clone $verifiedReports)->sum('fatalities_count'),
            'injured' => (int) (clone $verifiedReports)->sum('injured_count'),
            'posts' => (int) (clone $verifiedReports)
                ->whereHas('campaign', fn ($query) => $query->whereIn('status', ['approved', 'urgent']))
                ->distinct()
                ->count('post_name'),
            'active_campaigns' => Campaign::query()
                ->published()
                ->where('expired_at', '>', now())
                ->count(),
            'verified_reports' => (clone $verifiedReports)->count(),
            'updated_at' => now(),
        ];
    }
}
