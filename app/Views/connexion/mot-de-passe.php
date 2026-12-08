<section class="carte">
    <h1>Changer mon mot de passe</h1>
    <p>Votre mot de passe actuel est provisoire. Choisissez-en un nouveau d'au moins
    <?= (int) $longueurMinimale ?> caractères pour accéder à votre espace.</p>

    <?php if ($erreur !== ''): ?>
        <p class="message message--erreur"><?= echapperHtml($erreur) ?></p>
    <?php endif; ?>

    <form class="formulaire" method="post" action="<?= echapperHtml(url('connexion', 'changerMotDePasse')) ?>">
        <?= champCsrf() ?>
        <label>
            Nouveau mot de passe
            <input type="password" name="mot_de_passe" minlength="<?= (int) $longueurMinimale ?>" required autofocus>
        </label>
        <label>
            Confirmer le mot de passe
            <input type="password" name="confirmation" minlength="<?= (int) $longueurMinimale ?>" required>
        </label>
        <button class="bouton" type="submit">Enregistrer</button>
    </form>
</section>
