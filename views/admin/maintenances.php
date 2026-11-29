<!-- Liste des maintenances : supprimer ou terminer -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gérer les maintenances</title>
</head>
<body>
    <h1>Gérer les maintenances</h1>
    <p><a href="index.php?url=admin/maintenance">Bloquer une nouvelle salle</a></p>

    <?php if ($resultat !== null): ?>
        <p style="color: <?= $resultat['reussi'] ? 'green' : 'red' ?>;">
            <?= htmlspecialchars($resultat['message']) ?>
        </p>
    <?php endif; ?>

    <?php if (!$liste['reussi']): ?>
        <p style="color: red;"><?= htmlspecialchars($liste['message']) ?></p>
    <?php else: ?>
        <?php
        $tableaux = ['À venir et en cours' => $liste['actives'], 'Passées' => $liste['passees']];
        foreach ($tableaux as $titre => $lignes): ?>
            <h2><?= $titre ?></h2>
            <?php if (empty($lignes)): ?>
                <p>Aucune maintenance.</p>
            <?php else: ?>
                <table border="1" cellpadding="6">
                    <tr><th>Salle</th><th>Début</th><th>Fin</th><th>Motif</th><th>Par</th><th>État</th><th></th></tr>
                    <?php foreach ($lignes as $l): ?>
                        <tr>
                            <td><?= htmlspecialchars($l['salle']) ?></td>
                            <td><?= htmlspecialchars($l['debut']) ?></td>
                            <td><?= htmlspecialchars($l['fin']) ?></td>
                            <td><?= htmlspecialchars($l['motif']) ?></td>
                            <td><?= htmlspecialchars($l['par']) ?></td>
                            <td><?= htmlspecialchars($l['etat']) ?></td>
                            <td>
                                <?php if ($l['action'] !== null): ?>
                                    <form method="post" action="">
                                        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $l['id'] ?>">
                                        <input type="hidden" name="operation" value="<?= htmlspecialchars($l['action']) ?>">
                                        <button type="submit"><?= $l['action'] === 'supprimer' ? 'Supprimer' : 'Terminer maintenant' ?></button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>