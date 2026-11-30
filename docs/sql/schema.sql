DROP DATABASE IF EXISTS `schema`;
CREATE DATABASE `schema` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `schema`;
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 30-11-2026 a las 23:58:47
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

--
-- Volcado de datos para la tabla `ingredientes`
--

INSERT INTO `ingredientes` (`id_ingredientes`, `nombre`) VALUES
(1, 'pasta (espaguetis o macarrones).'),
(2, 'tomate triturado.'),
(3, 'dientes de ajo.'),
(4, 'cebolla.'),
(5, 'aceite de oliva.'),
(6, 'Sal y pimienta'),
(7, 'Orégano o albahaca.'),
(8, 'Queso rallado'),
(9, 'Harina de trigo'),
(10, 'Leche'),
(11, 'Huevo'),
(12, 'Azúcar'),
(13, 'Mantequilla'),
(14, 'Levadura química'),
(15, 'Sal'),
(16, 'Esencia de vainilla'),
(17, 'Pan'),
(18, 'Tomates maduros'),
(19, 'Aceite de oliva virgen extra'),
(20, 'Ajo');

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
(1, 'Tortitas caseras', 'Deliciosas tortitas esponjosas ideales para el desayuno o la merienda.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQR4ToDQcTrRa2LzEPER-_XrbuXM168LZOmWVazTINozg&s=10', 'Mezcla la harina, el azúcar, la levadura y la sal en un bol.\r\nAñade el huevo, la leche y la esencia de vainilla.\r\nIncorpora la mantequilla derretida y mezcla hasta conseguir una masa homogénea.\r\nCalienta una sartén antiadherente a fuego medio y engrásala ligeramente.\r\nVierte un poco de masa y cocina hasta que aparezcan burbujas en la superficie.\r\nDale la vuelta y cocina por el otro lado hasta que esté dorada.\r\nRepite el proceso con el resto de la masa.', 1),
(2, 'Pasta con tomate', 'Un plato sencillo de pasta acompañado de una deliciosa salsa de tomate.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRU969ftNQtnOUfxE_pTUKDcA2Fs4YHR47tkDJf_2Ceeg&s=10', 'Cocer la pasta: Pon agua con sal en una olla. Cuando hierva, añade la pasta y cuécela siguiendo el tiempo indicado en el paquete.\r\nPreparar el sofrito: Pica la cebolla y los ajos. Calienta el aceite en una sartén y sofríelos hasta que estén tiernos.\r\nAñadir el tomate: Incorpora el tomate triturado, sal, pimienta y orégano.\r\nCocinar la salsa: Deja cocinar a fuego medio durante 12-15 minutos, removiendo de vez en cuando.\r\nMezclar: Escurre la pasta y añádela a la sartén. Remueve para que se impregne bien de la salsa.\r\nServir: Sirve caliente y añade queso rallado o albahaca si lo deseas.', 2),
(3, 'Tostadas con tomate', 'Tostadas crujientes acompañadas de tomate natural.', 'https://www.themediterraneandish.com/wp-content/uploads/2021/09/pan-con-tomate-recipe-8.jpg', 'Tuesta las rebanadas de pan hasta que estén doradas y crujientes.\r\nLava los tomates y rállalos en un recipiente.\r\nAñade una pizca de sal y mezcla.\r\nPela el ajo y frota ligeramente las tostadas si quieres darle más sabor.\r\nReparte el tomate rallado sobre el pan.\r\nAñade un chorrito de aceite de oliva virgen extra.\r\nSirve inmediatamente para disfrutar del pan crujiente.', 3);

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
-- Volcado de datos para la tabla `receta-ingredientes`
--

INSERT INTO `receta-ingredientes` (`id_receta`, `id_ingredientes`, `cantidad`) VALUES
(2, 1, '200 g'),
(2, 2, '400 g'),
(2, 3, '2'),
(2, 4, '1/2'),
(2, 5, '2 cucharadas'),
(2, 6, 'al gusto'),
(2, 7, '(opcional)'),
(2, 8, '(opcional)'),
(1, 9, '200 g'),
(1, 10, '250 ml'),
(1, 11, '1 unidad'),
(1, 12, '30 g'),
(1, 13, '30 g'),
(1, 14, '10 g'),
(1, 15, '1 pizca'),
(1, 16, '1 cucharadita'),
(3, 17, '4 rebanadas'),
(3, 18, '2 unidades'),
(3, 19, '2 cucharadas'),
(3, 15, '1 pizca'),
(3, 20, '1 diente (opcional)');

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
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `ingredientes`
--
ALTER TABLE `ingredientes`
  MODIFY `id_ingredientes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `receta`
--
ALTER TABLE `receta`
  MODIFY `id_receta` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único', AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
