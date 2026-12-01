CREATE DATABASE IF NOT EXISTS gestion_bibliotheque;
USE gestion_bibliotheque;

CREATE TABLE IF NOT EXISTS genre (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    auteur VARCHAR(255) NOT NULL
);

INSERT INTO genre (nom, auteur) VALUES
('Roman', 'Victor Hugo'),
('Conte', 'Antoine de Saint-Exupéry'),
('Essai', 'Albert Camus');
