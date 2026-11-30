<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username_or_email' => 'admin'],
            [
                'nama' => 'Admin Lessung',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
            ],
        );

        User::updateOrCreate(
            ['username_or_email' => 'kasir'],
            [
                'nama' => 'Kasir Lessung',
                'password' => 'password',
                'role' => User::ROLE_KASIR,
            ],
        );
    }
}
