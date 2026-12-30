<?php

require_once __DIR__ . '/../Application/LireCalendrier.php';
class CalendrierController
{

    public function index(): void
    {
       $u=$this->admin();
        $action = new LireCalendrier(planningStore());
        $calendrier = $action->executer(
            $u['role'],
            $_GET['date'] ?? '',
            $_GET['vue'] ?? 'jour',
            new DateTimeImmutable()
        );
 require __DIR__ . '/../../views/admin/calendrier.php';
       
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