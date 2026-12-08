-- Jeu d'essai. À importer après schema.sql.
-- Tous les comptes ont le même mot de passe de test, indiqué dans le README.
USE m2l_bts;

INSERT INTO categories (id_categories, code_categories, libelle_categories) VALUES
    (1, 'U13', 'Moins de 13 ans'),
    (2, 'U15', 'Moins de 15 ans'),
    (3, 'U17', 'Moins de 17 ans'),
    (4, 'SEN', 'Seniors');

-- La saison couvre la date d'import pour que l'application ait une saison en cours.
INSERT INTO saisons (id_saisons, libelle_saisons, date_debut, date_fin) VALUES
    (1, 'Saison en cours', DATE_SUB(CURDATE(), INTERVAL 3 MONTH), DATE_ADD(CURDATE(), INTERVAL 9 MONTH));

INSERT INTO utilisateurs
    (id_utilisateurs, prenom, nom_utilisateurs, email, mdp_hash, role, telephone, num_licence, date_naissance, categorie_id)
VALUES
    (1, 'Claire', 'Dumont', 'secretaire@asnl.test', '$2y$10$DRU.3s/K/RElQFjKCG0GQOr0CDANP.zONfd6yR8gU6U8Z6lXOTu9.', 'secretaire', NULL, NULL, NULL, NULL),
    (2, 'Karim', 'Benali', 'educateur@asnl.test', '$2y$10$DRU.3s/K/RElQFjKCG0GQOr0CDANP.zONfd6yR8gU6U8Z6lXOTu9.', 'educateur', NULL, NULL, NULL, NULL),
    (3, 'Lucas', 'Martin', 'lucas.martin@asnl.test', '$2y$10$DRU.3s/K/RElQFjKCG0GQOr0CDANP.zONfd6yR8gU6U8Z6lXOTu9.', 'licencie', '0601020304', 'LIC-0001', '2012-03-14', 2),
    (4, 'Emma', 'Petit', 'emma.petit@asnl.test', '$2y$10$DRU.3s/K/RElQFjKCG0GQOr0CDANP.zONfd6yR8gU6U8Z6lXOTu9.', 'licencie', '0605060708', 'LIC-0002', '2012-09-02', 2),
    (5, 'Noah', 'Leroy', 'noah.leroy@asnl.test', '$2y$10$DRU.3s/K/RElQFjKCG0GQOr0CDANP.zONfd6yR8gU6U8Z6lXOTu9.', 'licencie', NULL, 'LIC-0003', '2011-11-23', 2),
    (6, 'Jade', 'Moreau', 'jade.moreau@asnl.test', '$2y$10$DRU.3s/K/RElQFjKCG0GQOr0CDANP.zONfd6yR8gU6U8Z6lXOTu9.', 'licencie', '0611121314', NULL, '2010-05-30', 3);

INSERT INTO cotisations (utilisateur_id, saison_id, montant_du, statut_cotisations) VALUES
    (3, 1, 120.00, 'payee'),
    (4, 1, 120.00, 'a_payer'),
    (5, 1, 120.00, 'en_retard'),
    (6, 1, 140.00, 'a_payer');

INSERT INTO equipes (id_equipes, nom_equipes, categorie_id, educateur_id, saison_id) VALUES
    (1, 'U15 A', 2, 2, 1),
    (2, 'U17 A', 3, NULL, 1);

INSERT INTO equipes_joueurs (equipe_id, joueur_id) VALUES
    (1, 3), (1, 4), (1, 5), (2, 6);

-- Les matchs sont placés dans le futur par rapport à la date d'import.
INSERT INTO matchs (id_matchs, equipe_id, date_heure, adversaire, lieu, domicile) VALUES
    (1, 1, DATE_ADD(NOW(), INTERVAL 5 DAY), 'FC Metz', 'Stade Marcel-Picot, Tomblaine', 1),
    (2, 1, DATE_ADD(NOW(), INTERVAL 12 DAY), 'SAS Épinal', 'Stade de la Colombière, Épinal', 0),
    (3, 2, DATE_ADD(NOW(), INTERVAL 6 DAY), 'US Raon', 'Stade Marcel-Picot, Tomblaine', 1);

INSERT INTO convocations (match_id, joueur_id, statut_reponse) VALUES
    (1, 3, 'en_attente'),
    (1, 4, 'present');
