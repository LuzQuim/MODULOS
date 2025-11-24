-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-11-2025 a las 22:48:13
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `santuario_equino`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clases`
--

CREATE TABLE `clases` (
  `id` int(11) NOT NULL,
  `cliente_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `estado` enum('pendiente','confirmada','completada','cancelada') DEFAULT 'pendiente',
  `notas` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `clases`
--

INSERT INTO `clases` (`id`, `cliente_id`, `instructor_id`, `fecha`, `hora_inicio`, `hora_fin`, `estado`, `notas`, `fecha_creacion`) VALUES
(1, 4, 2, '2025-11-21', '09:00:00', '10:00:00', 'confirmada', '', '2025-11-17 18:15:04'),
(2, 4, 3, '2025-11-19', '09:00:00', '10:00:00', 'pendiente', '', '2025-11-17 23:25:47'),
(3, 4, 3, '2025-11-19', '14:00:00', '15:00:00', 'confirmada', '', '2025-11-17 23:26:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('cliente','instructor','administrador') DEFAULT 'cliente',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `fecha_registro`, `activo`) VALUES
(1, 'Administrador', 'admin@santuarioequino.com', '$2y$10$kOQ28gfjAJc0.4pVYqe9FeaDCMa0kzPqrNSmc54BJw8qVQ6hZFRuG', 'administrador', '2025-11-17 00:03:48', 1),
(2, 'Juan Pérez', 'instructor@santuarioequino.com', '$2y$10$6msh8Y7BK737fjNjluE/iOVI/gTOJbZvfGtSYbmNA8zsHZjKnMwGG', 'instructor', '2025-11-17 00:03:49', 1),
(3, 'María García', 'cliente@santuarioequino.com', '$2y$10$pTuBCiNJO.2PTiAm9iTpVeIPV8vj/AbmNwTC8seLCxJ3hBrRerur6', 'instructor', '2025-11-17 00:03:49', 1),
(4, 'Daniel', 'a@g.com', '$2y$10$/f.tdg3gcgf2obCEV0PdKuLCzr7UHCgqUcqaGRxYOVkWnA9QS/pKW', 'cliente', '2025-11-17 00:54:48', 1),
(5, 'Luz', 'luz@g.com', '$2y$10$6YFLclJjPJ05YEigvR9ZROfstoThCFXcUg85bu1RdeePJa7wcBJ0m', 'cliente', '2025-11-17 23:28:13', 1),
(6, 'Luz', 'l@g.com', '$2y$10$IdlZ3NCrZNOEnTP88COAvO.4DT6QIY1JOQBf3JcxZIAMVX.0t7G/6', 'cliente', '2025-11-17 23:30:00', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clases`
--
ALTER TABLE `clases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fecha` (`fecha`),
  ADD KEY `idx_instructor_fecha` (`instructor_id`,`fecha`),
  ADD KEY `idx_cliente` (`cliente_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clases`
--
ALTER TABLE `clases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `clases`
--
ALTER TABLE `clases`
  ADD CONSTRAINT `clases_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `clases_ibfk_2` FOREIGN KEY (`instructor_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
