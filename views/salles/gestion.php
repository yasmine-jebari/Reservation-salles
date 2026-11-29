<?php $title = 'Gestion des salles'; require __DIR__ . '/../layout/header.php'; ?>
<h1>Gestion des salles (<?= count($salles) ?>)</h1>

<?php if ($flash): ?>
    <p role="<?= $flash['ok'] ? 'status' : 'alert' ?>" style="<?= $flash['ok'] ? 'color:#2e7d32;' : '' ?>">
        <?= e($flash['message']) ?>
    </p>
<?php endif; ?>

<p><a href="index.php?url=admin-salle-nouvelle">+ Ajouter une salle</a></p>

<section style="background:white; padding:15px 20px; border-radius:10px; margin:20px 0;">
    <h3>Équipements disponibles</h3>
    <p>
        <?php if (empty($equipements)): ?>
            Aucun équipement.
        <?php else: ?>
            <?= e(implode(', ', array_column($equipements, 'name'))) ?>
        <?php endif; ?>
    </p>
    <form method="post" action="index.php?url=admin-equipement-ajouter">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <label>Nouvel équipement <input type="text" name="name" maxlength="100" required></label>
        <button type="submit">Ajouter l'équipement</button>
    </form>
</section>

<div style="overflow-x:auto">
<table border="1" cellpadding="6">
    <thead>
        <tr><th>Nom</th><th>Capacité</th><th>Bâtiment</th><th>Étage</th><th>Statut</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($salles as $s): ?>
        <tr>
            <td><?= e($s['name']) ?></td>
            <td><?= e($s['capacity']) ?></td>
            <td><?= e($s['building']) ?></td>
            <td><?= e($s['floor']) ?></td>
            <td><?= $s['is_active'] ? 'Active' : 'Désactivée' ?></td>
            <td>
                <a href="index.php?url=admin-salle-modifier&amp;id=<?= (int) $s['id'] ?>">Modifier</a>

                <form method="post" style="display:inline"
                      action="index.php?url=<?= $s['is_active'] ? 'admin-salle-desactiver' : 'admin-salle-reactiver' ?>">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                    <button type="submit" style="padding:4px 10px; font-size:13px;">
                        <?= $s['is_active'] ? 'Désactiver' : 'Réactiver' ?>
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>