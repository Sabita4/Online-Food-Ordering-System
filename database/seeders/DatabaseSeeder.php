<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Voucher;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'food1@gmail.com',
            'password' => bcrypt('food@123'),
            'role' => 'admin',
        ]);
        // //create voucher
        // Voucher::create([
        //     'code' => 'FOOD45',
        //     'discount' => 100,
        //     'expiry_date' => now()->addMonths(3),
        // ]);
    }
}
