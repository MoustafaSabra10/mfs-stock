<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // Default settings
        Setting::set('lbp_rate', '89500');
        Setting::set('low_stock_alert', '5');
        Setting::set('shop_name', 'MFS');
    }
}
