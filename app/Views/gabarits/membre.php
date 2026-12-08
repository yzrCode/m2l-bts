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
        <div class="entete__membre">
            <span>
                <?= echapperHtml($utilisateurConnecte->getNomComplet()) ?>
                (<?= echapperHtml($utilisateurConnecte->getLibelleRole()) ?>)
            </span>
            <form method="post" action="<?= echapperHtml(url('connexion', 'deconnecter')) ?>">
                <?= champCsrf() ?>
                <button class="bouton bouton--clair" type="submit">Se déconnecter</button>
            </form>
        </div>
    </header>

    <nav class="menu">
        <?php foreach ($menu as $libelle => $adresse): ?>
            <a href="<?= echapperHtml($adresse) ?>"><?= echapperHtml($libelle) ?></a>
        <?php endforeach; ?>
    </nav>

    <main class="contenu">
        <?php if ($message !== null): ?>
            <p class="message message--<?= echapperHtml($message['type']) ?>"><?= echapperHtml($message['texte']) ?></p>
        <?php endif; ?>

        <?= $contenu ?>
    </main>
</body>
</html>
