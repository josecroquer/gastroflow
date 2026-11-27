-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Servidor: sql304.infinityfree.com
-- Tiempo de generación: 27-11-2026 a las 08:44:22
-- Versión del servidor: 11.4.14-MariaDB
-- Versión de PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `if0_43543572_gastroflow`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`) VALUES
(1, 'Rolls Nikkei'),
(2, 'Platos de Fondo'),
(3, 'Bebidas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comandas`
--

CREATE TABLE `comandas` (
  `id_comanda` int(11) NOT NULL,
  `id_mesa` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `estado` varchar(30) DEFAULT 'Pendiente',
  `fecha_hora` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comandas`
--

INSERT INTO `comandas` (`id_comanda`, `id_mesa`, `id_usuario`, `total`, `estado`, `fecha_hora`) VALUES
(1, 1, 2, 16500, 'Cerrada', '2026-11-13 11:44:38'),
(2, 1, 2, 16500, 'Cerrada', '2026-11-13 11:44:47'),
(3, 1, 2, 16500, 'Cerrada', '2026-11-13 11:46:43'),
(4, 1, 2, 16500, 'Cerrada', '2026-11-13 11:46:59'),
(5, 1, 2, 16500, 'Cerrada', '2026-11-13 11:47:17'),
(6, 1, 2, 16500, 'Cerrada', '2026-11-13 11:49:18'),
(7, 1, 2, 16500, 'Cerrada', '2026-11-13 11:49:29'),
(8, 1, 2, 16500, 'Cerrada', '2026-11-13 11:50:57'),
(9, 1, 2, 16000, 'Cerrada', '2026-11-13 11:51:59'),
(10, 1, 2, 16000, 'Cerrada', '2026-11-13 11:56:42'),
(11, 1, 2, 16000, 'Cerrada', '2026-11-13 11:57:56'),
(12, 1, 2, 11000, 'Cerrada', '2026-11-13 11:59:46'),
(13, 1, 2, 11000, 'Cerrada', '2026-11-13 12:01:11'),
(14, 1, 2, 16500, 'Cerrada', '2026-11-13 12:03:47'),
(15, 1, 2, 16500, 'Cerrada', '2026-11-13 12:04:46'),
(16, 1, 2, 16500, 'Cerrada', '2026-11-13 12:07:22'),
(17, 1, 2, 16500, 'Cerrada', '2026-11-13 12:08:53'),
(18, 1, 2, 16500, 'Cerrada', '2026-11-13 12:09:38'),
(19, 1, 2, 16500, 'Cerrada', '2026-11-13 12:09:57'),
(20, 1, 2, 16500, 'Cerrada', '2026-11-13 12:11:22'),
(21, 1, 2, 16500, 'Cerrada', '2026-11-13 12:11:36'),
(22, 1, 2, 7900, 'Cerrada', '2026-11-13 12:11:47'),
(23, 1, 2, 7900, 'Cerrada', '2026-11-13 12:11:51'),
(24, 1, 2, 16500, 'Cerrada', '2026-11-13 12:18:32'),
(25, 1, 2, 16500, 'Cerrada', '2026-11-13 12:22:53'),
(26, 1, 2, 16500, 'Cerrada', '2026-11-13 12:24:52'),
(27, 6, 2, 20000, 'Cerrada', '2026-11-18 19:59:11'),
(28, 1, 2, 9000, 'Cerrada', '2026-11-26 10:38:37'),
(29, 1, 2, 9000, 'Cerrada', '2026-11-26 10:49:08'),
(30, 3, 2, 9000, 'Cerrada', '2026-11-26 10:51:08'),
(31, 2, 2, 16500, 'Cerrada', '2026-11-26 10:52:45'),
(32, 4, 2, 16500, 'Cerrada', '2026-11-26 10:52:59'),
(33, 1, 2, 3500, 'Cerrada', '2026-11-27 04:55:42'),
(34, 1, 2, 3500, 'Cerrada', '2026-11-27 04:57:40'),
(35, 1, 2, 6600, 'Cerrada', '2026-11-27 05:05:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_comanda`
--

CREATE TABLE `detalle_comanda` (
  `id_detalle` int(11) NOT NULL,
  `id_comanda` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_comanda`
--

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
(51, 27, 4, 1, 11000),
(52, 28, 5, 1, 3500),
(53, 28, 6, 1, 5500),
(54, 29, 6, 1, 5500),
(55, 29, 5, 1, 3500),
(56, 30, 6, 1, 5500),
(57, 30, 5, 1, 3500),
(58, 31, 6, 1, 5500),
(59, 31, 4, 1, 11000),
(60, 32, 6, 1, 5500),
(61, 32, 4, 1, 11000),
(62, 33, 5, 1, 3500),
(63, 34, 5, 1, 3500),
(64, 35, 7, 1, 6600);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mermas`
--

CREATE TABLE `mermas` (
  `id_merma` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `motivo` varchar(255) NOT NULL,
  `fecha_hora` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mermas`
--

INSERT INTO `mermas` (`id_merma`, `id_producto`, `id_usuario`, `cantidad`, `motivo`, `fecha_hora`) VALUES
(5, 5, 1, 1, 'caida', '2026-11-17 10:47:09');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mesas`
--

CREATE TABLE `mesas` (
  `id_mesa` int(11) NOT NULL,
  `numero_mesa` int(11) NOT NULL,
  `capacidad` int(11) NOT NULL,
  `personas_actuales` int(11) DEFAULT 0,
  `estado` enum('Libre','Ocupada','Cuenta') DEFAULT 'Libre'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mesas`
--

INSERT INTO `mesas` (`id_mesa`, `numero_mesa`, `capacidad`, `personas_actuales`, `estado`) VALUES
(1, 1, 2, 0, 'Libre'),
(2, 2, 4, 0, 'Libre'),
(3, 3, 4, 0, 'Libre'),
(4, 4, 6, 0, 'Libre'),
(5, 5, 2, 0, 'Libre'),
(6, 6, 8, 0, 'Libre');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `precio` int(11) NOT NULL,
  `stock_actual` int(11) NOT NULL,
  `estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `id_categoria`, `nombre`, `precio`, `stock_actual`, `estado`) VALUES
(1, 1, 'Acevichado Roll', 8500, 50, 1),
(2, 1, 'Spicy Tuna Roll', 7900, 43, 1),
(3, 2, 'Lomo Saltado Nikkei', 12500, 27, 1),
(4, 2, 'Yakisoba de Mariscos', 11000, 1, 1),
(5, 3, 'Limonada Menta Jengibre', 3500, 90, 1),
(6, 3, 'Pisco Sour Catedral', 6000, 15, 1),
(7, 3, 'Pisco Sour Frozen', 6600, 29, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES
(1, 'Administrador'),
(2, 'Garzón');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_rol`, `nombre`, `email`, `password_hash`, `estado`) VALUES
(1, 1, 'Admin General', 'admin@gastroflow.cl', '$2y$10$yXl/oaUaIsYgP7BxBiQX3uNt/LU9FHd/K/Vh3BESjLQXKotXTEfAm', 1),
(2, 2, 'Miguel Pacheco', 'mpacheco@gastroflow.cl', '$2y$10$yXl/oaUaIsYgP7BxBiQX3uNt/LU9FHd/K/Vh3BESjLQXKotXTEfAm', 1),
(3, 2, 'Johan Zabala', 'zabala@gastroflow.cl', '$2y$12$sW3GGZm5lyXmPS/2yUvOhu4M8o0WWaNRVJcNwfCsALmTCsAItOSDi', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `comandas`
--
ALTER TABLE `comandas`
  ADD PRIMARY KEY (`id_comanda`),
  ADD KEY `id_mesa` (`id_mesa`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `detalle_comanda`
--
ALTER TABLE `detalle_comanda`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_comanda` (`id_comanda`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `mermas`
--
ALTER TABLE `mermas`
  ADD PRIMARY KEY (`id_merma`),
  ADD KEY `id_producto` (`id_producto`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `mesas`
--
ALTER TABLE `mesas`
  ADD PRIMARY KEY (`id_mesa`),
  ADD UNIQUE KEY `numero_mesa` (`numero_mesa`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `comandas`
--
ALTER TABLE `comandas`
  MODIFY `id_comanda` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `detalle_comanda`
--
ALTER TABLE `detalle_comanda`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT de la tabla `mermas`
--
ALTER TABLE `mermas`
  MODIFY `id_merma` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `mesas`
--
ALTER TABLE `mesas`
  MODIFY `id_mesa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comandas`
--
ALTER TABLE `comandas`
  ADD CONSTRAINT `comandas_ibfk_1` FOREIGN KEY (`id_mesa`) REFERENCES `mesas` (`id_mesa`),
  ADD CONSTRAINT `comandas_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `detalle_comanda`
--
ALTER TABLE `detalle_comanda`
  ADD CONSTRAINT `detalle_comanda_ibfk_1` FOREIGN KEY (`id_comanda`) REFERENCES `comandas` (`id_comanda`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_comanda_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Filtros para la tabla `mermas`
--
ALTER TABLE `mermas`
  ADD CONSTRAINT `mermas_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`),
  ADD CONSTRAINT `mermas_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
