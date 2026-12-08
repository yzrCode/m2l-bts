<?php
// Page d'arrivée après la connexion : son contenu dépend du rôle du membre.
class ControleurTableauBord extends Controleur
{
    public function executer(string $action): void
    {
        $utilisateur = $this->exigerRole([
            Utilisateur::ROLE_SECRETAIRE,
            Utilisateur::ROLE_EDUCATEUR,
            Utilisateur::ROLE_LICENCIE,
        ]);

        // Ce contrôleur n'a qu'une action : toute autre valeur est une page inconnue.
        if ($action !== 'index') {
            $this->afficherErreur(404, 'Cette page n\'existe pas.');
        }

        switch ($utilisateur->getRole()) {
            case Utilisateur::ROLE_SECRETAIRE:
                $this->tableauSecretaire();
                break;
            case Utilisateur::ROLE_EDUCATEUR:
                $this->tableauEducateur($utilisateur);
                break;
            default:
                $this->tableauLicencie($utilisateur);
        }
    }

    private function tableauSecretaire(): void
    {
        $connexion = BaseDeDonnees::obtenirConnexion();
        $saison = (new DepotSaison($connexion))->trouverEnCours();
        $saisonId = $saison === null ? 0 : $saison->getId();

        $this->afficher('tableau-de-bord/secretaire', [
            'titre' => 'Tableau de bord',
            'saison' => $saison,
            'nombreLicencies' => (new DepotLicencie($connexion))->compterActifs(),
            'cotisationsParStatut' => (new DepotCotisation($connexion))->compterParStatut($saisonId),
        ]);
    }

    private function tableauEducateur(Utilisateur $utilisateur): void
    {
        $connexion = BaseDeDonnees::obtenirConnexion();

        $this->afficher('tableau-de-bord/educateur', [
            'titre' => 'Tableau de bord',
            'equipes' => (new DepotEquipe($connexion))->listerPourEducateur($utilisateur->getId()),
            'rencontres' => (new DepotRencontre($connexion))->listerAVenirPourEducateur($utilisateur->getId()),
        ]);
    }

    private function tableauLicencie(Utilisateur $utilisateur): void
    {
        $connexion = BaseDeDonnees::obtenirConnexion();
        $saisonId = (new DepotSaison($connexion))->idEnCours();

        $licencie = (new DepotLicencie($connexion))->trouver($utilisateur->getId(), $saisonId);
        $convocations = (new DepotConvocation($connexion))->listerPourJoueur($utilisateur->getId());

        // On compte les convocations auxquelles le joueur n'a pas encore répondu.
        $nombreEnAttente = 0;
        foreach ($convocations as $convocation) {
            if ($convocation->estEnAttente()) {
                $nombreEnAttente++;
            }
        }

        $this->afficher('tableau-de-bord/licencie', [
            'titre' => 'Tableau de bord',
            'licencie' => $licencie,
            'nombreConvocations' => count($convocations),
            'nombreEnAttente' => $nombreEnAttente,
        ]);
    }
}
