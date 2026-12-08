<?php
// Requêtes sur la table "matchs".
class DepotRencontre extends Depot
{
    private const SELECTION =
        'SELECT m.id_matchs, m.equipe_id, e.nom_equipes, m.date_heure, m.adversaire, m.lieu, m.domicile
         FROM matchs m
         INNER JOIN equipes e ON e.id_equipes = m.equipe_id';

    // Prochains matchs du club, affichés sur la page d'accueil publique.
    public function listerAVenir(int $nombre): array
    {
        $requete = $this->connexion->prepare(
            self::SELECTION . ' WHERE m.date_heure >= NOW() ORDER BY m.date_heure LIMIT ' . (int) $nombre
        );
        $requete->execute();

        return $this->creerObjets($requete->fetchAll());
    }

    // Prochains matchs des équipes d'un éducateur, avec le nombre de joueurs déjà convoqués.
    public function listerAVenirPourEducateur(int $educateurId): array
    {
        $requete = $this->connexion->prepare(
            self::SELECTION . ' WHERE e.educateur_id = :educateur AND m.date_heure >= NOW() ORDER BY m.date_heure'
        );
        $requete->execute(['educateur' => $educateurId]);
        $rencontres = $this->creerObjets($requete->fetchAll());

        $compter = $this->connexion->prepare('SELECT COUNT(*) FROM convocations WHERE match_id = :match');
        foreach ($rencontres as $rencontre) {
            $compter->execute(['match' => $rencontre->getId()]);
            $rencontre->setNombreConvoques((int) $compter->fetchColumn());
        }
        return $rencontres;
    }

    // Retourne le match seulement s'il concerne une équipe de cet éducateur.
    // Un éducateur ne peut donc pas gérer les convocations d'une autre équipe en changeant l'id dans l'URL.
    public function trouverPourEducateur(int $id, int $educateurId): ?Rencontre
    {
        $requete = $this->connexion->prepare(
            self::SELECTION . ' WHERE m.id_matchs = :id AND e.educateur_id = :educateur'
        );
        $requete->execute(['id' => $id, 'educateur' => $educateurId]);
        $ligne = $requete->fetch();

        if ($ligne === false) {
            return null;
        }
        return $this->creerObjet($ligne);
    }

    private function creerObjets(array $lignes): array
    {
        $rencontres = [];
        foreach ($lignes as $ligne) {
            $rencontres[] = $this->creerObjet($ligne);
        }
        return $rencontres;
    }

    private function creerObjet(array $ligne): Rencontre
    {
        return new Rencontre(
            (int) $ligne['id_matchs'],
            (int) $ligne['equipe_id'],
            $ligne['nom_equipes'],
            $ligne['date_heure'],
            $ligne['adversaire'],
            $ligne['lieu'],
            (bool) $ligne['domicile']
        );
    }
}
