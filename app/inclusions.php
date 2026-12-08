<?php
// Fichier chargé en premier par public/index.php et par les tests.
// Il inclut à la main tous les fichiers de classes : quand on crée une classe, on ajoute sa ligne ici.

define('CHEMIN_APP', __DIR__);
define('CHEMIN_VUES', __DIR__ . '/Views');

date_default_timezone_set('Europe/Paris');

// Fonctions utilitaires et classes de base.
require_once CHEMIN_APP . '/Core/fonctions.php';
require_once CHEMIN_APP . '/Core/BaseDeDonnees.php';

// Modèle, première partie : les classes métier.
// Une classe mère doit être incluse avant ses classes filles (Utilisateur avant Licencie).
require_once CHEMIN_APP . '/Models/Utilisateur.php';
require_once CHEMIN_APP . '/Models/Licencie.php';
require_once CHEMIN_APP . '/Models/Cotisation.php';
require_once CHEMIN_APP . '/Models/Categorie.php';
require_once CHEMIN_APP . '/Models/Saison.php';
require_once CHEMIN_APP . '/Models/Equipe.php';
require_once CHEMIN_APP . '/Models/Rencontre.php';
require_once CHEMIN_APP . '/Models/Convocation.php';

// Modèle, seconde partie : les dépôts, qui contiennent les requêtes SQL.
require_once CHEMIN_APP . '/Models/Depot.php';
require_once CHEMIN_APP . '/Models/DepotUtilisateur.php';
require_once CHEMIN_APP . '/Models/DepotLicencie.php';
require_once CHEMIN_APP . '/Models/DepotCategorie.php';
require_once CHEMIN_APP . '/Models/DepotSaison.php';
require_once CHEMIN_APP . '/Models/DepotCotisation.php';
require_once CHEMIN_APP . '/Models/DepotEquipe.php';
require_once CHEMIN_APP . '/Models/DepotRencontre.php';
require_once CHEMIN_APP . '/Models/DepotConvocation.php';

// Contrôleurs.
require_once CHEMIN_APP . '/Core/Controleur.php';
require_once CHEMIN_APP . '/Controllers/ControleurAccueil.php';
require_once CHEMIN_APP . '/Controllers/ControleurConnexion.php';
require_once CHEMIN_APP . '/Controllers/ControleurTableauBord.php';
require_once CHEMIN_APP . '/Controllers/ControleurLicencie.php';
require_once CHEMIN_APP . '/Controllers/ControleurCotisation.php';
require_once CHEMIN_APP . '/Controllers/ControleurConvocation.php';
