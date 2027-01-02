<?php

namespace App\Application;

use DateTimeImmutable;

interface VerificationStore
{
    public function trouverUtilisateur(int $id): ?array;

    public function enregistrerCode(int $utilisateurId, string $codeHache, DateTimeImmutable $expireA): void;

    public function trouverCode(int $utilisateurId): ?array;

    public function incrementerEssais(int $utilisateurId): void;

    public function supprimerCode(int $utilisateurId): void;

    public function marquerVerifie(int $utilisateurId): void;
}