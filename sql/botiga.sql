-- ============================================
-- Script de base de dades: botiga.sql
-- Pràctica 7 - PHP i PDO
-- ============================================

CREATE DATABASE IF NOT EXISTS botiga CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE botiga;

-- Taula de desenvolupadors
CREATE TABLE IF NOT EXISTS desenvolupadors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    pais VARCHAR(100) NOT NULL,
    any_fundacio INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Taula de videojocs
CREATE TABLE IF NOT EXISTS videojocs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titol VARCHAR(150) NOT NULL,
    genere VARCHAR(100) NOT NULL,
    preu DECIMAL(6,2) NOT NULL,
    data_llancament DATE,
    id_desenvolupador INT DEFAULT NULL,
    FOREIGN KEY (id_desenvolupador) REFERENCES desenvolupadors(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dades inicials: desenvolupadors
INSERT INTO desenvolupadors (nom, pais, any_fundacio) VALUES
('Nintendo', 'Japó', 1889),
('CD Projekt Red', 'Polònia', 1994),
('Team Cherry', 'Austràlia', 2014),
('Naughty Dog', 'Estats Units', 1984),
('FromSoftware', 'Japó', 1986);

-- Dades inicials: videojocs
INSERT INTO videojocs (titol, genere, preu, data_llancament, id_desenvolupador) VALUES
('The Legend of Zelda: Breath of the Wild', 'Aventura', 59.99, '2017-03-03', 1),
('Super Mario Odyssey', 'Plataformes', 49.99, '2017-10-27', 1),
('The Witcher 3: Wild Hunt', 'RPG', 29.99, '2015-05-19', 2),
('Cyberpunk 2077', 'RPG / Acció', 39.99, '2020-12-10', 2),
('Hollow Knight', 'Metroidvania', 14.99, '2017-02-24', 3),
('The Last of Us Part I', 'Acció / Supervivència', 69.99, '2022-09-02', 4),
('Elden Ring', 'RPG / Acció', 59.99, '2022-02-25', 5),
('Joc Indie Desconegut', 'Puzles', 4.99, '2023-11-15', NULL);
