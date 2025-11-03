-- phpMyAdmin SQL Dump
-- version 4.8.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le :  mer. 23 nov. 2022 à 16:33
-- Version du serveur :  10.1.36-MariaDB
-- Version de PHP :  7.2.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `henriette_tfc`
--

-- --------------------------------------------------------

--
-- Structure de la table `admin`
--

CREATE TABLE `admin` (
  `id` int(14) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'henriette', '827ccb0eea8a706c4c34a16891f84e7b'),
(2, 'divin', '827ccb0eea8a706c4c34a16891f84e7b'),
(3, 'admin', '827ccb0eea8a706c4c34a16891f84e7b');

-- --------------------------------------------------------

--
-- Structure de la table `answer`
--

CREATE TABLE `answer` (
  `id` int(14) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `ref_id` int(14) DEFAULT NULL,
  `point` int(14) DEFAULT NULL,
  `notation` int(14) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `answer`
--

INSERT INTO `answer` (`id`, `name`, `ref_id`, `point`, `notation`) VALUES
(16, 'vrai', 1, NULL, 1),
(17, 'faux', 1, NULL, 0),
(18, 'henriette', 2, NULL, 0),
(19, 'barbie', 2, NULL, 0),
(20, 'kinzonzi', 2, NULL, 1),
(21, 'remise', 3, NULL, 1),
(22, 'escompte', 3, NULL, 0),
(23, 'ristourne', 3, NULL, 0),
(24, 'ristourne', 4, NULL, 1),
(25, 'rabain', 4, NULL, 0),
(26, 'remise', 4, NULL, 0),
(27, 'remise', 5, NULL, 0),
(28, 'rabais', 5, NULL, 1),
(29, 'ristourne', 5, NULL, 0);

-- --------------------------------------------------------

--
-- Structure de la table `eleve`
--

CREATE TABLE `eleve` (
  `code_eleve` int(14) NOT NULL,
  `nom_utilisateur` varchar(25) DEFAULT NULL,
  `mot_de_passe` varchar(255) DEFAULT NULL,
  `enclaire` varchar(255) NOT NULL,
  `classe` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `eleve`
--

INSERT INTO `eleve` (`code_eleve`, `nom_utilisateur`, `mot_de_passe`, `enclaire`, `classe`) VALUES
(9, 'DIENENA EDJADJO HENRIETTE', '81dc9bdb52d04dc20036dbd8313ed055', '1234', '2Ã¨meCom');

-- --------------------------------------------------------

--
-- Structure de la table `question`
--

CREATE TABLE `question` (
  `id` int(14) NOT NULL,
  `enonce` varchar(255) DEFAULT NULL,
  `ref_id` int(14) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `question`
--

INSERT INTO `question` (`id`, `enonce`, `ref_id`) VALUES
(7, 'le troc est definie comme un echange des biens contre bien?', 1),
(8, 'qui est le pere de la comptabilitÃ¨ au congo?', 2),
(9, 'quelle reduction est accorder quand un client achete beaucoup des produits?', 3),
(10, 'Quelle reduction est accordÃ© quand un client paie une dette avant l\'echÃ©ance?', 4),
(11, 'Quelle reduction est accordÃ© quand un clientr achÃ¨te un produit qui a dÃ©faut de fabrication?', 5);

-- --------------------------------------------------------

--
-- Structure de la table `resultat`
--

CREATE TABLE `resultat` (
  `id` int(14) NOT NULL,
  `question` varchar(255) DEFAULT NULL,
  `reponse` varchar(255) DEFAULT NULL,
  `nom_complet` varchar(255) DEFAULT NULL,
  `point` int(14) NOT NULL,
  `dates` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `resultat`
--

INSERT INTO `resultat` (`id`, `question`, `reponse`, `nom_complet`, `point`, `dates`) VALUES
(1, 'C\'est quoi HTML?', 'Ecopol', 'admin', 0, '20/10/2022 20:12'),
(2, 'C\'est quoi UML?', 'Home Page', 'admin', 0, '20/10/2022 20:12'),
(3, 'C\'est quoi CSS?', 'Coco', 'admin', 0, '20/10/2022 20:12'),
(4, 'C\'est quoi PHP?', 'Home Page', 'admin', 0, '20/10/2022 20:12'),
(5, 'C\'est quoi JS?', 'JSON', 'admin', 0, '20/10/2022 20:12'),
(6, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 20:13'),
(7, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 20:13'),
(8, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 20:13'),
(9, 'C\'est quoi PHP?', 'Home Page', 'admin', 0, '20/10/2022 20:13'),
(10, 'C\'est quoi JS?', 'JSON', 'admin', 0, '20/10/2022 20:13'),
(11, 'C\'est quoi HTML?', 'Home Page', 'admin', 0, '20/10/2022 20:17'),
(12, 'C\'est quoi UML?', 'Home Page', 'admin', 0, '20/10/2022 20:17'),
(13, 'C\'est quoi CSS?', 'couci couca', 'admin', 0, '20/10/2022 20:17'),
(14, 'C\'est quoi PHP?', 'Home Page', 'admin', 0, '20/10/2022 20:17'),
(15, 'C\'est quoi JS?', 'Home Page', 'admin', 0, '20/10/2022 20:17'),
(16, 'C\'est quoi HTML?', 'Ecopol', 'admin', 0, '20/10/2022 20:18'),
(17, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 20:18'),
(18, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 20:18'),
(19, 'C\'est quoi PHP?', 'Home', 'admin', 0, '20/10/2022 20:18'),
(20, 'C\'est quoi JS?', 'JSON', 'admin', 0, '20/10/2022 20:18'),
(21, 'C\'est quoi HTML?', 'Ecopol', 'admin', 0, '20/10/2022 20:21'),
(22, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 20:21'),
(23, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 20:21'),
(24, 'C\'est quoi PHP?', 'Home', 'admin', 0, '20/10/2022 20:21'),
(25, 'C\'est quoi JS?', 'JSON', 'admin', 0, '20/10/2022 20:21'),
(26, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 20:28'),
(27, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 20:28'),
(28, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 20:28'),
(29, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 20:28'),
(30, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 20:28'),
(31, 'C\'est quoi HTML?', 'Ecopol', 'admin', 0, '20/10/2022 20:32'),
(32, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 20:32'),
(33, 'C\'est quoi CSS?', 'couci couca', 'admin', 0, '20/10/2022 20:32'),
(34, 'C\'est quoi PHP?', 'Home Page', 'admin', 0, '20/10/2022 20:32'),
(35, 'C\'est quoi JS?', 'Home Page', 'admin', 0, '20/10/2022 20:32'),
(36, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 20:38'),
(37, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 20:38'),
(38, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 20:38'),
(39, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 20:38'),
(40, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 20:38'),
(41, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 20:39'),
(42, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 20:39'),
(43, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 20:39'),
(44, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 20:39'),
(45, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 20:39'),
(46, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 20:41'),
(47, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 20:41'),
(48, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 20:41'),
(49, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 20:41'),
(50, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 20:41'),
(51, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:04'),
(52, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 21:04'),
(53, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:04'),
(54, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 21:04'),
(55, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 21:04'),
(56, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:06'),
(57, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 21:06'),
(58, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:06'),
(59, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 21:06'),
(60, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 21:06'),
(61, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:07'),
(62, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 21:07'),
(63, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:07'),
(64, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 21:07'),
(65, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 21:07'),
(66, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:08'),
(67, 'C\'est quoi UML?', 'Modeling', 'admin', 0, '20/10/2022 21:08'),
(68, 'C\'est quoi CSS?', 'Coco', 'admin', 0, '20/10/2022 21:08'),
(69, 'C\'est quoi PHP?', 'Home', 'admin', 0, '20/10/2022 21:08'),
(70, 'C\'est quoi JS?', 'JSON', 'admin', 0, '20/10/2022 21:08'),
(71, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:10'),
(72, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 21:10'),
(73, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:10'),
(74, 'C\'est quoi PHP?', 'Home', 'admin', 0, '20/10/2022 21:10'),
(75, 'C\'est quoi JS?', 'Home Page', 'admin', 0, '20/10/2022 21:10'),
(76, 'C\'est quoi HTML?', 'Ecopol', 'admin', 0, '20/10/2022 21:17'),
(77, 'C\'est quoi UML?', 'Modeling', 'admin', 0, '20/10/2022 21:17'),
(78, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:17'),
(79, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 21:17'),
(80, 'C\'est quoi JS?', 'JSON', 'admin', 0, '20/10/2022 21:17'),
(81, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:18'),
(82, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 21:18'),
(83, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:18'),
(84, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 21:18'),
(85, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 21:18'),
(86, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:23'),
(87, 'C\'est quoi UML?', 'Modeling', 'admin', 0, '20/10/2022 21:23'),
(88, 'C\'est quoi CSS?', 'Coco', 'admin', 0, '20/10/2022 21:23'),
(89, 'C\'est quoi PHP?', 'Home', 'admin', 0, '20/10/2022 21:23'),
(90, 'C\'est quoi JS?', 'JSON', 'admin', 0, '20/10/2022 21:23'),
(91, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:23'),
(92, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 21:23'),
(93, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:23'),
(94, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 21:23'),
(95, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 21:23'),
(96, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:24'),
(97, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 21:24'),
(98, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:24'),
(99, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 21:24'),
(100, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 21:24'),
(101, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:28'),
(102, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 21:28'),
(103, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:28'),
(104, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 21:28'),
(105, 'C\'est quoi JS?', 'JSON', 'admin', 0, '20/10/2022 21:28'),
(106, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:29'),
(107, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 21:29'),
(108, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:29'),
(109, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 21:29'),
(110, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 21:29'),
(111, 'C\'est quoi HTML?', 'Ecopol', 'admin', 0, '20/10/2022 21:55'),
(112, 'C\'est quoi UML?', 'Modeling', 'admin', 0, '20/10/2022 21:55'),
(113, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:55'),
(114, 'C\'est quoi PHP?', 'Home Page', 'admin', 0, '20/10/2022 21:55'),
(115, 'C\'est quoi JS?', 'Home Page', 'admin', 0, '20/10/2022 21:55'),
(116, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 21:56'),
(117, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 21:56'),
(118, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '20/10/2022 21:56'),
(119, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '20/10/2022 21:56'),
(120, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '20/10/2022 21:56'),
(121, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '20/10/2022 22:03'),
(122, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '20/10/2022 22:03'),
(123, 'C\'est quoi CSS?', 'Coco', 'admin', 0, '20/10/2022 22:03'),
(124, 'C\'est quoi PHP?', 'Home', 'admin', 0, '20/10/2022 22:03'),
(125, 'C\'est quoi JS?', 'JSON', 'admin', 0, '20/10/2022 22:03'),
(126, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '21/10/2022 07:30'),
(127, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '21/10/2022 07:30'),
(128, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '21/10/2022 07:30'),
(129, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '21/10/2022 07:30'),
(130, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '21/10/2022 07:30'),
(131, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '21/10/2022 08:21'),
(132, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '21/10/2022 08:21'),
(133, 'C\'est quoi CSS?', 'Coco', 'admin', 0, '21/10/2022 08:21'),
(134, 'C\'est quoi PHP?', 'Home', 'admin', 0, '21/10/2022 08:21'),
(135, 'C\'est quoi JS?', 'JSON', 'admin', 0, '21/10/2022 08:21'),
(136, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '21/10/2022 08:22'),
(137, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '21/10/2022 08:22'),
(138, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '21/10/2022 08:22'),
(139, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '21/10/2022 08:22'),
(140, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '21/10/2022 08:22'),
(141, 'C\'est quoi HTML?', 'Home Page', 'admin', 0, '21/10/2022 08:23'),
(142, 'C\'est quoi UML?', 'Home Page', 'admin', 0, '21/10/2022 08:23'),
(143, 'C\'est quoi CSS?', 'couci couca', 'admin', 0, '21/10/2022 08:23'),
(144, 'C\'est quoi PHP?', 'Home Page', 'admin', 0, '21/10/2022 08:23'),
(145, 'C\'est quoi JS?', 'Home Page', 'admin', 0, '21/10/2022 08:23'),
(146, 'C\'est quoi HTML?', 'Ecopol', 'admin', 0, '21/10/2022 12:46'),
(147, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '21/10/2022 12:46'),
(148, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '21/10/2022 12:46'),
(149, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '21/10/2022 12:46'),
(150, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '21/10/2022 12:46'),
(151, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'admin', 1, '21/10/2022 12:47'),
(152, 'C\'est quoi UML?', 'Unified Modeling Language', 'admin', 1, '21/10/2022 12:47'),
(153, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'admin', 1, '21/10/2022 12:47'),
(154, 'C\'est quoi PHP?', 'Personal Home Page', 'admin', 1, '21/10/2022 12:47'),
(155, 'C\'est quoi JS?', 'JavaScript', 'admin', 1, '21/10/2022 12:47'),
(156, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'KELETE MATULA CLAUDINE', 1, '21/10/2022 16:02'),
(157, 'C\'est quoi UML?', 'Unified Modeling Language', 'KELETE MATULA CLAUDINE', 1, '21/10/2022 16:02'),
(158, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'KELETE MATULA CLAUDINE', 1, '21/10/2022 16:02'),
(159, 'C\'est quoi PHP?', 'Personal Home Page', 'KELETE MATULA CLAUDINE', 1, '21/10/2022 16:02'),
(160, 'C\'est quoi JS?', 'JavaScript', 'KELETE MATULA CLAUDINE', 1, '21/10/2022 16:02'),
(161, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'DIVIN BADIDI', 1, '21/10/2022 18:46'),
(162, 'C\'est quoi UML?', 'Unified Modeling Language', 'DIVIN BADIDI', 1, '21/10/2022 18:46'),
(163, 'C\'est quoi CSS?', 'Coco', 'DIVIN BADIDI', 0, '21/10/2022 18:46'),
(164, 'C\'est quoi PHP?', 'Personal Home Page', 'DIVIN BADIDI', 1, '21/10/2022 18:46'),
(165, 'C\'est quoi JS?', 'JavaScript', 'DIVIN BADIDI', 1, '21/10/2022 18:46'),
(166, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'DIVIN BADIDI', 1, '21/10/2022 19:32'),
(167, 'C\'est quoi UML?', 'Unified Modeling Language', 'DIVIN BADIDI', 1, '21/10/2022 19:32'),
(168, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'DIVIN BADIDI', 1, '21/10/2022 19:32'),
(169, 'C\'est quoi PHP?', 'Personal Home Page', 'DIVIN BADIDI', 1, '21/10/2022 19:32'),
(170, 'C\'est quoi JS?', 'JavaScript', 'DIVIN BADIDI', 1, '21/10/2022 19:32'),
(171, 'C\'est quoi HTML?', 'Hypertext Markup Language', 'DIVIN BADIDI', 1, '21/10/2022 19:33'),
(172, 'C\'est quoi UML?', 'Unified Modeling Language', 'DIVIN BADIDI', 1, '21/10/2022 19:33'),
(173, 'C\'est quoi CSS?', 'Cascading Steel Sheets', 'DIVIN BADIDI', 1, '21/10/2022 19:33'),
(174, 'C\'est quoi PHP?', 'Personal Home Page', 'DIVIN BADIDI', 1, '21/10/2022 19:33'),
(175, 'C\'est quoi JS?', 'JavaScript', 'DIVIN BADIDI', 1, '21/10/2022 19:33'),
(176, 'C\'est quoi HTML?', 'Home Page', 'DIVIN BADIDI', 0, '21/10/2022 19:34'),
(177, 'C\'est quoi UML?', 'Home Page', 'DIVIN BADIDI', 0, '21/10/2022 19:34'),
(178, 'C\'est quoi CSS?', 'couci couca', 'DIVIN BADIDI', 0, '21/10/2022 19:34'),
(179, 'C\'est quoi PHP?', 'Home Page', 'DIVIN BADIDI', 0, '21/10/2022 19:34'),
(180, 'C\'est quoi JS?', 'Home Page', 'DIVIN BADIDI', 0, '21/10/2022 19:34'),
(181, 'test', 'Ecopol', 'BADIDI KAZIMALI DIVIN', 0, '25/10/2022 03:31'),
(182, NULL, 'Home Page', 'BADIDI KAZIMALI DIVIN', 0, '25/10/2022 03:31'),
(183, 'Dans quelle annÃ©e OHADA est venus au Congo?', 'couci couca', 'BADIDI KAZIMALI DIVIN', 0, '25/10/2022 03:31'),
(184, 'C\'est quoi PHP?', 'Home Page', 'BADIDI KAZIMALI DIVIN', 0, '25/10/2022 03:31'),
(185, 'C\'est quoi JS?', 'Home Page', 'BADIDI KAZIMALI DIVIN', 0, '25/10/2022 03:31'),
(186, 'test', 'Ecopol', 'BADIDI KAZIMALI DIVIN', 0, '25/10/2022 03:54'),
(187, NULL, 'Home Page', 'BADIDI KAZIMALI DIVIN', 0, '25/10/2022 03:54'),
(188, 'Dans quelle annÃ©e OHADA est venus au Congo?', 'couci couca', 'BADIDI KAZIMALI DIVIN', 0, '25/10/2022 03:54'),
(189, 'C\'est quoi PHP?', 'Home Page', 'BADIDI KAZIMALI DIVIN', 0, '25/10/2022 03:54'),
(190, 'C\'est quoi JS?', 'Home Page', 'BADIDI KAZIMALI DIVIN', 0, '25/10/2022 03:54'),
(191, 'le troc est definie comme un echange des biens contre bien?', 'faux', 'DIENENA EDJADJO HENRIETTE', 0, '28/10/2022 12:06'),
(192, 'qui est le pere de la comptabilitÃ¨ au congo?', 'henriette', 'DIENENA EDJADJO HENRIETTE', 0, '28/10/2022 12:06'),
(193, 'quelle reduction est accorder quand un client achete beaucoup des produits?', 'remise', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:06'),
(194, 'Quelle reduction est accordÃ© quand un client paie une dette avant l\'echÃ©ance?', 'rabain', 'DIENENA EDJADJO HENRIETTE', 0, '28/10/2022 12:06'),
(195, 'Quelle reduction est accordÃ© quand un clientr achÃ¨te un produit qui a dÃ©faut de fabrication?', 'remise', 'DIENENA EDJADJO HENRIETTE', 0, '28/10/2022 12:06'),
(196, 'le troc est definie comme un echange des biens contre bien?', 'vrai', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:07'),
(197, 'qui est le pere de la comptabilitÃ¨ au congo?', 'henriette', 'DIENENA EDJADJO HENRIETTE', 0, '28/10/2022 12:07'),
(198, 'quelle reduction est accorder quand un client achete beaucoup des produits?', 'escompte', 'DIENENA EDJADJO HENRIETTE', 0, '28/10/2022 12:07'),
(199, 'Quelle reduction est accordÃ© quand un client paie une dette avant l\'echÃ©ance?', 'ristourne', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:07'),
(200, 'Quelle reduction est accordÃ© quand un clientr achÃ¨te un produit qui a dÃ©faut de fabrication?', 'rabais', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:07'),
(201, 'le troc est definie comme un echange des biens contre bien?', 'vrai', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:08'),
(202, 'qui est le pere de la comptabilitÃ¨ au congo?', 'kinzonzi', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:08'),
(203, 'quelle reduction est accorder quand un client achete beaucoup des produits?', 'remise', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:08'),
(204, 'Quelle reduction est accordÃ© quand un client paie une dette avant l\'echÃ©ance?', 'ristourne', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:08'),
(205, 'Quelle reduction est accordÃ© quand un clientr achÃ¨te un produit qui a dÃ©faut de fabrication?', 'rabais', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:08'),
(206, 'le troc est definie comme un echange des biens contre bien?', 'faux', 'DIENENA EDJADJO HENRIETTE', 0, '28/10/2022 12:16'),
(207, 'qui est le pere de la comptabilitÃ¨ au congo?', 'henriette', 'DIENENA EDJADJO HENRIETTE', 0, '28/10/2022 12:16'),
(208, 'quelle reduction est accorder quand un client achete beaucoup des produits?', 'remise', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:16'),
(209, 'Quelle reduction est accordÃ© quand un client paie une dette avant l\'echÃ©ance?', 'ristourne', 'DIENENA EDJADJO HENRIETTE', 1, '28/10/2022 12:16'),
(210, 'Quelle reduction est accordÃ© quand un clientr achÃ¨te un produit qui a dÃ©faut de fabrication?', 'remise', 'DIENENA EDJADJO HENRIETTE', 0, '28/10/2022 12:16');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `answer`
--
ALTER TABLE `answer`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `eleve`
--
ALTER TABLE `eleve`
  ADD PRIMARY KEY (`code_eleve`);

--
-- Index pour la table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `resultat`
--
ALTER TABLE `resultat`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(14) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `answer`
--
ALTER TABLE `answer`
  MODIFY `id` int(14) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT pour la table `eleve`
--
ALTER TABLE `eleve`
  MODIFY `code_eleve` int(14) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `question`
--
ALTER TABLE `question`
  MODIFY `id` int(14) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `resultat`
--
ALTER TABLE `resultat`
  MODIFY `id` int(14) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=211;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
