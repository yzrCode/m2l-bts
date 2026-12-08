<?php
// Page publique du club, visible sans être connecté.
class ControleurAccueil extends Controleur
{
    public function executer(string $action): void
    {
        switch ($action) {
            case 'index':
                $this->index();
                break;
            default:
                $this->afficherErreur(404, 'Cette page n\'existe pas.');
        }
    }

    private function index(): void
    {
        $depotRencontre = new DepotRencontre(BaseDeDonnees::obtenirConnexion());

        $this->afficher('accueil', [
            'titre' => 'Accueil',
            'rencontres' => $depotRencontre->listerAVenir(5),
        ], 'public');
    }
}
