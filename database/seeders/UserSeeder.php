<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@agrisense.id'],
            [
                'name' => 'Admin Dinas Pertanian',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petani@agrisense.id'],
            [
                'name' => 'Kang Asep Petani',
                'password' => Hash::make('password'),
                'role' => 'petani',
            ]
        );
    }
}
