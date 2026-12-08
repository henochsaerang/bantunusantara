<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DonationReceived implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    /**
     * @param  array{display_name:string, amount:float, message:?string, payment_method:string, created_at:string}  $donation
     * @param  array{collected_amount:float, progress:float, donors_count:int}  $stats
     */
    public function __construct(
        public int $campaignId,
        public string $campaignTitle,
        public array $donation,
        public array $stats,
    ) {}

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('campaign.'.$this->campaignId),
            new Channel('crisis-global'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'DonationReceived';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'campaign_id' => $this->campaignId,
            'campaign_title' => $this->campaignTitle,
            'donation' => $this->donation,
            'stats' => $this->stats,
            'broadcast_at' => now()->toIso8601String(),
        ];
    }
}
