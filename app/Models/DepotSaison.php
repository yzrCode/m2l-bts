<?php
class DepotSaison extends Depot
{
    // La saison en cours est celle dont les dates encadrent la date du jour.
    public function trouverEnCours(): ?Saison
    {
        $requete = $this->connexion->query(
            'SELECT id_saisons, libelle_saisons, date_debut, date_fin
             FROM saisons
             WHERE CURDATE() BETWEEN date_debut AND date_fin
             ORDER BY date_debut DESC
             LIMIT 1'
        );
        $ligne = $requete->fetch();

        if ($ligne === false) {
            return null;
        }

        return new Saison(
            (int) $ligne['id_saisons'],
            $ligne['libelle_saisons'],
            $ligne['date_debut'],
            $ligne['date_fin']
        );
    }

    // Identifiant de la saison en cours, ou 0 s'il n'y en a pas.
    public function idEnCours(): int
    {
        $saison = $this->trouverEnCours();

        return $saison === null ? 0 : $saison->getId();
    }
}
