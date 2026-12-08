<?php

namespace App\Services;

use App\Events\DonationReceived;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DonationService
{
    /**
     * Simulasi "Sandbox Instant Pay": donasi langsung berstatus paid di dalam
     * transaksi + row lock untuk mencegah race condition pada saldo kampanye.
     *
     * @param  array{amount: string|float, donor_name: ?string, donor_phone: ?string, is_anonymous: bool, payment_method: string, message: ?string}  $data
     */
    public function donate(int $campaignId, array $data, ?User $donor = null): Donation
    {
        $donation = DB::transaction(function () use ($campaignId, $data, $donor): Donation {
            /** @var Campaign $campaign */
            $campaign = Campaign::query()
                ->with('user')
                ->lockForUpdate()
                ->findOrFail($campaignId);

            if (! $campaign->is_donation_open) {
                throw ValidationException::withMessages([
                    'amount' => $campaign->donation_closed_reason ?? 'Kampanye ini tidak menerima donasi.',
                ]);
            }

            $amount = round((float) $data['amount'], 2);
            $minimum = (float) config('bantunusantara.minimum_donation', 10_000);
            $anonymous = (bool) ($data['is_anonymous'] ?? false);
            $anonymousLimit = (float) config('bantunusantara.anonymous_limit', 1_000_000);

            if ($amount < $minimum) {
                throw ValidationException::withMessages([
                    'amount' => 'Nominal donasi minimum adalah '.rupiah($minimum).'.',
                ]);
            }

            // Anti-pencucian uang: donasi anonim dibatasi Rp 1.000.000.
            if ($anonymous && $amount > $anonymousLimit) {
                throw ValidationException::withMessages([
                    'amount' => 'Donasi anonim dibatasi maksimal '.rupiah($anonymousLimit).'. Mohon matikan mode anonim dan isi nama asli Anda.',
                ]);
            }

            if (! $anonymous && blank($data['donor_name'] ?? null)) {
                throw ValidationException::withMessages([
                    'donor_name' => 'Nama donatur wajib diisi untuk donasi non-anonim.',
                ]);
            }

            if (! array_key_exists($data['payment_method'], config('bantunusantara.payment_methods', []))) {
                throw ValidationException::withMessages([
                    'payment_method' => 'Metode pembayaran tidak dikenali.',
                ]);
            }

            $donation = $campaign->donations()->create([
                'user_id' => $donor?->id,
                'donor_name' => $anonymous ? 'Hamba Allah' : trim((string) $data['donor_name']),
                'donor_phone' => filled($data['donor_phone'] ?? null) ? trim((string) $data['donor_phone']) : null,
                'is_anonymous' => $anonymous,
                'amount' => $amount,
                'payment_method' => $data['payment_method'],
                // Sandbox Instant Pay — pada produksi ganti dengan webhook payment gateway.
                'payment_status' => 'paid',
                'message' => filled($data['message'] ?? null) ? trim((string) $data['message']) : null,
            ]);

            $campaign->increment('collected_amount', $amount);

            return $donation->fresh();
        });

        $campaign = Campaign::query()->findOrFail($campaignId);

        // Pancarkan setelah commit agar progres dana & daftar donatur
        // ter-update real-time di layar semua pengunjung.
        event(new DonationReceived(
            campaignId: $campaign->id,
            campaignTitle: $campaign->title,
            donation: [
                'display_name' => $donation->display_name,
                'amount' => (float) $donation->amount,
                'message' => $donation->message,
                'payment_method' => $donation->payment_method_label,
                'created_at' => $donation->created_at?->toIso8601String(),
            ],
            stats: [
                'collected_amount' => (float) $campaign->collected_amount,
                'progress' => $campaign->progress_percentage,
                'donors_count' => $campaign->donations()->paid()->count(),
            ],
        ));

        return $donation;
    }
}
