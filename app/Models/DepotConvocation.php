<?php
class DepotConvocation extends Depot
{
    // Convocations d'un match, rangées par identifiant de joueur : [idJoueur => Convocation].
    public function listerPourRencontre(int $rencontreId): array
    {
        $requete = $this->connexion->prepare(
            'SELECT id_convocations, match_id, joueur_id, statut_reponse
             FROM convocations
             WHERE match_id = :match'
        );
        $requete->execute(['match' => $rencontreId]);

        $convocations = [];
        foreach ($requete->fetchAll() as $ligne) {
            $convocations[(int) $ligne['joueur_id']] = new Convocation(
                (int) $ligne['id_convocations'],
                (int) $ligne['match_id'],
                (int) $ligne['joueur_id'],
                $ligne['statut_reponse']
            );
        }
        return $convocations;
    }

    // Convocations d'un joueur pour les matchs à venir, chacune avec son objet Rencontre.
    public function listerPourJoueur(int $joueurId): array
    {
        $requete = $this->connexion->prepare(
            'SELECT c.id_convocations, c.match_id, c.joueur_id, c.statut_reponse,
                    m.equipe_id, e.nom_equipes, m.date_heure, m.adversaire, m.lieu, m.domicile
             FROM convocations c
             INNER JOIN matchs m ON m.id_matchs = c.match_id
             INNER JOIN equipes e ON e.id_equipes = m.equipe_id
             WHERE c.joueur_id = :joueur AND m.date_heure >= NOW()
             ORDER BY m.date_heure'
        );
        $requete->execute(['joueur' => $joueurId]);

        $convocations = [];
        foreach ($requete->fetchAll() as $ligne) {
            $convocation = new Convocation(
                (int) $ligne['id_convocations'],
                (int) $ligne['match_id'],
                (int) $ligne['joueur_id'],
                $ligne['statut_reponse']
            );
            $convocation->setRencontre(new Rencontre(
                (int) $ligne['match_id'],
                (int) $ligne['equipe_id'],
                $ligne['nom_equipes'],
                $ligne['date_heure'],
                $ligne['adversaire'],
                $ligne['lieu'],
                (bool) $ligne['domicile']
            ));
            $convocations[] = $convocation;
        }
        return $convocations;
    }

    public function creer(int $rencontreId, int $joueurId): void
    {
        // INSERT IGNORE : si le joueur est déjà convoqué (clé unique), la requête ne fait rien.
        $requete = $this->connexion->prepare(
            "INSERT IGNORE INTO convocations (match_id, joueur_id, statut_reponse)
             VALUES (:match, :joueur, 'en_attente')"
        );
        $requete->execute(['match' => $rencontreId, 'joueur' => $joueurId]);
    }

    public function supprimer(int $rencontreId, int $joueurId): void
    {
        $requete = $this->connexion->prepare(
            'DELETE FROM convocations WHERE match_id = :match AND joueur_id = :joueur'
        );
        $requete->execute(['match' => $rencontreId, 'joueur' => $joueurId]);
    }

    // Quand un joueur quitte une équipe, ses convocations aux prochains matchs de cette équipe sont retirées.
    // Les convocations des matchs passés sont gardées pour l'historique.
    public function supprimerPourJoueurEtEquipe(int $joueurId, int $equipeId): void
    {
        $requete = $this->connexion->prepare(
            'DELETE c FROM convocations c
             INNER JOIN matchs m ON m.id_matchs = c.match_id
             WHERE c.joueur_id = :joueur AND m.equipe_id = :equipe AND m.date_heure >= NOW()'
        );
        $requete->execute(['joueur' => $joueurId, 'equipe' => $equipeId]);
    }

    // Le joueur répond à SA convocation : la condition sur joueur_id empêche de répondre pour un autre.
    // Retourne true si une convocation a bien été trouvée.
    public function repondre(int $convocationId, int $joueurId, string $statut): bool
    {
        $requete = $this->connexion->prepare(
            'SELECT COUNT(*) FROM convocations WHERE id_convocations = :id AND joueur_id = :joueur'
        );
        $requete->execute(['id' => $convocationId, 'joueur' => $joueurId]);
        if ((int) $requete->fetchColumn() === 0) {
            return false;
        }

        $requete = $this->connexion->prepare(
            'UPDATE convocations SET statut_reponse = :statut WHERE id_convocations = :id AND joueur_id = :joueur'
        );
        $requete->execute(['statut' => $statut, 'id' => $convocationId, 'joueur' => $joueurId]);

        return true;
    }
}
