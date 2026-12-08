<?php
// Contrôleur frontal : toutes les pages passent par ce fichier.
// L'adresse a la forme index.php?page=licencies&action=fiche&id=3

require dirname(__DIR__) . '/app/inclusions.php';

// Le cookie de session n'est pas lisible en JavaScript (httponly), ce qui limite le vol de session.
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// Jeton CSRF : créé une fois par session, placé dans chaque formulaire par champCsrf().
if (!isset($_SESSION['jeton'])) {
    $_SESSION['jeton'] = bin2hex(random_bytes(32));
}

$page = $_GET['page'] ?? 'accueil';
$action = $_GET['action'] ?? 'index';

// Routage : on choisit le contrôleur selon la page demandée.
switch ($page) {
    case 'accueil':
        $controleur = new ControleurAccueil();
        break;
    case 'connexion':
        $controleur = new ControleurConnexion();
        break;
    case 'tableau-de-bord':
        $controleur = new ControleurTableauBord();
        break;
    case 'licencies':
        $controleur = new ControleurLicencie();
        break;
    case 'cotisations':
        $controleur = new ControleurCotisation();
        break;
    case 'convocations':
        $controleur = new ControleurConvocation();
        break;
    default:
        // Page inconnue : le contrôleur d'accueil affiche l'erreur 404.
        $controleur = new ControleurAccueil();
        $action = 'introuvable';
}

try {
    $controleur->executer($action);
} catch (PDOException $erreur) {
    // Le détail de l'erreur SQL va dans le journal du serveur, jamais à l'écran.
    error_log($erreur->getMessage());
    http_response_code(500);
    echo 'Une erreur technique est survenue. Vérifiez que la base de données est démarrée et installée.';
}
