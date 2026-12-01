DROP DATABASE IF EXISTS `schema`;
CREATE DATABASE `schema` IF NOT EXISTS /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `schema`;
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2026 a las 01:10:20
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
(20, 'Ajo'),
(21, 'Nata para montar'),
(22, 'Sirope de caramelo o chocolate'),
(23, 'tomate triturado (o tomate maduros pelados y triturados).'),
(24, 'Albahaca fresca'),
(25, 'Pimienta negra'),
(26, 'Queso parmesano o grana padano'),
(27, 'Pan integral o de semilla'),
(28, 'Orégano seco');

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
(1, 'Tortitas caseras', 'Deliciosas tortitas esponjosas ideales para el desayuno o la merienda.', 'https://recetasdecocina.elmundo.es/wp-content/uploads/2024/10/receta-de-tortitas-1024x683.jpg', 'Tamiza la harina con la levadura química, la sal y el azúcar en un bol amplio.\r\nAñade los huevos, la leche, la mantequilla derretida tibia y la vainilla.\r\nBate con unas varillas hasta obtener una masa homogénea sin grumos grandes y déjala reposar 10 minutos.\r\nCalienta una sartén antiadherente a fuego medio y engrásala ligeramente con mantequilla.\r\nVierte un cucharón de masa y cocina hasta que salgan burbujas en la superficie y los bordes se doren.\r\nDale la vuelta con una espátula y cocina 1 minuto más hasta dorar el otro lado.\r\nRepite el proceso con el resto de la masa.\r\nBate la nata muy fría con el azúcar glas hasta obtener picos firmes.\r\nApila las tortitas en un plato blanco, corona con la nata montada y baña con el sirope por encima.', 1),
(2, 'Pasta con tomate', 'Un plato sencillo de pasta acompañado de una deliciosa salsa de tomate.', 'https://www.pequerecetas.com/wp-content/uploads/2023/03/espaguetis-con-tomate.jpg', 'Pon a hervir abundante agua con sal en una olla grande.\r\nCuece los espaguetis siguiendo el tiempo indicado en el paquete hasta que queden al dente.\r\nMientras tanto, calienta el aceite de oliva en una sartén amplia a fuego medio.\r\nSofríe los dientes de ajo laminados o picados hasta que empiecen a dorarse ligeramente.\r\nAñade el tomate triturado, la sal, la pimienta negra y una pizca de azúcar si hace falta.\r\nCocina la salsa a fuego medio-bajo durante unos 12–15 minutos hasta que espese.\r\nIncorpora parte de la albahaca fresca picada o en tiras a la salsa justo al final.\r\nEscurre los espaguetis reservando un poco del agua de cocción y mézclalos directamente en la sartén con la salsa.\r\nSirve en un plato hondo, decora con unas hojas frescas de albahaca por encima y acompaña con queso rallado al gusto.', 2),
(3, 'Tostadas con tomate', 'Tostadas crujientes acompañadas de tomate natural.', 'https://www.carlanot.com/Resources/Recipe/22022017171808692.jpg', 'Tuesta la rebanada de pan hasta que quede firme y ligeramente dorada por fuera.\r\nUnta una capa uniforme de queso crema o mantequilla sobre la superficie caliente.\r\nLava y corta el tomate en rodajas finas y colócalas superpuestas encima.\r\nAñade una pizca de sal, un chorrito de aceite de oliva si lo deseas y espolvorea orégano seco por encima.\r\nSirve al momento.', 3);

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
(1, 9, '200 g'),
(1, 10, '250 ml'),
(1, 11, '1 unidad'),
(1, 12, '30 g'),
(1, 13, '30 g'),
(1, 14, '10 g'),
(1, 15, '1 pizca'),
(1, 16, '1 cucharadita'),
(1, 21, '150–200 ml'),
(1, 22, 'Al gusto'),
(2, 1, '200 g'),
(2, 23, '400 g'),
(2, 3, '2 dientes'),
(2, 24, '10-12 hojas'),
(2, 19, '3 cucharadas'),
(2, 15, 'Al gusto'),
(2, 25, 'Al gusto'),
(2, 12, '1 pizca (opcional)'),
(2, 26, 'Al gusto'),
(3, 27, '1 rebanada gruesa'),
(3, 18, '1/2 unidades'),
(3, 19, '1chorrito (opcional)'),
(3, 15, '1 pizca'),
(3, 28, 'Al gusto');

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
  MODIFY `id_ingredientes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `receta`
--
ALTER TABLE `receta`
  MODIFY `id_receta` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único', AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
