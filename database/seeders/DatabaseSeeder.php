<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('users')->insert([
            ['name' => 'Administrateur', 'email' => 'admin@test.com', 'email_verified_at' => $now, 'password' => Hash::make('test'), 'role' => 'admin', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Employé', 'email' => 'employe@test.com', 'email_verified_at' => $now, 'password' => Hash::make('test'), 'role' => 'employee', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('rooms')->insert([
            ['name' => 'Salle 1', 'capacity' => 10, 'building' => 'Bâtiment A', 'floor' => 1, 'price_per_hour' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Salle 2', 'capacity' => 20, 'building' => 'Bâtiment A', 'floor' => 2, 'price_per_hour' => 100, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Salle 3', 'capacity' => 6, 'building' => 'Bâtiment B', 'floor' => 1, 'price_per_hour' => 30, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // Équipements et liens avec les salles (doit venir après la création des salles)
        $this->call(EquipementsSeeder::class);
    }
}