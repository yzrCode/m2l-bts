-- Base de données du projet M2L (AS Nancy Lorraine) - version BTS SIO
-- À importer dans phpMyAdmin ou avec : mysql -u root < database/schema.sql

CREATE DATABASE IF NOT EXISTS m2l_bts CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE m2l_bts;

-- On supprime les tables dans l'ordre inverse des clés étrangères.
DROP TABLE IF EXISTS convocations;
DROP TABLE IF EXISTS matchs;
DROP TABLE IF EXISTS equipes_joueurs;
DROP TABLE IF EXISTS equipes;
DROP TABLE IF EXISTS cotisations;
DROP TABLE IF EXISTS utilisateurs;
DROP TABLE IF EXISTS saisons;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id_categories INT UNSIGNED NOT NULL AUTO_INCREMENT,
    code_categories VARCHAR(10) NOT NULL,
    libelle_categories VARCHAR(60) NOT NULL,
    PRIMARY KEY (id_categories),
    UNIQUE KEY categories_code_unique (code_categories)
) ENGINE=InnoDB;

CREATE TABLE saisons (
    id_saisons INT UNSIGNED NOT NULL AUTO_INCREMENT,
    libelle_saisons VARCHAR(20) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    PRIMARY KEY (id_saisons),
    UNIQUE KEY saisons_libelle_unique (libelle_saisons)
) ENGINE=InnoDB;

-- Une seule table pour tous les comptes : le rôle distingue secrétaire, éducateur et licencié.
-- Les colonnes telephone, num_licence, date_naissance et categorie_id ne servent qu'aux licenciés.
CREATE TABLE utilisateurs (
    id_utilisateurs INT UNSIGNED NOT NULL AUTO_INCREMENT,
    prenom VARCHAR(60) NOT NULL,
    nom_utilisateurs VARCHAR(60) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mdp_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    doit_changer_mot_de_passe TINYINT(1) NOT NULL DEFAULT 0,
    tentatives_connexion INT UNSIGNED NOT NULL DEFAULT 0,
    bloque_jusqua DATETIME NULL,
    telephone VARCHAR(20) NULL,
    num_licence VARCHAR(40) NULL,
    date_naissance DATE NULL,
    categorie_id INT UNSIGNED NULL,
    PRIMARY KEY (id_utilisateurs),
    UNIQUE KEY utilisateurs_email_unique (email),
    UNIQUE KEY utilisateurs_licence_unique (num_licence),
    CONSTRAINT utilisateurs_role_check CHECK (role IN ('secretaire', 'educateur', 'licencie')),
    CONSTRAINT utilisateurs_categorie_fk FOREIGN KEY (categorie_id) REFERENCES categories (id_categories)
) ENGINE=InnoDB;

CREATE TABLE cotisations (
    id_cotisations INT UNSIGNED NOT NULL AUTO_INCREMENT,
    utilisateur_id INT UNSIGNED NOT NULL,
    saison_id INT UNSIGNED NOT NULL,
    montant_du DECIMAL(6,2) NOT NULL DEFAULT 0,
    statut_cotisations VARCHAR(20) NOT NULL DEFAULT 'a_payer',
    PRIMARY KEY (id_cotisations),
    -- Un licencié n'a qu'une cotisation par saison.
    UNIQUE KEY cotisations_utilisateur_saison_unique (utilisateur_id, saison_id),
    CONSTRAINT cotisations_statut_check CHECK (statut_cotisations IN ('a_payer', 'payee', 'en_retard')),
    CONSTRAINT cotisations_utilisateur_fk FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs (id_utilisateurs) ON DELETE CASCADE,
    CONSTRAINT cotisations_saison_fk FOREIGN KEY (saison_id) REFERENCES saisons (id_saisons) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE equipes (
    id_equipes INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom_equipes VARCHAR(60) NOT NULL,
    categorie_id INT UNSIGNED NOT NULL,
    educateur_id INT UNSIGNED NULL,
    saison_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (id_equipes),
    CONSTRAINT equipes_categorie_fk FOREIGN KEY (categorie_id) REFERENCES categories (id_categories),
    CONSTRAINT equipes_educateur_fk FOREIGN KEY (educateur_id) REFERENCES utilisateurs (id_utilisateurs) ON DELETE SET NULL,
    CONSTRAINT equipes_saison_fk FOREIGN KEY (saison_id) REFERENCES saisons (id_saisons)
) ENGINE=InnoDB;

-- Table d'association : un joueur peut appartenir à plusieurs équipes.
CREATE TABLE equipes_joueurs (
    equipe_id INT UNSIGNED NOT NULL,
    joueur_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (equipe_id, joueur_id),
    CONSTRAINT equipes_joueurs_equipe_fk FOREIGN KEY (equipe_id) REFERENCES equipes (id_equipes) ON DELETE CASCADE,
    CONSTRAINT equipes_joueurs_joueur_fk FOREIGN KEY (joueur_id) REFERENCES utilisateurs (id_utilisateurs) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE matchs (
    id_matchs INT UNSIGNED NOT NULL AUTO_INCREMENT,
    equipe_id INT UNSIGNED NOT NULL,
    date_heure DATETIME NOT NULL,
    adversaire VARCHAR(100) NOT NULL,
    lieu VARCHAR(120) NOT NULL,
    domicile TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id_matchs),
    CONSTRAINT matchs_equipe_fk FOREIGN KEY (equipe_id) REFERENCES equipes (id_equipes) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE convocations (
    id_convocations INT UNSIGNED NOT NULL AUTO_INCREMENT,
    match_id INT UNSIGNED NOT NULL,
    joueur_id INT UNSIGNED NOT NULL,
    statut_reponse VARCHAR(20) NOT NULL DEFAULT 'en_attente',
    PRIMARY KEY (id_convocations),
    -- Un joueur ne peut être convoqué qu'une fois par match.
    UNIQUE KEY convocations_match_joueur_unique (match_id, joueur_id),
    CONSTRAINT convocations_statut_check CHECK (statut_reponse IN ('en_attente', 'present', 'absent')),
    CONSTRAINT convocations_match_fk FOREIGN KEY (match_id) REFERENCES matchs (id_matchs) ON DELETE CASCADE,
    CONSTRAINT convocations_joueur_fk FOREIGN KEY (joueur_id) REFERENCES utilisateurs (id_utilisateurs) ON DELETE CASCADE
) ENGINE=InnoDB;
