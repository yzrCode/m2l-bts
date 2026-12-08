<?php
// Requêtes sur les licenciés : des lignes de "utilisateurs" dont le rôle vaut "licencie".
class DepotLicencie extends Depot
{
    // Colonnes lues à chaque fois, avec la catégorie et la cotisation de la saison demandée.
    private const SELECTION =
        'SELECT u.id_utilisateurs, u.prenom, u.nom_utilisateurs, u.email, u.actif,
                u.telephone, u.num_licence, u.date_naissance, u.categorie_id,
                cat.code_categories,
                c.id_cotisations, c.saison_id, c.montant_du, c.statut_cotisations
         FROM utilisateurs u
         LEFT JOIN categories cat ON cat.id_categories = u.categorie_id
         LEFT JOIN cotisations c ON c.utilisateur_id = u.id_utilisateurs AND c.saison_id = :saison';

    // Liste des licenciés, filtrée par un texte de recherche et/ou une catégorie.
    // $saisonId vaut 0 s'il n'y a pas de saison en cours : aucune cotisation n'est alors trouvée.
    public function lister(int $saisonId, string $recherche = '', int $categorieId = 0): array
    {
        $sql = self::SELECTION . " WHERE u.role = 'licencie'";
        $parametres = ['saison' => $saisonId];

        if ($recherche !== '') {
            $sql .= ' AND (u.nom_utilisateurs LIKE :nom OR u.prenom LIKE :prenom OR u.num_licence LIKE :licence)';
            $parametres['nom'] = '%' . $recherche . '%';
            $parametres['prenom'] = '%' . $recherche . '%';
            $parametres['licence'] = '%' . $recherche . '%';
        }
        if ($categorieId > 0) {
            $sql .= ' AND u.categorie_id = :categorie';
            $parametres['categorie'] = $categorieId;
        }
        $sql .= ' ORDER BY u.nom_utilisateurs, u.prenom';

        $requete = $this->connexion->prepare($sql);
        $requete->execute($parametres);

        return $this->creerObjets($requete->fetchAll());
    }

    // Joueurs actifs d'une équipe (pour les convocations).
    public function listerParEquipe(int $equipeId, int $saisonId): array
    {
        $requete = $this->connexion->prepare(
            self::SELECTION . "
             INNER JOIN equipes_joueurs ej ON ej.joueur_id = u.id_utilisateurs
             WHERE ej.equipe_id = :equipe AND u.role = 'licencie' AND u.actif = 1
             ORDER BY u.nom_utilisateurs, u.prenom"
        );
        $requete->execute(['saison' => $saisonId, 'equipe' => $equipeId]);

        return $this->creerObjets($requete->fetchAll());
    }

    public function trouver(int $id, int $saisonId): ?Licencie
    {
        $requete = $this->connexion->prepare(
            self::SELECTION . " WHERE u.id_utilisateurs = :id AND u.role = 'licencie'"
        );
        $requete->execute(['saison' => $saisonId, 'id' => $id]);
        $ligne = $requete->fetch();

        if ($ligne === false) {
            return null;
        }
        return $this->creerObjet($ligne);
    }

    public function compterActifs(): int
    {
        $requete = $this->connexion->query(
            "SELECT COUNT(*) FROM utilisateurs WHERE role = 'licencie' AND actif = 1"
        );

        return (int) $requete->fetchColumn();
    }

    // L'e-mail sert d'identifiant de connexion : il doit être unique.
    // $saufId permet d'ignorer le licencié que l'on est en train de modifier.
    public function emailExiste(string $email, int $saufId = 0): bool
    {
        $requete = $this->connexion->prepare(
            'SELECT COUNT(*) FROM utilisateurs WHERE email = :email AND id_utilisateurs <> :id'
        );
        $requete->execute(['email' => $email, 'id' => $saufId]);

        return (int) $requete->fetchColumn() > 0;
    }

    public function numLicenceExiste(string $numLicence, int $saufId = 0): bool
    {
        $requete = $this->connexion->prepare(
            'SELECT COUNT(*) FROM utilisateurs WHERE num_licence = :numero AND id_utilisateurs <> :id'
        );
        $requete->execute(['numero' => $numLicence, 'id' => $saufId]);

        return (int) $requete->fetchColumn() > 0;
    }

    // Crée le compte et sa cotisation de la saison en cours.
    // Transaction : soit les deux INSERT réussissent, soit aucun n'est conservé.
    public function creer(Licencie $licencie, string $motDePasseHache, int $saisonId): int
    {
        $this->connexion->beginTransaction();

        try {
            $requete = $this->connexion->prepare(
                "INSERT INTO utilisateurs
                    (prenom, nom_utilisateurs, email, mdp_hash, role, doit_changer_mot_de_passe,
                     telephone, num_licence, date_naissance, categorie_id)
                 VALUES
                    (:prenom, :nom, :email, :hash, 'licencie', 1,
                     :telephone, :licence, :naissance, :categorie)"
            );
            $requete->execute([
                'prenom' => $licencie->getPrenom(),
                'nom' => $licencie->getNom(),
                'email' => $licencie->getEmail(),
                'hash' => $motDePasseHache,
                'telephone' => $licencie->getTelephone(),
                'licence' => $licencie->getNumLicence(),
                'naissance' => $licencie->getDateNaissance(),
                'categorie' => $licencie->getCategorieId(),
            ]);
            $id = (int) $this->connexion->lastInsertId();

            if ($saisonId > 0) {
                $requete = $this->connexion->prepare(
                    'INSERT INTO cotisations (utilisateur_id, saison_id, montant_du, statut_cotisations)
                     VALUES (:utilisateur, :saison, :montant, :statut)'
                );
                $requete->execute([
                    'utilisateur' => $id,
                    'saison' => $saisonId,
                    'montant' => Cotisation::MONTANT_PAR_DEFAUT,
                    'statut' => Cotisation::STATUT_A_PAYER,
                ]);
            }

            $this->connexion->commit();
            return $id;
        } catch (Exception $erreur) {
            $this->connexion->rollBack();
            throw $erreur;
        }
    }

    public function modifier(Licencie $licencie): void
    {
        $requete = $this->connexion->prepare(
            "UPDATE utilisateurs
             SET prenom = :prenom, nom_utilisateurs = :nom, email = :email, telephone = :telephone,
                 num_licence = :licence, date_naissance = :naissance, categorie_id = :categorie
             WHERE id_utilisateurs = :id AND role = 'licencie'"
        );
        $requete->execute([
            'prenom' => $licencie->getPrenom(),
            'nom' => $licencie->getNom(),
            'email' => $licencie->getEmail(),
            'telephone' => $licencie->getTelephone(),
            'licence' => $licencie->getNumLicence(),
            'naissance' => $licencie->getDateNaissance(),
            'categorie' => $licencie->getCategorieId(),
            'id' => $licencie->getId(),
        ]);
    }

    // On ne supprime jamais un licencié : on désactive son compte pour garder l'historique.
    public function changerEtat(int $id, bool $actif): void
    {
        $requete = $this->connexion->prepare(
            "UPDATE utilisateurs SET actif = :actif WHERE id_utilisateurs = :id AND role = 'licencie'"
        );
        $requete->execute(['actif' => $actif ? 1 : 0, 'id' => $id]);
    }

    private function creerObjets(array $lignes): array
    {
        $licencies = [];
        foreach ($lignes as $ligne) {
            $licencies[] = $this->creerObjet($ligne);
        }
        return $licencies;
    }

    // Transforme une ligne SQL en objet Licencie (avec sa cotisation si elle existe).
    private function creerObjet(array $ligne): Licencie
    {
        $licencie = new Licencie(
            (int) $ligne['id_utilisateurs'],
            $ligne['prenom'],
            $ligne['nom_utilisateurs'],
            $ligne['email'],
            (bool) $ligne['actif']
        );
        $licencie->setTelephone($ligne['telephone']);
        $licencie->setNumLicence($ligne['num_licence']);
        $licencie->setDateNaissance($ligne['date_naissance']);

        if ($ligne['categorie_id'] !== null) {
            $licencie->setCategorie((int) $ligne['categorie_id'], $ligne['code_categories']);
        }
        if ($ligne['id_cotisations'] !== null) {
            $licencie->setCotisation(new Cotisation(
                (int) $ligne['id_cotisations'],
                (int) $ligne['id_utilisateurs'],
                (int) $ligne['saison_id'],
                (float) $ligne['montant_du'],
                $ligne['statut_cotisations']
            ));
        }

        return $licencie;
    }
}
