<?php
$title = 'Accueil';

// [route, titre, description]
$espace = [
    ['disponibilite',    'Réserver une salle',  'Vérifier si une salle est libre, puis la réserver.'],
    ['mes-reservations', 'Mes réservations',    'Consulter ou annuler vos réservations.'],
    ['salles',           'Catalogue des salles', 'Parcourir et rechercher les salles.'],
    ['profil',           'Mon profil',          'Modifier votre nom, votre e-mail ou votre mot de passe.'],
];

$admin = [
    ['admin/reservations', 'Toutes les réservations', 'Liste filtrable de toutes les réservations.'],
    ['admin/calendrier',   'Calendrier',              'Occupation des salles par jour ou par semaine.'],
    ['admin/maintenance',  'Maintenance',             'Bloquer une salle pendant une période.'],
    ['admin/statistiques', 'Statistiques',            "Taux d'occupation des salles."],
    ['admin-utilisateurs', 'Utilisateurs',            'Liste des comptes enregistrés.'],
    ['admin-salles',       'Gestion des salles',      'Ajouter ou modifier les salles.'],
    ['admin/abus',         'Comptes signalés',        'Comptes bloqués pour annulations répétées.'],
];

require __DIR__ . '/layout/header.php';
?>
<h1>Bonjour <?= e($u['name']) ?></h1>
<p>Que voulez-vous faire ?</p>

<h2>Mon espace</h2>
<div class="cartes">
    <?php foreach ($espace as [$url, $nom, $description]): ?>
        <a class="carte" href="index.php?url=<?= e($url) ?>">
            <strong><?= e($nom) ?></strong>
            <span><?= e($description) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($u['role'] === 'admin'): ?>
    <h2>Administration</h2>
    <div class="cartes">
        <?php foreach ($admin as [$url, $nom, $description]): ?>
            <a class="carte" href="index.php?url=<?= e($url) ?>">
                <strong><?= e($nom) ?></strong>
                <span><?= e($description) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/layout/footer.php'; ?>