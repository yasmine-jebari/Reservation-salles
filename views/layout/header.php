<?php
$u = currentUser();

// Page courante, pour surligner le lien actif dans le menu
$page = $_GET['url'] ?? '';
$lien = function (string $url, string $texte) use ($page): string {
    $actif = ($page === $url) ? ' aria-current="page"' : '';
    return '<a href="index.php?url=' . e($url) . '"' . $actif . '>' . e($texte) . '</a>';
};

// Chemin de la feuille de style (marche même avec les URL courtes)
$css = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/css/style.css';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Réservation des salles') ?></title>
    <link rel="stylesheet" href="<?= e($css) ?>">
</head>

<body<?= in_array($page, ['connexion', 'inscription'], true) ? ' class="page-auth"' : '' ?>>

<header>
    <h1>
        <?php if ($u): ?>
            <a href="index.php?url=accueil">Réservation des espaces</a>
        <?php else: ?>
            Réservation des espaces
        <?php endif; ?>
    </h1>

    <?php /* Menu visible seulement quand on est connecté, sauf sur l'accueil (les cartes servent de menu) */ ?>
    <?php if ($u && $page !== 'accueil'): ?>
    <nav>
        <?= $lien('accueil', 'Accueil') ?>
        <?= $lien('salles', 'Catalogue des salles') ?>
        <?= $lien('disponibilite', 'Réserver une salle') ?>
        <?= $lien('mes-reservations', 'Mes réservations') ?>

        <?php if ($u['role'] === 'admin'): ?>
            <?= $lien('admin/reservations', 'Toutes les réservations') ?>
            <?= $lien('admin/calendrier', 'Calendrier') ?>
            <?= $lien('admin/maintenance', 'Maintenance') ?>
            <?= $lien('admin/statistiques', 'Statistiques') ?>
            <?= $lien('admin-utilisateurs', 'Utilisateurs') ?>
            <?= $lien('admin-salles', 'Gestion des salles') ?>
             <?= $lien('admin/abus', 'Comptes signalés') ?>
        <?php endif; ?>

        <?= $lien('profil', 'Profil (' . $u['name'] . ')') ?>
        <form method="post" action="index.php?url=deconnexion">
            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
            <button type="submit">Déconnexion</button>
        </form>
    </nav>
    <?php endif; ?>
</header>

<main class="container">