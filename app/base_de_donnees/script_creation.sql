-- ==================================================
-- CLÉ D'ADRESSE — SCRIPT DE CRÉATION DE LA BASE
-- Ce script crée la base de données et ses 5 tables,
-- à partir du MLD (Conception/MLD.md).
-- ==================================================

CREATE DATABASE IF NOT EXISTS cle_d_adresse
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE cle_d_adresse;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS DEMANDE_VISITE;
DROP TABLE IF EXISTS FAVORI;
DROP TABLE IF EXISTS PHOTO;
DROP TABLE IF EXISTS LOGEMENT;
DROP TABLE IF EXISTS UTILISATEUR;

SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------
-- UTILISATEUR
-- Les membres ET l'administrateur sont stockés dans la même table ;
-- la colonne "role" permet de les distinguer.
-- --------------------------------------------------

CREATE TABLE UTILISATEUR (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  telephone VARCHAR(20) NOT NULL,
  mot_de_passe_hash VARCHAR(255) NOT NULL,
  role ENUM('MEMBRE', 'ADMINISTRATEUR') NOT NULL,
  date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------
-- LOGEMENT
-- Annonce d'un logement proposé à la location par l'agence.
-- --------------------------------------------------

CREATE TABLE LOGEMENT (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  type ENUM('APPARTEMENT', 'MAISON', 'STUDIO') NOT NULL,
  commune ENUM(
    'Acoua', 'Bandraboua', 'Bandrélé', 'Boueni', 'Chiconi', 'Chirongui',
    'Dembéni', 'Dzaoudzi', 'Kani-Kéli', 'Koungou', 'Mamoudzou',
    'M''Tsamboro', 'M''Tsangamouji', 'Ouangani', 'Pamandzi', 'Sada', 'Tsingoni'
  ) NOT NULL,
  adresse VARCHAR(255) NOT NULL,
  surface DECIMAL(6, 2) NOT NULL,
  nb_pieces INT UNSIGNED NOT NULL,
  loyer_hors_charges DECIMAL(8, 2) NOT NULL,
  charges_mensuelles DECIMAL(8, 2) NOT NULL,
  statut ENUM('DISPONIBLE', 'LOUE', 'RETIRE') NOT NULL DEFAULT 'DISPONIBLE',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_modification DATETIME NULL,

  CONSTRAINT chk_logement_surface CHECK (surface > 0),
  CONSTRAINT chk_logement_nb_pieces CHECK (nb_pieces > 0),
  CONSTRAINT chk_logement_loyer CHECK (loyer_hors_charges > 0),
  CONSTRAINT chk_logement_charges CHECK (charges_mensuelles >= 0)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------
-- PHOTO
-- Un logement possède au moins une photo et une seule photo principale
-- (vérifié côté application).
-- --------------------------------------------------

CREATE TABLE PHOTO (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  chemin VARCHAR(255) NOT NULL,
  est_principale TINYINT(1) NOT NULL DEFAULT 0,
  logement_id INT UNSIGNED NOT NULL,

  CONSTRAINT fk_photo_logement
    FOREIGN KEY (logement_id) REFERENCES LOGEMENT(id)
    ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------
-- FAVORI
-- Association membre ↔ logement. Un seul favori par couple.
-- --------------------------------------------------

CREATE TABLE FAVORI (
  utilisateur_id INT UNSIGNED NOT NULL,
  logement_id INT UNSIGNED NOT NULL,
  date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (utilisateur_id, logement_id),

  CONSTRAINT fk_favori_utilisateur
    FOREIGN KEY (utilisateur_id) REFERENCES UTILISATEUR(id)
    ON DELETE CASCADE,

  CONSTRAINT fk_favori_logement
    FOREIGN KEY (logement_id) REFERENCES LOGEMENT(id)
    ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- --------------------------------------------------
-- DEMANDE_VISITE
-- Demande de visite d'un logement, déposée par un membre
-- et traitée par l'administrateur.
-- --------------------------------------------------

CREATE TABLE DEMANDE_VISITE (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  date_demande DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_souhaitee DATE NOT NULL,
  preference ENUM('MATIN', 'APRES_MIDI') NOT NULL,
  message TEXT NULL,
  statut ENUM('EN_ATTENTE', 'CONFIRMEE', 'REFUSEE', 'EFFECTUEE') NOT NULL DEFAULT 'EN_ATTENTE',
  date_visite DATE NULL,
  heure_visite TIME NULL,
  motif_refus TEXT NULL,
  utilisateur_id INT UNSIGNED NOT NULL,
  logement_id INT UNSIGNED NOT NULL,

  CONSTRAINT fk_demande_utilisateur
    FOREIGN KEY (utilisateur_id) REFERENCES UTILISATEUR(id)
    ON DELETE RESTRICT,

  -- Un logement associé à une demande ne peut pas être supprimé.
  CONSTRAINT fk_demande_logement
    FOREIGN KEY (logement_id) REFERENCES LOGEMENT(id)
    ON DELETE RESTRICT
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
