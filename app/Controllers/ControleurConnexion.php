<?php
// Connexion, déconnexion et changement du mot de passe provisoire.
class ControleurConnexion extends Controleur
{
    public const LONGUEUR_MIN_MOT_DE_PASSE = 12;

    private DepotUtilisateur $depotUtilisateur;

    public function __construct()
    {
        $this->depotUtilisateur = new DepotUtilisateur(BaseDeDonnees::obtenirConnexion());
    }

    public function executer(string $action): void
    {
        switch ($action) {
            case 'index':
                $this->formulaire();
                break;
            case 'connecter':
                $this->connecter();
                break;
            case 'deconnecter':
                $this->deconnecter();
                break;
            case 'motDePasse':
                $this->formulaireMotDePasse();
                break;
            case 'changerMotDePasse':
                $this->changerMotDePasse();
                break;
            default:
                $this->afficherErreur(404, 'Cette page n\'existe pas.');
        }
    }

    private function formulaire(string $email = '', string $erreur = ''): void
    {
        if ($erreur === '' && $this->utilisateurConnecte() !== null) {
            $this->rediriger('tableau-de-bord');
        }

        $this->afficher('connexion/formulaire', [
            'titre' => 'Connexion',
            'email' => $email,
            'erreur' => $erreur,
        ], 'public');
    }

    private function connecter(): void
    {
        $this->verifierFormulaire();

        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';

        $utilisateur = $this->depotUtilisateur->trouverParEmail($email);

        // Même message si l'e-mail est inconnu ou si le mot de passe est faux :
        // on n'indique pas à un attaquant quels comptes existent.
        if ($utilisateur === null || !$utilisateur->estActif()) {
            $this->formulaire($email, 'E-mail ou mot de passe incorrect.');
            return;
        }

        if ($this->depotUtilisateur->estBloque($utilisateur->getId())) {
            $this->formulaire($email, 'Trop de tentatives. Réessayez dans quelques minutes.');
            return;
        }

        $motDePasseHache = $this->depotUtilisateur->lireMotDePasseHache($utilisateur->getId());
        if (!password_verify($motDePasse, $motDePasseHache)) {
            $this->depotUtilisateur->enregistrerEchec($utilisateur->getId());
            $this->formulaire($email, 'E-mail ou mot de passe incorrect.');
            return;
        }

        $this->depotUtilisateur->reinitialiserEchecs($utilisateur->getId());

        // Nouvel identifiant de session après la connexion (protection contre la fixation de session).
        session_regenerate_id(true);
        // Seul l'identifiant est gardé en session ; le reste est relu en base à chaque page.
        $_SESSION['utilisateur_id'] = $utilisateur->getId();

        $this->rediriger('tableau-de-bord');
    }

    private function deconnecter(): void
    {
        $this->verifierFormulaire();

        $_SESSION = [];
        session_destroy();

        $this->rediriger('accueil');
    }

    private function formulaireMotDePasse(string $erreur = ''): void
    {
        if ($this->utilisateurConnecte() === null) {
            $this->rediriger('connexion');
        }

        $this->afficher('connexion/mot-de-passe', [
            'titre' => 'Changer mon mot de passe',
            'erreur' => $erreur,
            'longueurMinimale' => self::LONGUEUR_MIN_MOT_DE_PASSE,
        ], 'public');
    }

    private function changerMotDePasse(): void
    {
        $this->verifierFormulaire();

        $utilisateur = $this->utilisateurConnecte();
        if ($utilisateur === null) {
            $this->rediriger('connexion');
        }

        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        if (strlen($motDePasse) < self::LONGUEUR_MIN_MOT_DE_PASSE) {
            $this->formulaireMotDePasse(
                'Le mot de passe doit contenir au moins ' . self::LONGUEUR_MIN_MOT_DE_PASSE . ' caractères.'
            );
            return;
        }
        if ($motDePasse !== $confirmation) {
            $this->formulaireMotDePasse('Les deux mots de passe ne sont pas identiques.');
            return;
        }

        // Le mot de passe n'est jamais enregistré en clair : seul son hachage est stocké.
        $this->depotUtilisateur->changerMotDePasse(
            $utilisateur->getId(),
            password_hash($motDePasse, PASSWORD_DEFAULT)
        );

        $this->definirMessage('succes', 'Votre mot de passe a été modifié.');
        $this->rediriger('tableau-de-bord');
    }
}
