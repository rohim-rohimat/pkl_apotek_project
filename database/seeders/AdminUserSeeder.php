<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'fadila@mail.com'], // email tetap
            [
                'name' => 'fadila',
                'password' => Hash::make('fadila12'), // ganti sesuai keinginan
                'role' => 'admin',
                'is_verified' => true,
                'registered_via' => 'seeder',
                'email_verified_at' => now(),
            ]
        );
    }
}
