<?php
// app/Console/Commands/DeleteOldTerminatedHouses.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\House;
use Carbon\Carbon;

class DeleteOldTerminatedHouses extends Command
{
    protected $signature = 'houses:delete-old-terminated';
    protected $description = 'Delete houses with terminate status that are older than 60 days';

    public function handle()
    {
        $sixtyDaysAgo = Carbon::now()->subDays(60);

        // Delete houses with terminate status that were updated more than 60 days ago
        $deletedCount = House::where('status', 'terminate')
            ->where('status_updated_at', '<', $sixtyDaysAgo)
            ->delete();

        $this->info("Deleted $deletedCount old terminated houses.");
    }
}
