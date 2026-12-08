<?php
// Gestion des licenciés par la secrétaire : liste, fiche, ajout, modification, désactivation, export.
class ControleurLicencie extends Controleur
{
    private DepotLicencie $depotLicencie;
    private DepotCategorie $depotCategorie;
    private DepotEquipe $depotEquipe;
    private DepotConvocation $depotConvocation;
    private int $saisonId;

    public function __construct()
    {
        $connexion = BaseDeDonnees::obtenirConnexion();
        $this->depotLicencie = new DepotLicencie($connexion);
        $this->depotCategorie = new DepotCategorie($connexion);
        $this->depotEquipe = new DepotEquipe($connexion);
        $this->depotConvocation = new DepotConvocation($connexion);
        $this->saisonId = (new DepotSaison($connexion))->idEnCours();
    }

    public function executer(string $action): void
    {
        // Toutes les actions de ce contrôleur sont réservées à la secrétaire.
        $this->exigerRole([Utilisateur::ROLE_SECRETAIRE]);

        switch ($action) {
            case 'index':
                $this->lister();
                break;
            case 'fiche':
                $this->fiche();
                break;
            case 'nouveau':
                $this->afficherFormulaire(0, $this->saisieVide(), []);
                break;
            case 'creer':
                $this->creer();
                break;
            case 'modifier':
                $this->modifier();
                break;
            case 'enregistrer':
                $this->enregistrer();
                break;
            case 'changerEtat':
                $this->changerEtat();
                break;
            case 'ajouterEquipe':
                $this->ajouterEquipe();
                break;
            case 'retirerEquipe':
                $this->retirerEquipe();
                break;
            case 'exporter':
                $this->exporter();
                break;
            default:
                $this->afficherErreur(404, 'Cette page n\'existe pas.');
        }
    }

    private function lister(): void
    {
        $recherche = trim($_GET['recherche'] ?? '');
        $categorieId = (int) ($_GET['categorie'] ?? 0);

        $this->afficher('licencies/liste', [
            'titre' => 'Licenciés',
            'licencies' => $this->depotLicencie->lister($this->saisonId, $recherche, $categorieId),
            'categories' => $this->depotCategorie->lister(),
            'recherche' => $recherche,
            'categorieId' => $categorieId,
        ]);
    }

    private function fiche(): void
    {
        $licencie = $this->trouverOuErreur((int) ($_GET['id'] ?? 0));

        $equipesDuJoueur = $this->depotEquipe->listerPourJoueur($licencie->getId());
        $identifiantsDuJoueur = [];
        foreach ($equipesDuJoueur as $equipe) {
            $identifiantsDuJoueur[] = $equipe->getId();
        }

        // On ne propose que les équipes de la saison dont il ne fait pas encore partie.
        $equipesDisponibles = [];
        foreach ($this->depotEquipe->listerPourSaison($this->saisonId) as $equipe) {
            if (!in_array($equipe->getId(), $identifiantsDuJoueur, true)) {
                $equipesDisponibles[] = $equipe;
            }
        }

        $this->afficher('licencies/fiche', [
            'titre' => 'Fiche de ' . $licencie->getNomComplet(),
            'licencie' => $licencie,
            'equipesDuJoueur' => $equipesDuJoueur,
            'equipesDisponibles' => $equipesDisponibles,
        ]);
    }

    // Rattache le licencié à une équipe : il pourra ensuite être convoqué par l'éducateur.
    private function ajouterEquipe(): void
    {
        $this->verifierFormulaire();

        $licencie = $this->trouverOuErreur((int) ($_POST['id'] ?? 0));
        $equipeId = (int) ($_POST['equipe_id'] ?? 0);

        // L'équipe doit faire partie de celles de la saison en cours.
        $equipeTrouvee = false;
        foreach ($this->depotEquipe->listerPourSaison($this->saisonId) as $equipe) {
            if ($equipe->getId() === $equipeId) {
                $equipeTrouvee = true;
            }
        }

        if ($equipeTrouvee) {
            $this->depotEquipe->ajouterJoueur($equipeId, $licencie->getId());
            $this->definirMessage('succes', 'Le licencié a été ajouté à l\'équipe.');
        } else {
            $this->definirMessage('erreur', 'Cette équipe n\'existe pas pour la saison en cours.');
        }
        $this->rediriger('licencies', 'fiche', ['id' => $licencie->getId()]);
    }

    private function retirerEquipe(): void
    {
        $this->verifierFormulaire();

        $licencie = $this->trouverOuErreur((int) ($_POST['id'] ?? 0));
        $equipeId = (int) ($_POST['equipe_id'] ?? 0);

        $this->depotEquipe->retirerJoueur($equipeId, $licencie->getId());
        $this->depotConvocation->supprimerPourJoueurEtEquipe($licencie->getId(), $equipeId);

        $this->definirMessage('succes', 'Le licencié a été retiré de l\'équipe.');
        $this->rediriger('licencies', 'fiche', ['id' => $licencie->getId()]);
    }

    private function creer(): void
    {
        $this->verifierFormulaire();

        $saisie = $this->lireSaisie();
        $licencie = $this->creerLicencieDepuisSaisie(0, $saisie);

        // Deux niveaux de contrôle : les règles de l'objet (Modèle), puis celles qui demandent la base.
        $erreurs = array_merge($licencie->valider(), $this->verifierAvecLaBase($licencie));
        if ($erreurs !== []) {
            $this->afficherFormulaire(0, $saisie, $erreurs);
            return;
        }

        // Mot de passe provisoire aléatoire : le licencié devra le changer à sa première connexion.
        $motDePasseProvisoire = bin2hex(random_bytes(6));
        $id = $this->depotLicencie->creer(
            $licencie,
            password_hash($motDePasseProvisoire, PASSWORD_DEFAULT),
            $this->saisonId
        );

        $this->definirMessage(
            'succes',
            'Licencié ajouté. Mot de passe provisoire à lui transmettre : ' . $motDePasseProvisoire
        );
        $this->rediriger('licencies', 'fiche', ['id' => $id]);
    }

    private function modifier(): void
    {
        $licencie = $this->trouverOuErreur((int) ($_GET['id'] ?? 0));

        // Le formulaire est pré-rempli avec les valeurs actuelles.
        $saisie = [
            'prenom' => $licencie->getPrenom(),
            'nom' => $licencie->getNom(),
            'email' => $licencie->getEmail(),
            'telephone' => (string) $licencie->getTelephone(),
            'num_licence' => (string) $licencie->getNumLicence(),
            'date_naissance' => (string) $licencie->getDateNaissance(),
            'categorie' => (int) $licencie->getCategorieId(),
        ];
        $this->afficherFormulaire($licencie->getId(), $saisie, []);
    }

    private function enregistrer(): void
    {
        $this->verifierFormulaire();

        $id = $this->trouverOuErreur((int) ($_POST['id'] ?? 0))->getId();

        $saisie = $this->lireSaisie();
        $licencie = $this->creerLicencieDepuisSaisie($id, $saisie);

        $erreurs = array_merge($licencie->valider(), $this->verifierAvecLaBase($licencie));
        if ($erreurs !== []) {
            $this->afficherFormulaire($id, $saisie, $erreurs);
            return;
        }

        $this->depotLicencie->modifier($licencie);

        $this->definirMessage('succes', 'Les informations du licencié ont été modifiées.');
        $this->rediriger('licencies', 'fiche', ['id' => $id]);
    }

    private function changerEtat(): void
    {
        $this->verifierFormulaire();

        $licencie = $this->trouverOuErreur((int) ($_POST['id'] ?? 0));
        $nouvelEtat = !$licencie->estActif();
        $this->depotLicencie->changerEtat($licencie->getId(), $nouvelEtat);

        $this->definirMessage('succes', $nouvelEtat ? 'Le compte a été réactivé.' : 'Le compte a été désactivé.');
        $this->rediriger('licencies', 'fiche', ['id' => $licencie->getId()]);
    }

    // Télécharge la liste filtrée au format CSV (ouvrable dans un tableur).
    private function exporter(): void
    {
        $recherche = trim($_GET['recherche'] ?? '');
        $categorieId = (int) ($_GET['categorie'] ?? 0);
        $licencies = $this->depotLicencie->lister($this->saisonId, $recherche, $categorieId);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="licencies.csv"');

        $sortie = fopen('php://output', 'w');
        fputcsv($sortie, ['Nom', 'Prénom', 'Catégorie', 'N° de licence', 'E-mail', 'Téléphone', 'Compte', 'Cotisation'], ';');
        foreach ($licencies as $licencie) {
            $cotisation = $licencie->getCotisation();
            fputcsv($sortie, [
                $licencie->getNom(),
                $licencie->getPrenom(),
                $licencie->getCategorie(),
                $licencie->getNumLicence(),
                $licencie->getEmail(),
                $licencie->getTelephone(),
                $licencie->estActif() ? 'Actif' : 'Inactif',
                $cotisation === null ? 'Non renseignée' : $cotisation->getLibelleStatut(),
            ], ';');
        }
        fclose($sortie);
        exit;
    }

    // ---------- Méthodes utilitaires du contrôleur ----------

    private function trouverOuErreur(int $id): Licencie
    {
        $licencie = $this->depotLicencie->trouver($id, $this->saisonId);
        if ($licencie === null) {
            $this->afficherErreur(404, 'Ce licencié n\'existe pas.');
        }
        return $licencie;
    }

    private function afficherFormulaire(int $id, array $saisie, array $erreurs): void
    {
        $this->afficher('licencies/formulaire', [
            'titre' => $id === 0 ? 'Ajouter un licencié' : 'Modifier un licencié',
            'id' => $id,
            'saisie' => $saisie,
            'erreurs' => $erreurs,
            'categories' => $this->depotCategorie->lister(),
        ]);
    }

    private function saisieVide(): array
    {
        return [
            'prenom' => '',
            'nom' => '',
            'email' => '',
            'telephone' => '',
            'num_licence' => '',
            'date_naissance' => '',
            'categorie' => 0,
        ];
    }

    // Récupère les champs du formulaire en retirant les espaces inutiles.
    private function lireSaisie(): array
    {
        return [
            'prenom' => trim($_POST['prenom'] ?? ''),
            'nom' => trim($_POST['nom'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
            'telephone' => trim($_POST['telephone'] ?? ''),
            'num_licence' => trim($_POST['num_licence'] ?? ''),
            'date_naissance' => trim($_POST['date_naissance'] ?? ''),
            'categorie' => (int) ($_POST['categorie'] ?? 0),
        ];
    }

    // Contrôles que l'objet Licencie ne peut pas faire seul, car ils demandent une requête SQL.
    // Les règles de format sont dans Licencie::valider().
    private function verifierAvecLaBase(Licencie $licencie): array
    {
        $erreurs = [];

        if ($this->depotLicencie->emailExiste($licencie->getEmail(), $licencie->getId())) {
            $erreurs[] = 'Un compte existe déjà avec cette adresse e-mail.';
        }
        if ($licencie->getNumLicence() !== null
            && $this->depotLicencie->numLicenceExiste($licencie->getNumLicence(), $licencie->getId())) {
            $erreurs[] = 'Ce numéro de licence est déjà attribué.';
        }
        if ($licencie->getCategorieId() !== null
            && $this->depotCategorie->trouver($licencie->getCategorieId()) === null) {
            $erreurs[] = 'Cette catégorie n\'existe pas.';
        }

        return $erreurs;
    }

    // Construit l'objet Licencie à partir de la saisie. Les champs facultatifs vides deviennent NULL.
    private function creerLicencieDepuisSaisie(int $id, array $saisie): Licencie
    {
        $licencie = new Licencie($id, $saisie['prenom'], $saisie['nom'], $saisie['email']);
        $licencie->setTelephone($saisie['telephone'] === '' ? null : $saisie['telephone']);
        $licencie->setNumLicence($saisie['num_licence'] === '' ? null : $saisie['num_licence']);
        $licencie->setDateNaissance($saisie['date_naissance'] === '' ? null : $saisie['date_naissance']);
        $licencie->setCategorie($saisie['categorie'] > 0 ? $saisie['categorie'] : null, null);

        return $licencie;
    }
}
