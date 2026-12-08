<?php

namespace App\Livewire;

use App\Models\Campaign;
use App\Rules\CleanContent;
use App\Services\DonationService;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;

class DonationModal extends Component
{
    public int $campaignId;

    public string $amount = '100000';

    public string $donorName = '';

    public string $donorPhone = '';

    public bool $isAnonymous = false;

    public string $paymentMethod = 'QRIS';

    public string $message = '';

    public bool $agree = false;

    /**
     * @var array{reference:string, amount:float, method:string, display_name:string, campaign:string}|null
     */
    public ?array $completed = null;

    public function mount(int $campaignId): void
    {
        $this->campaignId = $campaignId;
        $this->amount = (string) config('bantunusantara.quick_amounts.0', 50_000);
        $this->donorName = auth()->user()?->name ?? '';
    }

    public function selectAmount(int $amount): void
    {
        $this->amount = (string) $amount;
        $this->resetValidation('amount');

        if ($this->isAnonymous && $amount > (float) config('bantunusantara.anonymous_limit')) {
            $this->isAnonymous = false;
        }
    }

    public function updatedAmount(): void
    {
        if ($this->isAnonymous && (float) $this->amount > (float) config('bantunusantara.anonymous_limit')) {
            $this->isAnonymous = false;
        }

        $this->resetValidation('amount');
    }

    public function updatedIsAnonymous(bool $value): void
    {
        if ($value && (float) $this->amount > (float) config('bantunusantara.anonymous_limit')) {
            $this->isAnonymous = false;
            $this->addError('amount', 'Donasi anonim dibatasi maksimal '.rupiah((float) config('bantunusantara.anonymous_limit')).'. Mohon isi nama asli Anda.');
        }
    }

    public function donate(DonationService $donationService): void
    {
        $anonymousLimit = (float) config('bantunusantara.anonymous_limit');

        $this->validate([
            'amount' => ['required', 'numeric', 'min:'.(float) config('bantunusantara.minimum_donation'), 'max:1000000000'],
            'donorName' => [Rule::requiredIf(fn () => ! $this->isAnonymous), 'nullable', 'string', 'max:80'],
            'donorPhone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'paymentMethod' => ['required', Rule::in(array_keys(config('bantunusantara.payment_methods', [])))],
            'message' => ['nullable', 'string', 'max:280', new CleanContent],
            'agree' => ['accepted'],
        ], [
            'amount.required' => 'Nominal donasi wajib diisi.',
            'amount.numeric' => 'Nominal donasi harus berupa angka.',
            'amount.min' => 'Nominal donasi minimum adalah '.rupiah((float) config('bantunusantara.minimum_donation')).'.',
            'amount.max' => 'Nominal donasi melebihi batas simulasi.',
            'donorName.required' => 'Nama asli wajib diisi untuk donasi non-anonim.',
            'donorName.max' => 'Nama donatur maksimal 80 karakter.',
            'donorPhone.regex' => 'Nomor telepon tidak valid.',
            'paymentMethod.in' => 'Metode pembayaran tidak dikenali.',
            'message.max' => 'Pesan dukungan maksimal 280 karakter.',
            'agree.accepted' => 'Anda perlu menyetujui pemrosesan data sesuai UU PDP.',
        ]);

        if ($this->isAnonymous && (float) $this->amount > $anonymousLimit) {
            $this->addError('amount', 'Donasi anonim dibatasi maksimal '.rupiah($anonymousLimit).'. Mohon matikan mode anonim dan isi nama asli Anda.');

            return;
        }

        $donation = $donationService->donate($this->campaignId, [
            'amount' => $this->amount,
            'donor_name' => $this->isAnonymous ? null : $this->donorName,
            'donor_phone' => $this->donorPhone ?: null,
            'is_anonymous' => $this->isAnonymous,
            'payment_method' => $this->paymentMethod,
            'message' => $this->message ?: null,
        ], auth()->user());

        $campaign = Campaign::query()->findOrFail($this->campaignId);

        $this->completed = [
            'reference' => $donation->reference_code,
            'amount' => (float) $donation->amount,
            'method' => $donation->payment_method_label,
            'display_name' => $donation->display_name,
            'campaign' => $campaign->title,
        ];

        $this->dispatch('donation-completed', amount: (float) $donation->amount);
        $this->dispatch(
            'bn-toast',
            message: 'Terima kasih! Donasi '.rupiah((float) $donation->amount).' berhasil disimulasikan.',
            type: 'success',
        );
    }

    public function close(): void
    {
        $this->dispatch('close-donation');
    }

    public function render(): View
    {
        $campaign = Campaign::query()->with('user')->findOrFail($this->campaignId);

        return view('livewire.donation-modal', [
            'campaign' => $campaign,
            'quickAmounts' => config('bantunusantara.quick_amounts', []),
            'paymentMethods' => config('bantunusantara.payment_methods', []),
            'anonymousLimit' => (float) config('bantunusantara.anonymous_limit'),
            'minimumDonation' => (float) config('bantunusantara.minimum_donation'),
        ]);
    }
}
