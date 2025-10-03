<?php

namespace Database\Seeders;

use App\Models\AppData;
use Illuminate\Database\Seeder;

class AppDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AppData::factory()
            ->count(5)
            ->create();
    }
}
