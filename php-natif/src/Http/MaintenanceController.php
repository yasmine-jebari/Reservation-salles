<?php

require_once __DIR__ . '/../Application/BloquerMaintenance.php';
require_once __DIR__ . '/../Application/ListerMaintenances.php';
require_once __DIR__ . '/../Application/ModifierMaintenance.php';

class MaintenanceController
{
    public function index(): void
    {
      $u=$this->admin();

        $saisie = ['salle' => '', 'date' => '', 'debut' => '', 'fin' => '', 'motif' => ''];
        $resultat = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $saisie = [
                'salle' => $_POST['salle'] ?? '',
                'date'  => $_POST['date'] ?? '',
                'debut' => $_POST['debut'] ?? '',
                'fin'   => $_POST['fin'] ?? '',
                'motif' => $_POST['motif'] ?? '',
            ];

            $action = new BloquerMaintenance(planningStore());
            $resultat = $action->executer(
                (int) $u['id'],
                $u['role'],
                (int) $saisie['salle'],
                $saisie['date'],
                $saisie['debut'],
                $saisie['fin'],
                $saisie['motif'],
                new DateTimeImmutable()
            );
        }

        $salles = catalogueStore()->listerSalles();
        require __DIR__ . '/../../views/admin/maintenance.php';
    }

    public function liste(): void
    {
        $u = $this->admin();
        $maintenant = new DateTimeImmutable();
        $resultat = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $action = new ModifierMaintenance(planningStore());
            $resultat = $action->executer(
                $u['role'],
                (int) ($_POST['id'] ?? 0),
                $_POST['operation'] ?? '',
                $maintenant
            );
        }

        $liste = (new ListerMaintenances(planningStore()))->executer($u['role'], $maintenant);
        require __DIR__ . '/../../views/admin/maintenances.php';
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