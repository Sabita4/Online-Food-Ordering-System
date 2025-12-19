<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Voucher::create([
            'code' => 'FOOD45',
            'discount_type' => 'fixed',
            'discount_value' => 100,
            'valid_from' => now(),
            'valid_until' => now()->addMonths(3),
        ]);
    }
}
