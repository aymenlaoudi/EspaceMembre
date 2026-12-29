CREATE DATABASE IF NOT EXISTS espace_membre;
USE espace_membre;

CREATE TABLE formation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_formation VARCHAR(20) NOT NULL
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(10) NOT NULL ,
    prenom VARCHAR(10) NOT NULL,
    email VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(50) NOT NULL,
    formation_id INT NOT NULL,
    date_creation DATE NOT NULL,
    FOREIGN KEY (formation_id) REFERENCES formation(id)
);


CREATE TABLE connexion (
    id_connexion INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    historique TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO formation (nom_formation)
VALUES('Développement web'),
    ('Design graphique'),
    ('Data'),
    ('Cybersécurité');

INSERT INTO users (nom, prenom, email, password, formation_id, date_creation)
VALUES('Bernard', 'Hugo', 'Hugo.Bernard@gmail.com', '123456', 1, '2026-10-12' ),
    ('Laurent', 'Emma', 'Emma.Laurent@gmail.com', '123456', 2, '2026-11-01'),
    ('Martin', 'Léa', 'Léa.Martin@gmail.com', '123456', 1, '2026-11-04'),
    ('Moreau', 'Lucas', 'Lucas.Moreau@gmail.com', '123456', 1, '2026-11-10'),
    ('Petit', 'Chloé', 'Chloé.Petit@gmail.com', '123456', 3, '2026-11-01'),
    ('Roux', 'Nathan', 'Nathan.Roux@gmail.com', '123456', 2, '2026-11-01');

INSERT INTO connexion (user_id, historique)
VALUES(3,'2026-12-24 14:30:00'),
    (5,'2026-12-24 09:00:00'),
    (1,'2026-12-23 10:00:00'),
    (2,'2026-12-22 08:55:00'),
    (4, NULL),
    (6, NULL),
    (4 , DEFAULT),
    (6, DEFAULT);

show tables;
