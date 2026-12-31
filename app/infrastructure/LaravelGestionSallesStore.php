<?php

namespace App\Infrastructure;

use App\Application\GestionSallesStore;
use Illuminate\Support\Facades\DB;

class LaravelGestionSallesStore implements GestionSallesStore
{
    public function listerToutes(): array
    {
        return DB::table('rooms')
            ->orderByDesc('is_active')
            ->orderBy('building')
            ->orderBy('floor')
            ->orderBy('name')
            ->get()
            ->map(fn ($ligne) => (array) $ligne)
            ->all();
    }

    public function trouver(int $id): ?array
    {
        $ligne = DB::table('rooms')->where('id', $id)->first();

        return $ligne === null ? null : (array) $ligne;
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
        return DB::table('rooms')->insertGetId([
            'name'       => $donnees['nom'],
            'capacity'   => $donnees['capacite'],
            'building'   => $donnees['batiment'],
            'floor'      => $donnees['etage'],
            'is_active'  => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function modifier(int $id, array $donnees): void
    {
        DB::table('rooms')->where('id', $id)->update([
            'name'       => $donnees['nom'],
            'capacity'   => $donnees['capacite'],
            'building'   => $donnees['batiment'],
            'floor'      => $donnees['etage'],
            'updated_at' => now(),
        ]);
    }

    public function changerActivation(int $id, bool $actif): void
    {
        DB::table('rooms')->where('id', $id)->update([
            'is_active'  => $actif ? 1 : 0,
            'updated_at' => now(),
        ]);
    }
}