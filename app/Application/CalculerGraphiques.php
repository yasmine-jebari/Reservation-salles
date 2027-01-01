<?php

namespace App\Application;

use DateTimeImmutable;

class CalculerGraphiques
{
    public function __construct(private PlanningStore $store)
    {
    }

    public function executer(string $role, DateTimeImmutable $maintenant): array
    {
        if ($role !== 'admin') {
            return ['reussi' => false, 'message' => 'Accès refusé'];
        }

        $format = 'Y-m-d H:i:s';
        $fin = $maintenant->setTime(0, 0)->modify('+1 day');
        $debut = $fin->modify('-90 days');

        $parHeure = $this->store->reservationsParHeure($debut->format($format), $fin->format($format));
        $parJour = $this->store->reservationsParJourSemaine($debut->format($format), $fin->format($format));

        $heures = ['labels' => [], 'valeurs' => []];
        for ($h = 8; $h <= 18; $h++) {
            $heures['labels'][] = sprintf('%02dh', $h);
            $heures['valeurs'][] = (int) ($parHeure[$h] ?? 0);
        }

        $jours = ['labels' => ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'], 'valeurs' => []];
        for ($j = 0; $j <= 6; $j++) {
            $jours['valeurs'][] = (int) ($parJour[$j] ?? 0);
        }

        return ['reussi' => true, 'heures' => $heures, 'jours' => $jours];
    }
}