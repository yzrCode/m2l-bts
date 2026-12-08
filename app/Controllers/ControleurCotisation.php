<?php
// Suivi des cotisations de la saison en cours par la secrétaire.
class ControleurCotisation extends Controleur
{
    public function executer(string $action): void
    {
        $this->exigerRole([Utilisateur::ROLE_SECRETAIRE]);

        switch ($action) {
            case 'index':
                $this->lister();
                break;
            case 'enregistrer':
                $this->enregistrer();
                break;
            default:
                $this->afficherErreur(404, 'Cette page n\'existe pas.');
        }
    }

    private function lister(): void
    {
        $connexion = BaseDeDonnees::obtenirConnexion();
        $saison = (new DepotSaison($connexion))->trouverEnCours();
        $saisonId = $saison === null ? 0 : $saison->getId();

        $this->afficher('cotisations/liste', [
            'titre' => 'Cotisations',
            'saison' => $saison,
            'licencies' => (new DepotLicencie($connexion))->lister($saisonId),
            'statuts' => Cotisation::LIBELLES_STATUTS,
            'montantParDefaut' => Cotisation::MONTANT_PAR_DEFAUT,
        ]);
    }

    private function enregistrer(): void
    {
        $this->verifierFormulaire();

        $connexion = BaseDeDonnees::obtenirConnexion();
        $saisonId = (new DepotSaison($connexion))->idEnCours();
        if ($saisonId === 0) {
            $this->definirMessage('erreur', 'Aucune saison n\'est en cours : la cotisation ne peut pas être enregistrée.');
            $this->rediriger('cotisations');
        }

        $licencieId = (int) ($_POST['licencie_id'] ?? 0);
        // La virgule est acceptée comme séparateur décimal (120,50).
        $montant = str_replace(',', '.', trim($_POST['montant'] ?? ''));
        $statut = $_POST['statut'] ?? '';

        $licencie = (new DepotLicencie($connexion))->trouver($licencieId, $saisonId);

        if ($licencie === null) {
            $this->definirMessage('erreur', 'Ce licencié n\'existe pas.');
        } elseif (!is_numeric($montant) || (float) $montant < 0 || (float) $montant > 9999) {
            $this->definirMessage('erreur', 'Le montant doit être un nombre entre 0 et 9999.');
        } elseif (!Cotisation::statutValide($statut)) {
            $this->definirMessage('erreur', 'Le statut choisi n\'est pas valide.');
        } else {
            (new DepotCotisation($connexion))->enregistrer($licencieId, $saisonId, (float) $montant, $statut);
            $this->definirMessage('succes', 'Cotisation de ' . $licencie->getNomComplet() . ' enregistrée.');
        }

        $this->rediriger('cotisations');
    }
}
