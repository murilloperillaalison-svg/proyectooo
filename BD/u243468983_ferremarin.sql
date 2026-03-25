-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 25-03-2026 a las 03:36:25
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
-- Base de datos: `u243468983_ferremarin`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargo`
--

CREATE TABLE `cargo` (
  `idCargo` int(11) NOT NULL,
  `cargo` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cargo`
--

INSERT INTO `cargo` (`idCargo`, `cargo`) VALUES
(2, 'administrador'),
(8, 'usuario'),
(18, 'provedor');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categoria`
--

CREATE TABLE `categoria` (
  `idCategoria` int(11) NOT NULL,
  `categoria` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categoria`
--

INSERT INTO `categoria` (`idCategoria`, `categoria`) VALUES
(1, 'Herramientas pesadas '),
(2, 'Herramientas manuales'),
(3, 'fijaciones y tornilleria'),
(4, 'pinturas y recubrimientos '),
(5, 'Plomeria '),
(12, 'Tablas'),
(28, 'suave');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detallefactura`
--

CREATE TABLE `detallefactura` (
  `idDetalleFactura` int(11) NOT NULL,
  `idProducto` int(11) DEFAULT NULL,
  `cantidadProduc` int(11) DEFAULT NULL,
  `precioUni` int(11) DEFAULT NULL,
  `subTotal` int(11) DEFAULT NULL,
  `idFactura` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detallefactura`
--

INSERT INTO `detallefactura` (`idDetalleFactura`, `idProducto`, `cantidadProduc`, `precioUni`, `subTotal`, `idFactura`) VALUES
(1, 1, 4, 20000, 80000, 2),
(2, 2, 3, 15000, 45000, 1),
(3, 8, 2, 250000, 5000000, 3),
(4, 4, 2, 150000, 3000000, 4),
(5, 6, 50, 20000, 1000000, 5),
(6, 7, 4, 50000, 200000, 6),
(73, 3, 7, 150000, 1050000, 49),
(74, 4, 4, 4000, 16000, 49),
(75, 1, 1, 20000, 20000, 50),
(76, 2, 1, 15000, 15000, 50),
(77, 3, 1, 150000, 150000, 50),
(78, 2, 1, 15000, 15000, 51),
(79, 4, 1, 10000, 10000, 51),
(80, 6, 1, 5000, 5000, 51),
(81, 7, 1, 50000, 50000, 51),
(82, 2, 1, 15000, 15000, 52),
(83, 3, 2, 150000, 300000, 53),
(84, 2, 1, 15000, 15000, 54),
(85, 3, 1, 150000, 150000, 54),
(86, 6, 1, 5000, 5000, 55),
(87, 4, 1, 10000, 10000, 55),
(88, 8, 1, 250000, 250000, 55),
(89, 6, 1, 5000, 5000, 56),
(90, 2, 1, 15000, 15000, 57),
(91, 3, 1, 150000, 150000, 58),
(93, 2, 1, 15000, 15000, 60),
(94, 2, 1, 15000, 15000, 61),
(95, 3, 1, 150000, 150000, 61),
(98, 1, 1, 20000, 20000, 63),
(99, 2, 1, 15000, 15000, 63),
(100, 1, 1, 20000, 20000, 64),
(101, 2, 1, 15000, 15000, 64),
(102, 1, 1, 20000, 20000, 65),
(103, 2, 1, 15000, 15000, 65),
(104, 3, 1, 150000, 150000, 66),
(105, 2, 1, 15000, 15000, 66),
(106, 2, 1, 15000, 15000, 67),
(107, 3, 1, 150000, 150000, 67),
(108, 2, 1, 15000, 15000, 68),
(109, 5, 1, 30000, 30000, 68),
(110, 2, 1, 15000, 15000, 69),
(111, 3, 1, 150000, 150000, 69),
(112, 2, 1, 15000, 15000, 70),
(113, 1, 1, 20000, 20000, 71),
(114, 2, 1, 15000, 15000, 72),
(115, 2, 1, 15000, 15000, 73),
(116, 1, 1, 20000, 20000, 74),
(117, 2, 1, 15000, 15000, 76),
(118, 1, 3, 20000, 60000, 76),
(119, 1, 1, 20000, 20000, 77),
(120, 1, 1, 20000, 20000, 78),
(121, 1, 1, 20000, 20000, 79),
(122, 1, 1, 20000, 20000, 80),
(123, 1, 1, 20000, 20000, 81),
(124, 1, 1, 20000, 20000, 82),
(125, 1, 2, 20000, 40000, 83),
(126, 1, 1, 20000, 20000, 84),
(127, 2, 1, 15000, 15000, 85),
(128, 1, 4, 20000, 80000, 86),
(129, 1, 1, 20000, 20000, 87),
(131, 5, 1, 30000, 30000, 89),
(132, 41, 10, 250000, 2500000, 90),
(133, 2, 1, 15000, 15000, 91),
(134, 42, 1, 139000, 139000, 91),
(135, 2, 1, 15000, 15000, 92),
(136, 5, 1, 30000, 30000, 92),
(137, 7, 1, 50000, 50000, 93),
(142, 7, 2, 50000, 100000, 98),
(143, 2, 1, 15000, 15000, 99),
(144, 1, 1, 20000, 20000, 100),
(147, 2, 2, 15000, 30000, 102),
(148, 1, 1, 20000, 20000, 103),
(149, 2, 1, 15000, 15000, 103),
(150, 6, 1, 5000, 5000, 104),
(151, 2, 2, 15000, 30000, 105),
(152, 7, 1, 50000, 50000, 106),
(153, 2, 1, 15000, 15000, 107),
(154, 1, 1, 20000, 20000, 110);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `devolucion`
--

CREATE TABLE `devolucion` (
  `idDevoluciones` int(11) NOT NULL,
  `fechaIngreso` date DEFAULT NULL,
  `idProducto` int(11) DEFAULT NULL,
  `idFactura` int(11) DEFAULT NULL,
  `motivoDevolucion` varchar(200) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `devolucion`
--

INSERT INTO `devolucion` (`idDevoluciones`, `fechaIngreso`, `idProducto`, `idFactura`, `motivoDevolucion`, `cantidad`) VALUES
(1, '2025-10-03', 3, 1, 'el motivo es que el taladro no tiene la suficiente potencia', 2),
(2, '2025-10-02', 8, 3, 'el motivo es que el ba?o no tiene la suficiente capacidad para almacenar agua', 1),
(3, '2025-09-23', 6, 5, 'el motivo es que las varillas no son las correctas', 3),
(4, '2025-09-03', 3, 6, 'el motivo es que el taladro no cumple con la funcion', 1),
(5, '2025-03-23', 5, 6, 'los pernos no se abrieron de la forma correcta ', 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entrada`
--

CREATE TABLE `entrada` (
  `idEntrada` int(11) NOT NULL,
  `fecha` date DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `cantEntrada` int(11) DEFAULT NULL,
  `idProducto` int(11) DEFAULT NULL,
  `numDocum` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `entrada`
--

INSERT INTO `entrada` (`idEntrada`, `fecha`, `hora`, `cantEntrada`, `idProducto`, `numDocum`) VALUES
(1, '2025-10-02', '14:30:00', 20, 1, NULL),
(2, '2024-01-15', '10:30:00', 12, 3, NULL),
(3, '2023-07-30', '16:00:00', 1, 3, NULL),
(4, '2022-12-25', '11:20:00', 4, 8, NULL),
(5, '2021-03-08', '08:30:00', 150, 6, NULL),
(6, '2020-05-20', '10:14:00', 5, 7, NULL),
(12, '2026-03-04', '13:51:13', 2, 1, 1004259870),
(13, '2026-03-13', '16:27:03', 11, 1, 1104545490),
(14, '2026-03-04', '16:28:02', 4, 3, 28535490),
(15, '2026-03-13', '17:03:54', 4, 6, 1008230230),
(19, '2026-03-19', '21:57:58', 9, 2, 102362590),
(20, '2026-03-19', '01:47:30', 5, 42, 102225692),
(26, '2026-03-24', '19:32:44', 5, 7, 1004259870);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

CREATE TABLE `estado` (
  `idEstado` int(11) NOT NULL,
  `estado` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estado`
--

INSERT INTO `estado` (`idEstado`, `estado`) VALUES
(1, 'Pendiente'),
(2, 'En proceso'),
(3, 'En camino'),
(4, 'Entregado'),
(5, 'Devuelto'),
(6, 'Cancelado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `factura`
--

CREATE TABLE `factura` (
  `idFactura` int(11) NOT NULL,
  `fecha` date DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `numDocum` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `factura`
--

INSERT INTO `factura` (`idFactura`, `fecha`, `total`, `hora`, `numDocum`) VALUES
(1, '2025-10-02', 150000, '14:30:00', NULL),
(2, '2025-09-23', 20000, '10:15:00', NULL),
(3, '2025-09-30', 15000, '17:00:00', NULL),
(4, '2025-09-13', 250000, '13:50:00', NULL),
(5, '2025-03-23', 30000, '14:23:00', NULL),
(6, '2025-05-09', 150000, '13:55:00', NULL),
(49, '2026-03-19', 1066000, '13:53:10', 28535490),
(50, '2026-03-11', 185000, '18:53:50', 1092028532),
(51, '2026-03-11', 80000, '19:24:04', 1092028532),
(52, '2026-03-11', 15000, '19:25:25', 1004259870),
(53, '2026-03-11', 300000, '19:26:47', 65633236),
(54, '2026-03-11', 165000, '19:28:46', 1092028532),
(55, '2026-03-11', 265000, '19:58:20', 1104545490),
(56, '2026-03-11', 5000, '20:38:15', 1005753821),
(57, '2026-03-12', 15000, '13:48:09', 1005753821),
(58, '2026-03-12', 150000, '20:08:59', 1004259870),
(60, '2026-03-13', 15000, '12:28:30', 1004259870),
(61, '2026-03-13', 165000, '12:40:39', 1004259870),
(63, '2026-03-13', 35000, '12:47:46', 1088829802),
(64, '2026-03-13', 35000, '12:47:55', 1088829802),
(65, '2026-03-13', 35000, '12:49:27', 1088829802),
(66, '2026-03-13', 165000, '13:40:25', 1088829802),
(67, '2026-03-13', 165000, '13:45:21', 1088829802),
(68, '2026-03-13', 45000, '14:28:50', 1088829802),
(69, '2026-03-13', 165000, '14:41:56', 1005753821),
(70, '2026-03-13', 15000, '14:53:23', 1005753821),
(71, '2026-03-13', 20000, '16:29:06', 1092028532),
(72, '2026-03-13', 15000, '16:46:27', 1092028532),
(73, '2026-03-13', 15000, '17:02:24', 1005753821),
(74, '2026-03-13', 20000, '17:02:46', 1005753821),
(75, '2026-03-17', 0, '01:13:16', 1005753821),
(76, '2026-03-16', 75000, '19:54:47', 1104545490),
(77, '2026-03-16', 20000, '20:04:54', 1104545490),
(78, '2026-03-16', 20000, '20:08:01', 1104545490),
(79, '2026-03-16', 20000, '20:11:47', 1104545490),
(80, '2026-03-16', 20000, '20:15:10', 1104545490),
(81, '2026-03-16', 20000, '20:20:08', 1104545490),
(82, '2026-03-16', 20000, '20:22:11', 1104545490),
(83, '2026-03-16', 40000, '20:29:07', 1104545490),
(84, '2026-03-16', 20000, '20:30:00', 1104545490),
(85, '2026-03-16', 15000, '20:31:50', 1104545490),
(86, '2026-03-16', 80000, '20:44:53', 1104545490),
(87, '2026-03-16', 20000, '22:52:22', 1104545490),
(89, '2026-03-17', 30000, '22:25:56', 1092028532),
(90, '2026-03-17', 2500000, '22:32:39', 1005753821),
(91, '2026-03-18', 154000, '13:38:50', 1092028532),
(92, '2026-03-18', 45000, '21:34:55', 1005753821),
(93, '2026-03-18', 50000, '21:44:29', 1005753821),
(98, '2026-03-18', 100000, '23:18:52', 102362590),
(99, '2026-03-18', 15000, '23:19:33', 1092028532),
(100, '2026-03-19', 20000, '12:31:13', 1005753821),
(102, '2026-03-19', 30000, '16:36:23', 102225692),
(103, '2026-03-20', 35000, '12:57:07', 1005753821),
(104, '2026-03-24', 5000, '14:20:38', 1106635242),
(105, '2026-03-24', 30000, '14:21:28', 1104943997),
(106, '2026-03-24', 50000, '14:21:39', 1106635242),
(107, '2026-03-24', 15000, '14:22:16', 1005753821),
(110, '2026-03-24', 20000, '14:39:18', 1005753821);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marca`
--

CREATE TABLE `marca` (
  `idMarca` int(11) NOT NULL,
  `marca` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `marca`
--

INSERT INTO `marca` (`idMarca`, `marca`) VALUES
(1, 'stanly'),
(4, 'Bosch'),
(5, 'Fischer'),
(6, 'Red Head'),
(7, 'Hilti'),
(8, 'Pintuco'),
(9, 'Corona Pinturas'),
(10, 'Grival'),
(11, 'pinta mil'),
(19, 'Pintuco'),
(22, 'soflan');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`, `used`, `created_at`) VALUES
(19, 'tafur4366@gmail.com', '15d238bc537da70a2265999af90b9ea62ab70e14ad437b8a4b252746cec1eedc', '2026-03-24 20:21:24', 0, '2026-03-24 19:21:24'),
(20, 'ferremarin990@gmail.com', '37c3f4b9e81fb7f4e1bcc50b71fae3ff3be01a37810e8e6a20f8e9c5324aa48d', '2026-03-24 20:24:15', 1, '2026-03-24 19:24:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido`
--

CREATE TABLE `pedido` (
  `idPedido` int(11) NOT NULL,
  `fecha` date DEFAULT NULL,
  `idEstado` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `numDocum` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedido`
--

INSERT INTO `pedido` (`idPedido`, `fecha`, `idEstado`, `cantidad`, `hora`, `numDocum`) VALUES
(14, '2026-03-17', 4, 12, '22:26:59', 65633236),
(15, '2026-03-18', 2, 17, '22:48:30', 1105455986),
(16, '2026-03-16', 2, 12, '23:15:27', 1005890253),
(19, '2026-03-19', 1, 2, '16:55:07', 102362590),
(20, '2026-03-20', 4, 6, '13:14:00', 102362590),
(21, '2026-03-24', 1, 4, '14:32:00', 112365478);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidoproducto`
--

CREATE TABLE `pedidoproducto` (
  `idPedidoProducto` int(11) NOT NULL,
  `idPedido` int(11) DEFAULT NULL,
  `idProducto` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidoproducto`
--

INSERT INTO `pedidoproducto` (`idPedidoProducto`, `idPedido`, `idProducto`) VALUES
(27, 14, 2),
(31, 15, 5),
(33, 16, 6),
(34, 19, 41);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `producto`
--

CREATE TABLE `producto` (
  `idProducto` int(11) NOT NULL,
  `nombre` varchar(60) DEFAULT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `PrecioUni` int(11) DEFAULT NULL,
  `foto` varchar(250) DEFAULT NULL,
  `idCategoria` int(11) DEFAULT NULL,
  `idMarca` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `producto`
--

INSERT INTO `producto` (`idProducto`, `nombre`, `descripcion`, `PrecioUni`, `foto`, `idCategoria`, `idMarca`, `stock`, `estado`) VALUES
(1, 'Martillos', 'golpeador de acero y palo de madera', 20000, 'photo/martillo.jpg', 1, 1, 10, 1),
(2, 'destornilladores', 'punta de acero y para sostener de plastico', 15000, 'photo/destornilador.jpg', 1, 7, 8, 1),
(3, 'taladros percutores', 'se considera por ser un taladro con fuerza suficiente', 40000, 'foto', 2, 4, 9, 0),
(4, 'pulidoras', 'se considera con tener discos muy cortantes', 10000, 'foto', 2, 4, 7, 0),
(5, 'pernos de expasion', 'tener la suficiente resistencia para sostener', 30000, 'photo/pernos_de_expasion.jpg', 3, 5, 15, 1),
(6, 'varillas roscadas', 'De madera', 5000, 'photo/varillas_roscadas.webp', 3, 7, 11, 1),
(7, 'esmaltes sinteticos', 'se caracteriza por darle duracion a la pintura', 50000, 'photo/esmaltes_sinteticos.webp', 4, 8, 20, 1),
(8, 'inodoros', 'se caracteriza por ser duraderos', 250000, 'foto', 5, 11, 15, 0),
(39, 'taladros percutores', 'se considera por ser un taladro con fuerza suficiente', 40000, 'photo/Captura de pantalla 2026-01-14 114024.png', 1, 1, 2, 0),
(40, 'destornilladores ', 'punta de acero y para sostener de plastico', 150000, 'photo/Captura de pantalla 2026-01-14 114024.png', 1, 1, 2, 0),
(41, 'inodoros  ', 'descripcion: se caracteriza por ser duraderos   ', 250000, 'photo/inodor.jpg', 5, 4, 28, 1),
(42, 'juego de herramientas ', 'versátil de herramientas esenciales para reparaciones generales', 139000, 'photo/herramietas.jpg', 2, 1, 18, 1),
(43, 'tuberias ', 'Soluciones resistentes y duraderas para instalaciones residenciales, comerciales e industriales', 15000, 'photo/TUBERIAS.jpg', 5, 7, 20, 0),
(44, 'tuberias', 'descripcion: se caracteriza por ser duraderos   ', 15000, 'photo/TUBERIAS.jpg', 5, 1, 10, 0),
(46, 'tubos', 'Soluciones resistentes y duraderas para instalaciones residenciales, comerciales e industriales', 15000, 'photo/TUBERIAS.jpg', 5, 1, 12, 0),
(47, 'tubos', 'pvc ', 12000, '', 5, 1, 5, 0),
(48, 'tubos', 'grices y lizos', 45000, NULL, 5, 1, 5, 0),
(49, 'tubos ', 'tubos pvc', 20000, 'photo/TUBERIAS.jpg', 5, 1, 13, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_documento`
--

CREATE TABLE `tipo_documento` (
  `idTipoDocum` int(11) NOT NULL,
  `tipoDocum` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_documento`
--

INSERT INTO `tipo_documento` (`idTipoDocum`, `tipoDocum`) VALUES
(1, 'CC'),
(2, 'TI'),
(5, 'PASs'),
(8, 'RC'),
(20, 'pass');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `NombreCompleto` varchar(60) DEFAULT NULL,
  `correo` varchar(60) DEFAULT NULL,
  `telefono` bigint(20) DEFAULT NULL,
  `direccion` varchar(60) DEFAULT NULL,
  `pass` varchar(255) NOT NULL,
  `idTipoDocum` int(11) DEFAULT NULL,
  `idCargo` int(11) DEFAULT NULL,
  `numDocum` int(11) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`NombreCompleto`, `correo`, `telefono`, `direccion`, `pass`, `idTipoDocum`, `idCargo`, `numDocum`, `estado`) VALUES
('Lina Hernandez', 'LinaHer@gmail.com', 3005896540, 'carrera 11-numero-25', '$2y$10$vmUzN1K42LX83mCS6c3Jceg/h31AnlA4OviE1z2yg0bFd.9QOt51i', 1, 8, 28535490, 0),
('Jazmin Lizcano', 'Jazmin@gmail.com', 3042302037, 'calle 131-8D30', '$2y$10$197Sb/x.ygZ6AxBOR2KodODN5R9mRHodt/O69knJCwsppHD7ODxWG', 5, 8, 65633236, 1),
('Mario Barbosa', 'Mario@gamail.com', 32020212326, 'centro', '$2y$10$evp0G9RlVppAlZb6izHpcu7o5F5HbLeWe5tIJt5yUnZf11SrShVn2', 5, 8, 102225692, 1),
('Magnolia Lizcano', 'magnoliafarfan@gmail.com', 3265698988, 'Ricaurte', '$2y$10$4w5Q3SJpV7Pg/tFslXG7LuEglXfcuiiJ0Vh12elKzgdjPvYR9EOsS', 5, 8, 102362590, 0),
('Camilo Tafur', 'tafur4366@gmail.com', 3124635749, 'Manzana M Casa 4', '$2y$10$hKANz6F7wcFeQyO1YcVJcuXOCqGf57M5ucN9NAKU4h0fWXQla3nty', 2, 8, 110494472, 1),
('Alvayo Amaya', 'alvaroamaya@gmail.com', 3002458910, 'montecarlo', '$2y$10$KTsPYUELK.ld3E.4aR4Er..unRNjMXvjEkEbbtRIyqbYBJoWyo4uu', 2, 8, 110856023, 0),
('marta', 'marta@gmail.com', 320111111, 'centro', '$2y$10$dc8DoI.U1qlx.SeZynsySe5zg8r6itgOE2Cn4PMRegnYq.nScVOhK', 1, 8, 111111111, 0),
('martha', 'marta3@gmail.com', 3201234569, 'centro', '$2y$10$DBq51HIggwzNGVzwXGQlOei.vv6.SU2s3FloVkFbkNU1zT3ElnfvK', 1, 8, 112365478, 0),
('maria fafar tovar', 'maria@gmail.com', 3224556656, 'calle 1', '$2y$10$6BRMFPnXl9RQcLOgp8mr0e7sfzz/ByU0v/qX7v/Mk9mAA/WkJylQS', 1, 8, 119908756, 0),
('Sebastian Herrera', 'sebasHerre@gmail.com', 3132828355, 'centro', '$2y$10$ImlH6Ej1KS6raZ8245UTA.7mSEUWKq13LJTf7xKCBO/xTLOnWOmwm', 8, 8, 1000523021, 0),
('kevin Herrera', 'kevin@gmail.com', 3214587950, 'calle-25-numero-15', '$2y$10$MgyxtPq9.mGYimJU7JBclOcAcXmZwu8F/rrvKaancwu9.iPcrDc0K', 5, 8, 1004259870, 1),
('jennifer', 'admin4@gmail.com', 3203072558, 'calle 132-casa-8', '$2y$10$VDrgL0VjI7xe2JjNUmmFxOw6cLOOQ0QBHmVX6TfoGXRx/SnVN4ArK', 2, 8, 1005753821, 1),
('Cara Martines', 'claraMartines@gmail.com', 3242302737, 'salado', '$2y$10$O9PF1fnCfuJ5FmQhVUUzBey7CrtuRhvZW/KChYE3tLCyIl2OnodWq', 1, 8, 1005890253, 0),
('Karian Ortiz', 'karinaOrtiz@gmail.com', 3143768590, 'belen', '$2y$10$FlgzaC4QgY0W5MaXCkoXPuh3jIiJO/fxgkHKjCckjXlavIVNzreFm', 1, 8, 1008230230, 0),
('Tatiana Pulido', 'tatianapulido@gmail.com', 3249515262, 'gaviota', '$2y$10$wiAe8nnCyyxc/1XKSp6k6ealJs4eGUd8kvJvS3FsvpsNDkB5rR4VK', 1, 8, 1088829802, 0),
('administrador', 'admin@gmail.com', 3228903421, 'palmara', '$2y$10$bZ7daNlRzWz9r8ci5lyRmeu0zy2gjiCXL4hiO75dXB.ylk6iRI.Om', 2, 2, 1092028532, 1),
('Daniel Ospina', 'ferremarin990@gmail.com', 3214568970, 'centro', '$2y$10$HrxwZwu9k05TfGUsQFY5r.OFlq5lSoPc3DjrVA06cPiSkQMbd1dja', 2, 8, 1104545490, 1),
('David santiago', 'dsrl271006@gmail.com', 3204201008, 'Cra 4# 7-31 la Pola', '$2y$10$kpmz.8xHJST.QC7MKUbEcuWqi3UX1iZ328wbafBwrKc33ZO.nV.bW', 1, 8, 1104940365, 1),
('Samuel salinas Cardozo', 'samuelsalinascardozo1@gmail.com', 3007552551, 'Av. Picaleña carrera 46 sur número 148-70', '$2y$10$dUPVN0HQxUAz5c8vVql1K.o1moTYdZsyphmlJqd56Qlf0gfhJDGpm', 2, 8, 1104943997, 1),
('daniela', 'admin1@gmail.com', 3203072558, 'calle 132-casa-8', '$2y$10$ucC203kfQeNZMlp1hy5M0uWLcVbpaj3bowiprEk.d2/D/CalwRATS', 2, 8, 1105455986, 1),
('Juana Jiseth Varón Benavides', 'jisethbenavides31@gmail.com', 3012190992, 'Arboleda campestre', '$2y$10$EhAaWSRBHi8hJh4NCsw14.Yu.jvbawVETMfxQWq2kBqeNQDjgJVrq', 2, 8, 1106484515, 1),
('María Fernanda Barbosa Cardenas', 'mafebarbosa57@gmail.com', 3187799545, 'Mz 9 casa 27 san remo', '$2y$10$RGGWMR5HfOP5x91AgF0lUeMSKzVEMdhZvg2Dp4iYHa/rsJNhRWmVe', 2, 8, 1106635242, 1),
('MAURICIO CRUZ', 'cruztiquemauricio@gmail.com', 3127395838, 'Estadio', '$2y$10$d7rFo3.w1aiyx7ZsPbFhOOoRhAzKXjc5/NcE7eQ/Uv.PRd9MStnyy', 2, 8, 1108932226, 1),
('marta castillo lopes', 'marta7@gmail.com', 32145982213, 'carrera3', '$2y$10$nCihPTfuZjlo5y4MZfcNweHDHpyDDN3ArhaIea7Z6VEUd2JhLXlT6', 1, 8, 1123456785, 0),
('Virginia Campos', 'virginia@gmail.com', 3126908976, 'ibague', '$2y$10$OzpzzCHc3ncbkU8UpJ.FWehjXYigICOif/i9udCNMA6fhmN0lHWuG', 1, 8, 1234567890, 1),
('Usuario', 'usuario@gmail.com', 3176539876, 'manzana 3', '$2y$10$P89h7U7oif62eP7MyPqc7e7Shy/tRXdtDFM0go5WlTpt6B/QeGqwK', 1, 8, 2147483647, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cargo`
--
ALTER TABLE `cargo`
  ADD PRIMARY KEY (`idCargo`);

--
-- Indices de la tabla `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`idCategoria`);

--
-- Indices de la tabla `detallefactura`
--
ALTER TABLE `detallefactura`
  ADD PRIMARY KEY (`idDetalleFactura`),
  ADD KEY `idProducto` (`idProducto`),
  ADD KEY `idFactura` (`idFactura`);

--
-- Indices de la tabla `devolucion`
--
ALTER TABLE `devolucion`
  ADD PRIMARY KEY (`idDevoluciones`),
  ADD KEY `idProducto` (`idProducto`),
  ADD KEY `idFactura` (`idFactura`);

--
-- Indices de la tabla `entrada`
--
ALTER TABLE `entrada`
  ADD PRIMARY KEY (`idEntrada`),
  ADD KEY `idProducto` (`idProducto`),
  ADD KEY `numDocum` (`numDocum`);

--
-- Indices de la tabla `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`idEstado`);

--
-- Indices de la tabla `factura`
--
ALTER TABLE `factura`
  ADD PRIMARY KEY (`idFactura`),
  ADD KEY `numDocum` (`numDocum`);

--
-- Indices de la tabla `marca`
--
ALTER TABLE `marca`
  ADD PRIMARY KEY (`idMarca`);

--
-- Indices de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedido`
--
ALTER TABLE `pedido`
  ADD PRIMARY KEY (`idPedido`),
  ADD KEY `idEstado` (`idEstado`),
  ADD KEY `numDocum` (`numDocum`);

--
-- Indices de la tabla `pedidoproducto`
--
ALTER TABLE `pedidoproducto`
  ADD PRIMARY KEY (`idPedidoProducto`),
  ADD KEY `idPedido` (`idPedido`),
  ADD KEY `idProducto` (`idProducto`);

--
-- Indices de la tabla `producto`
--
ALTER TABLE `producto`
  ADD PRIMARY KEY (`idProducto`),
  ADD KEY `idCategoria` (`idCategoria`),
  ADD KEY `idMarca` (`idMarca`);

--
-- Indices de la tabla `tipo_documento`
--
ALTER TABLE `tipo_documento`
  ADD PRIMARY KEY (`idTipoDocum`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`numDocum`),
  ADD KEY `idTipoDocum` (`idTipoDocum`),
  ADD KEY `idCargo` (`idCargo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cargo`
--
ALTER TABLE `cargo`
  MODIFY `idCargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `categoria`
--
ALTER TABLE `categoria`
  MODIFY `idCategoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `detallefactura`
--
ALTER TABLE `detallefactura`
  MODIFY `idDetalleFactura` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT de la tabla `devolucion`
--
ALTER TABLE `devolucion`
  MODIFY `idDevoluciones` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `entrada`
--
ALTER TABLE `entrada`
  MODIFY `idEntrada` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `estado`
--
ALTER TABLE `estado`
  MODIFY `idEstado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `factura`
--
ALTER TABLE `factura`
  MODIFY `idFactura` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT de la tabla `marca`
--
ALTER TABLE `marca`
  MODIFY `idMarca` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `pedido`
--
ALTER TABLE `pedido`
  MODIFY `idPedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `pedidoproducto`
--
ALTER TABLE `pedidoproducto`
  MODIFY `idPedidoProducto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT de la tabla `producto`
--
ALTER TABLE `producto`
  MODIFY `idProducto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT de la tabla `tipo_documento`
--
ALTER TABLE `tipo_documento`
  MODIFY `idTipoDocum` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detallefactura`
--
ALTER TABLE `detallefactura`
  ADD CONSTRAINT `detallefactura_ibfk_1` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`),
  ADD CONSTRAINT `detallefactura_ibfk_2` FOREIGN KEY (`idFactura`) REFERENCES `factura` (`idFactura`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `devolucion`
--
ALTER TABLE `devolucion`
  ADD CONSTRAINT `devolucion_ibfk_1` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`),
  ADD CONSTRAINT `devolucion_ibfk_4` FOREIGN KEY (`idFactura`) REFERENCES `factura` (`idFactura`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `entrada`
--
ALTER TABLE `entrada`
  ADD CONSTRAINT `entrada_ibfk_2` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `entrada_ibfk_3` FOREIGN KEY (`numDocum`) REFERENCES `usuario` (`numDocum`);

--
-- Filtros para la tabla `factura`
--
ALTER TABLE `factura`
  ADD CONSTRAINT `factura_ibfk_1` FOREIGN KEY (`numDocum`) REFERENCES `usuario` (`numDocum`);

--
-- Filtros para la tabla `pedido`
--
ALTER TABLE `pedido`
  ADD CONSTRAINT `pedido_ibfk_1` FOREIGN KEY (`idEstado`) REFERENCES `estado` (`idEstado`),
  ADD CONSTRAINT `pedido_ibfk_2` FOREIGN KEY (`numDocum`) REFERENCES `usuario` (`numDocum`);

--
-- Filtros para la tabla `pedidoproducto`
--
ALTER TABLE `pedidoproducto`
  ADD CONSTRAINT `pedidoproducto_ibfk_1` FOREIGN KEY (`idPedido`) REFERENCES `pedido` (`idPedido`),
  ADD CONSTRAINT `pedidoproducto_ibfk_2` FOREIGN KEY (`idProducto`) REFERENCES `producto` (`idProducto`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `producto`
--
ALTER TABLE `producto`
  ADD CONSTRAINT `producto_ibfk_1` FOREIGN KEY (`idCategoria`) REFERENCES `categoria` (`idCategoria`),
  ADD CONSTRAINT `producto_ibfk_2` FOREIGN KEY (`idMarca`) REFERENCES `marca` (`idMarca`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`idTipoDocum`) REFERENCES `tipo_documento` (`idTipoDocum`),
  ADD CONSTRAINT `usuario_ibfk_2` FOREIGN KEY (`idCargo`) REFERENCES `cargo` (`idCargo`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
