-- ============================================================
--  Sistema de Certificados v3 — BD completa lista para importar
--  phpMyAdmin: Importar > seleccionar este archivo > Ejecutar
-- ============================================================
CREATE DATABASE IF NOT EXISTS `certificados_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `certificados_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `log_validaciones`;
DROP TABLE IF EXISTS `certificados`;
DROP TABLE IF EXISTS `participantes`;
DROP TABLE IF EXISTS `eventos`;
DROP TABLE IF EXISTS `firmantes`;
DROP TABLE IF EXISTS `plantillas`;
DROP TABLE IF EXISTS `usuarios`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `rol` ENUM('admin','superadmin') DEFAULT 'admin',
  `activo` TINYINT(1) DEFAULT 1,
  `creado_en` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `plantillas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(150) NOT NULL,
  `descripcion` TEXT,
  `fondo_path` VARCHAR(255) DEFAULT NULL,
  `creado_en` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `firmantes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(150) NOT NULL,
  `cargo` VARCHAR(150) NOT NULL,
  `institucion` VARCHAR(200) DEFAULT '',
  `firma_path` VARCHAR(255) DEFAULT NULL,
  `activo` TINYINT(1) DEFAULT 1,
  `creado_en` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `eventos` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` VARCHAR(200) NOT NULL,
  `descripcion` TEXT,
  `fecha_inicio` DATE DEFAULT NULL,
  `fecha_fin` DATE DEFAULT NULL,
  `lugar` VARCHAR(200) DEFAULT '',
  `horas` DECIMAL(5,1) DEFAULT 0,
  `plantilla_id` INT DEFAULT NULL,
  `firmante_id` INT DEFAULT NULL,
  `creado_por` INT DEFAULT NULL,
  `activo` TINYINT(1) DEFAULT 1,
  `creado_en` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`plantilla_id`) REFERENCES `plantillas`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`firmante_id`) REFERENCES `firmantes`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`creado_por`) REFERENCES `usuarios`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `participantes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `evento_id` INT NOT NULL,
  `nombres` VARCHAR(150) NOT NULL,
  `apellidos` VARCHAR(150) NOT NULL,
  `dni` VARCHAR(20) DEFAULT '',
  `email` VARCHAR(150) DEFAULT '',
  `cargo` VARCHAR(150) DEFAULT '',
  `institucion` VARCHAR(200) DEFAULT '',
  `codigo_unico` VARCHAR(20) NOT NULL UNIQUE,
  `estado` ENUM('pendiente','generado','enviado') DEFAULT 'pendiente',
  `creado_en` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`evento_id`) REFERENCES `eventos`(`id`) ON DELETE CASCADE,
  INDEX `idx_evento` (`evento_id`),
  INDEX `idx_codigo` (`codigo_unico`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `certificados` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `participante_id` INT NOT NULL UNIQUE,
  `archivo_path` VARCHAR(255),
  `generado_en` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `enviado_en` DATETIME DEFAULT NULL,
  FOREIGN KEY (`participante_id`) REFERENCES `participantes`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `log_validaciones` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `participante_id` INT DEFAULT NULL,
  `codigo` VARCHAR(20),
  `ip` VARCHAR(45),
  `consultado_en` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Datos iniciales ────────────────────────────────────────
-- Contraseña: admin123
INSERT INTO `usuarios` (`nombre`,`email`,`password`,`rol`) VALUES
('Administrador','admin@certificados.com','$2y$10$TKh8H1.PfunH4xoGBU0MCuiUcFy7M3yhCgvSv30iP.HSFKPQ0Bk5e','superadmin');

INSERT INTO `plantillas` (`nombre`,`descripcion`) VALUES
('Plantilla Estándar','Diseño institucional azul (sin imagen de fondo)');

INSERT INTO `firmantes` (`nombre`,`cargo`,`institucion`,`activo`) VALUES
('Mg. Rosa Elena Huanca Quispe','Directora General','Ministerio de la Mujer y Poblaciones Vulnerables',1);

INSERT INTO `eventos` (`nombre`,`descripcion`,`fecha_inicio`,`fecha_fin`,`lugar`,`horas`,`plantilla_id`,`firmante_id`,`creado_por`) VALUES
('Taller de Gestión Pública 2025','Capacitación en herramientas de gestión institucional','2025-04-10','2025-04-12','Lima, Perú',24.0,1,1,1);
