<?php
require_once __DIR__ . '/src/Infrastructure/Database.php';

// Planning (Personne B)
require_once __DIR__ . '/src/Application/PlanningStore.php';
require_once __DIR__ . '/src/Infrastructure/PlanningMySQL.php';

function planningStore(): PlanningStore {
    return new PlanningMySQL();
}

// Catalogue des salles (Personne A)
require_once __DIR__ . '/src/Application/CatalogueStore.php';
require_once __DIR__ . '/src/Infrastructure/CatalogueMySQL.php';

function catalogueStore(): CatalogueStore {
    return new CatalogueMySQL();
}

// Comptes utilisateurs (Personne A)
require_once __DIR__ . '/src/Application/ComptesStore.php';
require_once __DIR__ . '/src/Infrastructure/ComptesMySQL.php';

function comptesStore(): ComptesStore {
    return new ComptesMySQL();
}

// Session, rôles, CSRF (Personne A)
require_once __DIR__ . '/src/Http/Auth.php';

// Aides communes
function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function view(string $name, array $data = []): void {
    extract($data);
    require __DIR__ . '/views/' . $name . '.php';
}

function redirect(string $url) {
    header('Location: index.php?url=' . $url);
    exit;
}