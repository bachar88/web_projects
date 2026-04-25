DROP DATABASE IF EXISTS ventes_articles;
CREATE DATABASE ventes_articles CHARACTER SET utf8mb4;
USE ventes_articles;

CREATE TABLE categories (
    idCat INT PRIMARY KEY AUTO_INCREMENT,
    libCat VARCHAR(128) NOT NULL
);

CREATE TABLE articles (
    idArt INT PRIMARY KEY AUTO_INCREMENT,
    libArt VARCHAR(128) NOT NULL,
    idCat INT NOT NULL,
    achat DOUBLE NOT NULL DEFAULT 0 CHECK(achat >= 0),
    vente DOUBLE NOT NULL DEFAULT 0 CHECK(vente >= 0),
    tva DOUBLE NOT NULL DEFAULT 0.19 CHECK(tva >= 0),
    qtestock DOUBLE NOT NULL DEFAULT 0,
    FOREIGN KEY (idCat) REFERENCES categories(idCat)
        ON UPDATE CASCADE ON DELETE CASCADE
);

INSERT INTO `categories` VALUES
(1, 'Accessoires'),
(2, 'Outillage manuel');

INSERT INTO `articles` VALUES
(1, 'Pack de 300 vis Parker à bois jaunes 4x40', 1, 7.851, 8.636, 0.1, 3000),
(2, 'Support d''étagère Murale 100x75mm Blanc AMIG', 1, 0.8, 1.008, 0.19, 150),
(3, 'Pack 76 vis Parker Jaune avec chevilles TOROZER', 1, 4.342, 5.21, 0.19, 200),
(4, 'Rabot à bois 235mm HARDEN', 2, 20.938, 25.126, 0.19, 10),
(5, 'Ciseau pour électricien 138mm HARDEN', 2, 11.645, 12.809, 0.21, 230),
(6, 'Spatule dentée à colle KAPRIOL', 2, 6.799, 7.479, 0.19, 50),
(7, 'Extracteur de roulements 76mm TOLSEN', 2, 10.619, 11.681, 0.19, 15);
