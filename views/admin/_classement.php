<h2>Salles les plus demandées</h2>

<?php if (!$classement['reussi']): ?>
    <p style="color: red;"><?= htmlspecialchars($classement['message']) ?></p>
<?php elseif (empty($classement['salles'])): ?>
    <p>Aucune salle active.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <tr><th>Rang</th><th>Salle</th><th>Réservations confirmées</th></tr>
        <?php foreach ($classement['salles'] as $ligne): ?>
            <tr>
                <td><?= (int) $ligne['rang'] ?></td>
                <td><?= htmlspecialchars($ligne['nom']) ?></td>
                <td><?= (int) $ligne['reservations'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>