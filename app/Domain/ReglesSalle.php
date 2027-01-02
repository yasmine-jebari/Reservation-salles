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
     * Retourne ['nom', 'capacite' (int), 'batiment' (?string), 'etage' (?int), 'prix' (float, DH par heure)].
     */
    public static function normaliser(string $nom, string $capacite, string $batiment, string $etage, string $prix = ''): array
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

        // Prix par heure : vide = 0 (gratuit). Virgule ou point acceptés, 2 décimales au maximum.
        $prix = trim($prix);
        $prixValeur = 0.0;
        if ($prix !== '') {
            if (!preg_match('/^\d{1,5}([.,]\d{1,2})?$/', $prix)) {
                throw new InvalidArgumentException(
                    'Le prix par heure doit être un nombre positif, avec 2 décimales au maximum (par exemple 50 ou 49,90).'
                );
            }
            $prixValeur = (float) str_replace(',', '.', $prix);
        }

        return [
            'nom'      => $nom,
            'capacite' => (int) $capacite,
            'batiment' => $batiment === '' ? null : $batiment,
            'etage'    => $etageValeur,
            'prix'     => $prixValeur,
        ];
    }
}