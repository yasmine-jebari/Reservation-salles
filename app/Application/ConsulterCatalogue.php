<?php

namespace App\Application;

use App\Domain\ReglesCatalogue;

class ConsulterCatalogue
{
    public function __construct(private CatalogueStore $store)
    {
    }

    public function executer(array $requete): array
    {
        $filtres = ReglesCatalogue::normaliserFiltres($requete);

        return [
            'salles'      => $this->store->rechercher($filtres),
            'batiments'   => $this->store->listerBatiments(),
            'equipements' => $this->store->listerEquipements(),
            'filtres'     => $filtres,
        ];
    }
}