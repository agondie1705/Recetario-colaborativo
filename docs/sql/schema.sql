DROP DATABASE IF EXISTS `schema`;
CREATE DATABASE `schema` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `schema`;
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-12-2026 a las 02:00:28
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
(28, 'Orégano seco'),
(29, 'Carne picada (ternera o mezcla de ternera y cerdo)'),
(30, 'Cebolla mediana'),
(31, 'Zanahoria pequeña (opcional)'),
(32, 'Tomate triturado natural'),
(33, 'Leche entera'),
(34, 'Nuez moscada'),
(35, 'placas de lasaña (precocidas o para cocer)'),
(36, 'Queso rallado para gratinar (mozzarella, emmental o mezcla)'),
(37, 'Queso parmesano rallado'),
(38, 'Hojas de albahaca fresca'),
(39, 'Galletas Lotus Biscoff'),
(40, 'Mantequilla sin sal derretida'),
(41, 'Queso crema (tipo Philadelphia) a temperatura ambiente'),
(42, 'Nata para montar (mínimo 35 % de materia grasa) muy fría'),
(43, 'Crema de galletas Lotus Biscoff'),
(44, 'Azúcar glas'),
(45, 'Gelatina neutra'),
(46, 'Leche (para disolver la gelatina)'),
(47, 'Lotus Biscoff (2 trituradas para los bordes y 2 enteras para el centro)');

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
(3, 'Tostadas con tomate', 'Tostadas crujientes acompañadas de tomate natural.', 'https://www.carlanot.com/Resources/Recipe/22022017171808692.jpg', 'Tuesta la rebanada de pan hasta que quede firme y ligeramente dorada por fuera.\r\nUnta una capa uniforme de queso crema o mantequilla sobre la superficie caliente.\r\nLava y corta el tomate en rodajas finas y colócalas superpuestas encima.\r\nAñade una pizca de sal, un chorrito de aceite de oliva si lo deseas y espolvorea orégano seco por encima.\r\nSirve al momento.', 3),
(4, 'Lasaña de carne (boloñesa)', 'Capas de pasta horneadas con un jugoso relleno de carne picada en salsa de tomate y bechamel, cubiertas con queso gratinado dorado.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRgcFi4TGDj36TUM86NxRRjrmf3ya4dbUyrJZ-gsWKN1Q&s=10', 'Pica finamente la cebolla, el ajo y la zanahoria, y sofríelos en una sartén amplia con aceite de oliva a fuego medio hasta que estén tiernos.\r\nAñade la carne picada salpimentada y cocínala removiendo hasta que pierda el color rosado.\r\nIncorpora el tomate triturado y el orégano, y deja reducir a fuego medio-bajo durante unos 15–20 minutos hasta lograr una salsa espesa.\r\nPara la bechamel, derrite la mantequilla en un cazo, añade la harina y remueve un par de minutos sin que se queme.\r\nVierte la leche poco a poco sin dejar de batir con varillas hasta que espese, y sazona con sal, pimienta y nuez moscada.\r\nPrecalienta el horno a 200 °C y prepara las placas de lasaña según las instrucciones del envase.\r\nCubre el fondo de una fuente apta para horno con una capa fina de bechamel y coloca encima una base de placas de pasta.\r\nAlterna capas de relleno de carne, salsa bechamel y placas de lasaña hasta terminar los ingredientes.\r\nTermina con una capa de bechamel, cubre con el queso rallado y el parmesano, y hornea unos 20–25 minutos hasta que quede bien dorada y gratinada.\r\nDeja reposar 5–10 minutos antes de cortar las porciones y decora con unas hojas frescas de albahaca al servir.', 2),
(5, 'Tarta de queso Lotus (Biscoff)', 'Una cremosa tarta de queso fría sobre una base crujiente de galletas caramelizadas, cubierta con crema Lotus y galleta triturada.', 'https://s2.dmcdn.net/v/XC9pw1e8maWEgRXqG', 'Tritura las galletas Lotus hasta obtener un polvo fino y mézclalas con la mantequilla derretida.\r\nPresiona la mezcla en el fondo de un molde desmontable forrado con papel de horno y refrigera 20 minutos.\r\nHidrata las hojas de gelatina en agua fría durante 5–10 minutos.\r\nBate el queso crema con el azúcar glas y los 150 g de crema Lotus hasta lograr una mezcla suave y sin grumos.\r\nMonta la nata muy fría hasta que forme picos suaves.\r\nEscurre la gelatina, disuélvela en la leche caliente sin que hierva e incorpórala templada a la mezcla de queso.\r\nIntegra la nata montada con movimientos envolventes hasta obtener una crema homogénea.\r\nVierte el relleno sobre la base de galleta, alisa la superficie y refrigera al menos 4–6 horas hasta que cuaje.\r\nDerrite ligeramente los 150 g de crema Lotus restante unos segundos al microondas y extiéndela por encima.\r\nDecora los bordes con galleta triturada, coloca dos galletas enteras en el centro y refrigera 30 minutos más antes de desmoldar.', 1);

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
(3, 28, 'Al gusto'),
(4, 29, '500 g'),
(4, 30, '1'),
(4, 20, '2 dientes'),
(4, 31, '1'),
(4, 32, '400g'),
(4, 19, '3 cucharadas'),
(4, 13, '50g'),
(4, 9, '50g'),
(4, 33, '600ml'),
(4, 15, 'Al gusto'),
(4, 25, 'Al gusto'),
(4, 34, 'Al gusto'),
(4, 35, '9–12'),
(4, 36, '150 g'),
(4, 37, '30g'),
(4, 38, 'para decorar'),
(5, 39, '200g'),
(5, 40, '80g'),
(5, 41, '500g'),
(5, 42, '250 ml'),
(5, 43, '150g'),
(5, 44, '60g'),
(5, 45, '4 hojas (o 6 g de gelatina en polvo)'),
(5, 46, '3 cucharadas'),
(5, 43, '150 g'),
(5, 47, '3–4 galletas');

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
  MODIFY `id_ingredientes` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT de la tabla `receta`
--
ALTER TABLE `receta`
  MODIFY `id_receta` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Identificador único', AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
