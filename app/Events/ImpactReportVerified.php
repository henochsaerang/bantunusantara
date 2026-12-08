<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ImpactReportVerified implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    /**
     * @param  array{fatalities:int, injured:int, displaced:int, post_count:int, reports_count:int}  $campaignTotals
     * @param  array<string, mixed>  $national
     */
    public function __construct(
        public int $campaignId,
        public int $reportId,
        public string $campaignTitle,
        public string $postName,
        public string $referenceSource,
        public array $campaignTotals,
        public array $national,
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
        return 'ImpactReportVerified';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'campaign_id' => $this->campaignId,
            'report_id' => $this->reportId,
            'campaign_title' => $this->campaignTitle,
            'post_name' => $this->postName,
            'reference_source' => $this->referenceSource,
            'campaign_totals' => $this->campaignTotals,
            'national' => $this->national,
            'broadcast_at' => now()->toIso8601String(),
        ];
    }
}
