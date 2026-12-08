<h1>Cotisations</h1>

<?php if ($saison === null): ?>
    <p class="message message--erreur">Aucune saison n'est en cours : les cotisations ne peuvent pas être saisies.</p>
<?php else: ?>
    <p>Saison : <?= echapperHtml($saison->getLibelle()) ?>. Modifiez le montant ou le statut d'une ligne puis cliquez sur « Enregistrer ».</p>

    <table>
        <thead>
            <tr>
                <th>Licencié</th>
                <th>Catégorie</th>
                <th>Statut actuel</th>
                <th>Modifier</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($licencies as $licencie): ?>
                <?php
                // Si le licencié n'a pas encore de cotisation, le formulaire propose les valeurs par défaut.
                $cotisation = $licencie->getCotisation();
                $montant = $cotisation === null ? $montantParDefaut : $cotisation->getMontantDu();
                $statutActuel = $cotisation === null ? '' : $cotisation->getStatut();
                ?>
                <tr>
                    <td><?= echapperHtml($licencie->getNom() . ' ' . $licencie->getPrenom()) ?></td>
                    <td><?= echapperHtml($licencie->getCategorie() ?? '-') ?></td>
                    <td>
                        <?php if ($cotisation === null): ?>
                            Non renseignée
                        <?php else: ?>
                            <span class="etiquette etiquette--<?= echapperHtml($statutActuel) ?>">
                                <?= echapperHtml($cotisation->getLibelleStatut()) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form class="formulaire-ligne" method="post" action="<?= echapperHtml(url('cotisations', 'enregistrer')) ?>">
                            <?= champCsrf() ?>
                            <input type="hidden" name="licencie_id" value="<?= (int) $licencie->getId() ?>">
                            <input type="number" name="montant" value="<?= echapperHtml($montant) ?>" min="0" max="9999" step="0.01" required aria-label="Montant en euros">
                            <select name="statut" aria-label="Statut">
                                <?php foreach ($statuts as $code => $libelle): ?>
                                    <option value="<?= echapperHtml($code) ?>"<?= $code === $statutActuel ? ' selected' : '' ?>>
                                        <?= echapperHtml($libelle) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button class="bouton" type="submit">Enregistrer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
