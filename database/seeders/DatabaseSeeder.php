<?php

namespace Database\Seeders;

use App\Models\Species;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database idempotently.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'biologist@admin.com'],
            [
                'name' => 'Biologist User',
                'password' => Hash::make('password'),
                'role' => 'biologist',
            ]
        );

        User::firstOrCreate(
            ['email' => 'client@client.com'],
            [
                'name' => 'Client Breeder',
                'password' => Hash::make('password'),
                'role' => 'client',
            ]
        );

        $species = [
            ['name' => 'Ara ararauna', 'family' => 'Psittaculidae', 'description' => 'Blue-and-yellow macaw', 'primer_set' => 'AMORCE-PSITT-A1', 'is_local' => false],
            ['name' => 'Agapornis roseicollis', 'family' => 'Psittaculidae', 'description' => 'Rosy-faced lovebird', 'primer_set' => 'AMORCE-PSITT-A2', 'is_local' => false],
            ['name' => 'Nymphicus hollandicus', 'family' => 'Cacatuidae', 'description' => 'Cockatiel', 'primer_set' => 'AMORCE-CACAT-C1', 'is_local' => false],
            ['name' => 'Psittacus erithacus', 'family' => 'Psittacidae', 'description' => 'African grey parrot', 'primer_set' => 'AMORCE-PSITT-B1', 'is_local' => false],
        ];

        foreach ($species as $sp) {
            Species::firstOrCreate(['name' => $sp['name']], $sp);
        }
    }
}
