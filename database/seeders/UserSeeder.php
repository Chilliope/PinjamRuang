<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'email' => 'superadmin@pinjamruang.test',
            'fullname' => 'Super Administrator',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
        ]);
    }
}
