<?php $cotisation = $licencie->getCotisation(); ?>

<h1><?= echapperHtml($licencie->getNomComplet()) ?></h1>

<section class="carte">
    <dl class="details">
        <dt>E-mail de connexion</dt>
        <dd><?= echapperHtml($licencie->getEmail()) ?></dd>

        <dt>Téléphone</dt>
        <dd><?= echapperHtml($licencie->getTelephone() ?? 'Non renseigné') ?></dd>

        <dt>Numéro de licence</dt>
        <dd><?= echapperHtml($licencie->getNumLicence() ?? 'Non renseigné') ?></dd>

        <dt>Catégorie</dt>
        <dd><?= echapperHtml($licencie->getCategorie() ?? 'Non renseignée') ?></dd>

        <dt>Date de naissance</dt>
        <dd>
            <?= echapperHtml(formaterDate($licencie->getDateNaissance())) ?>
            <?php if ($licencie->getAge() !== null): ?>
                (<?= (int) $licencie->getAge() ?> ans)
            <?php endif; ?>
        </dd>

        <dt>Compte</dt>
        <dd><?= $licencie->estActif() ? 'Actif' : 'Inactif' ?></dd>

        <dt>Cotisation de la saison</dt>
        <dd>
            <?php if ($cotisation === null): ?>
                Non renseignée
            <?php else: ?>
                <?= echapperHtml(formaterMontant($cotisation->getMontantDu())) ?>
                <span class="etiquette etiquette--<?= echapperHtml($cotisation->getStatut()) ?>">
                    <?= echapperHtml($cotisation->getLibelleStatut()) ?>
                </span>
            <?php endif; ?>
        </dd>
    </dl>

    <div class="actions">
        <a class="bouton" href="<?= echapperHtml(url('licencies', 'modifier', ['id' => $licencie->getId()])) ?>">Modifier</a>

        <!-- Une action qui modifie des données passe toujours par un formulaire POST avec jeton CSRF. -->
        <form method="post" action="<?= echapperHtml(url('licencies', 'changerEtat')) ?>">
            <?= champCsrf() ?>
            <input type="hidden" name="id" value="<?= (int) $licencie->getId() ?>">
            <button class="bouton bouton--secondaire" type="submit">
                <?= $licencie->estActif() ? 'Désactiver le compte' : 'Réactiver le compte' ?>
            </button>
        </form>

        <a class="bouton bouton--secondaire" href="<?= echapperHtml(url('licencies')) ?>">Retour à la liste</a>
    </div>
</section>

<section class="carte">
    <h2>Équipes</h2>
    <p>Un licencié doit faire partie d'une équipe pour que l'éducateur puisse le convoquer.</p>

    <?php if ($equipesDuJoueur === []): ?>
        <p>Ce licencié ne fait partie d'aucune équipe.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Équipe</th>
                    <th>Catégorie</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipesDuJoueur as $equipe): ?>
                    <tr>
                        <td><?= echapperHtml($equipe->getNom()) ?></td>
                        <td><?= echapperHtml($equipe->getCategorie()) ?></td>
                        <td>
                            <form method="post" action="<?= echapperHtml(url('licencies', 'retirerEquipe')) ?>">
                                <?= champCsrf() ?>
                                <input type="hidden" name="id" value="<?= (int) $licencie->getId() ?>">
                                <input type="hidden" name="equipe_id" value="<?= (int) $equipe->getId() ?>">
                                <button class="bouton bouton--secondaire" type="submit">Retirer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if ($equipesDisponibles !== []): ?>
        <form class="formulaire-ligne actions" method="post" action="<?= echapperHtml(url('licencies', 'ajouterEquipe')) ?>">
            <?= champCsrf() ?>
            <input type="hidden" name="id" value="<?= (int) $licencie->getId() ?>">
            <select name="equipe_id" aria-label="Équipe à ajouter">
                <?php foreach ($equipesDisponibles as $equipe): ?>
                    <option value="<?= (int) $equipe->getId() ?>">
                        <?= echapperHtml($equipe->getNom()) ?> (<?= echapperHtml($equipe->getCategorie()) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="bouton" type="submit">Ajouter à cette équipe</button>
        </form>
    <?php endif; ?>
</section>
