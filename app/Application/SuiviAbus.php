<?php

namespace App\Application;

use App\Domain\AutomateAbus;
use DateTimeImmutable;

/**
 * Relie l'automate à la base : lit l'état de l'utilisateur, applique les transitions
 * et enregistre le nouvel état.
 *
 * À appeler À L'INTÉRIEUR d'une transaction (l'état de l'utilisateur est verrouillé),
 * comme CreerReservation et AnnulerReservation.
 */
class SuiviAbus
{
    private PlanningStore $store;

    public function __construct(PlanningStore $store)
    {
        $this->store = $store;
    }

    /**
     * Renvoie l'état actuel de l'utilisateur.
     * Avant de répondre, applique le symbole h pour chaque réservation arrivée à son terme
     * (sans annulation) qui n'a pas encore été comptée, dans l'ordre où elles ont fini.
     */
    public function etatActuel(int $utilisateurId, DateTimeImmutable $maintenant): int
    {
        $etat = $this->store->etatAbusVerrouille($utilisateurId);

        foreach ($this->store->reservationsHonoreesNonTraitees($utilisateurId, $maintenant) as $reservationId) {
            $etat = AutomateAbus::transition($etat, 'h');
            $this->store->marquerHonoree((int) $reservationId);
        }

        $this->store->enregistrerEtatAbus($utilisateurId, $etat);

        return $etat;
    }

    /** Une action de l'utilisateur ('r' ou 'a') : une seule transition, puis on enregistre. */
    public function enregistrer(int $utilisateurId, string $symbole, DateTimeImmutable $maintenant): int
    {
        $etat = $this->etatActuel($utilisateurId, $maintenant);
        $etat = AutomateAbus::transition($etat, $symbole);
        $this->store->enregistrerEtatAbus($utilisateurId, $etat);

        return $etat;
    }

    public function estSuspect(int $utilisateurId, DateTimeImmutable $maintenant): bool
    {
        return AutomateAbus::estSuspect($this->etatActuel($utilisateurId, $maintenant));
    }
}