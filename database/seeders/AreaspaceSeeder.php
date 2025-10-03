<?php

namespace Database\Seeders;

use App\Models\Areaspace;
use Illuminate\Database\Seeder;

class AreaspaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Areaspace::factory()
            ->count(5)
            ->create();
    }
}
