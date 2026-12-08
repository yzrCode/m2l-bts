<h1>Mes convocations</h1>

<?php if ($convocations === []): ?>
    <p>Vous n'avez aucune convocation pour les matchs à venir.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Match</th>
                <th>Lieu</th>
                <th>Ma réponse</th>
                <th>Répondre</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($convocations as $convocation): ?>
                <?php $rencontre = $convocation->getRencontre(); ?>
                <tr>
                    <td><?= echapperHtml(formaterDateHeure($rencontre->getDateHeure())) ?></td>
                    <td><?= echapperHtml($rencontre->getAffiche()) ?></td>
                    <td><?= echapperHtml($rencontre->getLieu()) ?></td>
                    <td>
                        <span class="etiquette etiquette--<?= echapperHtml($convocation->getStatut()) ?>">
                            <?= echapperHtml($convocation->getLibelleStatut()) ?>
                        </span>
                    </td>
                    <td>
                        <!-- Les deux boutons envoient le même formulaire avec une valeur différente pour "reponse". -->
                        <form class="formulaire-ligne" method="post" action="<?= echapperHtml(url('convocations', 'repondre')) ?>">
                            <?= champCsrf() ?>
                            <input type="hidden" name="convocation_id" value="<?= (int) $convocation->getId() ?>">
                            <button class="bouton" type="submit" name="reponse" value="present">Présent</button>
                            <button class="bouton bouton--secondaire" type="submit" name="reponse" value="absent">Absent</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
