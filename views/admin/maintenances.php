<?php
$title = 'Gérer les maintenances';
require __DIR__ . '/../layout/header.php';
?>
<h1>Gérer les maintenances</h1>
<p><a href="index.php?url=admin/maintenance">Bloquer une nouvelle salle</a></p>

<?php if ($resultat !== null): ?>
    <?php if ($resultat['reussi']): ?>
        <p class="succes"><?= e($resultat['message']) ?></p>
    <?php else: ?>
        <p role="alert"><?= e($resultat['message']) ?></p>
    <?php endif; ?>
<?php endif; ?>

<?php if (!$liste['reussi']): ?>
    <p role="alert"><?= e($liste['message']) ?></p>
<?php else: ?>
    <?php
    $tableaux = ['À venir et en cours' => $liste['actives'], 'Passées' => $liste['passees']];
    foreach ($tableaux as $titreTableau => $lignes): ?>
        <h2><?= e($titreTableau) ?></h2>
        <?php if (empty($lignes)): ?>
            <p>Aucune maintenance.</p>
        <?php else: ?>
            <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr><th>Salle</th><th>Début</th><th>Fin</th><th>Motif</th><th>Par</th><th>État</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($lignes as $l): ?>
                    <tr>
                        <td><?= e($l['salle']) ?></td>
                        <td><?= e($l['debut']) ?></td>
                        <td><?= e($l['fin']) ?></td>
                        <td><?= e($l['motif']) ?></td>
                        <td><?= e($l['par']) ?></td>
                        <td><?= e($l['etat']) ?></td>
                        <td>
                            <?php if ($l['action'] !== null): ?>
                                <form method="post" action="">
                                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                                    <input type="hidden" name="operation" value="<?= e($l['action']) ?>">
                                    <button type="submit" class="<?= $l['action'] === 'supprimer' ? 'bouton-danger' : 'bouton-secondaire' ?>">
                                        <?= $l['action'] === 'supprimer' ? 'Supprimer' : 'Terminer maintenant' ?>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>