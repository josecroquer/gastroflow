-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.0.30 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para gastroflow_db
CREATE DATABASE IF NOT EXISTS `gastroflow_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `gastroflow_db`;

-- Volcando estructura para tabla gastroflow_db.categorias
CREATE TABLE IF NOT EXISTS `categorias` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla gastroflow_db.categorias: ~3 rows (aproximadamente)
INSERT INTO `categorias` (`id_categoria`, `nombre`) VALUES
	(1, 'Rolls Nikkei'),
	(2, 'Platos de Fondo'),
	(3, 'Bebidas');

-- Volcando estructura para tabla gastroflow_db.comandas
CREATE TABLE IF NOT EXISTS `comandas` (
  `id_comanda` int NOT NULL AUTO_INCREMENT,
  `id_mesa` int NOT NULL,
  `id_usuario` int NOT NULL,
  `total` int NOT NULL,
  `estado` varchar(30) COLLATE utf8mb4_general_ci DEFAULT 'Pendiente',
  `fecha_hora` datetime NOT NULL,
  PRIMARY KEY (`id_comanda`),
  KEY `id_mesa` (`id_mesa`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `comandas_ibfk_1` FOREIGN KEY (`id_mesa`) REFERENCES `mesas` (`id_mesa`),
  CONSTRAINT `comandas_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla gastroflow_db.comandas: ~26 rows (aproximadamente)
INSERT INTO `comandas` (`id_comanda`, `id_mesa`, `id_usuario`, `total`, `estado`, `fecha_hora`) VALUES
	(1, 1, 2, 16500, 'Pendiente', '2026-11-13 11:44:38'),
	(2, 1, 2, 16500, 'Pendiente', '2026-11-13 11:44:47'),
	(3, 1, 2, 16500, 'Pendiente', '2026-11-13 11:46:43'),
	(4, 1, 2, 16500, 'Pendiente', '2026-11-13 11:46:59'),
	(5, 1, 2, 16500, 'Pendiente', '2026-11-13 11:47:17'),
	(6, 1, 2, 16500, 'Pendiente', '2026-11-13 11:49:18'),
	(7, 1, 2, 16500, 'Pendiente', '2026-11-13 11:49:29'),
	(8, 1, 2, 16500, 'Pendiente', '2026-11-13 11:50:57'),
	(9, 1, 2, 16000, 'Pendiente', '2026-11-13 11:51:59'),
	(10, 1, 2, 16000, 'Pendiente', '2026-11-13 11:56:42'),
	(11, 1, 2, 16000, 'Pendiente', '2026-11-13 11:57:56'),
	(12, 1, 2, 11000, 'Pendiente', '2026-11-13 11:59:46'),
	(13, 1, 2, 11000, 'Pendiente', '2026-11-13 12:01:11'),
	(14, 1, 2, 16500, 'Pendiente', '2026-11-13 12:03:47'),
	(15, 1, 2, 16500, 'Pendiente', '2026-11-13 12:04:46'),
	(16, 1, 2, 16500, 'Pendiente', '2026-11-13 12:07:22'),
	(17, 1, 2, 16500, 'Pendiente', '2026-11-13 12:08:53'),
	(18, 1, 2, 16500, 'Pendiente', '2026-11-13 12:09:38'),
	(19, 1, 2, 16500, 'Pendiente', '2026-11-13 12:09:57'),
	(20, 1, 2, 16500, 'Pendiente', '2026-11-13 12:11:22'),
	(21, 1, 2, 16500, 'Pendiente', '2026-11-13 12:11:36'),
	(22, 1, 2, 7900, 'Pendiente', '2026-11-13 12:11:47'),
	(23, 1, 2, 7900, 'Pendiente', '2026-11-13 12:11:51'),
	(24, 1, 2, 16500, 'Pendiente', '2026-11-13 12:18:32'),
	(25, 1, 2, 16500, 'Pendiente', '2026-11-13 12:22:53'),
	(26, 1, 2, 16500, 'Pendiente', '2026-11-13 12:24:52'),
	(27, 6, 2, 20000, 'Pendiente', '2026-11-18 19:59:11');

-- Volcando estructura para tabla gastroflow_db.detalle_comanda
CREATE TABLE IF NOT EXISTS `detalle_comanda` (
  `id_detalle` int NOT NULL AUTO_INCREMENT,
  `id_comanda` int NOT NULL,
  `id_producto` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` int NOT NULL,
  PRIMARY KEY (`id_detalle`),
  KEY `id_comanda` (`id_comanda`),
  KEY `id_producto` (`id_producto`),
  CONSTRAINT `detalle_comanda_ibfk_1` FOREIGN KEY (`id_comanda`) REFERENCES `comandas` (`id_comanda`) ON DELETE CASCADE,
  CONSTRAINT `detalle_comanda_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla gastroflow_db.detalle_comanda: ~48 rows (aproximadamente)
INSERT INTO `detalle_comanda` (`id_detalle`, `id_comanda`, `id_producto`, `cantidad`, `precio_unitario`) VALUES
	(1, 1, 6, 1, 5500),
	(2, 1, 4, 1, 11000),
	(3, 2, 6, 1, 5500),
	(4, 2, 4, 1, 11000),
	(5, 3, 6, 1, 5500),
	(6, 3, 4, 1, 11000),
	(7, 4, 6, 1, 5500),
	(8, 4, 4, 1, 11000),
	(9, 5, 6, 1, 5500),
	(10, 5, 4, 1, 11000),
	(11, 6, 6, 1, 5500),
	(12, 6, 4, 1, 11000),
	(13, 7, 6, 1, 5500),
	(14, 7, 4, 1, 11000),
	(15, 8, 6, 1, 5500),
	(16, 8, 4, 1, 11000),
	(17, 9, 3, 1, 12500),
	(18, 9, 5, 1, 3500),
	(19, 10, 5, 1, 3500),
	(20, 10, 3, 1, 12500),
	(21, 11, 5, 1, 3500),
	(22, 11, 3, 1, 12500),
	(23, 12, 4, 1, 11000),
	(24, 13, 4, 1, 11000),
	(25, 14, 6, 1, 5500),
	(26, 14, 4, 1, 11000),
	(27, 15, 6, 1, 5500),
	(28, 15, 4, 1, 11000),
	(29, 16, 6, 1, 5500),
	(30, 16, 4, 1, 11000),
	(31, 17, 6, 1, 5500),
	(32, 17, 4, 1, 11000),
	(33, 18, 6, 1, 5500),
	(34, 18, 4, 1, 11000),
	(35, 19, 6, 1, 5500),
	(36, 19, 4, 1, 11000),
	(37, 20, 6, 1, 5500),
	(38, 20, 4, 1, 11000),
	(39, 21, 6, 1, 5500),
	(40, 21, 4, 1, 11000),
	(41, 22, 2, 1, 7900),
	(42, 23, 2, 1, 7900),
	(43, 24, 6, 1, 5500),
	(44, 24, 4, 1, 11000),
	(45, 25, 6, 1, 5500),
	(46, 25, 4, 1, 11000),
	(47, 26, 6, 1, 5500),
	(48, 26, 4, 1, 11000),
	(49, 27, 5, 1, 3500),
	(50, 27, 6, 1, 5500),
	(51, 27, 4, 1, 11000);

-- Volcando estructura para tabla gastroflow_db.mermas
CREATE TABLE IF NOT EXISTS `mermas` (
  `id_merma` int NOT NULL AUTO_INCREMENT,
  `id_producto` int NOT NULL,
  `id_usuario` int NOT NULL,
  `cantidad` int NOT NULL,
  `motivo` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `fecha_hora` datetime NOT NULL,
  PRIMARY KEY (`id_merma`),
  KEY `id_producto` (`id_producto`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `mermas_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`),
  CONSTRAINT `mermas_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla gastroflow_db.mermas: ~1 rows (aproximadamente)
INSERT INTO `mermas` (`id_merma`, `id_producto`, `id_usuario`, `cantidad`, `motivo`, `fecha_hora`) VALUES
	(5, 5, 1, 1, 'caida', '2026-11-17 10:47:09');

-- Volcando estructura para tabla gastroflow_db.mesas
CREATE TABLE IF NOT EXISTS `mesas` (
  `id_mesa` int NOT NULL AUTO_INCREMENT,
  `numero_mesa` int NOT NULL,
  `capacidad` int NOT NULL,
  `estado` enum('Libre','Ocupada','Cuenta') COLLATE utf8mb4_general_ci DEFAULT 'Libre',
  PRIMARY KEY (`id_mesa`),
  UNIQUE KEY `numero_mesa` (`numero_mesa`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla gastroflow_db.mesas: ~6 rows (aproximadamente)
INSERT INTO `mesas` (`id_mesa`, `numero_mesa`, `capacidad`, `estado`) VALUES
	(1, 1, 2, 'Ocupada'),
	(2, 2, 4, 'Ocupada'),
	(3, 3, 4, 'Libre'),
	(4, 4, 6, 'Cuenta'),
	(5, 5, 2, 'Libre'),
	(6, 6, 8, 'Ocupada');

-- Volcando estructura para tabla gastroflow_db.productos
CREATE TABLE IF NOT EXISTS `productos` (
  `id_producto` int NOT NULL AUTO_INCREMENT,
  `id_categoria` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `precio` int NOT NULL,
  `stock_actual` int NOT NULL,
  `estado` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_producto`),
  KEY `id_categoria` (`id_categoria`),
  CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla gastroflow_db.productos: ~6 rows (aproximadamente)
INSERT INTO `productos` (`id_producto`, `id_categoria`, `nombre`, `precio`, `stock_actual`, `estado`) VALUES
	(1, 1, 'Acevichado Roll', 8500, 50, 1),
	(2, 1, 'Spicy Tuna Roll', 7900, 43, 1),
	(3, 2, 'Lomo Saltado Nikkei', 12500, 27, 1),
	(4, 2, 'Yakisoba de Mariscos', 11000, 3, 1),
	(5, 3, 'Limonada Menta Jengibre', 3500, 95, 1),
	(6, 3, 'Pisco Sour Catedral', 5500, 20, 1);

-- Volcando estructura para tabla gastroflow_db.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id_rol` int NOT NULL AUTO_INCREMENT,
  `nombre_rol` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla gastroflow_db.roles: ~2 rows (aproximadamente)
INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES
	(1, 'Administrador'),
	(2, 'Garzón');

-- Volcando estructura para tabla gastroflow_db.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `id_rol` int NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(120) COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `estado` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `email` (`email`),
  KEY `id_rol` (`id_rol`),
  CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla gastroflow_db.usuarios: ~2 rows (aproximadamente)
INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre`, `email`, `password_hash`, `estado`) VALUES
	(1, 1, 'Admin General', 'admin@gastroflow.cl', '$2y$10$yXl/oaUaIsYgP7BxBiQX3uNt/LU9FHd/K/Vh3BESjLQXKotXTEfAm', 1),
	(2, 2, 'Miguel Pacheco', 'mpacheco@gastroflow.cl', '$2y$10$yXl/oaUaIsYgP7BxBiQX3uNt/LU9FHd/K/Vh3BESjLQXKotXTEfAm', 1);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
