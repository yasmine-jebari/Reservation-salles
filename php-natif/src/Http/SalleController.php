<?php

require_once __DIR__ . '/../Application/GererSalle.php';

class SalleController
{
    private CatalogueStore $catalogue;

    public function __construct()
    {
        $this->catalogue = catalogueStore();
    }

    public function catalogue(): void
    {
        $capacite = isset($_GET['capacite']) && $_GET['capacite'] !== ''
            ? (int) $_GET['capacite']
            : null;

        $batiment = isset($_GET['batiment']) && $_GET['batiment'] !== ''
            ? trim($_GET['batiment'])
            : null;

        $equipementId = isset($_GET['equipement']) && $_GET['equipement'] !== ''
            ? (int) $_GET['equipement']
            : null;

        $salles = $this->catalogue->rechercherSalles(
            $capacite,
            $batiment,
            $equipementId
        );

        $equipements = Database::connect()
            ->query("SELECT id, name FROM equipments ORDER BY name")
            ->fetchAll();

        require __DIR__ . '/../../views/salles/catalogue.php';
    }

    // ----- Administration des salles (admin uniquement) -----

    public function gerer(): void
    {
        requireAdmin();
        $salles = $this->catalogue->listerToutesLesSalles();
        $equipements = $this->catalogue->listerEquipements();

        // Message affiché une seule fois après une action
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        require __DIR__ . '/../../views/salles/gestion.php';
    }

    public function nouvelle(): void
    {
        requireAdmin();
        $mode = 'creation';
        $errors = [];
        $salle = ['name' => '', 'capacity' => '', 'building' => '', 'floor' => ''];
        $equipements = $this->catalogue->listerEquipements();
        $choisis = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $salle = $this->saisie();
            $choisis = $this->equipementsSaisis();

            $reponse = $this->gererSalle()->creer(
                $salle['name'], $salle['capacity'], $salle['building'], $salle['floor'], $choisis
            );

            if ($reponse['reussi']) {
                redirect('admin-salles');
            }
            $errors[] = $reponse['message'];
        }

        require __DIR__ . '/../../views/salles/form.php';
    }

    public function modifier(): void
    {
        requireAdmin();
        $mode = 'modification';
        $id = (int) ($_GET['id'] ?? 0);
        $salle = $this->catalogue->trouverSalleAdmin($id);

        if ($salle === null) {
            http_response_code(404);
            exit('Salle introuvable');
        }

        $errors = [];
        $equipements = $this->catalogue->listerEquipements();
        $choisis = $this->catalogue->equipementsDeSalle($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $saisie = $this->saisie();
            $choisis = $this->equipementsSaisis();

            $reponse = $this->gererSalle()->modifier(
                $id, $saisie['name'], $saisie['capacity'], $saisie['building'], $saisie['floor'], $choisis
            );

            if ($reponse['reussi']) {
                redirect('admin-salles');
            }
            $errors[] = $reponse['message'];
            $salle = array_merge($salle, $saisie);
        }

        require __DIR__ . '/../../views/salles/form.php';
    }

    public function desactiver(): void
    {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $reponse = $this->gererSalle()->desactiver((int) ($_POST['id'] ?? 0), new DateTimeImmutable());
            $_SESSION['flash'] = ['ok' => $reponse['reussi'], 'message' => $reponse['message']];
        }

        redirect('admin-salles');
    }

    public function reactiver(): void
    {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $reponse = $this->gererSalle()->reactiver((int) ($_POST['id'] ?? 0));
            $_SESSION['flash'] = ['ok' => $reponse['reussi'], 'message' => $reponse['message']];
        }

        redirect('admin-salles');
    }

    public function ajouterEquipement(): void
    {
        requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrfCheck();
            $reponse = $this->gererSalle()->ajouterEquipement($_POST['name'] ?? '');
            $_SESSION['flash'] = ['ok' => $reponse['reussi'], 'message' => $reponse['message']];
        }

        redirect('admin-salles');
    }

    private function gererSalle(): GererSalle
    {
        return new GererSalle($this->catalogue, planningStore());
    }

    private function equipementsSaisis(): array
    {
        $saisis = $_POST['equipements'] ?? [];

        return is_array($saisis) ? array_map('intval', $saisis) : [];
    }

    private function saisie(): array
    {
        return [
            'name'     => trim($_POST['name'] ?? ''),
            'capacity' => trim($_POST['capacity'] ?? ''),
            'building' => trim($_POST['building'] ?? ''),
            'floor'    => trim($_POST['floor'] ?? ''),
        ];
    }
}