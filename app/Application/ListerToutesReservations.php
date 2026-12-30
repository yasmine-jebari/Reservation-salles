<?php

namespace App\Application;

use DateTimeImmutable;
use RuntimeException;

class ListerToutesReservations
{
    private const STATUTS = ['confirmed', 'cancelled'];

    private PlanningStore $store;

    public function __construct(PlanningStore $store)
    {
        $this->store = $store;
    }

    public function executer(string $role, array $saisie, DateTimeImmutable $maintenant): array
    {
        if ($role !== 'admin') {
            throw new RuntimeException("Accès réservé à l'administration.");
        }

        $du = $this->dateOuNull($saisie['du'] ?? '');
        $au = $this->dateOuNull($saisie['au'] ?? '');
        $statut = $saisie['statut'] ?? '';
        $salleId = (int) ($saisie['salle_id'] ?? 0);
        $q = mb_substr(trim((string) ($saisie['q'] ?? '')), 0, 100);

        $filtres = [
            'du'       => $du,
            'au'       => $au ? $au->modify('+1 day') : null, // jusqu'à la fin du jour choisi
            'salle_id' => $salleId > 0 ? $salleId : null,
            'statut'   => in_array($statut, self::STATUTS, true) ? $statut : null,
            'q'        => $q !== '' ? $q : null,
        ];

        $lignes = $this->store->listerToutesReservations($filtres);

        foreach ($lignes as &$l) {
            $debut = new DateTimeImmutable($l['starts_at']);
            $fin   = new DateTimeImmutable($l['ends_at']);

            $minutes = (int) (($fin->getTimestamp() - $debut->getTimestamp()) / 60);
            $l['duree'] = $this->formaterDuree($minutes);

            if ($l['status'] === 'cancelled') {
                $l['etat'] = 'Annulée';
            } elseif ($fin <= $maintenant) {
                $l['etat'] = 'Passée';
            } elseif ($debut >= $maintenant) {
                $l['etat'] = 'À venir';
            } else {
                $l['etat'] = 'En cours';
            }
        }
        unset($l);

        return [
            'reservations' => $lignes,
            'filtres'      => [
                'du'       => $saisie['du'] ?? '',
                'au'       => $saisie['au'] ?? '',
                'salle_id' => $salleId,
                'statut'   => $filtres['statut'] ?? '',
                'q'        => $q,
            ],
        ];
    }

    private function dateOuNull($valeur): ?DateTimeImmutable
    {
        $valeur = trim((string) $valeur);
        if ($valeur === '') {
            return null;
        }
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $valeur);

        return ($d && $d->format('Y-m-d') === $valeur) ? $d : null;
    }

    private function formaterDuree(int $minutes): string
    {
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;
        if ($h === 0) {
            return $m . ' min';
        }

        return $m === 0 ? $h . ' h' : $h . ' h ' . sprintf('%02d', $m);
    }
}