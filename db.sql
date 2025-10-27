
-- Création de la base (adapter les droits selon votre env)
CREATE DATABASE IF NOT EXISTS bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bibliotheque;

-- Tables
DROP TABLE IF EXISTS ventes;
DROP TABLE IF EXISTS livres;

CREATE TABLE livres (
  idLivre INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(255) NOT NULL,
  auteur VARCHAR(255) NOT NULL,
  prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
  stock INT NOT NULL CHECK (stock >= 0)
) ENGINE=InnoDB;

CREATE TABLE ventes (
  idVente INT AUTO_INCREMENT PRIMARY KEY,
  quantite INT NOT NULL CHECK (quantite > 0),
  total DECIMAL(10,2) NOT NULL CHECK (total >= 0),
  dateVente DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  idLivre INT NOT NULL,
  CONSTRAINT fk_ventes_livre FOREIGN KEY (idLivre) REFERENCES livres(idLivre) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Données de test
INSERT INTO livres (titre, auteur, prix, stock) VALUES
('Les Misérables', 'Victor Hugo', 12.50, 15),
('L’Étranger', 'Albert Camus', 9.99, 8),
('Le Petit Prince', 'Antoine de Saint-Exupéry', 7.50, 25);
