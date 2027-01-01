<?php

namespace App\Application;

interface CatalogueStore
{
    /** Salles actives correspondant aux filtres, chacune avec la liste de ses equipements. */
    public function rechercher(array $filtres): array;

    /** Liste des batiments des salles actives. */
    public function listerBatiments(): array;

    /** Tous les equipements : tableaux ['id' => ..., 'name' => ...]. */
    public function listerEquipements(): array;
}