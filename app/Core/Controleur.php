<?php
// Classe mère de tous les contrôleurs : elle regroupe ce qui leur est commun
// (affichage d'une vue, redirection, contrôle de la connexion, du rôle et du jeton CSRF).
abstract class Controleur
{
    private ?Utilisateur $utilisateurCharge = null;

    // Chaque contrôleur choisit la méthode à appeler selon l'action demandée dans l'URL.
    abstract public function executer(string $action): void;

    // Affiche une vue à l'intérieur d'un gabarit (en-tête, menu, pied de page).
    protected function afficher(string $vue, array $donnees = [], string $gabarit = 'membre'): void
    {
        $utilisateur = $this->utilisateurConnecte();
        $donnees['utilisateurConnecte'] = $utilisateur;
        $donnees['menu'] = $utilisateur === null ? [] : $this->construireMenu($utilisateur);
        $donnees['message'] = $this->lireMessage();

        // extract() transforme ['titre' => 'Accueil'] en variable $titre utilisable dans la vue.
        extract($donnees);

        // Le HTML de la vue est gardé en mémoire puis inséré dans le gabarit via $contenu.
        ob_start();
        require CHEMIN_VUES . '/' . $vue . '.php';
        $contenu = ob_get_clean();

        require CHEMIN_VUES . '/gabarits/' . $gabarit . '.php';
    }

    // Liens du menu selon le rôle, sous la forme [libellé => adresse]. Le gabarit se contente de les afficher.
    // Ce n'est qu'un affichage : le vrai contrôle d'accès est fait par exigerRole().
    private function construireMenu(Utilisateur $utilisateur): array
    {
        $menu = ['Tableau de bord' => url('tableau-de-bord')];

        if ($utilisateur->aLeRole(Utilisateur::ROLE_SECRETAIRE)) {
            $menu['Licenciés'] = url('licencies');
            $menu['Cotisations'] = url('cotisations');
        }
        if ($utilisateur->aLeRole(Utilisateur::ROLE_EDUCATEUR)) {
            $menu['Convocations'] = url('convocations');
        }
        if ($utilisateur->aLeRole(Utilisateur::ROLE_LICENCIE)) {
            $menu['Mes convocations'] = url('convocations');
        }

        return $menu;
    }

    protected function rediriger(string $page, string $action = 'index', array $parametres = []): void
    {
        header('Location: ' . url($page, $action, $parametres));
        exit;
    }

    protected function afficherErreur(int $codeHttp, string $texte): void
    {
        http_response_code($codeHttp);
        $gabarit = $this->utilisateurConnecte() === null ? 'public' : 'membre';
        $this->afficher('erreur', ['titre' => 'Erreur ' . $codeHttp, 'texte' => $texte], $gabarit);
        exit;
    }

    // Retourne le membre connecté (objet Utilisateur) ou null si personne n'est connecté.
    protected function utilisateurConnecte(): ?Utilisateur
    {
        if (!isset($_SESSION['utilisateur_id'])) {
            return null;
        }

        // La session ne contient que l'identifiant : le compte est relu en base à chaque page.
        // Un compte désactivé ou dont le rôle a changé est donc pris en compte tout de suite.
        if ($this->utilisateurCharge === null) {
            $depot = new DepotUtilisateur(BaseDeDonnees::obtenirConnexion());
            $utilisateur = $depot->trouver((int) $_SESSION['utilisateur_id']);

            if ($utilisateur === null || !$utilisateur->estActif()) {
                unset($_SESSION['utilisateur_id']);
                return null;
            }
            // L'objet est gardé pour ne faire la requête qu'une fois par page.
            $this->utilisateurCharge = $utilisateur;
        }

        return $this->utilisateurCharge;
    }

    // Contrôle d'accès : la page n'est accessible qu'aux rôles indiqués.
    protected function exigerRole(array $rolesAutorises): Utilisateur
    {
        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur === null) {
            $this->rediriger('connexion');
        }
        if ($utilisateur->doitChangerMotDePasse()) {
            $this->rediriger('connexion', 'motDePasse');
        }
        if (!in_array($utilisateur->getRole(), $rolesAutorises, true)) {
            $this->afficherErreur(403, 'Vous n\'avez pas le droit d\'accéder à cette page.');
        }

        return $utilisateur;
    }

    // À appeler au début de chaque action qui modifie des données.
    // Le formulaire doit être envoyé en POST avec le jeton CSRF de la session.
    protected function verifierFormulaire(): void
    {
        $jetonRecu = $_POST['jeton'] ?? '';
        $jetonAttendu = $_SESSION['jeton'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $jetonAttendu === '' || !hash_equals($jetonAttendu, $jetonRecu)) {
            $this->afficherErreur(400, 'Formulaire invalide ou expiré. Revenez en arrière et réessayez.');
        }
    }

    // Message affiché une seule fois sur la page suivante (après une redirection).
    protected function definirMessage(string $type, string $texte): void
    {
        $_SESSION['message'] = ['type' => $type, 'texte' => $texte];
    }

    private function lireMessage(): ?array
    {
        $message = $_SESSION['message'] ?? null;
        unset($_SESSION['message']);

        return $message;
    }
}
