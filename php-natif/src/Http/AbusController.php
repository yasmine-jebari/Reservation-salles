<?php
require_once __DIR__ . '/../Application/GererComptesSuspects.php';

class AbusController
{
    public function index(): void
    {
        requireAdmin();
        $role = currentUser()['role'] ?? '';

        $action = new GererComptesSuspects(planningStore());
        $resultat = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $resultat = $action->reinitialiser($role, (int) ($_POST['user_id'] ?? 0));
        }

        $liste = $action->lister($role);

        view('admin/abus', compact('resultat', 'liste'));
    }
}