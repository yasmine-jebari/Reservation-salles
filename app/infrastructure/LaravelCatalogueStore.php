<?php

namespace App\Infrastructure;

use App\Application\CatalogueStore;
use Illuminate\Support\Facades\DB;

class LaravelCatalogueStore implements CatalogueStore
{
    public function rechercher(array $filtres): array
    {
        $requete = DB::table('rooms')->where('is_active', 1);

        if ($filtres['recherche'] !== '') {
            $motif = '%' . addcslashes($filtres['recherche'], '\\%_') . '%';
            $requete->where(function ($w) use ($motif) {
                $w->where('name', 'like', $motif)
                  ->orWhere('building', 'like', $motif);
            });
        }

        if ($filtres['capacite'] !== null) {
            $requete->where('capacity', '>=', $filtres['capacite']);
        }

        if ($filtres['batiment'] !== '') {
            $requete->where('building', $filtres['batiment']);
        }

        if ($filtres['equipement'] !== null) {
            $requete->whereExists(function ($sous) use ($filtres) {
                $sous->select(DB::raw(1))
                    ->from('equipment_room')
                    ->whereColumn('equipment_room.room_id', 'rooms.id')
                    ->where('equipment_room.equipment_id', $filtres['equipement']);
            });
        }

        $salles = $requete
            ->orderBy('building')
            ->orderBy('floor')
            ->orderBy('name')
            ->get()
            ->map(fn ($ligne) => (array) $ligne)
            ->all();

        return $this->avecEquipements($salles);
    }

    public function listerBatiments(): array
    {
        return DB::table('rooms')
            ->where('is_active', 1)
            ->whereNotNull('building')
            ->where('building', '<>', '')
            ->distinct()
            ->orderBy('building')
            ->pluck('building')
            ->all();
    }

    public function listerEquipements(): array
    {
        return DB::table('equipments')
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn ($ligne) => (array) $ligne)
            ->all();
    }

    /** Ajoute a chaque salle la cle 'equipements' (liste de noms). */
    private function avecEquipements(array $salles): array
    {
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
}