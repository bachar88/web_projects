-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : jeu. 16 mai 2024 à 17:30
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
-- Base de données : `ges_col`
--

-- --------------------------------------------------------

--
-- Structure de la table `colis`
--

CREATE TABLE `colis` (
  `idColis` int(11) NOT NULL,
  `dateColis` datetime NOT NULL,
  `nomDest` varchar(100) NOT NULL,
  `adrDest` varchar(100) NOT NULL,
  `codePostal` int(11) NOT NULL,
  `fragile` char(1) NOT NULL,
  `etat` int(11) NOT NULL DEFAULT 0,
  `cinExp` varchar(8) NOT NULL,
  `idTrans` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `expediteur`
--

CREATE TABLE `expediteur` (
  `cinExp` varchar(8) NOT NULL,
  `nomExp` varchar(100) NOT NULL,
  `telExp` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `expediteur`
--

INSERT INTO `expediteur` (`cinExp`, `nomExp`, `telExp`) VALUES
('12233445', 'Nejia Missaoui', '56565656'),
('12345678', 'Mohamed ben salah', '24242424');

-- --------------------------------------------------------

--
-- Structure de la table `transporteur`
--

CREATE TABLE `transporteur` (
  `idTrans` varchar(5) NOT NULL,
  `nomTrans` varchar(100) NOT NULL,
  `telTrans` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `transporteur`
--

INSERT INTO `transporteur` (`idTrans`, `nomTrans`, `telTrans`) VALUES
('AE512', 'FastColis', '22333444'),
('B2355', 'RapideLiv', '99111222'),
('BC542', 'Express Service', '55666777');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `colis`
--
ALTER TABLE `colis`
  ADD PRIMARY KEY (`idColis`),
  ADD KEY `cinExp` (`cinExp`),
  ADD KEY `idTrans` (`idTrans`);

--
-- Index pour la table `expediteur`
--
ALTER TABLE `expediteur`
  ADD PRIMARY KEY (`cinExp`);

--
-- Index pour la table `transporteur`
--
ALTER TABLE `transporteur`
  ADD PRIMARY KEY (`idTrans`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `colis`
--
ALTER TABLE `colis`
  MODIFY `idColis` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `colis`
--
ALTER TABLE `colis`
  ADD CONSTRAINT `fk1` FOREIGN KEY (`cinExp`) REFERENCES `expediteur` (`cinExp`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk2` FOREIGN KEY (`idTrans`) REFERENCES `transporteur` (`idTrans`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
