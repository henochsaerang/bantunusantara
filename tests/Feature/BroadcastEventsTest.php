<?php

namespace Tests\Feature;

use App\Events\DonationReceived;
use App\Events\ImpactReportVerified;
use App\Events\NewCampaignUpdatePosted;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Tests\TestCase;

class BroadcastEventsTest extends TestCase
{
    public function test_new_campaign_update_broadcasts_to_campaign_channel_only(): void
    {
        $event = new NewCampaignUpdatePosted(12, [
            'id' => 1,
            'title' => 'Distribusi logistik',
            'post_location' => 'Posko',
            'snippet' => 'Ringkasan',
            'source' => 'BPBD',
            'is_sensitive' => true,
            'incident_time' => now()->toIso8601String(),
            'author' => 'Relawan',
        ]);

        $this->assertInstanceOf(ShouldBroadcast::class, $event);

        $channels = collect($event->broadcastOn())->map->name->all();

        $this->assertSame(['campaign.12'], $channels);
        $this->assertSame('NewCampaignUpdatePosted', $event->broadcastAs());
        $this->assertArrayHasKey('update', $event->broadcastWith());
    }

    public function test_impact_report_verified_broadcasts_to_campaign_and_global_channels(): void
    {
        $event = new ImpactReportVerified(
            campaignId: 7,
            reportId: 3,
            campaignTitle: 'Kampanye Uji',
            postName: 'Posko Uji',
            referenceSource: 'Puskesmas Uji',
            campaignTotals: ['fatalities' => 1, 'injured' => 2, 'displaced' => 3, 'post_count' => 1, 'reports_count' => 1],
            national: ['displaced' => 10],
        );

        $channels = collect($event->broadcastOn())->map->name->all();

        $this->assertSame(['campaign.7', 'crisis-global'], $channels);
        $this->assertSame('ImpactReportVerified', $event->broadcastAs());
    }

    public function test_donation_received_payload_excludes_private_phone_data(): void
    {
        $event = new DonationReceived(
            campaignId: 9,
            campaignTitle: 'Kampanye Uji',
            donation: [
                'display_name' => 'Hamba Allah',
                'amount' => 100000.0,
                'message' => 'Semoga lekas pulih',
                'payment_method' => 'QRIS',
                'created_at' => now()->toIso8601String(),
            ],
            stats: ['collected_amount' => 100000.0, 'progress' => 10.0, 'donors_count' => 1],
        );

        $channels = collect($event->broadcastOn())->map->name->all();
        $payload = $event->broadcastWith();

        $this->assertSame(['campaign.9', 'crisis-global'], $channels);
        $this->assertSame('DonationReceived', $event->broadcastAs());
        $this->assertArrayNotHasKey('donor_phone', $payload['donation']);
        $this->assertStringNotContainsString('0812', json_encode($payload));
    }
}
