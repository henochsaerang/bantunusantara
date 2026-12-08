<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NewCampaignUpdatePosted implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    /**
     * @param  array{id:int, title:string, post_location:string, snippet:string, source:string, is_sensitive:bool, incident_time:string, author:string}  $update
     */
    public function __construct(
        public int $campaignId,
        public array $update,
    ) {}

    /**
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('campaign.'.$this->campaignId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'NewCampaignUpdatePosted';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'campaign_id' => $this->campaignId,
            'update' => $this->update,
            'broadcast_at' => now()->toIso8601String(),
        ];
    }
}
