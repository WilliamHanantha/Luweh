<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kontribusi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RedeemPointsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create or retrieve demo courier
        $courier = User::firstOrCreate(
            ['email' => 'demo.courier@luweh.test'],
            [
                'name' => 'Demo Courier',
                'username' => 'demo_courier',
                'password' => Hash::make('password'),
                'role' => 'courier',
            ]
        );

        // 2. Create or retrieve demo customer
        $customer = User::firstOrCreate(
            ['email' => 'demo.customer@luweh.test'],
            [
                'name' => 'Demo Customer',
                'username' => 'demo_customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'alamat' => 'Jl. Raya ITS, Surabaya',
            ]
        );

        // 3. Create contribution records
        Kontribusi::firstOrCreate(
            ['user_id' => $courier->id],
            ['total_point' => 150]
        );

        Kontribusi::firstOrCreate(
            ['user_id' => $customer->id],
            ['total_point' => 150]
        );
    }
}
