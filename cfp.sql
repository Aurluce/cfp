-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 15 juil. 2025 à 10:46
-- Version du serveur : 8.2.0
-- Version de PHP : 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `cfp`
--

-- --------------------------------------------------------

--
-- Structure de la table `absence`
--

DROP TABLE IF EXISTS `absence`;
CREATE TABLE IF NOT EXISTS `absence` (
  `id` int NOT NULL AUTO_INCREMENT,
  `candidat_id` int NOT NULL,
  `session_id` int NOT NULL,
  `session_module_id` int NOT NULL,
  `date_absence` date NOT NULL,
  `justifiee` tinyint(1) DEFAULT '0',
  `justificatif` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_absence` (`candidat_id`,`session_module_id`,`date_absence`),
  KEY `candidat_id` (`candidat_id`),
  KEY `session_module_id` (`session_module_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `absence`
--

INSERT INTO `absence` (`id`, `candidat_id`, `session_id`, `session_module_id`, `date_absence`, `justifiee`, `justificatif`, `notes`) VALUES
(3, 9, 1, 3, '2025-07-15', 0, '', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `candidat`
--

DROP TABLE IF EXISTS `candidat`;
CREATE TABLE IF NOT EXISTS `candidat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sexe` enum('Masculin','Féminin','Autre') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_naissance` date DEFAULT NULL,
  `lieu_naissance` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationalite` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ville` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pays` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Cameroun',
  `telephone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profession` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employeur` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `niveau_etude` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dernier_diplome` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `annees_experience` int DEFAULT NULL,
  `code_parrainage` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_maj` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `region` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quartier` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nom_pere` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nom_mere` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tuteur_nom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tuteur_relation` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tuteur_profession` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tuteur_telephone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tuteur_email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diplome_mention` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diplome_date_obtention` date DEFAULT NULL,
  `diplome_serie` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `diplome_ecole` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `telephone` (`telephone`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `candidat`
--

INSERT INTO `candidat` (`id`, `nom`, `prenom`, `sexe`, `date_naissance`, `lieu_naissance`, `nationalite`, `adresse`, `ville`, `pays`, `telephone`, `email`, `mot_de_passe`, `profession`, `employeur`, `niveau_etude`, `dernier_diplome`, `annees_experience`, `code_parrainage`, `date_creation`, `date_maj`, `region`, `quartier`, `nom_pere`, `nom_mere`, `tuteur_nom`, `tuteur_relation`, `tuteur_profession`, `tuteur_telephone`, `tuteur_email`, `diplome_mention`, `diplome_date_obtention`, `diplome_serie`, `diplome_ecole`) VALUES
(9, 'Feudjio', 'Aurluce', 'Masculin', '2025-07-18', 'bangang', 'Camerounaise', '00237', 'Bafoussam', 'Cameroun', '698032857', 'aurlucefeudjio8@gmail.com', NULL, 'En activité', '', NULL, 'BACC', NULL, 'CAND6872BF04831B0', '2025-07-12 22:01:08', NULL, 'ouest', 'maetur', 'Aurluce', 'Feudjio', 'Aurluce Feudjio', 'Père', 'Dev', '68698758', '', 'Passable', '2023-07-20', 'A', 'TOUGANG2'),
(14, 'Feudjio', 'Archille', 'Masculin', '2025-07-14', 'BAFOUSSAM', 'Camerounaise', '00237', 'Bafoussam', 'Cameroun', '682681473', 'aurlucefeudjio@gmail.com', '$2y$10$gzFCymEzVrSu9YrHaaT0qehqGstiUkzR6s4Re2hOt/kuAiGIVS2dW', 'En activité', '', NULL, 'BTS', NULL, 'CAND6874FEECAC4B5', '2025-07-14 14:58:20', NULL, 'ouest', 'maetur', '', '', 'Aurluce Feudjio', 'Père', '', '68698758', '', 'Bien', '2025-08-02', 'GL', 'INSAM');

-- --------------------------------------------------------

--
-- Structure de la table `candidature`
--

DROP TABLE IF EXISTS `candidature`;
CREATE TABLE IF NOT EXISTS `candidature` (
  `id` int NOT NULL AUTO_INCREMENT,
  `candidat_id` int NOT NULL,
  `session_id` int NOT NULL,
  `date_depot` datetime DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('Reçue','En évaluation','Acceptée','Liste attente','Refusée','Annulée') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Reçue',
  `date_traitement` datetime DEFAULT NULL,
  `motivation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `objectifs` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `source_decouverte` enum('Réseaux sociaux','Recherche web','Recommandation','Salon','Publicité','Autre') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes_admin` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `est_financee` tinyint(1) DEFAULT '0',
  `organisme_financeur` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disponibilites_particulieres` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `code_promo` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `candidat_session` (`candidat_id`,`session_id`),
  KEY `session_id` (`session_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `candidature`
--

INSERT INTO `candidature` (`id`, `candidat_id`, `session_id`, `date_depot`, `statut`, `date_traitement`, `motivation`, `objectifs`, `source_decouverte`, `notes_admin`, `est_financee`, `organisme_financeur`, `disponibilites_particulieres`, `code_promo`) VALUES
(1, 6, 1, '2025-07-12 21:26:53', 'Reçue', NULL, NULL, NULL, NULL, NULL, 0, NULL, '', NULL),
(2, 8, 1, '2025-07-12 21:47:09', 'Reçue', NULL, NULL, NULL, NULL, NULL, 0, NULL, '', NULL),
(3, 9, 1, '2025-07-12 22:01:08', 'Acceptée', '2025-07-13 18:30:54', NULL, NULL, NULL, NULL, 0, NULL, '', NULL),
(4, 12, 9, '2025-07-14 14:21:51', 'Reçue', NULL, NULL, NULL, NULL, NULL, 0, NULL, '', 'CAND6872BF04831B0'),
(5, 13, 9, '2025-07-14 14:54:45', 'Reçue', NULL, NULL, NULL, NULL, NULL, 0, NULL, '', 'CAND6872BF04831B0'),
(6, 14, 9, '2025-07-14 14:58:20', 'Acceptée', '2025-07-14 15:35:43', NULL, NULL, NULL, NULL, 0, NULL, '', 'CAND6872BF04831B0');

-- --------------------------------------------------------

--
-- Structure de la table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sujet` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_soumission` datetime DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('Nouveau','En cours','Traité','Archivé') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Nouveau',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `nom`, `prenom`, `email`, `telephone`, `sujet`, `message`, `ip_address`, `date_soumission`, `statut`) VALUES
(1, 'Feudjio', 'Aurluce', 'aurlucefeudjio@gmail.com', '+237698032857', 'inscription', 'bonjour, comment s\'inscrire', '::1', '2025-07-13 07:36:03', 'Nouveau'),
(2, 'Feudjio', 'Aurluce', 'aurlucefeudjio@gmail.com', '0698032857', 'autre', 'comment se connecter', '::1', '2025-07-13 16:02:03', 'Nouveau');

-- --------------------------------------------------------

--
-- Structure de la table `document_candidature`
--

DROP TABLE IF EXISTS `document_candidature`;
CREATE TABLE IF NOT EXISTS `document_candidature` (
  `id` int NOT NULL AUTO_INCREMENT,
  `candidature_id` int NOT NULL,
  `type_document` enum('CV','Lettre motivation','Diplôme','CNI','Photo','RIB','Contrat','Autre') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom_fichier` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `chemin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `taille` int DEFAULT NULL,
  `date_upload` datetime DEFAULT CURRENT_TIMESTAMP,
  `est_valide` tinyint(1) DEFAULT NULL,
  `commentaire` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `candidature_id` (`candidature_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `document_candidature`
--

INSERT INTO `document_candidature` (`id`, `candidature_id`, `type_document`, `nom_fichier`, `chemin`, `taille`, `date_upload`, `est_valide`, `commentaire`) VALUES
(4, 2, 'Photo', 'logo.jpg', 'uploads/Photo_6872bbbd8b0202.17728242.jpg', 75153, '2025-07-12 21:47:09', NULL, NULL),
(5, 2, 'Diplôme', 'music.jpg', 'uploads/Diplôme_6872bbbdb67259.85949104.jpg', 93164, '2025-07-12 21:47:09', NULL, NULL),
(6, 2, 'CNI', 'ciel.jpg', 'uploads/CNI_6872bbbdb77ad9.99923182.jpg', 162144, '2025-07-12 21:47:09', NULL, NULL),
(7, 3, 'Photo', 'logo.jpg', 'uploads/documents/Photo_6872bf048c7ba8.97314065.jpg', 75153, '2025-07-12 22:01:08', NULL, NULL),
(8, 3, 'Diplôme', 'music.jpg', 'uploads/documents/Diplôme_6872bf048ccab2.59719816.jpg', 93164, '2025-07-12 22:01:08', NULL, NULL),
(9, 3, 'CNI', 'ciel.jpg', 'uploads/documents/CNI_6872bf048d2db6.01735351.jpg', 162144, '2025-07-12 22:01:08', NULL, NULL),
(10, 3, 'Lettre motivation', 'enfant.jpg', '../uploads/doc_6872c95a831056.32715223.jpg', 200147, '2025-07-12 22:45:14', NULL, NULL),
(11, 4, 'Photo', '2022 Hyundai Tucson PHEV Revealed, Offers 32-Mile Electric Range.jpg', 'uploads/documents/Photo_6874f65f548568.24437640.jpg', 73871, '2025-07-14 14:21:51', NULL, NULL),
(12, 4, 'Diplôme', 'WhatsApp Image 2025-07-01 at 22.39.10.jpeg', 'uploads/documents/Diplôme_6874f65f6b58d1.98584806.jpeg', 306935, '2025-07-14 14:21:51', NULL, NULL),
(13, 4, 'CNI', 'IMG_2104.JPG', 'uploads/documents/CNI_6874f65f6f1b05.39180804.JPG', 70520, '2025-07-14 14:21:51', NULL, NULL),
(14, 5, 'Photo', '2022 Hyundai Tucson PHEV Revealed, Offers 32-Mile Electric Range.jpg', 'uploads/documents/Photo_6874fe15ba5350.92816079.jpg', 73871, '2025-07-14 14:54:45', NULL, NULL),
(15, 5, 'Diplôme', 'WhatsApp Image 2025-07-01 at 22.39.10.jpeg', 'uploads/documents/Diplôme_6874fe15bae1e0.41133282.jpeg', 306935, '2025-07-14 14:54:45', NULL, NULL),
(16, 5, 'CNI', 'IMG_2104.JPG', 'uploads/documents/CNI_6874fe15bb41f3.47665908.JPG', 70520, '2025-07-14 14:54:45', NULL, NULL),
(17, 6, 'Photo', '2022 Hyundai Tucson PHEV Revealed, Offers 32-Mile Electric Range.jpg', 'uploads/documents/Photo_6874feed21b603.60612969.jpg', 73871, '2025-07-14 14:58:21', NULL, NULL),
(18, 6, 'Diplôme', 'WhatsApp Image 2025-07-01 at 22.39.10.jpeg', 'uploads/documents/Diplôme_6874feed2f4834.70434501.jpeg', 306935, '2025-07-14 14:58:21', NULL, NULL),
(19, 6, 'CNI', 'IMG_2104.JPG', 'uploads/documents/CNI_6874feed2fa492.46278173.JPG', 70520, '2025-07-14 14:58:21', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `domaine_formation`
--

DROP TABLE IF EXISTS `domaine_formation`;
CREATE TABLE IF NOT EXISTS `domaine_formation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `icone` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `domaine_formation`
--

INSERT INTO `domaine_formation` (`id`, `nom`, `description`, `icone`) VALUES
(1, 'Développement & Technologies Numériques', 'Formations axées sur la création de logiciels, sites web, applications mobiles et l\'intelligence artificielle.', 'fas fa-laptop-code'),
(2, 'Gestion de Bases de Données', 'Apprenez à concevoir, administrer et exploiter des systèmes de gestion de bases de données.', 'fas fa-database'),
(3, 'Sécurité & Réseaux', 'Formations dédiées à la protection des systèmes d\'information, à la cybersécurité et à la surveillance.', 'fas fa-shield-alt'),
(4, 'Marketing & Communication Digitale', 'Maîtrisez les outils et stratégies du marketing en ligne, de la gestion des réseaux sociaux à la publicité.', 'fas fa-bullhorn');

-- --------------------------------------------------------

--
-- Structure de la table `evaluation`
--

DROP TABLE IF EXISTS `evaluation`;
CREATE TABLE IF NOT EXISTS `evaluation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `session_module_id` int NOT NULL,
  `intitule` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('Contrôle','Projet','Examen','Oral','QCM') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_evaluation` date NOT NULL,
  `coefficient` decimal(3,2) DEFAULT '1.00',
  `max_points` int DEFAULT '20',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `session_module_id` (`session_module_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `evaluation`
--

INSERT INTO `evaluation` (`id`, `session_module_id`, `intitule`, `type`, `date_evaluation`, `coefficient`, `max_points`, `description`) VALUES
(1, 3, 'programmation web', 'Contrôle', '2025-07-25', 5.00, 20, 'test de connaissances');

-- --------------------------------------------------------

--
-- Structure de la table `facture`
--

DROP TABLE IF EXISTS `facture`;
CREATE TABLE IF NOT EXISTS `facture` (
  `id` int NOT NULL AUTO_INCREMENT,
  `numero` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `candidat_id` int NOT NULL,
  `session_id` int NOT NULL,
  `montant_total` decimal(10,2) NOT NULL,
  `montant_paye` decimal(10,2) DEFAULT '0.00',
  `date_emission` date NOT NULL,
  `date_echeance` date DEFAULT NULL,
  `statut` enum('Brouillon','Emise','Payée','En retard','Annulée') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Brouillon',
  `mode_paiement` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero` (`numero`),
  KEY `candidat_id` (`candidat_id`),
  KEY `session_id` (`session_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `facture`
--

INSERT INTO `facture` (`id`, `numero`, `candidat_id`, `session_id`, `montant_total`, `montant_paye`, `date_emission`, `date_echeance`, `statut`, `mode_paiement`, `notes`) VALUES
(1, 'FACT-2025-00001', 9, 1, 1200.00, 1000.00, '2025-07-13', '2025-08-12', 'Payée', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `formateur`
--

DROP TABLE IF EXISTS `formateur`;
CREATE TABLE IF NOT EXISTS `formateur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `specialite` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cv` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `taux_horaire` decimal(8,2) DEFAULT NULL,
  `disponibilites` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `statut` enum('Interne','Externe','Vacataire') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Interne',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `formateur`
--

INSERT INTO `formateur` (`id`, `nom`, `prenom`, `specialite`, `email`, `telephone`, `cv`, `taux_horaire`, `disponibilites`, `statut`, `date_creation`) VALUES
(1, 'Dupont', 'Jean', 'Développement Full-Stack', 'jean.dupont@formateur.com', '0611223344', NULL, NULL, NULL, 'Externe', '2025-07-12 21:17:56'),
(2, 'Martin', 'Alice', 'Cybersécurité & Réseaux', 'alice.martin@formateur.com', '0655667788', NULL, NULL, NULL, 'Interne', '2025-07-12 21:17:56'),
(3, 'Bernard', 'Luc', 'Bases de Données & SQL', 'luc.bernard@formateur.com', '0699887766', NULL, NULL, NULL, 'Vacataire', '2025-07-12 21:17:56'),
(4, 'Petit', 'Clara', 'Marketing Digital & SEO', 'clara.petit@formateur.com', '0612345678', NULL, NULL, NULL, 'Interne', '2025-07-12 21:17:56');

-- --------------------------------------------------------

--
-- Structure de la table `formation`
--

DROP TABLE IF EXISTS `formation`;
CREATE TABLE IF NOT EXISTS `formation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `intitule` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `duree_semaines` int DEFAULT NULL,
  `heures_total` int DEFAULT NULL,
  `prerequis` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `objectifs` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `programme` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cout_formation` decimal(10,2) DEFAULT NULL,
  `cout_materiel` decimal(10,2) DEFAULT NULL,
  `domaine_id` int NOT NULL,
  `certification` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `niveau_sortie` enum('Débutant','Intermédiaire','Avancé','Expert') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Intermédiaire',
  `est_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `domaine_id` (`domaine_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `formation`
--

INSERT INTO `formation` (`id`, `intitule`, `description`, `duree_semaines`, `heures_total`, `prerequis`, `objectifs`, `programme`, `cout_formation`, `cout_materiel`, `domaine_id`, `certification`, `niveau_sortie`, `est_active`) VALUES
(1, 'Développement Web et Mobile', 'Formation complète pour devenir développeur full-stack, maîtrisant les technologies front-end et back-end pour le web et le mobile.', NULL, NULL, NULL, 'Créer des sites web dynamiques, des APIs RESTful et des applications mobiles multiplateformes.', NULL, NULL, NULL, 1, NULL, 'Intermédiaire', 1),
(2, 'Intelligence Artificielle', 'Explorez les concepts fondamentaux du Machine Learning, du Deep Learning et des réseaux de neurones pour créer des solutions intelligentes.', NULL, NULL, NULL, 'Développer et entraîner des modèles prédictifs, analyser des données complexes et intégrer l\'IA dans des applications.', NULL, NULL, NULL, 1, NULL, 'Intermédiaire', 1),
(3, 'Infographie Numérique', 'Maîtrisez les outils de la suite Adobe (Photoshop, Illustrator, InDesign) pour la création de supports visuels professionnels.', 12, 0, '', 'Produire des chartes graphiques, des logos, des affiches, et des maquettes pour le print et le web.', '', 100000.00, NULL, 1, NULL, 'Intermédiaire', 1),
(4, 'Microsoft SQL Server', 'Apprenez à développer et administrer des bases de données avec Microsoft SQL Server, de l\'écriture de requêtes T-SQL à l\'optimisation des performances.', NULL, NULL, NULL, 'Concevoir des schémas de base de données, écrire des procédures stockées et gérer la sécurité des données sur SQL Server.', NULL, NULL, NULL, 2, NULL, 'Intermédiaire', 1),
(5, 'Administration de Bases de Données', 'Formation transversale pour devenir administrateur de bases de données (DBA) sur des systèmes comme Oracle, MySQL ou PostgreSQL.', NULL, NULL, NULL, 'Assurer la maintenance, la sauvegarde, la restauration, la sécurité et l\'optimisation des performances des bases de données.', NULL, NULL, NULL, 2, NULL, 'Intermédiaire', 1),
(6, 'Cyber Sécurité', 'Acquérez les compétences nécessaires pour protéger les systèmes d\'information contre les cyberattaques, de l\'analyse des vulnérabilités à la réponse aux incidents.', NULL, NULL, NULL, 'Mettre en place des politiques de sécurité, effectuer des tests d\'intrusion et surveiller les menaces.', NULL, NULL, NULL, 3, NULL, 'Intermédiaire', 1),
(7, 'Télésurveillance', 'Formation spécialisée dans la mise en place et l\'opération de systèmes de vidéosurveillance et de télésurveillance (CCTV, IP).', NULL, NULL, NULL, 'Installer, configurer et gérer des équipements de surveillance, et analyser les flux vidéo pour la sécurité.', NULL, NULL, NULL, 3, NULL, 'Intermédiaire', 1),
(8, 'Community Manager', 'Devenez le porte-parole d\'une marque sur les réseaux sociaux. Apprenez à créer du contenu, animer une communauté et gérer l\'e-réputation.', NULL, NULL, NULL, 'Élaborer une stratégie de contenu, gérer les calendriers de publication et analyser les performances des réseaux sociaux.', NULL, NULL, NULL, 4, NULL, 'Intermédiaire', 1),
(9, 'Marketing Digital', 'Une vue d\'ensemble des leviers du marketing en ligne : SEO/SEA, e-mailing, marketing de contenu, publicité sur les réseaux sociaux (SMA).', NULL, NULL, NULL, 'Construire et piloter une stratégie de marketing digital complète pour acquérir et fidéliser des clients.', NULL, NULL, NULL, 4, NULL, 'Intermédiaire', 1);

-- --------------------------------------------------------

--
-- Structure de la table `historique_modification`
--

DROP TABLE IF EXISTS `historique_modification`;
CREATE TABLE IF NOT EXISTS `historique_modification` (
  `id` int NOT NULL AUTO_INCREMENT,
  `table_modifiee` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `entite_id` int NOT NULL,
  `champ_modifie` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ancienne_valeur` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `nouvelle_valeur` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `utilisateur_id` int DEFAULT NULL,
  `date_modification` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `table_modifiee` (`table_modifiee`),
  KEY `entite_id` (`entite_id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `historique_modification`
--

INSERT INTO `historique_modification` (`id`, `table_modifiee`, `entite_id`, `champ_modifie`, `ancienne_valeur`, `nouvelle_valeur`, `utilisateur_id`, `date_modification`) VALUES
(1, 'candidature', 3, 'statut', 'Acceptée', 'Acceptée', 1, '2025-07-14 16:22:32'),
(2, 'candidature', 6, 'statut', 'Acceptée', 'Refusée', 1, '2025-07-14 18:37:53'),
(3, 'candidature', 6, 'statut', 'Refusée', 'Acceptée', 1, '2025-07-14 18:39:09'),
(4, 'candidature', 6, 'statut', 'Acceptée', 'Acceptée', 1, '2025-07-14 18:39:10');

-- --------------------------------------------------------

--
-- Structure de la table `log_activite`
--

DROP TABLE IF EXISTS `log_activite`;
CREATE TABLE IF NOT EXISTS `log_activite` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int DEFAULT NULL,
  `action` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_action` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `modalite_formation`
--

DROP TABLE IF EXISTS `modalite_formation`;
CREATE TABLE IF NOT EXISTS `modalite_formation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` enum('Présentiel','Distanciel','Hybride') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `horaire_type` enum('Matin','Après-midi','Soir','Weekend','Flexible') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `horaire_detail` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `modalite_formation`
--

INSERT INTO `modalite_formation` (`id`, `type`, `horaire_type`, `horaire_detail`, `description`) VALUES
(1, 'Présentiel', 'Matin', 'Lundi au Vendredi, 08h-12h', NULL),
(2, 'Présentiel', 'Après-midi', 'Lundi au Vendredi, 13h-17h', NULL),
(3, 'Distanciel', 'Soir', 'Lundi, Mercredi, Vendredi, 18h-21h', NULL),
(4, 'Hybride', 'Flexible', '2 jours en présentiel, 3 jours à distance', NULL),
(5, 'Présentiel', 'Weekend', 'Samedi & Dimanche, 09h-17h', NULL),
(6, 'Présentiel', 'Matin', 'Lundi au Vendredi, 08h-12h', 'Formation en centre se déroulant chaque matin de la semaine pour une progression rapide.'),
(7, 'Présentiel', 'Après-midi', 'Lundi au Vendredi, 13h-17h', 'Formation en centre se déroulant chaque après-midi, laissant les matinées libres.'),
(8, 'Présentiel', 'Soir', 'Mardi et Jeudi, 18h-21h', 'Cours du soir en présentiel, conçus pour les professionnels en activité.'),
(9, 'Présentiel', 'Weekend', 'Samedi et Dimanche, 09h-17h', 'Formation intensive condensée sur le week-end pour une immersion complète.'),
(10, 'Distanciel', 'Soir', 'Lundi, Mercredi, Vendredi, 18h30-21h', 'Cours en ligne en direct (synchrone) avec un formateur, accessible depuis chez vous.'),
(11, 'Distanciel', 'Flexible', 'Accès 24/7 à la plateforme, 1 session live/semaine', 'Apprenez à votre propre rythme (asynchrone) avec un support régulier.'),
(12, 'Hybride', 'Flexible', 'Combinaison de jours en centre et de travail à distance', 'Profitez de la collaboration en présentiel et de l\'autonomie du travail à distance. Le planning est défini au début de la session.');

-- --------------------------------------------------------

--
-- Structure de la table `module`
--

DROP TABLE IF EXISTS `module`;
CREATE TABLE IF NOT EXISTS `module` (
  `id` int NOT NULL AUTO_INCREMENT,
  `formation_id` int NOT NULL,
  `intitule` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `duree_heures` int NOT NULL,
  `ordre` int DEFAULT NULL,
  `prerequis` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `formation_id` (`formation_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `module`
--

INSERT INTO `module` (`id`, `formation_id`, `intitule`, `description`, `duree_heures`, `ordre`, `prerequis`) VALUES
(1, 1, 'html', '', 100, 2, ''),
(2, 1, 'css', 'apprentissage du css', 30, 3, ''),
(3, 3, 'Visuel', '', 150, 1, '');

-- --------------------------------------------------------

--
-- Structure de la table `notification`
--

DROP TABLE IF EXISTS `notification`;
CREATE TABLE IF NOT EXISTS `notification` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int DEFAULT NULL,
  `titre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('info','success','warning','danger','action','system') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'info',
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `est_lue` tinyint(1) DEFAULT '0',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_vue` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `paiement`
--

DROP TABLE IF EXISTS `paiement`;
CREATE TABLE IF NOT EXISTS `paiement` (
  `id` int NOT NULL AUTO_INCREMENT,
  `candidature_id` int NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `methode` enum('Espèces','Chèque','Virement','Mobile Money','Carte','Prise en charge') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_paiement` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_validation` datetime DEFAULT NULL,
  `statut` enum('En attente','Validé','Refusé','Remboursé') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'En attente',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `facture_generee` tinyint(1) DEFAULT '0',
  `numero_facture` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `candidature_id` (`candidature_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `paiement`
--

INSERT INTO `paiement` (`id`, `candidature_id`, `montant`, `methode`, `reference`, `date_paiement`, `date_validation`, `statut`, `notes`, `facture_generee`, `numero_facture`) VALUES
(2, 3, 1000.00, 'Espèces', '56FR', '2025-07-13 16:30:00', NULL, 'Validé', 'Paiement', 0, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `parrainage`
--

DROP TABLE IF EXISTS `parrainage`;
CREATE TABLE IF NOT EXISTS `parrainage` (
  `id` int NOT NULL AUTO_INCREMENT,
  `parrain_id` int NOT NULL,
  `filleul_id` int NOT NULL,
  `code_utilise` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `montant_prime` decimal(8,2) DEFAULT '0.00',
  `statut` enum('En attente','Validé','Payé') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'En attente',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_validation` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `filleul_id` (`filleul_id`),
  KEY `parrain_id` (`parrain_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `parrainage`
--

INSERT INTO `parrainage` (`id`, `parrain_id`, `filleul_id`, `code_utilise`, `montant_prime`, `statut`, `date_creation`, `date_validation`) VALUES
(1, 9, 12, 'CAND6872BF04831B0', 0.00, 'En attente', '2025-07-14 14:21:50', NULL),
(2, 9, 13, 'CAND6872BF04831B0', 0.00, 'En attente', '2025-07-14 14:54:45', NULL),
(3, 9, 14, 'CAND6872BF04831B0', 0.00, 'En attente', '2025-07-14 14:58:20', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `resultat`
--

DROP TABLE IF EXISTS `resultat`;
CREATE TABLE IF NOT EXISTS `resultat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `candidat_id` int NOT NULL,
  `evaluation_id` int NOT NULL,
  `note` decimal(5,2) DEFAULT NULL,
  `appreciation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `date_saisie` datetime DEFAULT CURRENT_TIMESTAMP,
  `valide` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `candidat_evaluation` (`candidat_id`,`evaluation_id`),
  KEY `evaluation_id` (`evaluation_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `resultat`
--

INSERT INTO `resultat` (`id`, `candidat_id`, `evaluation_id`, `note`, `appreciation`, `date_saisie`, `valide`) VALUES
(1, 9, 1, 16.00, 'Bien', '2025-07-14 00:24:47', 1);

-- --------------------------------------------------------

--
-- Structure de la table `salle`
--

DROP TABLE IF EXISTS `salle`;
CREATE TABLE IF NOT EXISTS `salle` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacite` int NOT NULL,
  `equipements` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `localisation` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `est_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `salle`
--

INSERT INTO `salle` (`id`, `nom`, `capacite`, `equipements`, `localisation`, `est_active`) VALUES
(1, 'Salle Alpha', 15, 'Vidéoprojecteur, Tableau blanc interactif, PC individuels', 'Bâtiment A, 1er étage', 1),
(2, 'Salle Beta', 20, 'Vidéoprojecteur, Tableau blanc', 'Bâtiment A, 2ème étage', 1),
(3, 'Labo Cyber', 12, 'PC puissants, Réseau isolé, Serveurs de test', 'Bâtiment B, Rez-de-chaussée', 0);

-- --------------------------------------------------------

--
-- Structure de la table `session_formation`
--

DROP TABLE IF EXISTS `session_formation`;
CREATE TABLE IF NOT EXISTS `session_formation` (
  `id` int NOT NULL AUTO_INCREMENT,
  `formation_id` int NOT NULL,
  `modalite_id` int NOT NULL,
  `code_session` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `places_max` int NOT NULL,
  `places_reservees` int DEFAULT '0',
  `statut` enum('Planifiée','Ouverte','Complète','En cours','Terminée','Annulée') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Planifiée',
  `formateur_principal_id` int DEFAULT NULL,
  `salle_id` int DEFAULT NULL,
  `cout_session` decimal(10,2) DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_session` (`code_session`),
  KEY `formation_id` (`formation_id`),
  KEY `modalite_id` (`modalite_id`),
  KEY `formateur_principal_id` (`formateur_principal_id`),
  KEY `salle_id` (`salle_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `session_formation`
--

INSERT INTO `session_formation` (`id`, `formation_id`, `modalite_id`, `code_session`, `date_debut`, `date_fin`, `places_max`, `places_reservees`, `statut`, `formateur_principal_id`, `salle_id`, `cout_session`, `notes`) VALUES
(1, 1, 1, 'DEVWEB-P-2409', '2024-09-02', '2024-12-20', 15, 1, 'En cours', 1, 1, 1200.00, ''),
(2, 6, 3, 'CYBER-D-2409', '2024-09-16', '2025-01-31', 25, 0, 'Ouverte', 2, NULL, 1500.00, NULL),
(3, 9, 4, 'MKT-H-2501', '2025-01-13', '2025-04-18', 18, 0, 'Planifiée', 4, 2, 950.00, ''),
(4, 4, 5, 'SQL-W-2410', '2024-10-05', '2024-12-22', 12, 0, 'Ouverte', 3, 3, 1800.00, NULL),
(5, 1, 2, 'DEVWEB-P-2410-PM', '2024-10-01', '2025-01-24', 15, 0, 'Planifiée', 1, 1, 1200.00, ''),
(8, 5, 1, 'ABD-2025', '2025-07-13', '2025-10-14', 10, 0, 'En cours', 3, NULL, 149000.00, ''),
(9, 3, 1, 'IN-0034-M', '2025-07-14', '2025-10-15', 100, 1, 'En cours', NULL, NULL, 200000.00, '');

-- --------------------------------------------------------

--
-- Structure de la table `session_module`
--

DROP TABLE IF EXISTS `session_module`;
CREATE TABLE IF NOT EXISTS `session_module` (
  `id` int NOT NULL AUTO_INCREMENT,
  `session_id` int NOT NULL,
  `module_id` int NOT NULL,
  `formateur_id` int DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `salle_id` int DEFAULT NULL,
  `statut` enum('Planifié','En cours','Terminé','Reporté') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Planifié',
  `ordre` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`),
  KEY `module_id` (`module_id`),
  KEY `formateur_id` (`formateur_id`),
  KEY `salle_id` (`salle_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `session_module`
--

INSERT INTO `session_module` (`id`, `session_id`, `module_id`, `formateur_id`, `date_debut`, `date_fin`, `salle_id`, `statut`, `ordre`) VALUES
(2, 5, 1, 3, '2025-07-15', '2025-10-22', 1, 'Planifié', 1),
(3, 1, 2, 3, '2025-07-15', '2025-10-14', 1, 'Planifié', 1),
(4, 1, 1, NULL, NULL, NULL, NULL, 'Planifié', 2),
(5, 9, 3, 1, NULL, NULL, 2, 'Planifié', 1);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE IF NOT EXISTS `utilisateur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom_utilisateur` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mot_de_passe` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('User','Admin','Secrétariat','Finance','Formateur','Direction') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'User',
  `est_actif` tinyint(1) DEFAULT '1',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP,
  `derniere_connexion` datetime DEFAULT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_token_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_token_expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `nom_utilisateur` (`nom_utilisateur`),
  UNIQUE KEY `reset_token_hash` (`reset_token_hash`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `nom_utilisateur`, `mot_de_passe`, `nom`, `prenom`, `email`, `role`, `est_actif`, `date_creation`, `derniere_connexion`, `photo`, `reset_token_hash`, `reset_token_expires_at`) VALUES
(1, '', '$2y$10$1v5G2Cl0ThBEVUnwrzr8OOV5KNsRgmpNd/CECOk64BNCuQloI6G0a', 'Feudjio', 'Aurluce', 'aurlucefeudjio@gmail.com', 'Admin', 1, '2025-07-12 18:44:57', '2025-07-14 20:04:39', 'uploads/avatars/user_1_1752434782.jpg', '9577954aec2012795782ddd3c70c0382a731cea90ad7f711cfde401581d0366a', '2025-07-13 06:16:04');

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `absence`
--
ALTER TABLE `absence`
  ADD CONSTRAINT `absence_ibfk_1` FOREIGN KEY (`candidat_id`) REFERENCES `candidat` (`id`),
  ADD CONSTRAINT `absence_ibfk_2` FOREIGN KEY (`session_module_id`) REFERENCES `session_module` (`id`);

--
-- Contraintes pour la table `candidature`
--
ALTER TABLE `candidature`
  ADD CONSTRAINT `candidature_ibfk_2` FOREIGN KEY (`session_id`) REFERENCES `session_formation` (`id`);

--
-- Contraintes pour la table `document_candidature`
--
ALTER TABLE `document_candidature`
  ADD CONSTRAINT `document_candidature_ibfk_1` FOREIGN KEY (`candidature_id`) REFERENCES `candidature` (`id`);

--
-- Contraintes pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD CONSTRAINT `evaluation_ibfk_1` FOREIGN KEY (`session_module_id`) REFERENCES `session_module` (`id`);

--
-- Contraintes pour la table `facture`
--
ALTER TABLE `facture`
  ADD CONSTRAINT `facture_ibfk_1` FOREIGN KEY (`candidat_id`) REFERENCES `candidat` (`id`),
  ADD CONSTRAINT `facture_ibfk_2` FOREIGN KEY (`session_id`) REFERENCES `session_formation` (`id`);

--
-- Contraintes pour la table `formation`
--
ALTER TABLE `formation`
  ADD CONSTRAINT `formation_ibfk_1` FOREIGN KEY (`domaine_id`) REFERENCES `domaine_formation` (`id`);

--
-- Contraintes pour la table `log_activite`
--
ALTER TABLE `log_activite`
  ADD CONSTRAINT `log_activite_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateur` (`id`);

--
-- Contraintes pour la table `module`
--
ALTER TABLE `module`
  ADD CONSTRAINT `module_ibfk_1` FOREIGN KEY (`formation_id`) REFERENCES `formation` (`id`);

--
-- Contraintes pour la table `paiement`
--
ALTER TABLE `paiement`
  ADD CONSTRAINT `paiement_ibfk_1` FOREIGN KEY (`candidature_id`) REFERENCES `candidature` (`id`);

--
-- Contraintes pour la table `parrainage`
--
ALTER TABLE `parrainage`
  ADD CONSTRAINT `parrainage_ibfk_1` FOREIGN KEY (`parrain_id`) REFERENCES `candidat` (`id`);

--
-- Contraintes pour la table `resultat`
--
ALTER TABLE `resultat`
  ADD CONSTRAINT `resultat_ibfk_1` FOREIGN KEY (`candidat_id`) REFERENCES `candidat` (`id`),
  ADD CONSTRAINT `resultat_ibfk_2` FOREIGN KEY (`evaluation_id`) REFERENCES `evaluation` (`id`);

--
-- Contraintes pour la table `session_formation`
--
ALTER TABLE `session_formation`
  ADD CONSTRAINT `session_formation_ibfk_1` FOREIGN KEY (`formation_id`) REFERENCES `formation` (`id`),
  ADD CONSTRAINT `session_formation_ibfk_2` FOREIGN KEY (`modalite_id`) REFERENCES `modalite_formation` (`id`),
  ADD CONSTRAINT `session_formation_ibfk_3` FOREIGN KEY (`formateur_principal_id`) REFERENCES `formateur` (`id`),
  ADD CONSTRAINT `session_formation_ibfk_4` FOREIGN KEY (`salle_id`) REFERENCES `salle` (`id`);

--
-- Contraintes pour la table `session_module`
--
ALTER TABLE `session_module`
  ADD CONSTRAINT `session_module_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `session_formation` (`id`),
  ADD CONSTRAINT `session_module_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `module` (`id`),
  ADD CONSTRAINT `session_module_ibfk_3` FOREIGN KEY (`formateur_id`) REFERENCES `formateur` (`id`),
  ADD CONSTRAINT `session_module_ibfk_4` FOREIGN KEY (`salle_id`) REFERENCES `salle` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
