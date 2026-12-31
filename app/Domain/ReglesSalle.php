<?php

namespace App\Domain;

use InvalidArgumentException;

class ReglesSalle
{
    public const NOM_MAX = 100;
    public const CAPACITE_MIN = 1;
    public const CAPACITE_MAX = 9999;
    public const ETAGE_MIN = -5;
    public const ETAGE_MAX = 50;

    public static function verifierAdmin(string $role): void
    {
        if ($role !== 'admin') {
            throw new InvalidArgumentException("Accès réservé à l'administrateur.");
        }
    }

    /**
     * Valide et nettoie les champs d'une salle.
     * Retourne ['nom' => string, 'capacite' => int, 'batiment' => ?string, 'etage' => ?int].
     */
    public static function normaliser(string $nom, string $capacite, string $batiment, string $etage): array
    {
        $nom = trim($nom);
        if ($nom === '') {
            throw new InvalidArgumentException('Le nom de la salle est obligatoire.');
        }
        if (mb_strlen($nom) > self::NOM_MAX) {
            throw new InvalidArgumentException('Le nom ne doit pas dépasser ' . self::NOM_MAX . ' caractères.');
        }

        $capacite = trim($capacite);
        if (!ctype_digit($capacite) || strlen($capacite) > 4
            || (int) $capacite < self::CAPACITE_MIN || (int) $capacite > self::CAPACITE_MAX) {
            throw new InvalidArgumentException(
                'La capacité doit être un nombre entre ' . self::CAPACITE_MIN . ' et ' . self::CAPACITE_MAX . '.'
            );
        }

        $batiment = trim($batiment);
        if (mb_strlen($batiment) > self::NOM_MAX) {
            throw new InvalidArgumentException('Le bâtiment ne doit pas dépasser ' . self::NOM_MAX . ' caractères.');
        }

        $etage = trim($etage);
        $etageValeur = null;
        if ($etage !== '') {
            if (!preg_match('/^-?\d{1,2}$/', $etage)
                || (int) $etage < self::ETAGE_MIN || (int) $etage > self::ETAGE_MAX) {
                throw new InvalidArgumentException(
                    "L'étage doit être un nombre entre " . self::ETAGE_MIN . ' et ' . self::ETAGE_MAX . '.'
                );
            }
            $etageValeur = (int) $etage;
        }

        return [
            'nom'      => $nom,
            'capacite' => (int) $capacite,
            'batiment' => $batiment === '' ? null : $batiment,
            'etage'    => $etageValeur,
        ];
    }
}