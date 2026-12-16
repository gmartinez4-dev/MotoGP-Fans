-- Base de dades de demostració de MotoGP Fans
-- Conté dades fictícies per provar les funcionalitats de l'aplicació.
-- Credencials de prova per a tots els comptes: MotoGP2026!

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `pagina_motogp`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pagina_motogp`;

CREATE TABLE `usuaris` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuari` varchar(30) NOT NULL,
  `correu` varchar(100) NOT NULL,
  `contrasenya` varchar(255) DEFAULT NULL,
  `data_naixement` date DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `rol` varchar(20) NOT NULL DEFAULT 'usuario',
  `social_provider` varchar(20) DEFAULT NULL,
  `social_id` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuari` (`usuari`),
  UNIQUE KEY `correu` (`correu`),
  UNIQUE KEY `uq_social_provider_id` (`social_provider`,`social_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `equips` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `cerques_guardades` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `terme` varchar(255) NOT NULL,
  `data_creacio` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `cerques_guardades_ibfk_1`
    FOREIGN KEY (`user_id`) REFERENCES `usuaris` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `pilots` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `cognoms` varchar(100) NOT NULL,
  `nacionalitat` varchar(60) NOT NULL,
  `numero` int(11) NOT NULL,
  `equip_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `data_creacio` timestamp NOT NULL DEFAULT current_timestamp(),
  `reasignable` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_pilots_equips` (`equip_id`),
  KEY `fk_pilots_usuaris` (`user_id`),
  CONSTRAINT `fk_pilots_equips`
    FOREIGN KEY (`equip_id`) REFERENCES `equips` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pilots_usuaris`
    FOREIGN KEY (`user_id`) REFERENCES `usuaris` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `remember_tokens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `selector` char(24) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `selector` (`selector`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Comptes ficticis. Contrasenya comuna: MotoGP2026!
-- El hash s'ha generat amb PHP password_hash() i és compatible amb password_verify().
INSERT INTO `usuaris`
(`id`, `usuari`, `correu`, `contrasenya`, `data_naixement`, `foto_perfil`, `rol`, `social_provider`, `social_id`)
VALUES
(1, 'admin', 'admin@motogpfans.local', '$2y$10$J5fGvxh7Tt0nQaFthebwJ.3MKWdOHgE7IkvgO4vd0GLS1U7T09NRu', NULL, NULL, 'admin', NULL, NULL),
(2, 'usuario2', 'usuario2@motogpfans.local', '$2y$10$J5fGvxh7Tt0nQaFthebwJ.3MKWdOHgE7IkvgO4vd0GLS1U7T09NRu', NULL, NULL, 'usuario', NULL, NULL),
(3, 'usuario3', 'usuario3@motogpfans.local', '$2y$10$J5fGvxh7Tt0nQaFthebwJ.3MKWdOHgE7IkvgO4vd0GLS1U7T09NRu', NULL, NULL, 'usuario', NULL, NULL),
(5, 'usuario4', 'usuario4@motogpfans.local', '$2y$10$J5fGvxh7Tt0nQaFthebwJ.3MKWdOHgE7IkvgO4vd0GLS1U7T09NRu', NULL, NULL, 'usuario', NULL, NULL),
(6, 'usuario5', 'usuario5@motogpfans.local', '$2y$10$J5fGvxh7Tt0nQaFthebwJ.3MKWdOHgE7IkvgO4vd0GLS1U7T09NRu', NULL, NULL, 'usuario', NULL, NULL),
(7, 'usuario6', 'usuario6@motogpfans.local', '$2y$10$J5fGvxh7Tt0nQaFthebwJ.3MKWdOHgE7IkvgO4vd0GLS1U7T09NRu', NULL, NULL, 'usuario', NULL, NULL);

-- Equips de MotoGP.
INSERT INTO `equips` (`id`, `nom`) VALUES
(4, 'Aprilia Racing'),
(3, 'BK8 Gresini Racing MotoGP'),
(1, 'Ducati Lenovo Team'),
(10, 'Honda HRC Castrol'),
(11, 'LCR Honda'),
(8, 'Monster Energy Yamaha MotoGP'),
(2, 'Pertamina Enduro VR46 Racing Team'),
(9, 'Prima Pramac Yamaha MotoGP'),
(6, 'Red Bull KTM Factory Racing'),
(7, 'Red Bull KTM Tech3'),
(5, 'Trackhouse MotoGP Team');

-- Pilots ficticis de demostració, amb propietaris vàlids.
INSERT INTO `pilots`
(`id`, `nom`, `cognoms`, `nacionalitat`, `numero`, `equip_id`, `user_id`, `data_creacio`, `reasignable`)
VALUES
(2, 'Alex', 'Rivera', 'Espanyola', 23, 8, 3, '2026-12-01 10:00:00', 0),
(3, 'Bruno', 'Costa', 'Portuguesa', 7, 3, 3, '2026-12-01 10:05:00', 0),
(4, 'Carlos', 'Vidal', 'Espanyola', 4, 4, 3, '2026-12-01 10:10:00', 0),
(5, 'Diego', 'Navarro', 'Espanyola', 26, 6, 3, '2026-12-01 10:15:00', 0),
(6, 'Enzo', 'Moretti', 'Italiana', 31, 11, 3, '2026-12-01 10:20:00', 0),
(7, 'Fabio', 'Serra', 'Italiana', 74, 6, 3, '2026-12-01 10:25:00', 0),
(8, 'Hugo', 'Martin', 'Francesa', 67, 5, 1, '2026-12-01 10:30:00', 0);

-- Les cerques guardades i els tokens de recordatori comencen buits.
-- El professor podrà crear cerques i sessions de prova des de l'aplicació.

ALTER TABLE `usuaris` AUTO_INCREMENT = 8;
ALTER TABLE `equips` AUTO_INCREMENT = 12;
ALTER TABLE `pilots` AUTO_INCREMENT = 9;
ALTER TABLE `cerques_guardades` AUTO_INCREMENT = 1;
ALTER TABLE `remember_tokens` AUTO_INCREMENT = 1;
