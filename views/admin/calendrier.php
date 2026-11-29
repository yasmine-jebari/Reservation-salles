<?php
$title = 'Calendrier des salles';
require __DIR__ . '/../layout/header.php';
?>
<h1>Calendrier des salles</h1>

<?php if (!$calendrier['reussi']): ?>
    <p role="alert"><?= e($calendrier['message']) ?></p>
<?php else: ?>
    <?php
    $base = 'index.php?url=admin/calendrier';
    $vue  = $calendrier['vue'];
    $date = $calendrier['date'];
    ?>
    <div class="barre-outils">
        <div class="segment">
            <a href="<?= e($base . '&vue=jour&date=' . $date) ?>"
               <?= $vue === 'jour' ? 'aria-current="true"' : '' ?>>Jour</a>
            <a href="<?= e($base . '&vue=semaine&date=' . $date) ?>"
               <?= $vue === 'semaine' ? 'aria-current="true"' : '' ?>>Semaine</a>
        </div>

        <div class="navigation-jours">
            <a class="bouton bouton-secondaire"
               href="<?= e($base . '&vue=' . $vue . '&date=' . $calendrier['precedent']) ?>">&laquo; Précédent</a>
            <a class="bouton bouton-secondaire"
               href="<?= e($base . '&vue=' . $vue . '&date=' . $calendrier['suivant']) ?>">Suivant &raquo;</a>
        </div>
    </div>

    <?php foreach ($calendrier['jours'] as $jour): ?>
        <h2><?= e($jour['libelle']) ?></h2>
        <?php if (empty($jour['occupations'])): ?>
            <p class="vide">Aucune occupation.</p>
        <?php else: ?>
            <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr><th>Salle</th><th>De</th><th>À</th><th>Type</th><th>Détail</th></tr>
                </thead>
                <tbody>
                <?php foreach ($jour['occupations'] as $o): ?>
                    <tr>
                        <td><?= e($o['salle']) ?></td>
                        <td><?= e($o['debut']) ?></td>
                        <td><?= e($o['fin']) ?></td>
                        <td>
                            <?php if ($o['type'] === 'maintenance'): ?>
                                <span class="badge type-maintenance">Maintenance</span>
                            <?php else: ?>
                                <span class="badge type-reservation">Réservation</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($o['detail']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>