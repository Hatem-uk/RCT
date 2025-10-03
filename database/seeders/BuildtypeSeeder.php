<?php

namespace Database\Seeders;

use App\Models\Buildtype;
use Illuminate\Database\Seeder;

class BuildtypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Buildtype::factory()
            ->count(5)
            ->create();
    }
}
