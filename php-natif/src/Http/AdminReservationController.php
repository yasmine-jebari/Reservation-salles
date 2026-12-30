<?php
require_once __DIR__ . '/../Application/ListerToutesReservations.php';

class AdminReservationController
{
    public function liste(): void
    {
        requireAdmin();
        $role = currentUser()['role'] ?? '';

        $action = new ListerToutesReservations(new PlanningMySQL());
        $resultat = $action->executer($role, $_GET, new DateTimeImmutable());

        $reservations = $resultat['reservations'];
        $filtres = $resultat['filtres'];
        $salles = catalogueStore()->listerToutesLesSalles();

        view('admin/reservations', compact('reservations', 'filtres', 'salles'));
    }
}