-- 1. Base de datos
CREATE DATABASE IF NOT EXISTS `mi_agenda` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `mi_agenda`;

-- 2. Tabla de USUARIOS
CREATE TABLE `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabla de CITAS
CREATE TABLE `citas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `asunto` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_fecha_hora` (`fecha`,`hora_inicio`),
  FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- TRIGGER
DELIMITER //
CREATE TRIGGER evitar_citas_pasado
BEFORE INSERT ON citas
FOR EACH ROW
BEGIN
    IF CONCAT(NEW.fecha, ' ', NEW.hora_inicio) < NOW() THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Error: No se pueden reservar citas en el pasado.';
    END IF;
END;
//
DELIMITER ;