<?php

namespace Database\Seeders;

use App\Enums\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeederWithCheck extends Seeder
{
    public function run(): void
    {
        // Check and create Pemilik Kos user
        if (!DB::table('users')->where('email', 'pemilik@kosconnect.test')->exists()) {
            DB::table('users')->insert([
                [
                    'name' => 'Pemilik Kos',
                    'email' => 'pemilik@kosconnect.test',
                    'password' => Hash::make('password'),
                    'role' => Role::PEMILIK->value,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // Check and create Pengurus Satu user
        if (!DB::table('users')->where('email', 'pengurus1@kosconnect.test')->exists()) {
            DB::table('users')->insert([
                [
                    'name' => 'Pengurus Satu',
                    'email' => 'pengurus1@kosconnect.test',
                    'password' => Hash::make('password'),
                    'role' => Role::PENGURUS->value,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // Check and create Pengurus Dua user
        if (!DB::table('users')->where('email', 'pengurus2@kosconnect.test')->exists()) {
            DB::table('users')->insert([
                [
                    'name' => 'Pengurus Dua',
                    'email' => 'pengurus2@kosconnect.test',
                    'password' => Hash::make('password'),
                    'role' => Role::PENGURUS->value,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // Tenants users with existence checks
        $tenantUsers = [
            ['Budi Santoso', 'penghuni1@kosconnect.test'],
            ['Siti Rahayu', 'penghuni2@kosconnect.test'],
            ['Joko Prakoso', 'penghuni3@kosconnect.test'],
            ['Lestari Wijaya', 'penghuni4@kosconnect.test'],
            ['Andi Saputra', 'penghuni5@kosconnect.test'],
        ];

        foreach ($tenantUsers as $userData) {
            list($name, $email) = $userData;
            if (!DB::table('users')->where('email', $email)->exists()) {
                DB::table('users')->insert([
                    [
                        'name' => $name,
                        'email' => $email,
                        'password' => Hash::make('password'),
                        'role' => Role::PENGGUNI->value,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }
        }
    }
}