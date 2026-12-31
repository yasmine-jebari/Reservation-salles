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

        return $requete
            ->orderBy('building')
            ->orderBy('floor')
            ->orderBy('name')
            ->get()
            ->map(fn ($ligne) => (array) $ligne)
            ->all();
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
}