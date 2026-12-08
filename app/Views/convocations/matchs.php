<h1>Convocations</h1>
<p>Choisissez un match pour convoquer les joueurs de l'équipe.</p>

<?php if ($rencontres === []): ?>
    <p>Aucun match à venir pour vos équipes.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Match</th>
                <th>Lieu</th>
                <th>Convoqués</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rencontres as $rencontre): ?>
                <tr>
                    <td><?= echapperHtml(formaterDateHeure($rencontre->getDateHeure())) ?></td>
                    <td><?= echapperHtml($rencontre->getAffiche()) ?></td>
                    <td><?= echapperHtml($rencontre->getLieu()) ?></td>
                    <td><?= (int) $rencontre->getNombreConvoques() ?></td>
                    <td>
                        <a href="<?= echapperHtml(url('convocations', 'rencontre', ['id' => $rencontre->getId()])) ?>">Gérer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
