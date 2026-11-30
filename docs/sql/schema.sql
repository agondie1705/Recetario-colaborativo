DROP DATABASE IF EXISTS `schema`;
CREATE DATABASE IF NOT EXISTS `schema` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-11-2026 a las 02:15:43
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
-- Base de datos: `schema`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `id_categoria` int(11) NOT NULL,
  `nombre_categoria` varchar(50) NOT NULL COMMENT 'Nombre de la categoria'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`id_categoria`, `nombre_categoria`) VALUES
(1, 'Postres'),
(2, 'Platos principales'),
(3, 'Entrantes'),
(4, 'Bebidas'),
(5, 'Cocina vegetariana');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingredientes`
--

CREATE TABLE `ingredientes` (
  `id_ingredientes` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `receta`
--

CREATE TABLE `receta` (
  `id_receta` int(11) NOT NULL COMMENT 'Identificador único',
  `nombre` varchar(100) NOT NULL COMMENT 'Nombre de la receta',
  `descripcion` text NOT NULL COMMENT 'Descripción breve',
  `imagen` varchar(255) NOT NULL COMMENT 'Ruta de la imagen ',
  `preparacion` text NOT NULL COMMENT 'Instrucción de elaboración',
  `id_categoria` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `receta`
--

INSERT INTO `receta` (`id_receta`, `nombre`, `descripcion`, `imagen`, `preparacion`, `id_categoria`) VALUES
(1, 'Tortitas caseras', 'Deliciosas tortitas esponjosas ideales para el desayuno o la merienda.', 'https://placehold.co/600x400?text=Tortitas', '1. Mezclar la harina, la leche, el huevo y el azúcar. 2. Batir hasta conseguir una masa homogénea. 3. Calentar una sartén y añadir un poco de mantequilla. 4. Cocinar las tortitas por ambos lados hasta que estén doradas.', 1),
(2, 'Pasta con tomate', 'Un plato sencillo de pasta acompañado de una deliciosa salsa de tomate.', 'https://placehold.co/600x400?text=Pasta', '1. Cocer la pasta en agua con sal siguiendo las instrucciones del paquete. 2. Calentar la salsa de tomate en una sartén. 3. Escurrir la pasta y mezclarla con la salsa. 4. Servir caliente.', 2),
(3, 'Tostadas con tomate', 'Tostadas crujientes acompañadas de tomate natural.', 'https://placehold.co/600x400?text=Tostadas', '1. Tostar las rebanadas de pan. 2. Lavar y rallar el tomate. 3. Añadir el tomate sobre el pan. 4. Incorporar un poco de aceite de oliva y sal al gusto.', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `receta-ingredientes`
--

CREATE TABLE `receta-ingredientes` (
  `id_receta` int(11) NOT NULL,
  `id_ingredientes` int(11) NOT NULL,
  `cantidad` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `ingredientes`
--
ALTER TABLE `ingredientes`
  ADD PRIMARY KEY (`id_ingredientes`);

--
-- Indices de la tabla `receta`
--
ALTER TABLE `receta`
  ADD PRIMARY KEY (`id_receta`),
  ADD KEY `foreign key` (`id_categoria`) USING BTREE;

--
-- Indices de la tabla `receta-ingredientes`
--
ALTER TABLE `receta-ingredientes`
  ADD KEY `id_ingredientes` (`id_ingredientes`),
  ADD KEY `foreign key` (`id_receta`) USING BTREE;

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ingredientes`
--
ALTER TABLE `ingredientes`
  MODIFY `id_ingredientes` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `receta`
--
ALTER TABLE `receta`
  MODIFY `id_receta` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único', AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
