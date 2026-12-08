<h1>Bonjour <?= echapperHtml($utilisateurConnecte->getPrenom()) ?></h1>

<section class="carte">
    <h2>Mes équipes</h2>
    <?php if ($equipes === []): ?>
        <p>Aucune équipe ne vous est attribuée pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Équipe</th>
                    <th>Catégorie</th>
                    <th>Joueurs</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipes as $equipe): ?>
                    <tr>
                        <td><?= echapperHtml($equipe->getNom()) ?></td>
                        <td><?= echapperHtml($equipe->getCategorie()) ?></td>
                        <td><?= (int) $equipe->getNombreJoueurs() ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<section class="carte">
    <h2>Prochains matchs</h2>
    <?php if ($rencontres === []): ?>
        <p>Aucun match à venir.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($rencontres as $rencontre): ?>
                <li>
                    <?= echapperHtml(formaterDateHeure($rencontre->getDateHeure())) ?> :
                    <?= echapperHtml($rencontre->getAffiche()) ?>
                    (<?= (int) $rencontre->getNombreConvoques() ?> convoqués)
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a class="bouton" href="<?= echapperHtml(url('convocations')) ?>">Gérer les convocations</a></p>
    <?php endif; ?>
</section>
