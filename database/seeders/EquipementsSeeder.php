<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquipementsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Vidéoprojecteur', 'Tableau blanc', 'Visioconférence'] as $nom) {
            DB::table('equipments')->insertOrIgnore(['name' => $nom]);
        }

        $liens = [
            'Salle 1' => ['Vidéoprojecteur', 'Tableau blanc'],
            'Salle 2' => ['Vidéoprojecteur', 'Visioconférence'],
            'Salle 3' => ['Tableau blanc'],
        ];

        foreach ($liens as $salle => $equipements) {
            $salleId = DB::table('rooms')->where('name', $salle)->value('id');
            if ($salleId === null) {
                continue;
            }

            foreach ($equipements as $nom) {
                $equipementId = DB::table('equipments')->where('name', $nom)->value('id');
                DB::table('equipment_room')->insertOrIgnore([
                    'room_id'      => $salleId,
                    'equipment_id' => $equipementId,
                ]);
            }
        }
    }
}