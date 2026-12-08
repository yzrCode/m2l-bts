<?php
// Le même formulaire sert à l'ajout ($id vaut 0) et à la modification.
$action = $id === 0 ? url('licencies', 'creer') : url('licencies', 'enregistrer');
?>

<h1><?= echapperHtml($titre) ?></h1>

<?php if ($erreurs !== []): ?>
    <div class="message message--erreur">
        <p>Le formulaire contient des erreurs :</p>
        <ul>
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= echapperHtml($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<section class="carte">
    <form class="formulaire" method="post" action="<?= echapperHtml($action) ?>">
        <?= champCsrf() ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">

        <label>
            Prénom
            <input type="text" name="prenom" value="<?= echapperHtml($saisie['prenom']) ?>" maxlength="60" required>
        </label>
        <label>
            Nom
            <input type="text" name="nom" value="<?= echapperHtml($saisie['nom']) ?>" maxlength="60" required>
        </label>
        <label>
            E-mail de connexion
            <input type="email" name="email" value="<?= echapperHtml($saisie['email']) ?>" maxlength="150" required>
        </label>
        <label>
            Téléphone (facultatif)
            <input type="tel" name="telephone" value="<?= echapperHtml($saisie['telephone']) ?>" maxlength="20">
        </label>
        <label>
            Numéro de licence (facultatif)
            <input type="text" name="num_licence" value="<?= echapperHtml($saisie['num_licence']) ?>" maxlength="40">
        </label>
        <label>
            Catégorie
            <select name="categorie" required>
                <option value="">Choisir</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= (int) $categorie->getId() ?>"<?= $categorie->getId() === $saisie['categorie'] ? ' selected' : '' ?>>
                        <?= echapperHtml($categorie->getCode()) ?> (<?= echapperHtml($categorie->getLibelle()) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Date de naissance (facultative)
            <input type="date" name="date_naissance" value="<?= echapperHtml($saisie['date_naissance']) ?>">
        </label>

        <?php if ($id === 0): ?>
            <p>Un mot de passe provisoire sera affiché après l'ajout. Le licencié devra le changer à sa première connexion.</p>
        <?php endif; ?>

        <div class="actions">
            <button class="bouton" type="submit">Enregistrer</button>
            <a class="bouton bouton--secondaire" href="<?= echapperHtml(url('licencies')) ?>">Annuler</a>
        </div>
    </form>
</section>
