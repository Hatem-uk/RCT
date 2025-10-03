<?php

namespace Database\Seeders;

use App\Models\Preferable;
use Illuminate\Database\Seeder;

class PreferableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Preferable::factory()
            ->count(5)
            ->create();
    }
}
