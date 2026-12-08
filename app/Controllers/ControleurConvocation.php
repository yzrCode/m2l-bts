<?php
// Convocations aux matchs : l'éducateur convoque ses joueurs, le licencié répond.
class ControleurConvocation extends Controleur
{
    private DepotConvocation $depotConvocation;
    private DepotRencontre $depotRencontre;
    private DepotLicencie $depotLicencie;
    private int $saisonId;

    public function __construct()
    {
        $connexion = BaseDeDonnees::obtenirConnexion();
        $this->depotConvocation = new DepotConvocation($connexion);
        $this->depotRencontre = new DepotRencontre($connexion);
        $this->depotLicencie = new DepotLicencie($connexion);
        $this->saisonId = (new DepotSaison($connexion))->idEnCours();
    }

    public function executer(string $action): void
    {
        switch ($action) {
            case 'index':
                $this->index();
                break;
            case 'rencontre':
                $this->rencontre();
                break;
            case 'convoquer':
                $this->convoquer();
                break;
            case 'retirer':
                $this->retirer();
                break;
            case 'repondre':
                $this->repondre();
                break;
            default:
                $this->afficherErreur(404, 'Cette page n\'existe pas.');
        }
    }

    // La même adresse affiche une page différente selon le rôle.
    private function index(): void
    {
        $utilisateur = $this->exigerRole([Utilisateur::ROLE_EDUCATEUR, Utilisateur::ROLE_LICENCIE]);

        if ($utilisateur->aLeRole(Utilisateur::ROLE_EDUCATEUR)) {
            $this->afficher('convocations/matchs', [
                'titre' => 'Convocations',
                'rencontres' => $this->depotRencontre->listerAVenirPourEducateur($utilisateur->getId()),
            ]);
            return;
        }

        $this->afficher('convocations/mes-convocations', [
            'titre' => 'Mes convocations',
            'convocations' => $this->depotConvocation->listerPourJoueur($utilisateur->getId()),
        ]);
    }

    // Éducateur : effectif de l'équipe pour un match, avec l'état de chaque convocation.
    private function rencontre(): void
    {
        $utilisateur = $this->exigerRole([Utilisateur::ROLE_EDUCATEUR]);
        $rencontre = $this->trouverRencontreOuErreur((int) ($_GET['id'] ?? 0), $utilisateur);

        $this->afficher('convocations/rencontre', [
            'titre' => 'Convocations : ' . $rencontre->getAffiche(),
            'rencontre' => $rencontre,
            'joueurs' => $this->depotLicencie->listerParEquipe($rencontre->getEquipeId(), $this->saisonId),
            'convocations' => $this->depotConvocation->listerPourRencontre($rencontre->getId()),
        ]);
    }

    private function convoquer(): void
    {
        $utilisateur = $this->exigerRole([Utilisateur::ROLE_EDUCATEUR]);
        $this->verifierFormulaire();

        $rencontre = $this->trouverRencontreOuErreur((int) ($_POST['rencontre_id'] ?? 0), $utilisateur);
        $joueurId = (int) ($_POST['joueur_id'] ?? 0);

        // On vérifie que le joueur fait bien partie de l'équipe qui joue ce match.
        $joueurDansEquipe = false;
        foreach ($this->depotLicencie->listerParEquipe($rencontre->getEquipeId(), $this->saisonId) as $joueur) {
            if ($joueur->getId() === $joueurId) {
                $joueurDansEquipe = true;
            }
        }

        if ($joueurDansEquipe) {
            $this->depotConvocation->creer($rencontre->getId(), $joueurId);
            $this->definirMessage('succes', 'Le joueur a été convoqué.');
        } else {
            $this->definirMessage('erreur', 'Ce joueur ne fait pas partie de l\'équipe.');
        }
        $this->rediriger('convocations', 'rencontre', ['id' => $rencontre->getId()]);
    }

    private function retirer(): void
    {
        $utilisateur = $this->exigerRole([Utilisateur::ROLE_EDUCATEUR]);
        $this->verifierFormulaire();

        $rencontre = $this->trouverRencontreOuErreur((int) ($_POST['rencontre_id'] ?? 0), $utilisateur);
        $this->depotConvocation->supprimer($rencontre->getId(), (int) ($_POST['joueur_id'] ?? 0));

        $this->definirMessage('succes', 'La convocation a été retirée.');
        $this->rediriger('convocations', 'rencontre', ['id' => $rencontre->getId()]);
    }

    // Licencié : répond "présent" ou "absent" à l'une de ses convocations.
    private function repondre(): void
    {
        $utilisateur = $this->exigerRole([Utilisateur::ROLE_LICENCIE]);
        $this->verifierFormulaire();

        $convocationId = (int) ($_POST['convocation_id'] ?? 0);
        $reponse = $_POST['reponse'] ?? '';

        if (!Convocation::reponseValide($reponse)) {
            $this->definirMessage('erreur', 'Réponse non valide.');
        } elseif ($this->depotConvocation->repondre($convocationId, $utilisateur->getId(), $reponse)) {
            $this->definirMessage('succes', 'Votre réponse a été enregistrée.');
        } else {
            $this->definirMessage('erreur', 'Cette convocation n\'existe pas.');
        }
        $this->rediriger('convocations');
    }

    private function trouverRencontreOuErreur(int $id, Utilisateur $educateur): Rencontre
    {
        $rencontre = $this->depotRencontre->trouverPourEducateur($id, $educateur->getId());
        if ($rencontre === null) {
            $this->afficherErreur(404, 'Ce match n\'existe pas ou ne concerne pas une de vos équipes.');
        }
        return $rencontre;
    }
}
