<?php

namespace App\Domain;

class ReglesCatalogue
{
    public const RECHERCHE_MAX = 100;
    public const CAPACITE_MAX_CHIFFRES = 4;

    /**
     * Nettoie les filtres venant de l'URL. Tout filtre invalide est simplement ignore.
     */
    public static function normaliserFiltres(array $brut): array
    {
        $recherche = trim((string) ($brut['recherche'] ?? ''));
        $recherche = mb_substr($recherche, 0, self::RECHERCHE_MAX);

        $batiment = trim((string) ($brut['batiment'] ?? ''));
        $batiment = mb_substr($batiment, 0, 100);

        $capacite = null;
        $texte = trim((string) ($brut['capacite'] ?? ''));
        if ($texte !== '' && ctype_digit($texte) && strlen($texte) <= self::CAPACITE_MAX_CHIFFRES) {
            $capacite = (int) $texte;
        }

        $equipement = null;
        $texteEquipement = trim((string) ($brut['equipement'] ?? ''));
        if ($texteEquipement !== '' && ctype_digit($texteEquipement) && strlen($texteEquipement) <= 9) {
            $equipement = (int) $texteEquipement;
        }

        return [
            'recherche'  => $recherche,
            'batiment'   => $batiment,
            'capacite'   => $capacite,
            'equipement' => $equipement,
        ];
    }
}