<?php

namespace Tests\Feature;

use App\Events\DonationReceived;
use App\Livewire\DonationModal;
use App\Services\DonationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\Support\AppTestCase;

class DonationFlowTest extends AppTestCase
{
    public function test_sandbox_donation_is_recorded_and_progress_updates(): void
    {
        Event::fake([DonationReceived::class]);

        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner, ['collected_amount' => 0]);

        Livewire::test(DonationModal::class, ['campaignId' => $campaign->id])
            ->set('amount', '250000')
            ->set('donorName', 'Budi Santoso')
            ->set('donorPhone', '081234567890')
            ->set('paymentMethod', 'QRIS')
            ->set('message', 'Semoga lekas pulih')
            ->set('agree', true)
            ->call('donate')
            ->assertHasNoErrors()
            ->assertSee('Donasi berhasil dicatat');

        $this->assertDatabaseHas('donations', [
            'campaign_id' => $campaign->id,
            'payment_status' => 'paid',
            'amount' => 250000,
        ]);

        $this->assertSame(250000.0, (float) $campaign->fresh()->collected_amount);
        Event::assertDispatched(DonationReceived::class);
    }

    public function test_anonymous_donation_over_one_million_is_rejected(): void
    {
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner);
        $service = app(DonationService::class);

        $this->expectException(ValidationException::class);

        try {
            $service->donate($campaign->id, [
                'amount' => 1_500_000,
                'donor_name' => null,
                'donor_phone' => null,
                'is_anonymous' => true,
                'payment_method' => 'QRIS',
                'message' => null,
            ]);
        } finally {
            $this->assertDatabaseCount('donations', 0);
            $this->assertSame(0.0, (float) $campaign->fresh()->collected_amount);
        }
    }

    public function test_anonymous_donation_up_to_one_million_is_accepted_and_name_hidden(): void
    {
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner);

        Livewire::test(DonationModal::class, ['campaignId' => $campaign->id])
            ->set('amount', '1000000')
            ->set('isAnonymous', true)
            ->set('paymentMethod', 'QRIS')
            ->set('agree', true)
            ->call('donate')
            ->assertHasNoErrors()
            ->assertSee('Hamba Allah');

        $donation = $campaign->donations()->firstOrFail();

        $this->assertTrue($donation->is_anonymous);
        $this->assertSame('Hamba Allah', $donation->donor_name);
        $this->assertSame('Hamba Allah', $donation->display_name);
    }

    public function test_donation_to_expired_campaign_is_rejected(): void
    {
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner, ['expired_at' => now()->subDay()]);

        $this->expectException(ValidationException::class);

        app(DonationService::class)->donate($campaign->id, [
            'amount' => 100_000,
            'donor_name' => 'Budi',
            'donor_phone' => null,
            'is_anonymous' => false,
            'payment_method' => 'QRIS',
            'message' => null,
        ]);
    }

    public function test_donor_phone_is_encrypted_at_rest(): void
    {
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner);

        $donation = $campaign->donations()->create([
            'donor_name' => 'Budi Santoso',
            'donor_phone' => '081234567890',
            'is_anonymous' => false,
            'amount' => 50_000,
            'payment_method' => 'QRIS',
            'payment_status' => 'paid',
        ]);

        $raw = DB::table('donations')->where('id', $donation->id)->value('donor_phone');

        $this->assertNotSame('081234567890', $raw);
        $this->assertStringNotContainsString('081234567890', (string) $raw);
        $this->assertSame('081234567890', $donation->fresh()->donor_phone);
    }

    public function test_donation_modal_requires_privacy_consent(): void
    {
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner);

        Livewire::test(DonationModal::class, ['campaignId' => $campaign->id])
            ->set('amount', '50000')
            ->set('donorName', 'Budi')
            ->set('agree', false)
            ->call('donate')
            ->assertHasErrors('agree');

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_provocative_message_is_blocked(): void
    {
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner);

        Livewire::test(DonationModal::class, ['campaignId' => $campaign->id])
            ->set('amount', '50000')
            ->set('donorName', 'Budi')
            ->set('message', 'Ayo bunuh mereka semua')
            ->set('agree', true)
            ->call('donate')
            ->assertHasErrors('message');

        $this->assertDatabaseCount('donations', 0);
    }

    public function test_expired_campaign_closed_reason_is_exposed(): void
    {
        $owner = $this->makeUser();
        $campaign = $this->makeCampaign($owner, ['expired_at' => now()->subDay()]);

        $this->assertFalse($campaign->is_donation_open);
        $this->assertStringContainsString('Masa aktif', (string) $campaign->donation_closed_reason);
    }
}
