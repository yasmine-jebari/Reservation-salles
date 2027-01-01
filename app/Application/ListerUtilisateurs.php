<?php

namespace App\Application;

use App\Domain\ReglesUtilisateurs;

class ListerUtilisateurs
{
    public function __construct(private UtilisateursStore $store)
    {
    }

    public function executer(string $role, array $requete): array
    {
        if ($role !== 'admin') {
            return ['reussi' => false, 'utilisateurs' => [], 'filtres' => ['recherche' => '', 'role' => '']];
        }

        $filtres = ReglesUtilisateurs::normaliserFiltres($requete);

        return [
            'reussi'       => true,
            'utilisateurs' => $this->store->rechercher($filtres),
            'filtres'      => $filtres,
        ];
    }
}