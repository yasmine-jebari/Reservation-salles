<?php

require_once __DIR__ . '/PlanningStore.php';
require_once __DIR__ . '/../Domain/Creneau.php';
require_once __DIR__ . '/../Domain/ReglesReservation.php';

class ListerMaintenances
{
    private PlanningStore $store;

    public function __construct(PlanningStore $store)
    {
        $this->store = $store;
    }

    public function executer(string $role, DateTimeImmutable $maintenant): array
    {
        if ($role !== 'admin') {
            return ['reussi' => false, 'message' => "Cette page est réservée à l'administrateur."];
        }

        $actives = [];
        $passees = [];

        foreach ($this->store->listerMaintenances() as $m) {
            $creneau = new Creneau(new DateTimeImmutable($m['starts_at']), new DateTimeImmutable($m['ends_at']));
            $etat = ReglesReservation::etatMaintenance($creneau, $maintenant);

            $ligne = [
                'id'     => (int) $m['id'],
                'salle'  => $m['room_name'],
                'debut'  => $creneau->debut()->format('d/m/Y H:i'),
                'fin'    => $creneau->fin()->format('d/m/Y H:i'),
                'motif'  => $m['reason'],
                'par'    => $m['admin_name'],
                'etat'   => ['a_venir' => 'À venir', 'en_cours' => 'En cours', 'passee' => 'Passée'][$etat],
                'action' => ['a_venir' => 'supprimer', 'en_cours' => 'terminer', 'passee' => null][$etat],
            ];

            if ($etat === 'passee') {
                $passees[] = $ligne;
            } else {
                $actives[] = $ligne;
            }
        }

        return ['reussi' => true, 'actives' => $actives, 'passees' => $passees];
    }
}