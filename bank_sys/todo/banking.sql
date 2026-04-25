-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 01 avr. 2024 à 15:09
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `banking`
--

-- --------------------------------------------------------

--
-- Structure de la table `client`
--

CREATE TABLE `client` (
  `CinCl` varchar(16) NOT NULL,
  `NomCl` varchar(64) NOT NULL,
  `PrenomCl` varchar(64) NOT NULL,
  `TelCl` varchar(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `client`
--

INSERT INTO `client` (`CinCl`, `NomCl`, `PrenomCl`, `TelCl`) VALUES
('02883189', 'JENDOUBI', 'Jawhar', '25119068'),
('07136782', 'ISMAIL', 'Asma', '58064406'),
('10225660', 'DAROUICH', 'Amir', '24961084'),
('14837780', 'TOUNSI', 'Fedwa', '27681432'),
('16664195', 'BAHRI', 'Saifeddine', '48483152'),
('17626211', 'NOUIR', 'Afef', '52293390'),
('19869417', 'MAGHRAOUI', 'Salem', '48362734');

-- --------------------------------------------------------

--
-- Structure de la table `compte`
--

CREATE TABLE `compte` (
  `NumCpt` varchar(20) NOT NULL,
  `TypeCpt` varchar(16) NOT NULL CHECK (`TypeCpt` in ('Courant','Epargne')),
  `CinCl` varchar(16) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `compte`
--

INSERT INTO `compte` (`NumCpt`, `TypeCpt`, `CinCl`) VALUES
('24904475971647700614', 'Epargne', '17626211'),
('24904475971647700615', 'Courant', '10225660'),
('24904475971647700616', 'Courant', '19869417'),
('24904475971647700617', 'Epargne', '19869417'),
('24904475971647700618', 'Courant', '07136782'),
('24904475971647700619', 'Epargne', '07136782'),
('24904475971647700620', 'Courant', '16664195'),
('24904475971647700621', 'Epargne', '16664195'),
('24904475971647700622', 'Courant', '14837780'),
('24904475971647700623', 'Epargne', '14837780'),
('24904475971647700624', 'Epargne', '02883189');

-- --------------------------------------------------------

--
-- Structure de la table `operationscompte`
--

CREATE TABLE `operationscompte` (
  `NumOp` int(11) NOT NULL,
  `NumCpt` varchar(20) NOT NULL,
  `LibOp` varchar(128) NOT NULL,
  `TypeOp` char(1) NOT NULL CHECK (`TypeOp` in ('V','R')),
  `DateOp` datetime NOT NULL DEFAULT current_timestamp(),
  `MontOp` decimal(16,3) NOT NULL CHECK (`MontOp` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `operationscompte`
--

INSERT INTO `operationscompte` (`NumOp`, `NumCpt`, `LibOp`, `TypeOp`, `DateOp`, `MontOp`) VALUES
(1, '24904475971647700623', 'Création Compte', 'V', '2023-06-02 12:15:37', 2432.500),
(2, '24904475971647700617', 'Création Compte', 'V', '2023-06-02 12:31:15', 1412.000),
(3, '24904475971647700620', 'Création Compte', 'V', '2023-06-02 14:14:41', 542.500),
(4, '24904475971647700619', 'Création Compte', 'V', '2023-06-02 14:40:55', 1023.000),
(5, '24904475971647700618', 'Création Compte', 'V', '2023-06-03 10:07:42', 1808.500),
(6, '24904475971647700614', 'Création Compte', 'V', '2023-06-03 10:13:29', 455.000),
(7, '24904475971647700621', 'Création Compte', 'V', '2023-06-03 13:27:46', 295.000),
(8, '24904475971647700624', 'Création Compte', 'V', '2023-06-03 13:47:50', 476.000),
(9, '24904475971647700616', 'Création Compte', 'V', '2023-06-03 15:05:12', 842.500),
(10, '24904475971647700615', 'Création Compte', 'V', '2023-06-03 15:15:17', 2232.500),
(11, '24904475971647700622', 'Création Compte', 'V', '2023-06-03 15:42:21', 1649.000),
(12, '24904475971647700623', 'Retrait Espèces', 'R', '2023-06-08 15:29:16', 551.500),
(13, '24904475971647700617', 'Retrait GAB', 'R', '2023-06-09 12:35:14', 1150.000),
(14, '24904475971647700623', 'Retrait Chèques', 'R', '2023-06-12 09:17:12', 44.500),
(15, '24904475971647700618', 'Retrait Chèques', 'R', '2023-06-19 12:27:41', 508.000),
(16, '24904475971647700624', 'Versement Chèques', 'V', '2023-06-20 11:03:57', 2132.000),
(17, '24904475971647700622', 'Retrait Espèces', 'R', '2023-06-23 08:42:07', 1376.500),
(18, '24904475971647700624', 'Retrait Chèques', 'R', '2023-06-25 10:00:55', 700.000),
(19, '24904475971647700619', 'Versement Espèces', 'V', '2023-06-30 15:10:00', 2211.000),
(20, '24904475971647700615', 'Retrait Chèques', 'R', '2023-07-03 11:19:03', 488.000),
(21, '24904475971647700623', 'Retrait Espèces', 'R', '2023-07-09 14:54:00', 422.000),
(22, '24904475971647700624', 'Retrait Espèces', 'R', '2023-07-21 12:53:34', 522.500),
(23, '24904475971647700620', 'Retrait Espèces', 'R', '2023-07-21 14:39:01', 276.000),
(24, '24904475971647700621', 'Retrait Chèques', 'R', '2023-07-22 13:52:38', 128.500),
(25, '24904475971647700624', 'Retrait Espèces', 'R', '2023-07-27 15:23:58', 529.500),
(26, '24904475971647700619', 'Retrait Espèces', 'R', '2023-07-28 11:03:18', 117.500),
(27, '24904475971647700618', 'Retrait Chèques', 'R', '2023-08-12 11:16:25', 1152.500),
(28, '24904475971647700622', 'Versement Chèques', 'V', '2023-08-12 14:25:12', 2391.000),
(29, '24904475971647700619', 'Retrait Espèces', 'R', '2023-08-24 14:05:40', 1986.000),
(30, '24904475971647700623', 'Retrait GAB', 'R', '2023-08-26 10:09:08', 1348.000),
(31, '24904475971647700622', 'Retrait Chèques', 'R', '2023-08-31 12:38:28', 388.500),
(32, '24904475971647700614', 'Retrait Chèques', 'R', '2023-09-10 10:24:57', 142.500),
(33, '24904475971647700619', 'Retrait GAB', 'R', '2023-09-16 10:50:37', 244.000),
(34, '24904475971647700617', 'Retrait Espèces', 'R', '2023-09-18 14:10:44', 73.500),
(35, '24904475971647700622', 'Versement Espèces', 'V', '2023-09-20 11:49:57', 1648.000),
(36, '24904475971647700619', 'Retrait Espèces', 'R', '2023-09-21 12:53:29', 88.000),
(37, '24904475971647700615', 'Retrait Espèces', 'R', '2023-09-21 15:49:39', 929.500),
(38, '24904475971647700617', 'Versement Espèces', 'V', '2023-09-25 13:10:09', 2190.500),
(39, '24904475971647700617', 'Retrait GAB', 'R', '2023-09-29 14:56:30', 242.000),
(40, '24904475971647700617', 'Retrait Espèces', 'R', '2023-10-01 11:25:06', 1976.500),
(41, '24904475971647700619', 'Retrait Chèques', 'R', '2023-10-02 11:38:25', 208.000),
(42, '24904475971647700620', 'Versement Chèques', 'V', '2023-10-03 11:47:03', 2055.500),
(43, '24904475971647700624', 'Versement Espèces', 'V', '2023-10-05 11:07:43', 1571.000),
(44, '24904475971647700616', 'Versement Espèces', 'V', '2023-10-08 14:32:56', 320.000),
(45, '24904475971647700614', 'Versement Espèces', 'V', '2023-10-10 12:50:41', 794.500),
(46, '24904475971647700619', 'Retrait Chèques', 'R', '2023-10-12 12:51:03', 305.000),
(47, '24904475971647700624', 'Retrait GAB', 'R', '2023-10-13 14:12:25', 1938.000),
(48, '24904475971647700622', 'Retrait Espèces', 'R', '2023-10-18 14:30:31', 1680.500),
(49, '24904475971647700623', 'Versement Chèques', 'V', '2023-10-25 09:06:10', 138.000),
(50, '24904475971647700615', 'Retrait Chèques', 'R', '2023-10-25 13:20:40', 108.000),
(51, '24904475971647700620', 'Retrait Chèques', 'R', '2023-10-26 12:14:44', 2233.000),
(52, '24904475971647700621', 'Retrait Chèques', 'R', '2023-11-04 14:33:19', 106.500),
(53, '24904475971647700614', 'Versement Espèces', 'V', '2023-11-08 09:43:16', 2486.000),
(54, '24904475971647700615', 'Retrait Espèces', 'R', '2023-11-11 09:40:50', 443.000),
(55, '24904475971647700619', 'Retrait Chèques', 'R', '2023-11-11 14:25:11', 95.500),
(56, '24904475971647700622', 'Retrait Chèques', 'R', '2023-11-13 11:15:03', 217.500),
(57, '24904475971647700620', 'Versement Chèques', 'V', '2023-11-16 10:11:25', 1747.000),
(58, '24904475971647700614', 'Retrait Espèces', 'R', '2023-11-23 09:41:26', 1310.500),
(59, '24904475971647700620', 'Retrait Espèces', 'R', '2023-11-25 15:14:01', 888.000),
(60, '24904475971647700622', 'Retrait Espèces', 'R', '2023-11-27 14:29:18', 1147.500),
(61, '24904475971647700620', 'Retrait Chèques', 'R', '2023-11-30 10:39:48', 751.500),
(62, '24904475971647700619', 'Versement Chèques', 'V', '2023-12-03 13:53:05', 69.500),
(63, '24904475971647700624', 'Retrait Chèques', 'R', '2023-12-16 14:14:48', 255.000),
(64, '24904475971647700622', 'Versement Chèques', 'V', '2023-12-19 12:16:07', 1683.000),
(65, '24904475971647700618', 'Versement Espèces', 'V', '2023-12-20 09:59:42', 318.500),
(66, '24904475971647700622', 'Retrait Espèces', 'R', '2023-12-23 11:03:57', 193.500),
(67, '24904475971647700614', 'Retrait Chèques', 'R', '2023-12-24 08:36:06', 1406.000),
(68, '24904475971647700624', 'Retrait GAB', 'R', '2024-01-02 13:19:57', 146.000),
(69, '24904475971647700623', 'Retrait Chèques', 'R', '2024-01-04 14:06:53', 99.000),
(70, '24904475971647700619', 'Retrait Espèces', 'R', '2024-01-07 13:53:00', 193.500),
(71, '24904475971647700614', 'Retrait GAB', 'R', '2024-01-13 14:40:41', 663.000),
(72, '24904475971647700622', 'Retrait Espèces', 'R', '2024-01-15 15:25:48', 558.500),
(73, '24904475971647700616', 'Retrait Chèques', 'R', '2024-01-17 12:46:57', 763.000),
(74, '24904475971647700622', 'Retrait Espèces', 'R', '2024-01-20 13:34:48', 127.000),
(75, '24904475971647700616', 'Retrait Espèces', 'R', '2024-01-28 12:11:09', 356.500),
(76, '24904475971647700622', 'Retrait GAB', 'R', '2024-01-30 08:57:48', 999.000),
(77, '24904475971647700620', 'Retrait Espèces', 'R', '2024-02-03 09:05:27', 58.000),
(78, '24904475971647700622', 'Versement Chèques', 'V', '2024-02-15 13:29:54', 1241.500),
(79, '24904475971647700624', 'Retrait GAB', 'R', '2024-02-18 11:32:00', 26.000),
(80, '24904475971647700622', 'Retrait Espèces', 'R', '2024-02-21 13:42:17', 1899.500),
(81, '24904475971647700618', 'Retrait Espèces', 'R', '2024-03-04 13:19:30', 440.500),
(82, '24904475971647700624', 'Versement Chèques', 'V', '2024-03-11 14:15:09', 1125.500),
(83, '24904475971647700624', 'Retrait Espèces', 'R', '2024-03-17 14:03:04', 958.500),
(84, '24904475971647700617', 'Versement Espèces', 'V', '2024-04-02 09:40:53', 143.000),
(85, '24904475971647700615', 'Retrait Chèques', 'R', '2024-04-10 09:33:18', 150.500),
(86, '24904475971647700616', 'Versement Chèques', 'V', '2024-04-14 11:19:44', 1165.500);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`CinCl`);

--
-- Index pour la table `compte`
--
ALTER TABLE `compte`
  ADD PRIMARY KEY (`NumCpt`),
  ADD KEY `CinCl` (`CinCl`);

--
-- Index pour la table `operationscompte`
--
ALTER TABLE `operationscompte`
  ADD PRIMARY KEY (`NumOp`),
  ADD KEY `NumCpt` (`NumCpt`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `operationscompte`
--
ALTER TABLE `operationscompte`
  MODIFY `NumOp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `compte`
--
ALTER TABLE `compte`
  ADD CONSTRAINT `compte_ibfk_1` FOREIGN KEY (`CinCl`) REFERENCES `client` (`CinCl`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `operationscompte`
--
ALTER TABLE `operationscompte`
  ADD CONSTRAINT `operationscompte_ibfk_1` FOREIGN KEY (`NumCpt`) REFERENCES `compte` (`NumCpt`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
