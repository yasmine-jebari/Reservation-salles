<?php

namespace App\Application;

interface GestionSallesStore
{
    /** Toutes les salles, actives et desactivees. */
    public function listerToutes(): array;

    public function trouver(int $id): ?array;

    public function nomExiste(string $nom, ?int $exceptId = null): bool;

    /** $donnees : nom, capacite, batiment, etage. Retourne l'id cree. */
    public function creer(array $donnees): int;

    public function modifier(int $id, array $donnees): void;

    public function changerActivation(int $id, bool $actif): void;
}