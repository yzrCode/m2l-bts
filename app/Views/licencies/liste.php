<h1>Licenciés</h1>

<p>
    <a class="bouton" href="<?= echapperHtml(url('licencies', 'nouveau')) ?>">Ajouter un licencié</a>
    <a class="bouton bouton--secondaire"
       href="<?= echapperHtml(url('licencies', 'exporter', ['recherche' => $recherche, 'categorie' => $categorieId])) ?>">
        Exporter en CSV
    </a>
</p>

<!-- Formulaire de filtre en GET : les critères apparaissent dans l'adresse de la page. -->
<form class="filtres" method="get" action="index.php">
    <input type="hidden" name="page" value="licencies">
    <label>
        Nom, prénom ou numéro de licence
        <input type="search" name="recherche" value="<?= echapperHtml($recherche) ?>">
    </label>
    <label>
        Catégorie
        <select name="categorie">
            <option value="0">Toutes</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie->getId() ?>"<?= $categorie->getId() === $categorieId ? ' selected' : '' ?>>
                    <?= echapperHtml($categorie->getCode()) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button class="bouton" type="submit">Filtrer</button>
    <a class="bouton bouton--secondaire" href="<?= echapperHtml(url('licencies')) ?>">Effacer</a>
</form>

<p><?= count($licencies) ?> résultat(s).</p>

<?php if ($licencies !== []): ?>
    <table>
        <thead>
            <tr>
                <th>Nom et prénom</th>
                <th>Catégorie</th>
                <th>N° de licence</th>
                <th>E-mail</th>
                <th>Cotisation</th>
                <th>Compte</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($licencies as $licencie): ?>
                <?php $cotisation = $licencie->getCotisation(); ?>
                <tr>
                    <td><?= echapperHtml($licencie->getNom() . ' ' . $licencie->getPrenom()) ?></td>
                    <td><?= echapperHtml($licencie->getCategorie() ?? '-') ?></td>
                    <td><?= echapperHtml($licencie->getNumLicence() ?? '-') ?></td>
                    <td><?= echapperHtml($licencie->getEmail()) ?></td>
                    <td>
                        <?php if ($cotisation === null): ?>
                            Non renseignée
                        <?php else: ?>
                            <span class="etiquette etiquette--<?= echapperHtml($cotisation->getStatut()) ?>">
                                <?= echapperHtml($cotisation->getLibelleStatut()) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td><?= $licencie->estActif() ? 'Actif' : 'Inactif' ?></td>
                    <td>
                        <a href="<?= echapperHtml(url('licencies', 'fiche', ['id' => $licencie->getId()])) ?>">Consulter</a>
                        <a href="<?= echapperHtml(url('licencies', 'modifier', ['id' => $licencie->getId()])) ?>">Modifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
