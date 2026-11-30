-- ========================================================
-- Base de données : `projet` (Gestion des Bordereaux Hospitaliers)
-- Structure des tables et données d'initialisation
-- ========================================================

CREATE DATABASE IF NOT EXISTS `projet` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `projet`;

SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- 1. Table `organismes` (Organismes d'assurance maladie)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `organismes`;
CREATE TABLE `organismes` (
  `id_organisme` int NOT NULL AUTO_INCREMENT,
  `nom_organisme` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_calcul` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `format_bordereau` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `format_etat` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `taux_prise_encharge` float DEFAULT '0.8',
  PRIMARY KEY (`id_organisme`),
  UNIQUE KEY `nom_organisme` (`nom_organisme`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `organismes` (`id_organisme`, `nom_organisme`, `type_calcul`, `format_bordereau`, `format_etat`, `taux_prise_encharge`) VALUES
(1, 'CNSS', 'standard_cnss', 'bordereau_cnss.pdf', 'etat_arriere_cnss', 0.7),
(2, 'CNOPS', 'standard_cnops', 'bordereau_cnops.pdf', 'etat_arriere_cnops', 0.8),
(3, 'AMO TADAMON', 'solidaire', 'bordereau_amo.pdf', 'etat_arriere_amo', 1.0);

-- --------------------------------------------------------
-- 2. Table `utilisateurs` (Comptes Administrateurs & Agents)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE `utilisateurs` (
  `id_utilisateur` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','user') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `id_organisme` int DEFAULT NULL,
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `email` (`email`),
  KEY `id_organisme` (`id_organisme`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comptes de test par défaut
INSERT INTO `utilisateurs` (`id_utilisateur`, `nom`, `prenom`, `email`, `mot_de_passe`, `role`, `id_organisme`) VALUES
(1, 'Administrateur', 'Système', 'admin@test.com', 'admin123', 'admin', NULL),
(2, 'Agent', 'CNOPS', 'cnops@test.com', 'cnops123', 'user', 2),
(3, 'Agent', 'CNSS', 'cnss@test.com', 'cnss123', 'user', 1);

-- --------------------------------------------------------
-- 3. Table `imports_excel` (Suivi des fichiers importés)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `imports_excel`;
CREATE TABLE `imports_excel` (
  `id_import` int NOT NULL AUTO_INCREMENT,
  `nom_fichier` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_import` datetime DEFAULT CURRENT_TIMESTAMP,
  `nombre_patients` int DEFAULT '0',
  `nombre_erreurs` int DEFAULT '0',
  `montant_total` decimal(12,2) DEFAULT '0.00',
  `organisme` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` enum('success','error') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'success',
  `id_utilisateur` int DEFAULT NULL,
  PRIMARY KEY (`id_import`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 4. Table `patients_cnops` (Dossiers patients extraits)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `patients_cnops`;
CREATE TABLE `patients_cnops` (
  `id_patient` int NOT NULL AUTO_INCREMENT,
  `index_patient` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `adherents` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `beneficiaires` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `affiliations` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `immat` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_entree` date DEFAULT NULL,
  `date_sortie` date DEFAULT NULL,
  `service_entree` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_sortie` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_facture` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `montant_total` decimal(10,2) DEFAULT '0.00',
  `montant_organisme` decimal(10,2) DEFAULT '0.00',
  `part_adherent` decimal(10,2) DEFAULT '0.00',
  `organisme` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'CNOPS',
  `id_utilisateur` int DEFAULT NULL,
  `date_import` datetime DEFAULT CURRENT_TIMESTAMP,
  `delai_jours` int DEFAULT '0',
  `statut_delai` enum('normal','alerte_45','risque_retard','risque_rejet') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'normal',
  `statut_dossier` enum('envoye','accepte','rejete','en_attente') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'en_attente',
  `id_import` int DEFAULT NULL,
  PRIMARY KEY (`id_patient`),
  UNIQUE KEY `index_patient` (`index_patient`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. Table `bordereaux` (Bordereaux de transmission)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `bordereaux`;
CREATE TABLE `bordereaux` (
  `id_bordereau` int NOT NULL AUTO_INCREMENT,
  `numero_bordereau` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `organisme` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_prestation` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `exercice` year DEFAULT NULL,
  `statut` enum('brouillon','enregistre','envoye','accepte','rejete','en_attente') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'brouillon',
  `nombre_dossiers` int DEFAULT '0',
  `montant_total` decimal(12,2) DEFAULT '0.00',
  `montant_organisme` decimal(12,2) DEFAULT '0.00',
  `part_adherent` decimal(12,2) DEFAULT '0.00',
  `id_utilisateur` int DEFAULT NULL,
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_enregistrement` datetime DEFAULT NULL,
  `date_envoi` date DEFAULT NULL,
  `id_import` int DEFAULT NULL,
  `date_reponse` date DEFAULT NULL,
  `motif_rejet` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id_bordereau`),
  UNIQUE KEY `numero_bordereau` (`numero_bordereau`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 6. Table `bordereau_lignes` (Liaison bordereau <-> patient)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `bordereau_lignes`;
CREATE TABLE `bordereau_lignes` (
  `id_ligne` int NOT NULL AUTO_INCREMENT,
  `id_bordereau` int NOT NULL,
  `id_patient` int NOT NULL,
  `ordre_ligne` int NOT NULL,
  `delai_jours` int DEFAULT '0',
  `statut_delai` enum('normal','alerte_45','risque_retard','risque_rejet') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'normal',
  PRIMARY KEY (`id_ligne`),
  KEY `id_bordereau` (`id_bordereau`),
  KEY `fk_bl_patient` (`id_patient`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 7. Table `historique_baf` (Journal d'audit des actions)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `historique_baf`;
CREATE TABLE `historique_baf` (
  `id_historique` int NOT NULL AUTO_INCREMENT,
  `type_action` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `utilisateur` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organisme` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_bordereau` int DEFAULT NULL,
  `date_action` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_historique`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 8. Table `operations_baf` (Opérations système / batch)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `operations_baf`;
CREATE TABLE `operations_baf` (
  `id_operation` int NOT NULL AUTO_INCREMENT,
  `type_operation` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `utilisateur` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_operation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_operation`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
