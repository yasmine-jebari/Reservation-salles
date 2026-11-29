<?php
$title = 'Toutes les réservations';
require __DIR__ . '/../layout/header.php';
?>
<h1>Toutes les réservations (<?= count($reservations) ?>)</h1>

<form method="get" action="index.php" class="filtres">
    <input type="hidden" name="url" value="admin/reservations">
    <label>Du <input type="date" name="du" value="<?= e($filtres['du']) ?>"></label>
    <label>Au <input type="date" name="au" value="<?= e($filtres['au']) ?>"></label>
    <label>Salle
        <select name="salle_id">
            <option value="0">Toutes</option>
            <?php foreach ($salles as $s): ?>
                <option value="<?= (int) $s['id'] ?>" <?= (int) $filtres['salle_id'] === (int) $s['id'] ? 'selected' : '' ?>>
                    <?= e($s['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Statut
        <select name="statut">
            <option value="">Tous</option>
            <option value="confirmed" <?= $filtres['statut'] === 'confirmed' ? 'selected' : '' ?>>Confirmée</option>
            <option value="cancelled" <?= $filtres['statut'] === 'cancelled' ? 'selected' : '' ?>>Annulée</option>
        </select>
    </label>
    <label>Utilisateur <input type="text" name="q" value="<?= e($filtres['q']) ?>" placeholder="nom ou e-mail"></label>
    <button type="submit">Filtrer</button>
    <a href="index.php?url=admin/reservations">Réinitialiser</a>
</form>

<div style="overflow-x:auto">
<table border="1" cellpadding="6">
    <thead>
        <tr><th>#</th><th>Utilisateur</th><th>Salle</th><th>Début</th><th>Fin</th><th>Durée</th><th>État</th></tr>
    </thead>
    <tbody>
    <?php if (!$reservations): ?>
        <tr><td colspan="7">Aucune réservation trouvée.</td></tr>
    <?php endif; ?>
    <?php foreach ($reservations as $r): ?>
        <tr>
            <td><?= (int) $r['id'] ?></td>
            <td><?= e($r['user_name']) ?><br><small><?= e($r['email']) ?></small></td>
            <td><?= e($r['room_name']) ?></td>
            <td><?= e(date('d/m/Y H:i', strtotime($r['starts_at']))) ?></td>
            <td><?= e(date('d/m/Y H:i', strtotime($r['ends_at']))) ?></td>
            <td><?= e($r['duree']) ?></td>
            <?php
$classes = ['Annulée' => 'annulee', 'Passée' => 'passee', 'À venir' => 'a-venir', 'En cours' => 'en-cours'];
?>
<td><span class="badge etat-<?= $classes[$r['etat']] ?? 'passee' ?>"><?= e($r['etat']) ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php require __DIR__ . '/../layout/footer.php'; ?>