-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 19 mai 2025 à 16:35
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ejms_ci`
--

-- --------------------------------------------------------

--
-- Structure de la table `actualites`
--

CREATE TABLE `actualites` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `categorie` varchar(100) DEFAULT NULL,
  `auteur` varchar(150) DEFAULT NULL,
  `date_publication` date DEFAULT NULL,
  `contenu` text DEFAULT NULL,
  `resume` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `galerie_images` text DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `fichier_joint` varchar(255) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `nombre_vues` int(11) DEFAULT 0,
  `status_publication` enum('brouillon','publié','archivé') DEFAULT 'brouillon',
  `commentaires_actives` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `actualites`
--

INSERT INTO `actualites` (`id`, `titre`, `slug`, `categorie`, `auteur`, `date_publication`, `contenu`, `resume`, `image`, `galerie_images`, `video_url`, `fichier_joint`, `tags`, `nombre_vues`, `status_publication`, `commentaires_actives`, `created_at`, `updated_at`) VALUES
(1, 'Visite de Chantier', NULL, 'Télécom', NULL, '2024-05-17', 'Le vendredi 17 mai 2024, un de nos commerciaux, Ange-Clauvis Yao a effectué une ...', NULL, 'chantier.jpg', NULL, NULL, NULL, NULL, 8, 'brouillon', 1, '2025-04-14 22:50:42', '2025-05-16 09:09:51'),
(2, 'Installation d’un réseau sécurisé', NULL, 'Infrastructure Réseau', NULL, '2024-04-10', 'Notre équipe technique a récemment finalisé l’installation d’un réseau sécurisé au sein d’une grande entreprise locale, garantissant des échanges rapides et sûrs.', NULL, 'reseau_securise.jpg', NULL, NULL, NULL, NULL, 4, 'brouillon', 1, '2025-04-14 22:53:50', '2025-05-16 14:37:54'),
(3, 'Formation interne sur la cybersécurité', NULL, 'Formation', NULL, '2024-03-25', 'Le personnel de EJMS a suivi une formation approfondie sur les bonnes pratiques en cybersécurité afin d’améliorer les compétences internes et renforcer la vigilance face aux menaces numériques.', NULL, 'formation_cyber.jpg', NULL, NULL, NULL, NULL, 16, 'brouillon', 1, '2025-04-14 22:53:50', '2025-05-16 09:09:37'),
(4, 'Telecom', 'telecom', 'informatique', 'kalifa coulibal', '2025-04-20', 'jzhbc fkxblfrufbrfu', 'kuezlxlxrezxbbfu', '1745110038_logoJ.PNG', '../IMG/EJ/1.png,../IMG/EJ/2.png,../IMG/EJ/3.png,../IMG/EJ/4.png,../IMG/EJ/5.png', '../IMG/1.mp4', '1745109926_6.png', '', 2, 'publié', 0, '2025-04-20 00:45:26', '2025-05-16 09:14:53'),
(5, '✅ kalifa', '-kalifa', 'Site Web', 'kalifa coulibaly', '2025-05-16', 'Z?.JEFLXZBFKUDEFKUEVKFZKJFEEYYZKDFKYXZKFDVHSFHSDFKHCVKSDQKYUKFXQKUFKDSVFCSKYFQKDH', 'aCLKCJNBLGIXIU LDFUILUF YLFUVLKFUYKFKEUVFKUVK CYUFVKYFUVZOFUVKFUVUFKVSKUFZRF', '1747387003_2.png', 'https://exemple.com/image1.jpg,https://exemple.com/image2.jpg', '../VIDEO/3.MP4', '1747387003_logoejms.png', '', 0, 'brouillon', 1, '2025-05-16 09:16:43', '2025-05-16 09:16:43');

-- --------------------------------------------------------

--
-- Structure de la table `a_propos`
--

CREATE TABLE `a_propos` (
  `id` int(11) NOT NULL,
  `nom_entreprise` varchar(255) DEFAULT NULL,
  `slogan` text DEFAULT NULL,
  `presentation` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `date_creation` date DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `valeurs` text DEFAULT NULL,
  `image_presentation` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `a_propos`
--

INSERT INTO `a_propos` (`id`, `nom_entreprise`, `slogan`, `presentation`, `logo`, `date_creation`, `vision`, `mission`, `valeurs`, `image_presentation`) VALUES
(1, 'Ets Jupiter Multi-Service', 'De la vision a la réalisation - EJMS s\'engage!!', 'EJMS est une entreprise pluridisciplinaire intervenant dans les domaines des télécommunications, de l’informatique, du bâtiment, de l’énergie et de la formation professionnelle.', '1745278834_logoJ.PNG', '2015-03-10', 'Être une référence africaine dans les services technologiques intégrés.', 'Apporter des solutions durables, innovantes et accessibles à nos clients dans tous nos secteurs d’activité.', 'Professionnalisme, engagement, intégrité, innovation, esprit d’équipe.', '1745322998_ejmslogo.PNG');

-- --------------------------------------------------------

--
-- Structure de la table `brochures`
--

CREATE TABLE `brochures` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `fichier_pdf` varchar(255) NOT NULL,
  `date_ajout` datetime DEFAULT current_timestamp(),
  `statut` enum('actif','inactif') DEFAULT 'actif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `brochures`
--

INSERT INTO `brochures` (`id`, `titre`, `description`, `fichier_pdf`, `date_ajout`, `statut`) VALUES
(1, 'Telecomunication', 'omruds,h;grsghhrv', 'Diplôme kalifa yeo.pdf', '2025-04-18 03:28:26', 'actif'),
(2, 'informatique', 'jhzgek jxbkurberubzrozbllib', 'lettre_motivation_yeo_kalifa.pdf', '2025-04-18 10:52:38', 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `catalogue_formations`
--

CREATE TABLE `catalogue_formations` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `niveau` varchar(100) DEFAULT NULL,
  `duree` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_validite` date DEFAULT NULL,
  `date_limite_inscription` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `catalogue_formations`
--

INSERT INTO `catalogue_formations` (`id`, `titre`, `description`, `niveau`, `duree`, `created_at`, `date_validite`, `date_limite_inscription`) VALUES
(1, 'Telecomunication', 'Si tu veux des exemples plus détaillés sur l\'insertion dans une page en particulier, ou si tu veux que je t\'aide à tester avec des exemples concrets d\'insertion, fais-le moi savoir !', 'Débutant', '1-Mois', '2025-04-18 11:25:11', '2025-04-25', NULL),
(2, 'informatique', 'Si tu veux des exemples plus détaillés sur l\'insertion dans une page en particulier, ou si tu veux que je t\'aide à tester avec des exemples concrets d\'insertion, fais-le moi savoir !', 'Avancé', '2-Mois', '2025-04-18 11:28:01', '2025-04-25', NULL),
(3, '✅ Énergie', 'ugazxiaezvi,wv,iazuzeviuvekv', 'Intermédiaire', '2-Mois', '2025-04-23 03:35:53', '2025-04-23', NULL),
(4, '✅ Énergie', 'ugazxiaezvi,wv,iazuzeviuvekv', 'Intermédiaire', '2-Mois', '2025-04-23 03:36:19', '2025-04-23', NULL),
(5, 'Telecom', 'luiaegRGZARLBz absxr lrbtbac oiubtub e,ub ruex,kuuvo evt kucvtekxdrss ltkrebct urblubxrlublrblr vblr iezbszyucgbvluqlcucbulqlfb lqbmz b mqtmizubfmirbgirbmvibnil ezbiv bfvibz qibdlb xll flrj gfrf blifblvebimfkndmknazkdn kjerghreb fibncmikqber jhfb dx d ekfehrbfk dcn czrbhd e fjrgnjrhjedfbddf nj fjez fdjfffenfnndzjbh\"fb', 'Débutant', '2-Mois', '2025-04-24 22:35:12', '2025-04-30', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `connexion`
--

CREATE TABLE `connexion` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `date_connexion` datetime DEFAULT current_timestamp(),
  `adresse_ip` varchar(45) DEFAULT NULL,
  `navigateur` varchar(255) DEFAULT NULL,
  `statut_connexion` enum('réussie','échouée') DEFAULT 'réussie'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `connexion`
--

INSERT INTO `connexion` (`id`, `utilisateur_id`, `date_connexion`, `adresse_ip`, `navigateur`, `statut_connexion`) VALUES
(1, 1, '2025-04-18 13:39:46', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'réussie'),
(2, 1, '2025-04-18 13:47:50', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'réussie'),
(3, 1, '2025-04-18 14:39:24', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'réussie'),
(4, 3, '2025-04-18 15:03:14', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 Edg/134.0.0.0', 'réussie'),
(5, 3, '2025-04-18 15:04:01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 Edg/134.0.0.0', 'réussie'),
(6, 3, '2025-04-18 15:20:21', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 Edg/134.0.0.0', 'réussie'),
(7, 3, '2025-04-18 15:21:16', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 Edg/134.0.0.0', 'réussie'),
(8, 3, '2025-04-18 15:21:56', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 Edg/134.0.0.0', 'réussie'),
(9, 3, '2025-04-18 15:22:13', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 Edg/134.0.0.0', 'réussie'),
(10, 3, '2025-04-18 15:23:50', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 Edg/134.0.0.0', 'réussie'),
(11, 1, '2025-04-18 15:35:02', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(12, 3, '2025-04-18 17:22:26', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 Edg/134.0.0.0', 'réussie'),
(13, 4, '2025-04-18 17:26:00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 Edg/134.0.0.0', 'réussie'),
(14, 1, '2025-04-18 17:44:10', '172.20.10.3', 'Mozilla/5.0 (iPhone; CPU iPhone OS 15_8_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/15.6.6 Mobile/15E148 Safari/604.1', 'réussie'),
(15, 1, '2025-04-18 21:00:53', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(16, 4, '2025-04-19 20:48:50', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(17, 4, '2025-04-19 20:48:57', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(18, 4, '2025-04-19 20:49:00', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(19, 4, '2025-04-20 03:49:19', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(20, 4, '2025-04-20 03:49:45', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(21, 4, '2025-04-20 03:50:58', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(22, 4, '2025-04-20 03:51:17', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'échouée'),
(23, 4, '2025-04-20 03:51:25', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(24, 4, '2025-04-20 14:00:18', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(25, 4, '2025-04-20 14:03:34', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(26, 5, '2025-04-20 14:04:53', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(27, 1, '2025-04-20 14:08:41', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(28, 1, '2025-04-20 21:22:33', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'réussie'),
(29, 1, '2025-04-20 21:24:08', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'réussie'),
(30, 1, '2025-04-22 12:40:55', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(31, 1, '2025-04-22 12:44:19', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(32, 5, '2025-04-22 13:10:53', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(33, 5, '2025-04-22 22:23:03', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(34, 1, '2025-04-22 22:25:15', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(35, 1, '2025-04-23 02:07:09', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'réussie'),
(36, 1, '2025-04-23 02:08:28', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'réussie'),
(37, 5, '2025-04-23 02:39:44', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(38, 5, '2025-04-23 02:41:55', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(39, 5, '2025-04-23 02:45:06', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(40, 1, '2025-04-23 03:22:48', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(41, 1, '2025-04-23 21:06:22', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(42, 1, '2025-04-23 23:13:16', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(43, 1, '2025-04-23 23:39:53', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(44, 1, '2025-04-24 00:37:09', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(45, 1, '2025-04-24 00:49:33', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(46, 1, '2025-04-24 22:56:37', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(47, 1, '2025-04-25 00:33:10', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'réussie'),
(48, 1, '2025-04-25 21:41:57', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36 Edg/135.0.0.0', 'réussie'),
(49, 1, '2025-04-25 23:44:58', '172.20.10.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.4 Mobile/15E148 Safari/604.1', 'réussie'),
(50, 1, '2025-05-13 08:28:35', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0', 'réussie'),
(51, 1, '2025-05-13 08:40:27', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0', 'réussie'),
(52, 1, '2025-05-13 08:45:11', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0', 'réussie'),
(53, 1, '2025-05-13 08:48:59', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0', 'réussie'),
(54, 1, '2025-05-13 10:02:29', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0', 'réussie'),
(55, 1, '2025-05-13 11:57:37', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0', 'réussie');

-- --------------------------------------------------------

--
-- Structure de la table `domaines_activite`
--

CREATE TABLE `domaines_activite` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `icone` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `domaines_activite`
--

INSERT INTO `domaines_activite` (`id`, `titre`, `description`, `icone`) VALUES
(1, 'Télécoms', 'Conception, déploiement et maintenance des réseaux de télécommunication.', 'logoitc.png'),
(2, 'Informatique', 'Développement d’applications, maintenance, cybersécurité, réseaux.', 'logo moov.jpeg'),
(3, 'Bâtiment', 'Études, construction, rénovation de bâtiments publics et privés.', 'orange-logo-vector.png'),
(4, 'Énergie', 'Solutions d’énergie solaire, maintenance électrique, efficacité énergétique.', 'logoejms.png'),
(5, 'Formation', 'Formations certifiantes en IT, électricité, gestion de projet et plus.', 'cic2.png');

-- --------------------------------------------------------

--
-- Structure de la table `ejms_config`
--

CREATE TABLE `ejms_config` (
  `id` int(11) NOT NULL,
  `slogan` text NOT NULL,
  `pdf_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `ejms_config`
--

INSERT INTO `ejms_config` (`id`, `slogan`, `pdf_url`) VALUES
(1, 'De la vision à la réalisation - EJMS s\'engage !!', 'uploads/BON LIV.pdf');

-- --------------------------------------------------------

--
-- Structure de la table `equipe`
--

CREATE TABLE `equipe` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `poste` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `equipe`
--

INSERT INTO `equipe` (`id`, `nom`, `poste`, `bio`, `photo`) VALUES
(1, 'Aïssatou Diarra', 'Responsable Communication', 'Experte en communication digitale avec plus de 8 ans d’expérience.', '680786128ce72_IMG_9698.jpg'),
(2, 'Kouadio Jean-Marc', 'Chef de Projet IT', 'Passionné de nouvelles technologies, Jean-Marc pilote les projets informatiques avec rigueur.', '68078600d7089_IMG_9698.jpg'),
(3, 'Fatoumata Koné', 'Ingénieure Énergie', 'Spécialiste en solutions solaires et efficacité énergétique.', '680785e7c8f84_IMG_9698.jpg'),
(4, 'Henri Joel', 'PDG', 'Experte en communication digitale avec plus de 8 ans d’expérience.', '680814b99c600_IMG_9698.jpg'),
(5, 'Yeo Kalifa Nidjo', 'DGa', 'Experte en communication digitale avec plus de 8 ans d’expérience.', '6808150a3f9ad_IMG_9698.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `footer_company_info`
--

CREATE TABLE `footer_company_info` (
  `id` int(11) NOT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `copyright` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `footer_company_info`
--

INSERT INTO `footer_company_info` (`id`, `logo_url`, `description`, `copyright`, `created_at`, `updated_at`) VALUES
(1, 'uploads/logoJ.PNG', 'EJMS CI est une entreprise innovante spécialisée dans les télécommunications, l’informatique, l’énergie, le bâtiment, le conseil et la formation professionnelle.', '© 2025 EJMS CI. Tous droits réservés.', '2025-04-15 22:18:39', '2025-04-18 22:05:11');

-- --------------------------------------------------------

--
-- Structure de la table `footer_contacts`
--

CREATE TABLE `footer_contacts` (
  `id` int(11) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `whatsapp` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `google_map_link` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `footer_contacts`
--

INSERT INTO `footer_contacts` (`id`, `address`, `phone`, `whatsapp`, `email`, `google_map_link`, `created_at`, `updated_at`) VALUES
(1, 'Quartier Soba Non Loin De l\'Ecole Primaire Soba , Korhogo, Côte d’Ivoire', '+225 27 34 75 13 07', '+225 07 07 92 60 30 ', 'info@ejms-ci.com', 'https://goo.gl/maps/ejms-ci-exemple', '2025-04-15 22:18:59', '2025-04-18 23:06:48');

-- --------------------------------------------------------

--
-- Structure de la table `footer_languages`
--

CREATE TABLE `footer_languages` (
  `id` int(11) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `label` varchar(50) DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `footer_languages`
--

INSERT INTO `footer_languages` (`id`, `code`, `label`, `is_default`) VALUES
(1, 'fr', 'Français', 1),
(2, 'en', 'English', 0),
(3, 'ar', 'العربية', 0);

-- --------------------------------------------------------

--
-- Structure de la table `footer_legal`
--

CREATE TABLE `footer_legal` (
  `id` int(11) NOT NULL,
  `legal_mentions` text DEFAULT NULL,
  `privacy_policy` text DEFAULT NULL,
  `company_name` varchar(100) DEFAULT NULL,
  `registration_number` varchar(100) DEFAULT NULL,
  `nif` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `footer_legal`
--

INSERT INTO `footer_legal` (`id`, `legal_mentions`, `privacy_policy`, `company_name`, `registration_number`, `nif`, `created_at`, `updated_at`) VALUES
(1, 'EJMS CI, SARL au capital de 20 000 000 FCFA, immatriculée au RCCM CI-ABJ-2025-B-12345.', 'Nous collectons des données dans le respect du RGPD. En continuant, vous acceptez notre politique de confidentialité.', 'EJMS CI', 'CI-ABJ-2025-B-12345', 'NIF 123456789T', '2025-04-15 22:20:08', '2025-04-18 23:48:40');

-- --------------------------------------------------------

--
-- Structure de la table `footer_links`
--

CREATE TABLE `footer_links` (
  `id` int(11) NOT NULL,
  `label` varchar(100) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `type` enum('navigation','service','support','legal','sitemap') DEFAULT NULL,
  `position` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `footer_links`
--

INSERT INTO `footer_links` (`id`, `label`, `url`, `type`, `position`, `created_at`) VALUES
(2, 'À propos', '/ejms_ci/a_propos/a_propos.php', 'service', 2, '2025-04-15 22:19:16'),
(7, 'Contact', '/ejms_ci/contact_ejms/contact_ejms.php', 'service', 7, '2025-04-15 22:19:16'),
(8, 'Télécom', '/ejms_ci/service_detail/service_details.php?id=2', 'service', 1, '2025-04-15 22:19:16'),
(9, 'Informatique', '/ejms_ci/service_detail/service_details.php?id=1', 'service', 2, '2025-04-15 22:19:16'),
(10, 'Énergie', '/ejms_ci/service_detail/service_details.php?id=3', 'service', 3, '2025-04-15 22:19:16'),
(11, 'Bâtiment', '/ejms_ci/service_detail/service_details.php?id=8', 'service', 4, '2025-04-15 22:19:16'),
(12, 'Assistance & Conseil ', '/ejms_ci/service_detail/service_details.php?id=5', 'service', 5, '2025-04-15 22:19:16'),
(13, 'FAQ', '/ejms_ci/support/faq', 'support', 1, '2025-04-15 22:19:17'),
(14, 'Support technique', '/support/technique', 'support', 2, '2025-04-15 22:19:17'),
(15, 'Demander un devis', '/ejms_ci/contact_ejms/contact_ejms.php', 'support', 3, '2025-04-15 22:19:17'),
(16, 'Mentions légales', '/mentions-legales', 'legal', 1, '2025-04-15 22:19:17'),
(17, 'Politique de confidentialité', '/politique-confidentialite', 'legal', 2, '2025-04-15 22:19:17'),
(18, 'Plan du site', '/plan-du-site', 'sitemap', 1, '2025-04-15 22:19:17'),
(20, 'Fourniture & Mat', '/ejms_ci/service_detail/service_details.php?id=4', 'service', 6, '2025-04-26 01:34:23'),
(21, 'Formation Pro', '/ejms_ci/service_detail/service_details.php?id=6', 'service', 9, '2025-04-26 01:35:02');

-- --------------------------------------------------------

--
-- Structure de la table `footer_newsletter`
--

CREATE TABLE `footer_newsletter` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `footer_newsletter`
--

INSERT INTO `footer_newsletter` (`id`, `full_name`, `email`, `subscribed_at`) VALUES
(1, 'Nidjo Kalifa Yeo', 'kalifa@ejms.ci', '2025-04-15 22:19:52');

-- --------------------------------------------------------

--
-- Structure de la table `footer_socials`
--

CREATE TABLE `footer_socials` (
  `id` int(11) NOT NULL,
  `platform` varchar(50) DEFAULT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `footer_socials`
--

INSERT INTO `footer_socials` (`id`, `platform`, `icon_class`, `url`, `created_at`) VALUES
(1, 'LinkedIn', 'fab fa-linkedin', 'https://linkedin.com/company/ejms-ci', '2025-04-15 22:19:32'),
(2, 'Facebook', 'fab fa-facebook', 'https://facebook.com/ejmsci', '2025-04-15 22:19:32'),
(3, 'Instagram', 'fab fa-instagram', 'https://instagram.com/ejmsci', '2025-04-15 22:19:32'),
(4, 'Twitter', 'fab fa-twitter', 'https://twitter.com/ejmsci', '2025-04-15 22:19:32'),
(5, 'YouTube', 'fab fa-youtube', 'https://youtube.com/@ejmsci', '2025-04-15 22:19:32'),
(6, 'WhatsApp', 'fab fa-whatsapp', 'https://wa.me/2250797676545', '2025-04-15 22:19:32'),
(7, 'TikTok', 'fab fa-tiktok', 'https://www.tiktok.com/@ncsgroupe?_t=ZM-8vqLnAreHHK&_r=1', '2025-04-26 02:22:08');

-- --------------------------------------------------------

--
-- Structure de la table `header_images`
--

CREATE TABLE `header_images` (
  `id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `header_images`
--

INSERT INTO `header_images` (`id`, `image_url`, `description`, `created_at`) VALUES
(1, '../EJMS/1.jpg', 'img', '2025-04-14 00:53:46'),
(2, '../EJMS/2.jpg', 'img', '2025-04-14 00:53:58'),
(3, '../EJMS/3.jpg', 'img', '2025-04-14 00:54:14'),
(4, '../EJMS/4.jpg', 'img', '2025-04-14 00:54:23'),
(5, '../IMG/EJ/1.png', '  ', '2025-04-17 19:55:06'),
(6, '../IMG/EJ/2.png', ' ', '2025-04-17 19:55:39'),
(7, '../IMG/EJ/3.png', ' ', '2025-04-17 19:55:54'),
(8, '../IMG/EJ/3.png', ' ', '2025-04-17 19:56:09'),
(9, '../IMG/EJ/4.png', ' ', '2025-04-17 19:56:23'),
(10, '../IMG/EJ/5.png', ' ', '2025-04-17 19:56:35'),
(11, '../IMG/EJ/6.png', ' ', '2025-04-17 19:56:46'),
(12, '../IMG/EJ/7.png', ' ', '2025-04-17 19:57:06'),
(13, '../IMG/EJ/8.png', ' ', '2025-04-17 19:57:16'),
(14, '../IMG/EJ/9.png', ' ', '2025-04-17 19:57:31'),
(15, '../IMG/EJ/10.png', ' ', '2025-04-17 19:57:46'),
(16, '../IMG/EJ/11.png', ' ', '2025-04-17 19:58:05'),
(17, '../IMG/EJ/12.png', ' ', '2025-04-17 19:58:18'),
(18, '../IMG/EJ/13.png', ' ', '2025-04-17 19:58:34'),
(19, '../IMG/acc1.jpg', 'zieulfe', '2025-04-20 13:29:24');

-- --------------------------------------------------------

--
-- Structure de la table `inscription`
--

CREATE TABLE `inscription` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `telephone` varchar(15) DEFAULT NULL,
  `adresse` text DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `cv` varchar(255) DEFAULT NULL,
  `ville` varchar(100) DEFAULT NULL,
  `pays` varchar(100) DEFAULT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp(),
  `statut` enum('actif','inactif','banni') DEFAULT 'actif',
  `role` enum('utilisateur','administrateur','moderateur') DEFAULT 'utilisateur',
  `derniere_connexion` datetime DEFAULT NULL,
  `token_confirmation` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inscription`
--

INSERT INTO `inscription` (`id`, `nom`, `prenom`, `email`, `mot_de_passe`, `telephone`, `adresse`, `date_naissance`, `photo`, `cv`, `ville`, `pays`, `date_inscription`, `statut`, `role`, `derniere_connexion`, `token_confirmation`) VALUES
(1, 'Yeo', 'kalifa', 'kalifayeo11@gmail.com', '$2y$10$C1BcV7OPnXkvCzuX3qzpcuOOol7S74xgwjHJZJmPmhZaZOKYFD5UG', '0797676545', 'yopougon', '2025-04-18', 'IMG_9698.jpg', 'Introduction à Laravel.pdf', 'abidjan', 'cote divoire', '2025-04-18 13:39:19', 'actif', 'utilisateur', '2025-05-13 11:57:37', NULL),
(3, 'soro', 'kalifa', 'sk@gmail.com', '$2y$10$SX.mdj4ttHyAlxhImWbusOPSxj7ycSxH4STu/hs95N8qq7JNfMjiu', '12354855', '19 BP 1152', '2025-04-18', NULL, NULL, 'Abidjan', 'Côte d’Ivoire', '2025-04-18 15:02:47', 'actif', 'utilisateur', '2025-04-18 17:22:25', NULL),
(4, 'YEO', 'kalifa nidjo', 'skolo@gmail.com', '$2y$10$g9pMYqTMpIwsw/BRSLCKMOBlJEpKZFtWi70Z2aM9/pJ8H0Eleh9Ge', '0797676545', '19 BP 1152', '2025-04-18', NULL, NULL, 'Abidjan', 'Côte d’Ivoire', '2025-04-18 17:25:32', 'actif', 'utilisateur', '2025-04-20 14:03:33', NULL),
(5, 'JOEL', 'Henri', 'b@gmail.com', '$2y$10$33dlJHNf09sWvbnVrq50LeNo7a4xmhIGDm2HeC/lSsFj4hVJfXkJ6', '0797676545', 'abobo', '2025-04-01', 'IMG_9698.jpg', 'Diplôme kalifa yeo (2).pdf', 'Abidjan', 'Côte d’Ivoire', '2025-04-20 14:04:42', 'actif', 'utilisateur', '2025-04-23 02:45:06', NULL),
(6, 'Yeo', 'Adama', 'yeoejms@gmail.com', '$2y$10$hWwqK7DjkxBtx/MFMJQ/6ura7eo79bjcKxl5t9yMCizrIgUOumnHS', '', 'Korhogo ', '2025-04-23', NULL, NULL, 'Korhogo', 'C\'ote', '2025-04-23 21:29:25', 'actif', 'utilisateur', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `inscriptions`
--

CREATE TABLE `inscriptions` (
  `id` int(11) NOT NULL,
  `nom_complet` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `niveau_etude` varchar(100) DEFAULT NULL,
  `profession` varchar(100) DEFAULT NULL,
  `commentaire` text DEFAULT NULL,
  `formation_id` int(11) DEFAULT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inscriptions`
--

INSERT INTO `inscriptions` (`id`, `nom_complet`, `email`, `telephone`, `niveau_etude`, `profession`, `commentaire`, `formation_id`, `date_inscription`) VALUES
(1, 'yeo nidjo kalifa', 'kalifayeo11@gmail.com', '0797676545', NULL, NULL, NULL, 2, '2025-04-18 13:39:13'),
(2, 'yeo nidjo ', 'kalifayeo08@icloud.com', '0565881590', 'BTS', 'Étudiant', 'kuhqfc klbmlfibqlsfuxubldlqsxdlk, l,f', 1, '2025-04-18 13:54:27'),
(3, 'kalifa nidjo YEO', 'kalifayeo11@gmail.com', '0797676545', 'BEPC', 'Sans emploi', 'dsqkfbelzufzbif', 3, '2025-04-23 05:52:57'),
(4, '', '', '', '', '', '', 1, '2025-04-23 06:32:51'),
(5, '', '', '', '', '', '', 2, '2025-04-24 13:37:26'),
(6, '', '', '', '', '', '', 5, '2025-04-25 01:01:01'),
(7, 'kalifa nidjo YEO', 'kalifayeo11@gmail.com', '0797676545', 'CEP', 'Élève', 'hgdxbrxjc', 5, '2025-04-25 01:01:42');

-- --------------------------------------------------------

--
-- Structure de la table `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `lien` varchar(255) DEFAULT NULL,
  `ordre` int(11) DEFAULT 0,
  `actif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `menus`
--

INSERT INTO `menus` (`id`, `nom`, `lien`, `ordre`, `actif`) VALUES
(1, 'Accueil', '/ejms_ci/index.php', 1, 1),
(2, 'À propos', '	/ejms_ci/a_propos/a_propos.php', 2, 1),
(4, 'Réalisations', '	/ejms_ci/index.php#realisations-section', 4, 1),
(5, 'Actualité', '	/ejms_ci/index.php#actualites-section', 5, 0),
(6, 'Médiathèque', '#', 6, 1),
(7, 'Formations', '#', 7, 1),
(10, 'Contact', '/ejms_ci/contact_ejms/contact_ejms.php', 9, 1),
(19, 'Services', '#', 2, 1),
(20, 'kalifa', '#', 1, 0);

-- --------------------------------------------------------

--
-- Structure de la table `mot_fondateur`
--

CREATE TABLE `mot_fondateur` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `fonction` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `mot_fondateur`
--

INSERT INTO `mot_fondateur` (`id`, `nom`, `fonction`, `message`, `photo`) VALUES
(1, 'Yeo Adama Alias Jupiter', 'Fondateur & DG', 'Depuis sa création, EJMS s’est donnée pour mission de créer de la valeur dans chaque domaine d’intervention. Nous croyons en un avenir où technologie et savoir-faire se conjuguent pour offrir des solutions complètes et pertinentes.', '1745322801_IMG_9698.jpg');

-- --------------------------------------------------------

--
-- Structure de la table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `newsletter`
--

INSERT INTO `newsletter` (`id`, `full_name`, `email`, `subscribed_at`) VALUES
(1, 'yeo', 'kalifayeo11@gmail.com', '2025-04-26 02:40:57'),
(2, 'kalifa', 'kalifayeo1@gmail.com', '2025-04-26 02:47:47'),
(3, 'yeo', 'kalifayeeo11@gmail.com', '2025-04-26 03:20:58'),
(4, 'Kalifa', 'kalifayeo080@icloud.com', '2025-04-26 03:32:07'),
(5, 'kalifa', 'skalifayeo11@gmail.com', '2025-04-28 01:12:07'),
(6, 'yeo', 'klalifayeo11@gmail.com', '2025-04-28 01:13:31'),
(7, 'Yeo', 'kalifayeo08@icloud.com', '2025-04-28 01:46:34');

-- --------------------------------------------------------

--
-- Structure de la table `nos_realisation`
--

CREATE TABLE `nos_realisation` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `categorie` varchar(255) DEFAULT NULL,
  `client` varchar(255) DEFAULT NULL,
  `image_couverture` varchar(255) DEFAULT NULL,
  `galerie_images` text DEFAULT NULL,
  `technologies_utilisees` text DEFAULT NULL,
  `video_presentation` varchar(255) DEFAULT NULL,
  `lien_projet` varchar(255) DEFAULT NULL,
  `temoignage_client` text DEFAULT NULL,
  `statistiques_resultats` text DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `pdf_presentation` varchar(255) DEFAULT NULL,
  `status_publication` enum('publié','brouillon') DEFAULT 'brouillon',
  `ordre_affichage` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `icone` varchar(255) NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `nos_realisation`
--

INSERT INTO `nos_realisation` (`id`, `titre`, `description`, `categorie`, `client`, `image_couverture`, `galerie_images`, `technologies_utilisees`, `video_presentation`, `lien_projet`, `temoignage_client`, `statistiques_resultats`, `tags`, `pdf_presentation`, `status_publication`, `ordre_affichage`, `created_at`, `updated_at`, `icone`, `date_creation`) VALUES
(1, 'Installation d’un réseau sécurisé', 'Réalisation d’une infrastructure sécurisée dans une entreprise de télécom.', 'informatique', '', '', '', '', '', '', '', '', '', '', 'brouillon', 0, '2025-04-19 23:14:50', '2025-04-19 23:40:32', 'reseau1.png', '0000-00-00 00:00:00'),
(2, 'Optimisation du Wi-Fi', 'Optimisation du réseau sans fil dans un hôpital pour une couverture complète.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'brouillon', 0, '2025-04-19 23:14:50', '2025-04-19 23:14:50', 'wifi_opt.png', '2025-04-14 21:37:14'),
(3, 'Migration Cloud', 'Migration complète d’un data center vers une solution Cloud.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'brouillon', 0, '2025-04-19 23:14:50', '2025-04-19 23:14:50', 'cloud_mig.png', '2025-04-14 21:37:14'),
(5, 'Nom du projet', 'Description détaillée du projet ici...', 'Site Web', 'Client XYZ', '../IMG/EJ/1.png', '../IMG/EJ/1.png,../IMG/EJ/2.png,../IMG/EJ/3.png,../IMG/EJ/4.png,../IMG/EJ/5.png', 'HTML, CSS, JavaScript, PHP', '../IMG/1.mp4', 'https://site-du-projet.com', 'Ce projet a dépassé nos attentes.', 'Nombre de visiteurs: 5000/mois, taux de conversion: 10%', 'web, vitrine, entreprise', 'https://exemple.com/projet.pdf', 'publié', 1, '2025-04-19 23:42:41', '2025-04-20 00:06:11', '../IMG/EJ/1.png', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `nos_statistiques`
--

CREATE TABLE `nos_statistiques` (
  `id` int(11) NOT NULL,
  `chiffre` varchar(50) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `nos_statistiques`
--

INSERT INTO `nos_statistiques` (`id`, `chiffre`, `titre`, `message`) VALUES
(1, '+200', 'Projets réalisés avec succès', 'Nous avons accompagné de nombreuses entreprises dans leur transformation digitale, en leur fournissant des solutions sur mesure et innovantes.'),
(2, '+10', 'Années d\'expérience, nous avons acquis un savoir-faire solide', 'Cette expérience nous permet de vous proposer des solutions adaptées à vos besoins, garantissant efficacité et performance.'),
(3, '+40', 'Collaborateurs passionnés et compétents', 'Notre équipe est dédiée à vous offrir des solutions innovantes et personnalisées pour répondre à tous vos besoins.');

-- --------------------------------------------------------

--
-- Structure de la table `parametres`
--

CREATE TABLE `parametres` (
  `id` int(11) NOT NULL,
  `logo_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `parametres`
--

INSERT INTO `parametres` (`id`, `logo_url`) VALUES
(1, '../EJMS/logoJ.PNG');

-- --------------------------------------------------------

--
-- Structure de la table `partenaires`
--

CREATE TABLE `partenaires` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `logo` varchar(255) NOT NULL,
  `lien_site` varchar(255) DEFAULT NULL,
  `date_ajout` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `partenaires`
--

INSERT INTO `partenaires` (`id`, `nom`, `logo`, `lien_site`, `date_ajout`) VALUES
(5, 'ITC', '1745113742_logoitc.png', 'https://itc.com', '2025-04-20 01:49:02'),
(6, 'cic', '1745113763_cic2.png', 'https://itc.com', '2025-04-20 01:49:23'),
(7, 'innov', '1745113790_logo innov.jpeg', 'https://itc.com', '2025-04-20 01:49:50'),
(8, 'camusat', '1745113822_400_camusat-web-logo.png', 'https://itc.com', '2025-04-20 01:50:22'),
(9, 'mtn', '1745113844_mtn-logo.jpg', 'https://itc.com', '2025-04-20 01:50:44'),
(10, 'orange', '1745113862_orange-logo-vector.png', 'https://itc.com', '2025-04-20 01:51:02'),
(11, 'moov', '1745113881_logo moov.jpeg', 'https://itc.com', '2025-04-20 01:51:21');

-- --------------------------------------------------------

--
-- Structure de la table `photos`
--

CREATE TABLE `photos` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `fichier` varchar(255) NOT NULL,
  `type` varchar(50) DEFAULT 'galerie',
  `section_associee` varchar(100) DEFAULT NULL,
  `id_reference` int(11) DEFAULT NULL,
  `date_ajout` datetime DEFAULT current_timestamp(),
  `statut` enum('actif','inactif') DEFAULT 'actif',
  `auteur` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `photos`
--

INSERT INTO `photos` (`id`, `titre`, `description`, `alt_text`, `fichier`, `type`, `section_associee`, `id_reference`, `date_ajout`, `statut`, `auteur`) VALUES
(1, 'Telecomunication', 'Tu veux qu’on stylise un peu tout ça ou tu préfères intégrer dans un template déjà en place ?\r\nOn peut aussi faire des pages responsive Bootstrap si tu veux 💥\r\n\r\nDis-moi la suite chef 😎', NULL, '7.png', 'galerie', NULL, NULL, '2025-04-18 03:03:31', 'actif', NULL),
(13, 'informatique', 'oi\",zrmjicrvoTu veux qu’on stylise un peu tout ça ou tu préfères intégrer dans un template déjà en place ?\r\nOn peut aussi faire des pages responsive Bootstrap si tu veux 💥\r\njomhihyoh', NULL, 'ChatGPT Image 17 avr. 2025, 16_57_31.png', 'galerie', NULL, NULL, '2025-04-18 10:18:16', 'actif', NULL),
(15, '✅ Énergie', 'Tu veux qu’on stylise un peu tout ça ou tu préfères intégrer dans un template déjà en place ?\r\nOn peut aussi faire des pages responsive Bootstrap si tu veux 💥\r\nTu veux qu’on stylise un peu tout ça ou tu préfères intégrer dans un template déjà en place ?\r\nOn peut aussi faire des pages responsive Bootstrap si tu veux 💥\r\nTu veux qu’on stylise un peu tout ça ou tu préfères intégrer dans un template déjà en place ?\r\nOn peut aussi faire des pages responsive Bootstrap si tu veux 💥\r\nTu veux qu’on stylise un peu tout ça ou tu préfères intégrer dans un template déjà en place ?\r\nOn peut aussi faire des pages responsive Bootstrap si tu veux 💥\r\n', NULL, 'cic2.png', 'galerie', NULL, NULL, '2025-04-20 03:24:29', 'actif', NULL),
(16, '✅ Énergie', 'Tu veux qu’on stylise un peu tout ça ou tu préfères intégrer dans un template déjà en place ?\r\nOn peut aussi faire des pages responsive Bootstrap si tu veux 💥\r\nTu veux qu’on stylise un peu tout ça ou tu préfères intégrer dans un template déjà en place ?\r\nOn peut aussi faire des pages responsive Bootstrap si tu veux 💥\r\nTu veux qu’on stylise un peu tout ça ou tu préfères intégrer dans un template déjà en place ?\r\nOn peut aussi faire des pages responsive Bootstrap si tu veux 💥\r\nTu veux qu’on stylise un peu tout ça ou tu préfères intégrer dans un template déjà en place ?\r\nOn peut aussi faire des pages responsive Bootstrap si tu veux 💥\r\n', NULL, 'cic2.png', 'galerie', NULL, NULL, '2025-04-20 11:41:01', 'actif', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `planning_sessions`
--

CREATE TABLE `planning_sessions` (
  `id` int(11) NOT NULL,
  `formation_id` int(11) DEFAULT NULL,
  `date_session` date DEFAULT NULL,
  `heure_debut` time DEFAULT NULL,
  `heure_fin` time DEFAULT NULL,
  `lieu` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `planning_sessions`
--

INSERT INTO `planning_sessions` (`id`, `formation_id`, `date_session`, `heure_debut`, `heure_fin`, `lieu`, `created_at`) VALUES
(1, 1, '2025-04-18', '08:00:00', '18:00:00', 'yapougon-palais', '2025-04-18 11:33:33'),
(2, 4, '2025-04-26', '08:00:00', '18:00:00', 'abobo', '2025-04-25 23:22:43'),
(3, 2, '2025-04-28', '05:30:00', '17:00:00', 'cocody', '2025-04-25 23:23:13');

-- --------------------------------------------------------

--
-- Structure de la table `publications`
--

CREATE TABLE `publications` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `contenu` text DEFAULT NULL,
  `categorie` varchar(50) DEFAULT NULL,
  `date_publication` datetime DEFAULT current_timestamp(),
  `actif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icone` varchar(100) DEFAULT NULL,
  `video_presentation` text DEFAULT NULL,
  `date_ajout` datetime DEFAULT current_timestamp(),
  `liste_fonctionnalites` text DEFAULT NULL,
  `avantages` text DEFAULT NULL,
  `galerie_images` text DEFAULT NULL,
  `temoignages` text DEFAULT NULL,
  `documents_telechargeables` text DEFAULT NULL,
  `section_FAQ` text DEFAULT NULL,
  `appel_action` text DEFAULT NULL,
  `formulaire_contact_service` text DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `technologies_utilisees` text DEFAULT NULL,
  `statistiques_impacts` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id`, `titre`, `description`, `icone`, `video_presentation`, `date_ajout`, `liste_fonctionnalites`, `avantages`, `galerie_images`, `temoignages`, `documents_telechargeables`, `section_FAQ`, `appel_action`, `formulaire_contact_service`, `tags`, `technologies_utilisees`, `statistiques_impacts`) VALUES
(1, '✅ Informatique', 'Gestion, installation et maintenance de systèmes informatiques, serveurs, postes clients et logiciels, pour garantir un environnement numérique performant et sécurisé.', 'ChatGPT Image 13 avr. 2025, 15_34_20.png', NULL, '2025-04-14 00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, '✅ Télécom', 'Mise en place et maintenance de solutions de télécommunications : câblage, réseau téléphonique, interconnexion de sites et installation d’équipements VoIP pour une communication fluide et fiable.\r\n\r\n', 'ej.jpg', NULL, '2025-04-14 00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, '✅ Énergie', 'Solutions d’alimentation électrique (onduleurs, panneaux solaires, groupes électrogènes) pour assurer une autonomie énergétique adaptée aux besoins professionnels et domestiques.', 'ico.jpg', NULL, '2025-04-14 00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, '✅ Fourniture de matériel technologique', 'Vente et livraison de matériels informatiques, réseaux et électroniques : ordinateurs, imprimantes, routeurs, caméras de surveillance, accessoires, etc.', 'ChatGPT Image 13 avr. 2025, 15_34_20.png', NULL, '2025-04-14 00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, '✅ Assistance et conseil', 'Accompagnement personnalisé pour le choix, l’installation et l’utilisation optimale de vos équipements et infrastructures technologiques, avec un support technique à l’écoute.', 'ico.jpg', NULL, '2025-04-14 00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, '✅ Formations', 'Sessions de formation adaptées aux besoins des entreprises et particuliers en informatique, bureautique, réseaux, cybersécurité et gestion de systèmes.', 'ej.jpg', NULL, '2025-04-14 00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, '✅ Électricité', 'Réalisation de travaux électriques pour les bâtiments résidentiels, commerciaux et industriels : installation, dépannage et mise en conformité des installations.', 'ej.jpg', NULL, '2025-04-14 00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, '✅ Bâtiment', 'Travaux de construction, rénovation et aménagement d’espaces professionnels ou privés avec un souci de qualité, durabilité et conformité aux normes.', 'ChatGPT Image 13 avr. 2025, 15_34_20.png', NULL, '2025-04-14 00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 'Création de sites de Kalifa', 'Nous concevons des boutiques en ligne modernes, rapides et sécurisées pour booster vos ventes.', '4.png', '1.mp4', '2025-04-19 22:12:20', 'Paiement sécurisé;Gestion des stocks;Interface mobile responsive;Historique des commandes;Suivi des livraisons', 'Augmentation des ventes;Meilleure visibilité en ligne;Automatisation des processus commerciaux', '1.png;2.png;3.png;4.png;5.png', '“Grâce à ce service, mes ventes ont doublé en 3 mois !” - M. Coulibaly\r\n“Interface très professionnelle, facile à gérer.” - Mme Traoré', 'fiche-technique.pdf;guide-utilisation.pdf', 'Q : Puis-je gérer moi-même la boutique ?\r\nR : Oui, vous avez un back-office complet.\r\n\r\nQ : Puis-je intégrer un service de livraison ?\r\nR : Absolument, nous vous accompagnons dans cela.', 'https://wa.me/2250700000000', '<form><input type=\"text\" placeholder=\"Votre nom\"><br><input type=\"email\" placeholder=\"Votre email\"><br><textarea placeholder=\"Votre message\"></textarea><br><button>Envoyer</button></form>', 'e-commerce, boutique, site web, vente en ligne, solution numérique', 'HTML, CSS, JavaScript, PHP, MySQL, Laravel, WooCommerce', '✔️ 30 projets livrés en 2024\r\n✔️ 95% de satisfaction client\r\n✔️ 2x plus de visiteurs en moyenne'),
(12, 'kalifaooo', 'sjdbhflflbcl xb,ubluzbcliblibgfrbrbgf', '14.png', NULL, '2025-05-01 00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, 'KALIFA', 'LZMKHEIFCARBFXUPMGDQFBCPZBP HPGFDQXUPUNPBGUBICURGBQILBDGLIBBLQDSFB FHC GB ICUPFIUMIGDB SXLLBC LDF', 'orange-logo-vector.png', NULL, '2025-05-13 00:00:00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `sous_menus`
--

CREATE TABLE `sous_menus` (
  `id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `lien` varchar(255) DEFAULT NULL,
  `ordre` int(11) DEFAULT 0,
  `actif` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `sous_menus`
--

INSERT INTO `sous_menus` (`id`, `menu_id`, `nom`, `lien`, `ordre`, `actif`) VALUES
(7, 6, 'Galerie photos', '/ejms_ci/photo&video&b/galerie_photo.php', 1, 1),
(8, 6, 'Vidéos', '/ejms_ci/photo&video&b/videos.php', 2, 1),
(9, 6, 'Brochures & PDF', '/ejms_ci/photo&video&b/brochures.php', 3, 1),
(10, 7, 'Catalogue des formations', '../affiche_formation/catalogue_formations.php', 1, 1),
(11, 7, 'Planning des sessions', '/ejms_ci/affiche_formation/planning_sessions.php', 2, 1),
(12, 7, 'Inscription en ligne', '../affiche_formation/inscription_en_ligne.php', 3, 1),
(17, 19, 'Creation d\'Application', '/ejms_ci/service_detail/service_details.php?id=10', 1, 1),
(18, 19, 'Informatique', '/ejms_ci/service_detail/service_details.php?id=1', 2, 1),
(19, 19, 'Télécom', '/ejms_ci/service_detail/service_details.php?id=2', 3, 1),
(20, 19, 'Energie', '/ejms_ci/service_detail/service_details.php?id=3', 4, 1),
(21, 19, 'Fourniture de Matériels', '/ejms_ci/service_detail/service_details.php?id=4', 5, 1),
(22, 19, 'Assistance & Conseil', '/ejms_ci/service_detail/service_details.php?id=5', 7, 1),
(23, 19, 'Formation Pro', '/ejms_ci/service_detail/service_details.php?id=6', 8, 1),
(24, 19, 'Electricité', '/ejms_ci/service_detail/service_details.php?id=7', 9, 1),
(25, 19, 'Bâtiment', '/ejms_ci/service_detail/service_details.php?id=8', 10, 1);

-- --------------------------------------------------------

--
-- Structure de la table `stats_apropos`
--

CREATE TABLE `stats_apropos` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) DEFAULT NULL,
  `valeur` int(11) DEFAULT NULL,
  `icone` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `stats_apropos`
--

INSERT INTO `stats_apropos` (`id`, `titre`, `valeur`, `icone`) VALUES
(1, 'Projets réalisés', 120, 'fa fa-star'),
(2, 'Clients satisfaits', 80, 'fa fa-cog'),
(3, 'Domaines d’intervention', 5, 'fa fa-star'),
(4, 'Formations dispensées', 60, 'fa fa-book'),
(5, 'batiment', 30, 'fa fa-cloud');

-- --------------------------------------------------------

--
-- Structure de la table `videos`
--

CREATE TABLE `videos` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `lien_video` varchar(500) NOT NULL,
  `miniature` varchar(255) DEFAULT NULL,
  `date_ajout` datetime DEFAULT current_timestamp(),
  `statut` enum('actif','inactif') DEFAULT 'actif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `videos`
--

INSERT INTO `videos` (`id`, `titre`, `description`, `lien_video`, `miniature`, `date_ajout`, `statut`) VALUES
(5, 'Telecom', 'Gestion, installation et maintenance de systèmes informatiques, serveurs, postes clients et logiciel...', 'http://localhost/ejms_ci/IMG/2.mp4', 'ChatGPT Image 17 avr. 2025, 16_57_31.png', '2025-04-18 03:21:40', 'actif'),
(6, 'informatique', 'Gestion, installation et maintenance de systèmes informatiques, serveurs, postes clients et logiciel...', 'http://localhost/ejms_ci/IMG/1.mp4', NULL, '2025-04-18 03:22:10', 'actif');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `actualites`
--
ALTER TABLE `actualites`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `a_propos`
--
ALTER TABLE `a_propos`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `brochures`
--
ALTER TABLE `brochures`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `catalogue_formations`
--
ALTER TABLE `catalogue_formations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `connexion`
--
ALTER TABLE `connexion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `domaines_activite`
--
ALTER TABLE `domaines_activite`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `ejms_config`
--
ALTER TABLE `ejms_config`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `equipe`
--
ALTER TABLE `equipe`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `footer_company_info`
--
ALTER TABLE `footer_company_info`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `footer_contacts`
--
ALTER TABLE `footer_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `footer_languages`
--
ALTER TABLE `footer_languages`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `footer_legal`
--
ALTER TABLE `footer_legal`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `footer_links`
--
ALTER TABLE `footer_links`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `footer_newsletter`
--
ALTER TABLE `footer_newsletter`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `footer_socials`
--
ALTER TABLE `footer_socials`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `header_images`
--
ALTER TABLE `header_images`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `inscription`
--
ALTER TABLE `inscription`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `formation_id` (`formation_id`);

--
-- Index pour la table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `mot_fondateur`
--
ALTER TABLE `mot_fondateur`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Index pour la table `nos_realisation`
--
ALTER TABLE `nos_realisation`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `nos_statistiques`
--
ALTER TABLE `nos_statistiques`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `parametres`
--
ALTER TABLE `parametres`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `partenaires`
--
ALTER TABLE `partenaires`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `photos`
--
ALTER TABLE `photos`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `planning_sessions`
--
ALTER TABLE `planning_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `formation_id` (`formation_id`);

--
-- Index pour la table `publications`
--
ALTER TABLE `publications`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `sous_menus`
--
ALTER TABLE `sous_menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Index pour la table `stats_apropos`
--
ALTER TABLE `stats_apropos`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `actualites`
--
ALTER TABLE `actualites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `a_propos`
--
ALTER TABLE `a_propos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `brochures`
--
ALTER TABLE `brochures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `catalogue_formations`
--
ALTER TABLE `catalogue_formations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `connexion`
--
ALTER TABLE `connexion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT pour la table `domaines_activite`
--
ALTER TABLE `domaines_activite`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `ejms_config`
--
ALTER TABLE `ejms_config`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `equipe`
--
ALTER TABLE `equipe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `footer_company_info`
--
ALTER TABLE `footer_company_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `footer_contacts`
--
ALTER TABLE `footer_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `footer_languages`
--
ALTER TABLE `footer_languages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `footer_legal`
--
ALTER TABLE `footer_legal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `footer_links`
--
ALTER TABLE `footer_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `footer_newsletter`
--
ALTER TABLE `footer_newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `footer_socials`
--
ALTER TABLE `footer_socials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `header_images`
--
ALTER TABLE `header_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `inscription`
--
ALTER TABLE `inscription`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `mot_fondateur`
--
ALTER TABLE `mot_fondateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `nos_realisation`
--
ALTER TABLE `nos_realisation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `nos_statistiques`
--
ALTER TABLE `nos_statistiques`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `parametres`
--
ALTER TABLE `parametres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `partenaires`
--
ALTER TABLE `partenaires`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `photos`
--
ALTER TABLE `photos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `planning_sessions`
--
ALTER TABLE `planning_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `publications`
--
ALTER TABLE `publications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `sous_menus`
--
ALTER TABLE `sous_menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `stats_apropos`
--
ALTER TABLE `stats_apropos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `connexion`
--
ALTER TABLE `connexion`
  ADD CONSTRAINT `connexion_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `inscription` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `inscriptions`
--
ALTER TABLE `inscriptions`
  ADD CONSTRAINT `inscriptions_ibfk_1` FOREIGN KEY (`formation_id`) REFERENCES `catalogue_formations` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `planning_sessions`
--
ALTER TABLE `planning_sessions`
  ADD CONSTRAINT `planning_sessions_ibfk_1` FOREIGN KEY (`formation_id`) REFERENCES `catalogue_formations` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `sous_menus`
--
ALTER TABLE `sous_menus`
  ADD CONSTRAINT `sous_menus_ibfk_1` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
