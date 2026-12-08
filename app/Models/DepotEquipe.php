<?php
class DepotEquipe extends Depot
{
    // Chaque équipe est lue avec sa catégorie et son nombre de joueurs.
    private const SELECTION =
        'SELECT e.id_equipes, e.nom_equipes, cat.code_categories, COUNT(ej.joueur_id) AS nombre_joueurs
         FROM equipes e
         INNER JOIN categories cat ON cat.id_categories = e.categorie_id
         LEFT JOIN equipes_joueurs ej ON ej.equipe_id = e.id_equipes';

    private const REGROUPEMENT =
        ' GROUP BY e.id_equipes, e.nom_equipes, cat.code_categories ORDER BY e.nom_equipes';

    // Équipes entraînées par un éducateur.
    public function listerPourEducateur(int $educateurId): array
    {
        $requete = $this->connexion->prepare(
            self::SELECTION . ' WHERE e.educateur_id = :educateur' . self::REGROUPEMENT
        );
        $requete->execute(['educateur' => $educateurId]);

        return $this->creerObjets($requete->fetchAll());
    }

    // Toutes les équipes d'une saison.
    public function listerPourSaison(int $saisonId): array
    {
        $requete = $this->connexion->prepare(
            self::SELECTION . ' WHERE e.saison_id = :saison' . self::REGROUPEMENT
        );
        $requete->execute(['saison' => $saisonId]);

        return $this->creerObjets($requete->fetchAll());
    }

    // Équipes dont un joueur fait partie.
    public function listerPourJoueur(int $joueurId): array
    {
        $requete = $this->connexion->prepare(
            self::SELECTION . '
             WHERE e.id_equipes IN (SELECT equipe_id FROM equipes_joueurs WHERE joueur_id = :joueur)'
            . self::REGROUPEMENT
        );
        $requete->execute(['joueur' => $joueurId]);

        return $this->creerObjets($requete->fetchAll());
    }

    public function ajouterJoueur(int $equipeId, int $joueurId): void
    {
        // INSERT IGNORE : si le joueur est déjà dans l'équipe (clé primaire), la requête ne fait rien.
        $requete = $this->connexion->prepare(
            'INSERT IGNORE INTO equipes_joueurs (equipe_id, joueur_id) VALUES (:equipe, :joueur)'
        );
        $requete->execute(['equipe' => $equipeId, 'joueur' => $joueurId]);
    }

    public function retirerJoueur(int $equipeId, int $joueurId): void
    {
        $requete = $this->connexion->prepare(
            'DELETE FROM equipes_joueurs WHERE equipe_id = :equipe AND joueur_id = :joueur'
        );
        $requete->execute(['equipe' => $equipeId, 'joueur' => $joueurId]);
    }

    private function creerObjets(array $lignes): array
    {
        $equipes = [];
        foreach ($lignes as $ligne) {
            $equipes[] = new Equipe(
                (int) $ligne['id_equipes'],
                $ligne['nom_equipes'],
                $ligne['code_categories'],
                (int) $ligne['nombre_joueurs']
            );
        }
        return $equipes;
    }
}
