<?php

namespace App\Application;

use App\Domain\RegleClassement;
use DateTimeImmutable;
use InvalidArgumentException;

class ClassementSalles
{
    public function __construct(private ClassementStore $store)
    {
    }

    public function executer(string $role, string $du, string $au): array
    {
        if ($role !== 'admin') {
            return ['reussi' => false, 'message' => "Cette page est réservée à l'administrateur."];
        }

        $debut = $this->lireDate($du);
        $fin = $this->lireDate($au);
        if ($debut === null || $fin === null) {
            return ['reussi' => false, 'message' => 'La période est invalide.'];
        }

        try {
            RegleClassement::verifierPeriode($debut, $fin);
        } catch (InvalidArgumentException $e) {
            return ['reussi' => false, 'message' => $e->getMessage()];
        }

        $lignes = $this->store->compterReservationsParSalle($debut, $fin);

        return ['reussi' => true, 'lignes' => RegleClassement::attribuerRangs($lignes)];
    }

    private function lireDate(string $texte): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $texte);

        // Refuse aussi les dates impossibles (ex. 31 fevrier) que PHP "corrigerait" tout seul.
        if ($date === false || $date->format('Y-m-d\TH:i') !== $texte) {
            return null;
        }

        return $date;
    }
}