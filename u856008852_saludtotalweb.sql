-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 25-02-2026 a las 16:49:09
-- Versión del servidor: 11.8.3-MariaDB-log
-- Versión de PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `u856008852_saludtotalweb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dias_atencion`
--

CREATE TABLE `dias_atencion` (
  `id` int(11) NOT NULL,
  `profesional_id` int(11) DEFAULT NULL,
  `dia_semana` int(11) DEFAULT NULL,
  `hora_inicio` time DEFAULT '08:00:00',
  `hora_fin` time DEFAULT '12:00:00',
  `duracion_turno` int(11) DEFAULT 30
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `dias_atencion`
--

INSERT INTO `dias_atencion` (`id`, `profesional_id`, `dia_semana`, `hora_inicio`, `hora_fin`, `duracion_turno`) VALUES
(1, 1, 1, '08:00:00', '12:00:00', 20),
(2, 1, 2, '08:00:00', '12:00:00', 20),
(3, 2, 4, '08:00:00', '12:00:00', 20),
(4, 2, 5, '08:00:00', '12:00:00', 20),
(5, 3, 1, '08:00:00', '12:00:00', 20),
(6, 3, 3, '08:00:00', '12:00:00', 20),
(7, 4, 2, '08:00:00', '12:00:00', 20),
(8, 4, 4, '08:00:00', '12:00:00', 20),
(9, 5, 3, '08:00:00', '12:00:00', 20),
(10, 5, 5, '08:00:00', '12:00:00', 20),
(11, 6, 1, '08:00:00', '12:00:00', 20),
(12, 6, 5, '08:00:00', '12:00:00', 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidades`
--

CREATE TABLE `especialidades` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `especialidades`
--

INSERT INTO `especialidades` (`id`, `nombre`) VALUES
(1, 'Clínica médica'),
(2, 'Pediatría'),
(3, 'Cardiología');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `id` int(11) NOT NULL,
  `profesional_id` int(11) DEFAULT NULL,
  `dia_semana` enum('Lunes','Martes','Miércoles','Jueves','Viernes','Sábado') DEFAULT NULL,
  `hora` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`id`, `profesional_id`, `dia_semana`, `hora`) VALUES
(1, 1, 'Lunes', '08:00:00'),
(2, 1, 'Lunes', '08:30:00'),
(3, 1, 'Martes', '09:00:00'),
(4, 2, 'Lunes', '09:00:00'),
(5, 2, 'Lunes', '09:30:00'),
(6, 2, 'Martes', '10:00:00'),
(7, 3, 'Lunes', '10:00:00'),
(8, 3, 'Lunes', '10:30:00'),
(9, 3, 'Martes', '11:00:00'),
(10, 4, 'Lunes', '11:00:00'),
(11, 4, 'Lunes', '11:30:00'),
(12, 4, 'Martes', '12:00:00'),
(13, 5, 'Lunes', '12:00:00'),
(14, 5, 'Lunes', '12:30:00'),
(15, 5, 'Martes', '13:00:00'),
(16, 6, 'Lunes', '13:00:00'),
(17, 6, 'Lunes', '13:30:00'),
(18, 6, 'Martes', '14:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesionales`
--

CREATE TABLE `profesionales` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `especialidad_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `profesionales`
--

INSERT INTO `profesionales` (`id`, `nombre`, `especialidad_id`) VALUES
(1, 'Dr. Pérez', 1),
(2, 'Dr. Peralta', 1),
(3, 'Dra. Gómez', 2),
(4, 'Dra. Martinez', 2),
(5, 'Dr. Diaz', 3),
(6, 'Dr. Gutiérrez', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `turnos`
--

CREATE TABLE `turnos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `dni` varchar(20) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `especialidad` varchar(50) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `profesional_id` int(11) DEFAULT NULL,
  `estado` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `turnos`
--

INSERT INTO `turnos` (`id`, `nombre`, `dni`, `telefono`, `email`, `especialidad`, `fecha`, `hora`, `profesional_id`, `estado`) VALUES
(6, 'Adrian Alejandro Sanchez', '39356432', NULL, NULL, '2', '2026-01-13', '11:00:00', 3, 0),
(7, 'Belen Ponce', '123456789', NULL, NULL, '1', '2026-01-20', '08:00:00', 1, 0),
(8, 'Lucas Martinez', '12345678', NULL, NULL, '1', '2026-01-20', '09:00:00', 1, 0),
(9, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-01-26', '08:20:00', 1, 0),
(10, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-01-27', '10:00:00', 1, 0),
(23, 'Adrián Alejandro Sánchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-01-30', '10:00:00', 2, 0),
(25, 'Sabrina Peralta ', '12345678', NULL, NULL, 'Clínica médica', '2026-01-30', '10:20:00', 2, 0),
(27, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-01-30', '10:40:00', 2, 0),
(28, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-01-30', '09:40:00', 2, 0),
(30, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-01-30', '09:20:00', 2, 0),
(32, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-01-30', '09:00:00', 2, 0),
(34, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-01-30', '11:00:00', 2, 0),
(38, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-02-05', '10:00:00', 2, 0),
(40, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-02-05', '10:20:00', 2, 0),
(41, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-02-05', '10:40:00', 2, 0),
(42, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-02-05', '09:40:00', 2, 0),
(43, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-02-05', '09:20:00', 2, 0),
(45, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-02-05', '09:00:00', 2, 0),
(48, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-02-05', '08:40:00', 2, 0),
(50, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-02-05', '08:20:00', 2, 0),
(53, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-02-05', '08:00:00', 2, 0),
(55, 'Adrian Alejandro Sanchez ', '39356432', NULL, NULL, 'Clínica médica', '2026-02-05', '11:20:00', 2, 0),
(63, 'Adrian Alejandro Sanchez ', '39356432', '3815111222', 'notiene@notiene.com', 'Clínica médica', '2026-02-13', '08:00:00', 2, 0),
(64, 'Adrian Alejandro Sanchez ', '11222333', '3815111222', 'notiene@notiene.com', 'Clínica médica', '2026-02-27', '08:00:00', 2, 0),
(65, 'Adrian Alejandro Sanchez ', '39356432', '3815972923', 'notiene@notiene.com', 'Clínica médica', '2026-02-24', '08:00:00', 1, 0),
(66, 'Adrian Alejandro Sanchez', '39356432', '3815972923', 'notiene@notiene.com', 'Clínica médica', '2026-02-27', '08:20:00', 2, 1),
(67, 'Adrian Alejandro Sanchez ', '39356432', '3815972923', 'notiene@notiene.com', 'Cardiología', '2026-02-11', '08:00:00', 5, 1),
(68, 'Adrian Alejandro Sanchez ', '39356432', '3815972923', 'notiene@notiene.com', 'Cardiología', '2026-02-13', '08:00:00', 5, 1),
(69, 'Adrian Alejandro Sanchez ', '39356432', '3815972923', 'notiene@notiene.com', 'Clínica médica', '2026-02-26', '11:40:00', 2, 1),
(70, 'Adrian Alejandro Sanchez', '39356432', '3815972923', 'notiene@notiene.com', 'Clínica médica', '2026-03-06', '11:40:00', 2, 1),
(71, 'Adrian Alejandro Sanchez', '39356432', '3815972923', 'notiene@notiene.com', 'Clínica médica', '2026-02-16', '11:40:00', 1, 0),
(73, 'Adrian Alejandro Sanchez', '12333444', '381972923', 'notiene@notiene.com', 'Clínica médica', '2026-02-27', '11:40:00', 2, 1),
(74, 'Luciana Rocio Moreno', '43432172', '3816644503', 'lucianarociomoreno47@gmail.com', 'Clínica médica', '2026-02-20', '09:00:00', 2, 1),
(75, 'Adrian Alejandro Sanchez ', '39356432', '3815972923', 'notiene@notiene.com', 'Clínica médica', '2026-02-02', '11:40:00', 1, 0),
(76, 'Adrian Alejandro Sanchez ', '39356432', '3815972923', 'notiene@notiene.com', 'Pediatría', '2026-02-25', '08:00:00', 3, 1),
(77, 'Adrian Alejandro Sanchez ', '39356432', '38159723923', 'notiene@notiene.com', 'Cardiología', '2026-02-27', '08:00:00', 5, 1),
(78, 'Adrian Alejandro Sanchez ', '39356432', '38159723923', 'notiene@notiene.com', 'Cardiología', '2026-02-20', '08:00:00', 5, 1),
(80, 'Adrian Alejandro Sanchez ', '39356432', '3815972923', 'notiene@notiene.com', 'Cardiología', '2026-02-20', '08:00:00', 5, 1),
(81, 'Adrian Alejandro Sanchez ', '39356432', '3815972923', 'notiene@notiene.com', 'Cardiología', '2026-02-20', '08:00:00', 5, 0),
(82, 'Adrian Alejandro Sanchez', '39356432', '3815972923', 'notiene@notiene.com', 'Cardiología', '2026-02-25', '08:00:00', 5, 1),
(83, 'Adrian Alejandro Sanchez', '39356432', '3815972923', 'notiene@notiene.com', 'Cardiología', '2026-02-25', '08:00:00', 5, 1),
(84, 'Adrian Alejandro Sanchez', '39356432', '3815972923', 'notiene@notiene.com', 'Cardiología', '2026-02-25', '08:00:00', 5, 0),
(85, 'Adrian Alejandro Sanchez', '39356432', '3815972923', 'notiene@notiene.com', 'Clínica médica', '2026-03-02', '08:00:00', 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `clave` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `dias_atencion`
--
ALTER TABLE `dias_atencion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profesional_id` (`profesional_id`);

--
-- Indices de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profesional_id` (`profesional_id`);

--
-- Indices de la tabla `profesionales`
--
ALTER TABLE `profesionales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `especialidad_id` (`especialidad_id`);

--
-- Indices de la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `dias_atencion`
--
ALTER TABLE `dias_atencion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `profesionales`
--
ALTER TABLE `profesionales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `turnos`
--
ALTER TABLE `turnos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `dias_atencion`
--
ALTER TABLE `dias_atencion`
  ADD CONSTRAINT `dias_atencion_ibfk_1` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales` (`id`);

--
-- Filtros para la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales` (`id`);

--
-- Filtros para la tabla `profesionales`
--
ALTER TABLE `profesionales`
  ADD CONSTRAINT `profesionales_ibfk_1` FOREIGN KEY (`especialidad_id`) REFERENCES `especialidades` (`id`);

--
-- Filtros para la tabla `turnos`
--
ALTER TABLE `turnos`
  ADD CONSTRAINT `fk_turnos_profesionales` FOREIGN KEY (`profesional_id`) REFERENCES `profesionales` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
