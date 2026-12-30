<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'مدير النظام',
                'email' => 'admin@gazacafes.ps',
                'phone' => '0590000000',
                'role' => 'admin',
                'password' => Hash::make('123456'),
            ]
        );
    }
}
