CREATE DATABASE gestion_flotte;
USE gestion_flotte;

CREATE TABLE vehicule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(20) NOT NULL UNIQUE,
    modele VARCHAR(100) NOT NULL,
    puissance_fiscale INT NOT NULL,
    kilometrage INT NOT NULL,
    date_achat DATE NOT NULL
);