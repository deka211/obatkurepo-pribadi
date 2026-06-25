<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            adminSeeder::class,
            promoSeeder::class,
            pasienSeeder::class,
            obatSeeder::class,
            pengadaanSeeder::class,
            deliverySeeder::class,
            keluhanSeeder::class
        ]);
    }
}
