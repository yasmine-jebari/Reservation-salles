<h2>Taux d'occupation</h2>

<form method="get" action="" class="filtres">
    <input type="hidden" name="url" value="admin/statistiques">
    <label>Du
        <input type="datetime-local" name="du" value="<?= e($du) ?>" required>
    </label>
    <label>Au
        <input type="datetime-local" name="au" value="<?= e($au) ?>" required>
    </label>
    <button type="submit">Calculer</button>
</form>

<?php if (!$taux['reussi']): ?>
    <p role="alert"><?= e($taux['message']) ?></p>
<?php else: ?>
    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Salle</th><th>Temps réservé</th><th>Temps réservable</th><th>Taux</th></tr>
        </thead>
        <tbody>
        <?php foreach ($taux['salles'] as $ligne): ?>
            <?php
            // Largeur de la barre : on lit le nombre dans le texte du taux (ex. "50 %")
            $largeur = 0;
            if (preg_match('/\d+(?:[.,]\d+)?/', (string) $ligne['taux'], $m)) {
                $largeur = min(100, (float) str_replace(',', '.', $m[0]));
            }
            ?>
            <tr>
                <td><?= e($ligne['nom']) ?></td>
                <td><?= e($ligne['occupe']) ?></td>
                <td><?= e($ligne['reservable']) ?></td>
                <td>
                    <?= e($ligne['taux']) ?>
                    <?php if ($largeur > 0): ?>
                        <div class="barre"><span style="width: <?= (float) $largeur ?>%"></span></div>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
            <tr class="total">
                <th><?= e($taux['global']['nom']) ?></th>
                <th><?= e($taux['global']['occupe']) ?></th>
                <th><?= e($taux['global']['reservable']) ?></th>
                <th><?= e($taux['global']['taux']) ?></th>
            </tr>
        </tbody>
    </table>
    </div>
<?php endif; ?>