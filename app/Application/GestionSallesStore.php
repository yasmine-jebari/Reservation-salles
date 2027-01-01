<?php

namespace App\Application;

interface GestionSallesStore
{
    /** Toutes les salles (actives et desactivees), chacune avec 'equipements' (liste de noms). */
    public function listerToutes(): array;

    /** Une salle avec 'equipement_ids' (liste d'identifiants d'equipements). */
    public function trouver(int $id): ?array;

    public function nomExiste(string $nom, ?int $exceptId = null): bool;

    /** $donnees : nom, capacite, batiment, etage, equipements (ids). Retourne l'id cree. */
    public function creer(array $donnees): int;

    /** Meme cles que creer(). Remplace aussi les equipements de la salle. */
    public function modifier(int $id, array $donnees): void;

    public function changerActivation(int $id, bool $actif): void;

    /** Tous les equipements : tableaux ['id' => ..., 'name' => ...]. */
    public function listerEquipements(): array;
}