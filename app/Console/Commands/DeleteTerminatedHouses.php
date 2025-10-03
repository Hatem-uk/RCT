<?php
// app/Console/Commands/DeleteTerminatedHouses.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\House;
use Carbon\Carbon;

class DeleteTerminatedHouses extends Command
{
    protected $signature = 'houses:delete-terminated';
    protected $description = 'Delete houses with terminate status after 60 days';

    public function handle()
    {
        $sixtyDaysAgo = Carbon::now()->subDays(60);

        // Find houses with terminate status that were updated more than 60 days ago
        $housesToDelete = House::where('status', 'terminate')
            ->where('status_updated_at', '<', $sixtyDaysAgo)
            ->get();

        // Delete those houses
        foreach ($housesToDelete as $house) {
            $house->delete();
            $this->info('Deleted house with ID: ' . $house->id);
        }

        $this->info('Completed checking for terminated houses.');
    }
}
