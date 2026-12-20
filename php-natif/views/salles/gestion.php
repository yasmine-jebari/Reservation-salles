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
            <td style="white-space:nowrap;"><?= e($s['name']) ?></td>
            <td><?= e($s['capacity']) ?></td>
            <td style="white-space:nowrap;"><?= e($s['building']) ?></td>
            <td><?= e($s['floor']) ?></td>
            <td><?= $s['is_active'] ? 'Active' : 'Désactivée' ?></td>
            <td>
                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">

                    <form method="get" action="index.php" style="margin:0;">
                        <input type="hidden" name="url" value="admin-salle-modifier">
                        <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                        <button type="submit" style="padding:5px 16px; font-size:13px;">Modifier</button>
                    </form>

                    <form method="post" style="margin:0;"
                          action="index.php?url=<?= $s['is_active'] ? 'admin-salle-desactiver' : 'admin-salle-reactiver' ?>">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                        <button type="submit" style="padding:5px 16px; font-size:13px;">
                            <?= $s['is_active'] ? 'Désactiver' : 'Réactiver' ?>
                        </button>
                    </form>

                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>