<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ImportProgressUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public int $importId,
        public int $processedRows,
        public int $totalRows,
        public int $failedRows,
        public int $percentage,
        public string $status,
        public int $successfulRows = 0,
    ) {}

    public function broadcastAs(): string
    {
        return 'import.progress.updated';
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("imports.{$this->importId}"),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'import_id' => $this->importId,
            'processed_rows' => $this->processedRows,
            'total_rows' => $this->totalRows,
            'successful_rows' => $this->successfulRows,
            'failed_rows' => $this->failedRows,
            'percentage' => $this->percentage,
            'status' => $this->status,
        ];
    }
}
