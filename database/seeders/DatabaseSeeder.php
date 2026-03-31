<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@aflikaxi.com'],
            [
                'first_name'        => 'Admin',
                'last_name'         => 'AflikaXi',
                'password'          => Hash::make('password'),
                'role'              => 'admin',
                'status'            => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Acheteur test
        User::firstOrCreate(
            ['email' => 'buyer@test.com'],
            [
                'first_name'        => 'Acheteur',
                'last_name'         => 'Test',
                'password'          => Hash::make('password'),
                'role'              => 'buyer',
                'status'            => 'active',
                'email_verified_at' => now(),
            ]
        );

        // Vendeur test (sans boutique — pour tester le flow complet depuis la création)
        User::firstOrCreate(
            ['email' => 'vendor@test.com'],
            [
                'first_name'        => 'Vendeur',
                'last_name'         => 'Test',
                'password'          => Hash::make('password'),
                'role'              => 'buyer', // deviendra vendor après création boutique
                'status'            => 'active',
                'email_verified_at' => now(),
            ]
        );
    }
}
