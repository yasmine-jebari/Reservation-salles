<?php
$title = 'Réserver une salle';
require __DIR__ . '/../layout/header.php';
?>
<h1>Réserver une salle</h1>
<p>Choisissez une salle et un créneau, vérifiez qu'il est libre, puis réservez.</p>

<form method="post" action="index.php?url=disponibilite" class="carte-formulaire">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label for="salle">Choisir une salle
        <select name="salle" id="salle" required>
            <option value="">-- Sélectionner une salle --</option>

            <?php foreach ($salles as $salle): ?>
                <option
                    value="<?= (int) $salle['id'] ?>"
                    <?= ($saisie['salle'] == $salle['id']) ? 'selected' : '' ?>
                >
                    <?= e($salle['name']) ?>
                    - <?= (int) $salle['capacity'] ?> personnes
                    - <?= e($salle['building'] ?? '') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Date
        <input type="date" name="date" required value="<?= e($saisie['date']) ?>">
    </label>

    <label>Heure de début
        <input type="time" name="debut" required value="<?= e($saisie['debut']) ?>">
    </label>

    <label>Heure de fin
        <input type="time" name="fin" required value="<?= e($saisie['fin']) ?>">
    </label>

    <div class="actions">
        <button type="submit">Vérifier</button>
        <button type="submit" class="bouton-secondaire" formaction="index.php?url=reservations">Réserver</button>
    </div>
</form>

<?php if ($resultat !== null): ?>
    <?php if ($resultat['libre']): ?>
        <p class="succes"><?= e($resultat['message']) ?></p>
    <?php else: ?>
        <p role="alert"><?= e($resultat['message']) ?></p>
    <?php endif; ?>
<?php endif; ?>
<script src="<?= e(rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\')) ?>/js/reservation.js"></script>
<?php require __DIR__ . '/../layout/footer.php'; ?>