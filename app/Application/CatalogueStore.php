<?php

namespace App\Application;

interface CatalogueStore
{
    /** Salles actives correspondant aux filtres (tableaux associatifs). */
    public function rechercher(array $filtres): array;

    /** Liste des batiments des salles actives. */
    public function listerBatiments(): array;
}