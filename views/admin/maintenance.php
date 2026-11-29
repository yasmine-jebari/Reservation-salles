<?php
$title = 'Bloquer une salle (maintenance)';
require __DIR__ . '/../layout/header.php';
?>
<h1>Bloquer une salle pour maintenance</h1>
<p><a class="bouton bouton-secondaire" href="index.php?url=admin/maintenances">Gérer les maintenances</a></p>

<?php if ($resultat !== null): ?>
    <?php if ($resultat['reussi']): ?>
        <p class="succes"><?= e($resultat['message']) ?></p>
    <?php else: ?>
        <p role="alert"><?= e($resultat['message']) ?></p>
    <?php endif; ?>
<?php endif; ?>

<form method="post" action="" class="carte-formulaire">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label>Salle
        <select name="salle" required>
            <?php foreach ($salles as $salle): ?>
                <option value="<?= (int) $salle['id'] ?>"
                    <?= ((string) $salle['id'] === (string) $saisie['salle']) ? 'selected' : '' ?>>
                    <?= e($salle['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Date
        <input type="date" name="date" value="<?= e($saisie['date']) ?>" required>
    </label>

    <label>Début
        <input type="time" name="debut" value="<?= e($saisie['debut']) ?>" required>
    </label>

    <label>Fin
        <input type="time" name="fin" value="<?= e($saisie['fin']) ?>" required>
    </label>

    <label>Motif
        <input type="text" name="motif" maxlength="255" value="<?= e($saisie['motif']) ?>" required>
    </label>

    <button type="submit">Bloquer la salle</button>
</form>

<?php require __DIR__ . '/../layout/footer.php'; ?>