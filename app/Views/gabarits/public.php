<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= echapperHtml($titre) ?> - AS Nancy Lorraine</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="entete">
        <a class="entete__club" href="<?= echapperHtml(url('accueil')) ?>">
            <img src="images/ecusson.png" alt="" width="40" height="40">
            AS Nancy Lorraine
        </a>
        <?php if ($utilisateurConnecte === null): ?>
            <a class="bouton bouton--clair" href="<?= echapperHtml(url('connexion')) ?>">Espace membre</a>
        <?php else: ?>
            <a class="bouton bouton--clair" href="<?= echapperHtml(url('tableau-de-bord')) ?>">Mon espace</a>
        <?php endif; ?>
    </header>

    <main class="contenu contenu--etroit">
        <?php if ($message !== null): ?>
            <p class="message message--<?= echapperHtml($message['type']) ?>"><?= echapperHtml($message['texte']) ?></p>
        <?php endif; ?>

        <?= $contenu ?>
    </main>
</body>
</html>
