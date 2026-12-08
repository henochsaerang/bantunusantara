<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CampaignModerationService
{
    public function approveOrganization(User $target, User $admin): void
    {
        $this->guardModerator($admin);

        if (blank($target->organization_name) || blank($target->legal_permit_number)) {
            throw ValidationException::withMessages([
                'moderation' => 'Nama lembaga dan nomor izin legal (PUB) wajib lengkap sebelum diverifikasi.',
            ]);
        }

        DB::transaction(function () use ($target, $admin): void {
            $target->update([
                'is_verified_organization' => true,
                'organization_verified_at' => now(),
                'verification_note' => null,
            ]);

            activity('organization')
                ->causedBy($admin)
                ->performedOn($target)
                ->withProperties([
                    'organization_name' => $target->organization_name,
                    'legal_permit_number' => $target->legal_permit_number,
                ])
                ->event('organization_verified')
                ->log('Legalitas organisasi penggalang diverifikasi');
        });
    }

    public function rejectOrganization(User $target, User $admin, string $reason): void
    {
        $this->guardModerator($admin);

        if (trim($reason) === '') {
            throw ValidationException::withMessages([
                'moderation' => 'Alasan penolakan legalitas wajib diisi.',
            ]);
        }

        $target->update([
            'is_verified_organization' => false,
            'organization_verified_at' => null,
            'verification_note' => $reason,
        ]);

        // Kampanye yang sudah tayang harus diturunkan bila legalitas dicabut.
        $target->campaigns()
            ->whereIn('status', ['approved', 'urgent'])
            ->get()
            ->each(function (Campaign $campaign) use ($admin, $reason): void {
                $campaign->update([
                    'status' => 'pending',
                    'verified_by' => null,
                    'verified_at' => null,
                ]);

                activity('campaign')
                    ->causedBy($admin)
                    ->performedOn($campaign)
                    ->withProperties(['reason' => 'Legalitas organisasi dicabut: '.$reason])
                    ->event('campaign_pending_reverification')
                    ->log('Kampanye diturunkan dari publikasi karena legalitas organisasi ditolak');
            });

        activity('organization')
            ->causedBy($admin)
            ->performedOn($target)
            ->withProperties(['reason' => $reason])
            ->event('organization_rejected')
            ->log('Legalitas organisasi penggalang ditolak');
    }

    public function approveCampaign(Campaign $campaign, User $admin, bool $urgent = false): void
    {
        $this->guardModerator($admin);

        // Permensos No. 8/2021 (PUB): penggalang wajib terverifikasi.
        if (! optional($campaign->user)->is_verified_organization) {
            throw ValidationException::withMessages([
                'moderation' => 'Kampanye tidak dapat tayang: legalitas organisasi penggalang belum terverifikasi.',
            ]);
        }

        if ($campaign->is_expired) {
            throw ValidationException::withMessages([
                'moderation' => 'Kampanye tidak dapat disetujui karena tanggal berakhirnya sudah lewat.',
            ]);
        }

        $campaign->update([
            'status' => $urgent ? 'urgent' : 'approved',
            'verified_by' => $admin->id,
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);

        activity('campaign')
            ->causedBy($admin)
            ->performedOn($campaign)
            ->withProperties([
                'status' => $campaign->status,
                'organizer' => $campaign->user?->organization_name,
                'legal_permit_number' => $campaign->user?->legal_permit_number,
            ])
            ->event('campaign_verified')
            ->log('Kampanye diverifikasi dan dipublikasikan');
    }

    public function markUrgent(Campaign $campaign, User $admin): void
    {
        $this->guardModerator($admin);

        if (! in_array($campaign->status, ['approved', 'urgent'], true)) {
            throw ValidationException::withMessages([
                'moderation' => 'Hanya kampanye terverifikasi yang dapat ditandai darurat.',
            ]);
        }

        $campaign->update(['status' => 'urgent']);

        activity('campaign')
            ->causedBy($admin)
            ->performedOn($campaign)
            ->event('campaign_marked_urgent')
            ->log('Kampanye ditandai sebagai status darurat');
    }

    public function close(Campaign $campaign, User $admin): void
    {
        $this->guardModerator($admin);

        $campaign->update(['status' => 'closed']);

        activity('campaign')
            ->causedBy($admin)
            ->performedOn($campaign)
            ->event('campaign_closed')
            ->log('Kampanye ditutup oleh moderator');
    }

    public function rejectCampaign(Campaign $campaign, User $admin, string $reason): void
    {
        $this->guardModerator($admin);

        if (trim($reason) === '') {
            throw ValidationException::withMessages([
                'moderation' => 'Alasan penolakan kampanye wajib diisi.',
            ]);
        }

        $campaign->update([
            'status' => 'rejected',
            'verified_by' => $admin->id,
            'verified_at' => now(),
            'rejection_reason' => $reason,
        ]);

        activity('campaign')
            ->causedBy($admin)
            ->performedOn($campaign)
            ->withProperties(['reason' => $reason])
            ->event('campaign_rejected')
            ->log('Kampanye ditolak moderator');
    }

    private function guardModerator(User $admin): void
    {
        if (! $admin->canModerate()) {
            throw new AuthorizationException('Hanya moderator yang dapat melakukan aksi ini.');
        }
    }
}
