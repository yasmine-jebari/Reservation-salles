<?php

namespace App\Infrastructure;

use App\Application\GestionSallesStore;
use Illuminate\Support\Facades\DB;

class LaravelGestionSallesStore implements GestionSallesStore
{
    public function listerToutes(): array
    {
        $salles = DB::table('rooms')
            ->orderByDesc('is_active')
            ->orderBy('building')
            ->orderBy('floor')
            ->orderBy('name')
            ->get()
            ->map(fn ($ligne) => (array) $ligne)
            ->all();

        if (count($salles) === 0) {
            return [];
        }

        $lignes = DB::table('equipment_room')
            ->join('equipments', 'equipments.id', '=', 'equipment_room.equipment_id')
            ->whereIn('equipment_room.room_id', array_column($salles, 'id'))
            ->orderBy('equipments.name')
            ->get(['equipment_room.room_id', 'equipments.name']);

        $parSalle = [];
        foreach ($lignes as $ligne) {
            $parSalle[$ligne->room_id][] = $ligne->name;
        }

        foreach ($salles as &$salle) {
            $salle['equipements'] = $parSalle[$salle['id']] ?? [];
        }
        unset($salle);

        return $salles;
    }

    public function trouver(int $id): ?array
    {
        $ligne = DB::table('rooms')->where('id', $id)->first();
        if ($ligne === null) {
            return null;
        }

        $salle = (array) $ligne;
        $salle['equipement_ids'] = DB::table('equipment_room')
            ->where('room_id', $id)
            ->pluck('equipment_id')
            ->map(fn ($valeur) => (int) $valeur)
            ->all();

        return $salle;
    }

    public function nomExiste(string $nom, ?int $exceptId = null): bool
    {
        $requete = DB::table('rooms')->where('name', $nom);

        if ($exceptId !== null) {
            $requete->where('id', '<>', $exceptId);
        }

        return $requete->exists();
    }

    public function creer(array $donnees): int
    {
        return DB::transaction(function () use ($donnees) {
            $id = DB::table('rooms')->insertGetId([
                'name'       => $donnees['nom'],
                'capacity'   => $donnees['capacite'],
                'building'   => $donnees['batiment'],
                'floor'      => $donnees['etage'],
                                'price_per_hour' => $donnees['prix'],
                'is_active'  => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->definirEquipements($id, $donnees['equipements'] ?? []);

            return $id;
        });
    }

    public function modifier(int $id, array $donnees): void
    {
        DB::transaction(function () use ($id, $donnees) {
            DB::table('rooms')->where('id', $id)->update([
                'name'       => $donnees['nom'],
                'capacity'   => $donnees['capacite'],
                'building'   => $donnees['batiment'],
                'floor'      => $donnees['etage'],
                                'price_per_hour' => $donnees['prix'],
                'updated_at' => now(),
            ]);

            $this->definirEquipements($id, $donnees['equipements'] ?? []);
        });
    }

    public function changerActivation(int $id, bool $actif): void
    {
        DB::table('rooms')->where('id', $id)->update([
            'is_active'  => $actif ? 1 : 0,
            'updated_at' => now(),
        ]);
    }

    public function listerEquipements(): array
    {
        return DB::table('equipments')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($ligne) => (array) $ligne)
            ->all();
    }

    /** Remplace les equipements d'une salle (les identifiants inconnus sont ignores). */
    private function definirEquipements(int $salleId, array $ids): void
    {
        DB::table('equipment_room')->where('room_id', $salleId)->delete();

        if (count($ids) === 0) {
            return;
        }

        $valides = DB::table('equipments')->whereIn('id', $ids)->pluck('id')->all();
        $lignes = array_map(
            fn ($equipementId) => ['room_id' => $salleId, 'equipment_id' => $equipementId],
            $valides
        );

        if (count($lignes) > 0) {
            DB::table('equipment_room')->insert($lignes);
        }
    }
}