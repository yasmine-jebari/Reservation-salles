<?php

require_once __DIR__ . '/../Application/LireCalendrier.php';
class CalendrierController
{

    public function index(): void
    {
        $u = $this->utilisateur();
        $action = new LireCalendrier(planningStore());
        $calendrier = $action->executer(
            $u['role'],
            $_GET['date'] ?? '',
            $_GET['vue'] ?? 'jour',
            new DateTimeImmutable()
        );
 require __DIR__ . '/../../views/admin/calendrier.php';
       
    }
        private function utilisateur(): array
    {
        $u = currentUser();
        if (!$u) {
            header('Location: index.php?url=connexion');
            exit;
        }
        return $u;
    }
}