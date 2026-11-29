<?php
$title = 'Comptes signalés';
require __DIR__ . '/../layout/header.php';
?>
<h1>Comptes signalés</h1>
<p>Un compte est signalé après trois annulations sans qu'aucune réservation ait été honorée entre-temps. Tant qu'il est signalé, il ne peut plus réserver. Vous pouvez le remettre à zéro après examen.</p>

<?php if ($resultat !== null): ?>
    <?php if ($resultat['reussi']): ?>
        <p class="succes"><?= e($resultat['message']) ?></p>
    <?php else: ?>
        <p role="alert"><?= e($resultat['message']) ?></p>
    <?php endif; ?>
<?php endif; ?>

<?php if (!$liste['reussi']): ?>
    <p role="alert"><?= e($liste['message']) ?></p>
<?php elseif (empty($liste['comptes'])): ?>
    <p class="vide">Aucun compte signalé.</p>
<?php else: ?>
    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Utilisateur</th><th>Signalé le</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($liste['comptes'] as $c): ?>
            <tr>
                <td><?= e($c['name']) ?><br><small><?= e($c['email']) ?></small></td>
                <td><?= e(date('d/m/Y H:i', strtotime($c['updated_at']))) ?></td>
                <td>
                    <form method="post" action="">
                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="user_id" value="<?= (int) $c['id'] ?>">
                        <button type="submit" class="bouton-secondaire">Remettre à zéro</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>