-- Création de la base de données
CREATE DATABASE IF NOT EXISTS amal_db;
USE amal_db;

-- Table pour le stock de produits finis
CREATE TABLE IF NOT EXISTS stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    categorie VARCHAR(100) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    quantite INT NOT NULL,
    image_url VARCHAR(255) DEFAULT NULL
);

-- Table pour les commandes
CREATE TABLE IF NOT EXISTS commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_client VARCHAR(255) NOT NULL,
    date_commande DATETIME DEFAULT CURRENT_TIMESTAMP,
    montant_total DECIMAL(10, 2) NOT NULL,
    statut ENUM('En attente', 'En cours', 'Terminée', 'Annulée') DEFAULT 'En attente'
);

-- Table pour les ressources (matières premières, laine)
CREATE TABLE IF NOT EXISTS ressource (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_laine VARCHAR(255) NOT NULL,
    couleur VARCHAR(100) NOT NULL,
    quantite_disponible DECIMAL(10, 2) NOT NULL COMMENT 'en kg',
    fournisseur VARCHAR(255) DEFAULT NULL
);

-- Insertion de données de test
INSERT INTO stock (nom, categorie, prix, quantite) VALUES
('Echarpe hiver', 'Echarpes', 45.00, 10),
('Bonnet pompon', 'Bonnets', 25.00, 15),
('Pull oversize', 'Pulls', 120.00, 5);

INSERT INTO ressource (type_laine, couleur, quantite_disponible, fournisseur) VALUES
('Mérinos', 'Beige', 15.5, 'Fournisseur A'),
('Alpaga', 'Gris', 8.0, 'Fournisseur B'),
('Coton', 'Blanc', 20.0, 'Fournisseur C');

INSERT INTO commande (nom_client, montant_total, statut) VALUES
('Marie Dupont', 70.00, 'En cours'),
('Jean Martin', 120.00, 'En attente');
