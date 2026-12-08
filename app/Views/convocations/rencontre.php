<h1><?= echapperHtml($rencontre->getAffiche()) ?></h1>
<p>
    <?= echapperHtml(formaterDateHeure($rencontre->getDateHeure())) ?>,
    <?= echapperHtml($rencontre->getLieu()) ?>
    (<?= $rencontre->estADomicile() ? 'à domicile' : 'à l\'extérieur' ?>)
</p>

<?php if ($joueurs === []): ?>
    <p>Aucun joueur actif dans cette équipe.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Joueur</th>
                <th>Réponse</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($joueurs as $joueur): ?>
                <?php
                // $convocations est rangé par identifiant de joueur : null si le joueur n'est pas convoqué.
                $convocation = $convocations[$joueur->getId()] ?? null;
                ?>
                <tr>
                    <td><?= echapperHtml($joueur->getNomComplet()) ?></td>
                    <td>
                        <?php if ($convocation === null): ?>
                            Non convoqué
                        <?php else: ?>
                            <span class="etiquette etiquette--<?= echapperHtml($convocation->getStatut()) ?>">
                                <?= echapperHtml($convocation->getLibelleStatut()) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php $action = $convocation === null ? 'convoquer' : 'retirer'; ?>
                        <form method="post" action="<?= echapperHtml(url('convocations', $action)) ?>">
                            <?= champCsrf() ?>
                            <input type="hidden" name="rencontre_id" value="<?= (int) $rencontre->getId() ?>">
                            <input type="hidden" name="joueur_id" value="<?= (int) $joueur->getId() ?>">
                            <?php if ($convocation === null): ?>
                                <button class="bouton" type="submit">Convoquer</button>
                            <?php else: ?>
                                <button class="bouton bouton--secondaire" type="submit">Retirer</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<p><a class="bouton bouton--secondaire" href="<?= echapperHtml(url('convocations')) ?>">Retour aux matchs</a></p>
