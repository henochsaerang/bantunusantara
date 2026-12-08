<?php

namespace App\Services;

use App\Events\ImpactReportVerified;
use App\Models\Campaign;
use App\Models\ImpactReport;
use App\Models\User;
use App\Support\NationalStats;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ImpactReportService
{
    /**
     * Verifikasi laporan dampak oleh admin. Wajib ada dokumen rujukan.
     */
    public function verify(ImpactReport $report, User $admin): ImpactReport
    {
        $this->guardModerator($admin);

        if ($report->verification_status === 'verified') {
            throw ValidationException::withMessages([
                'moderation' => 'Laporan dampak ini sudah terverifikasi.',
            ]);
        }

        // UU ITE — anti-hoaks: dokumen sumber wajib dilampirkan sebelum approve.
        if (! $report->hasMedia('source_documents')) {
            throw ValidationException::withMessages([
                'moderation' => 'Laporan tidak dapat diverifikasi: dokumen rujukan otoritatif belum dilampirkan.',
            ]);
        }

        DB::transaction(function () use ($report, $admin): void {
            $report->update([
                'verification_status' => 'verified',
                'verified_by' => $admin->id,
                'verified_at' => now(),
                'rejection_reason' => null,
            ]);

            activity('impact_report')
                ->causedBy($admin)
                ->performedOn($report)
                ->withProperties([
                    'campaign' => $report->campaign?->title,
                    'post_name' => $report->post_name,
                    'fatalities' => $report->fatalities_count,
                    'injured' => $report->injured_count,
                    'displaced' => $report->displaced_count,
                    'reference_source' => $report->reference_source,
                ])
                ->event('impact_report_verified')
                ->log('Laporan dampak korban diverifikasi moderator');
        });

        $campaign = Campaign::query()->with('user')->findOrFail($report->campaign_id);

        // Siarkan ke halaman detail kampanye & Crisis Command Center (beranda).
        event(new ImpactReportVerified(
            campaignId: $campaign->id,
            reportId: $report->id,
            campaignTitle: $campaign->title,
            postName: $report->post_name,
            referenceSource: $report->reference_source,
            campaignTotals: $campaign->impactTotals(),
            national: NationalStats::snapshot(),
        ));

        return $report->fresh();
    }

    public function reject(ImpactReport $report, User $admin, string $reason): void
    {
        $this->guardModerator($admin);

        if (trim($reason) === '') {
            throw ValidationException::withMessages([
                'moderation' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        DB::transaction(function () use ($report, $admin, $reason): void {
            $report->update([
                'verification_status' => 'rejected',
                'verified_by' => $admin->id,
                'verified_at' => now(),
                'rejection_reason' => $reason,
            ]);

            activity('impact_report')
                ->causedBy($admin)
                ->performedOn($report)
                ->withProperties([
                    'post_name' => $report->post_name,
                    'reason' => $reason,
                ])
                ->event('impact_report_rejected')
                ->log('Laporan dampak korban ditolak moderator');
        });
    }

    private function guardModerator(User $admin): void
    {
        if (! $admin->canModerate()) {
            throw new AuthorizationException('Hanya moderator yang dapat memverifikasi laporan dampak.');
        }
    }
}
