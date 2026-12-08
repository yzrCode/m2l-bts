<section class="carte">
    <h1>Espace membre</h1>
    <p>Connectez-vous avec l'adresse e-mail de votre compte club.</p>

    <?php if ($erreur !== ''): ?>
        <p class="message message--erreur"><?= echapperHtml($erreur) ?></p>
    <?php endif; ?>

    <form class="formulaire" method="post" action="<?= echapperHtml(url('connexion', 'connecter')) ?>">
        <?= champCsrf() ?>
        <label>
            Adresse e-mail
            <input type="email" name="email" value="<?= echapperHtml($email) ?>" required autofocus>
        </label>
        <label>
            Mot de passe
            <input type="password" name="mot_de_passe" required>
        </label>
        <button class="bouton" type="submit">Se connecter</button>
    </form>
</section>
