<?php

namespace App\Application;

use DateTimeImmutable;

class CalculerKpis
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
        $debutJour = $maintenant->setTime(0, 0);
        $finJour = $debutJour->modify('+1 day');
        $debut30 = $debutJour->modify('-30 days');

        $jour = $this->store->compterReservationsParStatut(
            $debutJour->format($format),
            $finJour->format($format)
        );
        $mois = $this->store->compterReservationsParStatut(
            $debut30->format($format),
            $finJour->format($format)
        );

        $total = $mois['confirmed'] + $mois['cancelled'];
        $tauxAnnulation = $total > 0 ? round($mois['cancelled'] * 100 / $total) : 0;

        return [
            'reussi' => true,
            'reservations_jour' => $jour['confirmed'],
            'taux_annulation' => $tauxAnnulation,
            'comptes_signales' => $this->store->compterComptesSignales(),
            'mois_confirmees' => $mois['confirmed'],
            'mois_annulees' => $mois['cancelled'],
        ];
    }
}