<?php

namespace App\Console\Commands;

use App\Models\Event;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class UpdateEventStatuses extends Command
{
    protected $signature = 'events:update-statuses';
    protected $description = 'Update event statuses based on start/end dates';

    public function handle(): int
    {
        $today = now()->startOfDay();
        $updated = 0;

        foreach (Event::all() as $event) {
            $start = $event->tanggal_mulai;
            $end   = $event->tanggal_selesai;
            $newStatus = match (true) {
                $end < $today              => 'selesai',
                $start <= $today && $today <= $end => 'berlangsung',
                default                    => 'akan_datang',
            };

            if ($event->status !== $newStatus) {
                $event->update(['status' => $newStatus]);
                $updated++;
            }
        }

        $this->info("Updated {$updated} event(s).");
        Log::info("UpdateEventStatuses: {$updated} events updated.");

        return self::SUCCESS;
    }
}
