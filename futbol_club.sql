-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-08-2025 a las 04:10:29
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `futbol_club`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_DELETE_FUTBOLISTA` (IN `VFUT_ID` INT)   BEGIN
    DELETE FROM tbl_futbolistas
    WHERE fut_id = VFUT_ID;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_DELETE_USUARIO` (IN `VUSU_ID` INT)   BEGIN
    DELETE FROM tbl_usuarios
    WHERE usu_id = VUSU_ID;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_INSERT_FUTBOLISTA` (IN `VFUT_NOMBRE` VARCHAR(100), IN `VFUT_DORSAL` INT, IN `VFUT_DEMARCACION` VARCHAR(50))   BEGIN
    INSERT INTO tbl_futbolistas (fut_nombre, fut_dorsal, fut_demarcacion)
    VALUES (VFUT_NOMBRE, VFUT_DORSAL, VFUT_DEMARCACION);
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_INSERT_USUARIO` (IN `VUSU_NOMBRE` VARCHAR(100), IN `VUSU_EMAIL` VARCHAR(100), IN `VUSU_PASSWORD` VARCHAR(255))   BEGIN
    INSERT INTO tbl_usuarios (usu_nombre, usu_email, usu_password)
    VALUES (VUSU_NOMBRE, VUSU_EMAIL, VUSU_PASSWORD);
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_futbolistas`
--

CREATE TABLE `tbl_futbolistas` (
  `fut_id` int(11) NOT NULL,
  `fut_nombre` varchar(100) NOT NULL,
  `fut_dorsal` int(11) NOT NULL,
  `fut_demarcacion` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `tbl_futbolistas`
--

INSERT INTO `tbl_futbolistas` (`fut_id`, `fut_nombre`, `fut_dorsal`, `fut_demarcacion`) VALUES
(1, 'Futbolista de Prueba', 99, 'Prueba'),
(2, 'Sergio Ramos', 4, 'Defensa'),
(3, 'Neymar', 11, 'Extremo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tbl_usuarios`
--

CREATE TABLE `tbl_usuarios` (
  `usu_id` int(11) NOT NULL,
  `usu_nombre` varchar(100) NOT NULL,
  `usu_email` varchar(100) NOT NULL,
  `usu_password` varchar(255) NOT NULL,
  `usu_rol` varchar(20) NOT NULL DEFAULT 'usuario',
  `usu_estado` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `tbl_usuarios`
--

INSERT INTO `tbl_usuarios` (`usu_id`, `usu_nombre`, `usu_email`, `usu_password`, `usu_rol`, `usu_estado`, `fecha_creacion`, `fecha_actualizacion`) VALUES
(4, 'Adam', 'adam@gmail.com', '123456789', 'usuario', 1, '2025-08-10 01:18:38', '2025-08-10 01:18:38'),
(6, 'Yera', 'pascua@gmail.com', '$2y$10$4Rh.tpP3LMu4T9vtbZd6cuCjZATnhRj9kD1je8n0X3JzDjw9v9o2S', 'usuario', 1, '2025-08-10 01:22:33', '2025-08-10 01:22:33');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `tbl_futbolistas`
--
ALTER TABLE `tbl_futbolistas`
  ADD PRIMARY KEY (`fut_id`);

--
-- Indices de la tabla `tbl_usuarios`
--
ALTER TABLE `tbl_usuarios`
  ADD PRIMARY KEY (`usu_id`),
  ADD UNIQUE KEY `usu_email` (`usu_email`),
  ADD KEY `idx_usu_rol` (`usu_rol`),
  ADD KEY `idx_usu_estado` (`usu_estado`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `tbl_futbolistas`
--
ALTER TABLE `tbl_futbolistas`
  MODIFY `fut_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tbl_usuarios`
--
ALTER TABLE `tbl_usuarios`
  MODIFY `usu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
