<?php
// Associe le texte de l'état à une couleur d'étiquette
function classeEtat(string $etat): string {
    $e = mb_strtolower($etat);
    if (strpos($e, 'annul') !== false) return 'etat-annulee';
    if (strpos($e, 'cours') !== false) return 'etat-en-cours';
    if (strpos($e, 'venir') !== false) return 'etat-a-venir';
    return 'etat-passee';
}

function afficherLigne(array $r): void {
    $debut = new DateTimeImmutable($r['starts_at']);
    $fin   = new DateTimeImmutable($r['ends_at']);
    ?>
    <tr>
        <td><?= e($r['salle']) ?></td>
        <td><?= $debut->format('d/m/Y') ?></td>
        <td><?= $debut->format('H:i') ?> - <?= $fin->format('H:i') ?></td>
        <td><span class="badge <?= classeEtat((string) $r['etat']) ?>"><?= e($r['etat']) ?></span></td>
        <td>
            <?php if ($r['annulable']) : ?>
                <form method="post" action="index.php?url=annuler-reservation">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <button type="submit" class="bouton-danger">Annuler</button>
                </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php
}

$title = 'Mes réservations';
require __DIR__ . '/../layout/header.php';
?>
<h1>Mes réservations</h1>

<?php if (!empty($_GET['msg'])) : ?>
    <?php if (($_GET['ok'] ?? '') === '1') : ?>
        <p class="succes"><?= e($_GET['msg']) ?></p>
    <?php else : ?>
        <p role="alert"><?= e($_GET['msg']) ?></p>
    <?php endif; ?>
<?php endif; ?>

<h2>À venir</h2>
<?php if (empty($aVenir)) : ?>
    <p class="vide">Aucune réservation à venir.</p>
<?php else : ?>
    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Salle</th><th>Date</th><th>Heures</th><th>État</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($aVenir as $r) { afficherLigne($r); } ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>

<h2>Passées et annulées</h2>
<?php if (empty($passees)) : ?>
    <p class="vide">Aucune réservation passée.</p>
<?php else : ?>
    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>Salle</th><th>Date</th><th>Heures</th><th>État</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($passees as $r) { afficherLigne($r); } ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layout/footer.php'; ?>