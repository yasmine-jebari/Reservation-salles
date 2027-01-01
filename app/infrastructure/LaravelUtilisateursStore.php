<?php

namespace App\Infrastructure;

use App\Application\UtilisateursStore;
use Illuminate\Support\Facades\DB;

class LaravelUtilisateursStore implements UtilisateursStore
{
    public function rechercher(array $filtres): array
    {
        // Colonnes choisies une par une : le mot de passe n'est jamais lu.
        $requete = DB::table('users')->select(['id', 'name', 'email', 'role', 'created_at']);

        if ($filtres['recherche'] !== '') {
            $motif = '%' . addcslashes($filtres['recherche'], '\\%_') . '%';
            $requete->where(function ($w) use ($motif) {
                $w->where('name', 'like', $motif)
                  ->orWhere('email', 'like', $motif);
            });
        }

        if ($filtres['role'] !== '') {
            $requete->where('role', $filtres['role']);
        }

        return $requete
            ->orderBy('name')
            ->get()
            ->map(fn ($ligne) => (array) $ligne)
            ->all();
    }
}