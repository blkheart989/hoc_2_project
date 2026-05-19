<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MiningPackageSeeder extends Seeder
{
    public function run()
    {
        DB::table('mining_packages')->insert([
            [
                'name' => 'HC Prime Mine',
                'price' => 6500.00,
                'stock' => 45561,
                'term_days' => 95,
                'daily_income' => 175.50,
                'total_earnings' => 16672.50,
                'purchase_limit' => 3,
                'required_level' => 'VIP0',
                'image' => null,
                'is_hot' => false,
                'is_active' => true,
                'description' => 'Start your mining journey with this affordable package.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'HC Prime Mine',
                'price' => 25000.00,
                'stock' => 38850,
                'term_days' => 155,
                'daily_income' => 725.00,
                'total_earnings' => 112375.00,
                'purchase_limit' => 3,
                'required_level' => 'VIP0',
                'image' => null,
                'is_hot' => false,
                'is_active' => true,
                'description' => 'Advanced mining package for higher returns.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'HC Prime Mine',
                'price' => 55000.00,
                'stock' => 44859,
                'term_days' => 215,
                'daily_income' => 1650.00,
                'total_earnings' => 354750.00,
                'purchase_limit' => 3,
                'required_level' => 'VIP0',
                'image' => null,
                'is_hot' => true,
                'is_active' => true,
                'description' => '🔥 HOT deal! Premium mining package with maximum returns.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}