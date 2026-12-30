<?php

require_once __DIR__ . '/../Application/CalculerTauxOccupation.php';
require_once __DIR__ . '/../Application/ClassementSalles.php';

class StatistiquesController
{
   

    public function index(): void
    {
      $u = $this->admin();
        // Période par défaut : aujourd'hui de 08:00 à 18:00
        $du = $_GET['du'] ?? date('Y-m-d') . 'T08:00';
        $au = $_GET['au'] ?? date('Y-m-d') . 'T18:00';

        $action = new CalculerTauxOccupation(planningStore());
        $taux = $action->executer($u['role'], $du, $au);
        $classement = (new ClassementSalles(catalogueStore()))->executer($u['role'], $du, $au);

        require __DIR__ . '/../../views/admin/statistiques.php';
    }
            private function admin(): array
    {
        $u = currentUser();
        if (!$u) {
            header('Location: index.php?url=connexion');
            exit;
        }
        if ($u['role'] !== 'admin') {
            http_response_code(403);
            echo '<p style="color: red;">Accès refusé : cette page est réservée à l\'administrateur.</p>';
            exit;
        }
        return $u;
    }
}