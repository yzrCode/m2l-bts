<?php
// Requêtes liées à la connexion des membres (table "utilisateurs").
class DepotUtilisateur extends Depot
{
    public const NOMBRE_MAX_ECHECS = 5;
    public const MINUTES_DE_BLOCAGE = 5;

    public function trouverParEmail(string $email): ?Utilisateur
    {
        $requete = $this->connexion->prepare(
            'SELECT id_utilisateurs, prenom, nom_utilisateurs, email, role, actif, doit_changer_mot_de_passe
             FROM utilisateurs
             WHERE email = :email'
        );
        $requete->execute(['email' => $email]);
        $ligne = $requete->fetch();

        if ($ligne === false) {
            return null;
        }
        return $this->creerObjet($ligne);
    }

    // Relit le compte du membre connecté à partir de l'identifiant gardé en session.
    public function trouver(int $id): ?Utilisateur
    {
        $requete = $this->connexion->prepare(
            'SELECT id_utilisateurs, prenom, nom_utilisateurs, email, role, actif, doit_changer_mot_de_passe
             FROM utilisateurs
             WHERE id_utilisateurs = :id'
        );
        $requete->execute(['id' => $id]);
        $ligne = $requete->fetch();

        if ($ligne === false) {
            return null;
        }
        return $this->creerObjet($ligne);
    }

    private function creerObjet(array $ligne): Utilisateur
    {
        return new Utilisateur(
            (int) $ligne['id_utilisateurs'],
            $ligne['prenom'],
            $ligne['nom_utilisateurs'],
            $ligne['email'],
            $ligne['role'],
            (bool) $ligne['actif'],
            (bool) $ligne['doit_changer_mot_de_passe']
        );
    }

    // Le mot de passe haché n'est pas stocké dans l'objet Utilisateur : on ne le lit que pour le vérifier.
    public function lireMotDePasseHache(int $id): string
    {
        $requete = $this->connexion->prepare('SELECT mdp_hash FROM utilisateurs WHERE id_utilisateurs = :id');
        $requete->execute(['id' => $id]);

        return (string) $requete->fetchColumn();
    }

    public function changerMotDePasse(int $id, string $motDePasseHache): void
    {
        $requete = $this->connexion->prepare(
            'UPDATE utilisateurs
             SET mdp_hash = :hash, doit_changer_mot_de_passe = 0
             WHERE id_utilisateurs = :id'
        );
        $requete->execute(['hash' => $motDePasseHache, 'id' => $id]);
    }

    // --- Protection contre les essais répétés de mots de passe ---
    // Le compteur est enregistré en base : il ne dépend donc pas du navigateur utilisé.

    public function estBloque(int $id): bool
    {
        $requete = $this->connexion->prepare(
            'SELECT COUNT(*) FROM utilisateurs WHERE id_utilisateurs = :id AND bloque_jusqua > NOW()'
        );
        $requete->execute(['id' => $id]);

        return (int) $requete->fetchColumn() > 0;
    }

    public function enregistrerEchec(int $id): void
    {
        $requete = $this->connexion->prepare(
            'UPDATE utilisateurs SET tentatives_connexion = tentatives_connexion + 1 WHERE id_utilisateurs = :id'
        );
        $requete->execute(['id' => $id]);

        // Au bout de 5 échecs, le compte est bloqué 5 minutes et le compteur repart de zéro.
        $requete = $this->connexion->prepare(
            'UPDATE utilisateurs
             SET bloque_jusqua = DATE_ADD(NOW(), INTERVAL ' . self::MINUTES_DE_BLOCAGE . ' MINUTE),
                 tentatives_connexion = 0
             WHERE id_utilisateurs = :id AND tentatives_connexion >= ' . self::NOMBRE_MAX_ECHECS
        );
        $requete->execute(['id' => $id]);
    }

    public function reinitialiserEchecs(int $id): void
    {
        $requete = $this->connexion->prepare(
            'UPDATE utilisateurs SET tentatives_connexion = 0, bloque_jusqua = NULL WHERE id_utilisateurs = :id'
        );
        $requete->execute(['id' => $id]);
    }
}
