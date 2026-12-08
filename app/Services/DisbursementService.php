<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Disbursement;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DisbursementService
{
    /**
     * Pengajuan pencairan dibatasi saldo tersedia dan wajib melampirkan bukti.
     *
     * @param  array{amount: string|float, purpose: string, description: string}  $data
     */
    public function request(Campaign $campaign, User $requester, array $data): Disbursement
    {
        return DB::transaction(function () use ($campaign, $requester, $data): Disbursement {
            /** @var Campaign $locked */
            $locked = Campaign::query()->lockForUpdate()->findOrFail($campaign->id);

            if ($locked->user_id !== $requester->id && ! $requester->isAdmin()) {
                throw new AuthorizationException('Anda tidak berhak mengajukan pencairan untuk kampanye ini.');
            }

            if (! in_array($locked->status, ['approved', 'urgent', 'closed'], true)) {
                throw ValidationException::withMessages([
                    'disbursementForm.amount' => 'Pencairan hanya dapat diajukan untuk kampanye yang sudah terverifikasi.',
                ]);
            }

            $amount = round((float) $data['amount'], 2);
            $available = $locked->availableBalance();

            if ($amount <= 0) {
                throw ValidationException::withMessages([
                    'disbursementForm.amount' => 'Nominal pencairan harus lebih dari nol.',
                ]);
            }

            if ($amount > $available) {
                throw ValidationException::withMessages([
                    'disbursementForm.amount' => 'Nominal melebihi saldo tersedia ('.rupiah($available).').',
                ]);
            }

            $disbursement = $locked->disbursements()->create([
                'requested_by' => $requester->id,
                'amount' => $amount,
                'purpose' => trim($data['purpose']),
                'description' => trim($data['description']),
                'status' => 'requested',
            ]);

            activity('disbursement')
                ->causedBy($requester)
                ->performedOn($disbursement)
                ->withProperties([
                    'campaign' => $locked->title,
                    'amount' => $amount,
                    'available_before' => $available,
                ])
                ->event('disbursement_requested')
                ->log('Pengajuan pencairan dana diajukan relawan');

            return $disbursement;
        });
    }

    public function approve(Disbursement $disbursement, User $admin): void
    {
        $this->guardModerator($admin);

        if ($disbursement->status !== 'requested') {
            throw ValidationException::withMessages([
                'moderation' => 'Hanya pengajuan berstatus "Menunggu Persetujuan" yang dapat disetujui.',
            ]);
        }

        $disbursement->update([
            'status' => 'approved',
            'approved_by' => $admin->id,
            'approved_at' => now(),
        ]);

        activity('disbursement')
            ->causedBy($admin)
            ->performedOn($disbursement)
            ->withProperties([
                'amount' => (float) $disbursement->amount,
                'campaign' => $disbursement->campaign?->title,
                'status' => 'approved',
            ])
            ->event('disbursement_approved')
            ->log('Pencairan dana disetujui moderator');
    }

    public function markDisbursed(Disbursement $disbursement, User $admin): void
    {
        $this->guardModerator($admin);

        if ($disbursement->status !== 'approved') {
            throw ValidationException::withMessages([
                'moderation' => 'Hanya pencairan yang sudah disetujui yang dapat ditandai disalurkan.',
            ]);
        }

        if (! $disbursement->hasMedia('disbursement_proofs')) {
            throw ValidationException::withMessages([
                'moderation' => 'Bukti penyaluran (nota/foto) wajib ada sebelum dana dinyatakan disalurkan.',
            ]);
        }

        $disbursement->update([
            'status' => 'disbursed',
            'disbursed_at' => now(),
        ]);

        activity('disbursement')
            ->causedBy($admin)
            ->performedOn($disbursement)
            ->withProperties([
                'amount' => (float) $disbursement->amount,
                'campaign' => $disbursement->campaign?->title,
                'status' => 'disbursed',
            ])
            ->event('disbursement_completed')
            ->log('Dana kampanye ditandai telah disalurkan');
    }

    public function reject(Disbursement $disbursement, User $admin, string $reason): void
    {
        $this->guardModerator($admin);

        if (in_array($disbursement->status, ['disbursed', 'rejected'], true)) {
            throw ValidationException::withMessages([
                'moderation' => 'Pencairan ini tidak dapat ditolak pada status saat ini.',
            ]);
        }

        $disbursement->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
            'approved_by' => $admin->id,
            'approved_at' => now(),
        ]);

        activity('disbursement')
            ->causedBy($admin)
            ->performedOn($disbursement)
            ->withProperties([
                'amount' => (float) $disbursement->amount,
                'reason' => $reason,
            ])
            ->event('disbursement_rejected')
            ->log('Pengajuan pencairan dana ditolak moderator');
    }

    private function guardModerator(User $admin): void
    {
        if (! $admin->canModerate()) {
            throw new AuthorizationException('Hanya moderator yang dapat memproses pencairan dana.');
        }
    }
}
