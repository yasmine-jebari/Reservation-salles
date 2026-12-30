<?php

require_once __DIR__ . '/PlanningStore.php';

class GererComptesSuspects
{
    private PlanningStore $store;

    public function __construct(PlanningStore $store)
    {
        $this->store = $store;
    }

    public function lister(string $role): array
    {
        if ($role !== 'admin') {
            return ['reussi' => false, 'message' => "Accès réservé à l'administration.", 'comptes' => []];
        }

        return ['reussi' => true, 'comptes' => $this->store->listerComptesSuspects()];
    }

    public function reinitialiser(string $role, int $utilisateurId): array
    {
        if ($role !== 'admin') {
            return ['reussi' => false, 'message' => "Accès réservé à l'administration."];
        }
        if ($utilisateurId <= 0) {
            return ['reussi' => false, 'message' => 'Compte invalide.'];
        }

        $this->store->reinitialiserEtatAbus($utilisateurId);

        return ['reussi' => true, 'message' => 'Compte remis à zéro : il peut de nouveau réserver.'];
    }
}