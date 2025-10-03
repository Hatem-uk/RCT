<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PermissionsSeeder::class);

//        $this->call(AppDataSeeder::class);
//        $this->call(AreaspaceSeeder::class);
//        $this->call(BuildSeeder::class);
//        $this->call(BuildtypeSeeder::class);
//        $this->call(ClientSeeder::class);
//        $this->call(ComplexSeeder::class);
//        $this->call(ConditionSeeder::class);
//        $this->call(DesignSeeder::class);
//        $this->call(FloorSeeder::class);
//        $this->call(NotificationSeeder::class);
//        $this->call(OrderSeeder::class);
//        $this->call(PreferableSeeder::class);
//        $this->call(ReceiptSeeder::class);
//        $this->call(SketchSeeder::class);
//        $this->call(TermsSeeder::class);
        $this->call([
            UserSeeder::class,
            CountrySeeder::class,
            CitySeeder::class
        ]);
    }
}
