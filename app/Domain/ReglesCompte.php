<?php

namespace App\Domain;

use InvalidArgumentException;

class ReglesCompte
{
    const MOT_DE_PASSE_MIN = 8;

    public static function verifierNom(string $nom): void
    {
        if ($nom === '') {
            throw new InvalidArgumentException('Le nom est obligatoire.');
        }
        if (mb_strlen($nom) > 100) {
            throw new InvalidArgumentException('Le nom ne doit pas dépasser 100 caractères.');
        }
    }

    public static function verifierEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }
    }

    public static function verifierMotDePasse(string $motDePasse): void
    {
        if (strlen($motDePasse) < self::MOT_DE_PASSE_MIN) {
            throw new InvalidArgumentException(
                'Le mot de passe doit contenir au moins ' . self::MOT_DE_PASSE_MIN . ' caractères.'
            );
        }
    }

    public static function verifierConfirmation(string $motDePasse, string $confirmation): void
    {
        if ($motDePasse !== $confirmation) {
            throw new InvalidArgumentException('Les mots de passe ne correspondent pas.');
        }
    }
}