<?php

namespace App\Domain;

class ReglesUtilisateurs
{
    public const RECHERCHE_MAX = 100;
    public const ROLES = ['employee', 'admin'];

    /**
     * Nettoie les filtres venant de l'URL. Tout filtre invalide est ignore.
     */
    public static function normaliserFiltres(array $brut): array
    {
        $recherche = mb_substr(self::texte($brut['recherche'] ?? ''), 0, self::RECHERCHE_MAX);

        $role = self::texte($brut['role'] ?? '');
        if (!in_array($role, self::ROLES, true)) {
            $role = '';
        }

        return ['recherche' => $recherche, 'role' => $role];
    }

    private static function texte(mixed $valeur): string
    {
        return is_scalar($valeur) ? trim((string) $valeur) : '';
    }
}