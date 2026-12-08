<h1>Bienvenue à l'AS Nancy Lorraine</h1>
<p>Retrouvez ici les prochains matchs de nos équipes. Les licenciés, éducateurs et membres du
secrétariat accèdent à leur espace personnel avec le bouton « Espace membre ».</p>

<section class="carte">
    <h2>Prochains matchs</h2>

    <?php if ($rencontres === []): ?>
        <p>Aucun match n'est programmé pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Match</th>
                    <th>Lieu</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rencontres as $rencontre): ?>
                    <tr>
                        <td><?= echapperHtml(formaterDateHeure($rencontre->getDateHeure())) ?></td>
                        <td><?= echapperHtml($rencontre->getAffiche()) ?></td>
                        <td><?= echapperHtml($rencontre->getLieu()) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
