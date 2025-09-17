-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-09-2024 a las 08:02:27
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
-- Base de datos: `inventario`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`) VALUES
(3, 'gorrrra', 'gorrita'),
(4, 'patas', 'asdasdasd'),
(5, 'laptop', 'kaptop'),
(6, 'chancleta', 'chabcleta'),
(7, 'prueba', 'prueba');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `numero` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id`, `nombre`, `numero`, `email`, `fecha_creacion`) VALUES
(2, 'jimmy', '123456', 'jimmy@gmail.com', '2024-09-15 23:23:21'),
(3, 'prueba', '123456789', 'prueba@gmail.com', '2024-09-17 05:39:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `codigo` varchar(50) NOT NULL,
  `stock` int(11) NOT NULL,
  `precioVenta` int(11) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `categoria`, `codigo`, `stock`, `precioVenta`, `descripcion`) VALUES
(4, 'Producto A', 'prueba', 'P001', 30, 80, 'Descripción del Producto A'),
(5, 'Producto B', 'prueba', 'P002', 60, 5, 'Descripción del Producto B'),
(6, 'Producto C', 'prueba', 'P003', 80, 15, 'Descripción del Producto C'),
(7, 'Producto D', 'prueba', 'P004', 50, 70, 'Descripción del Producto D'),
(8, 'Producto E', 'prueba', 'P005', 10, 35, 'Descripción del Producto E'),
(9, 'Producto F', 'prueba', 'P006', 70, 60, 'Descripción del Producto F'),
(10, 'Producto G', 'prueba', 'P007', 20, 60, 'Descripción del Producto G'),
(11, 'Producto H', 'prueba', 'P008', 90, 50, 'Descripción del Producto H'),
(12, 'Producto I', 'prueba', 'P009', 10, 45, 'Descripción del Producto I'),
(13, 'Producto J', 'prueba', 'P010', 100, 80, 'Descripción del Producto J'),
(15, 'Producto 101', 'prueba', 'P101', 45, 13, 'Descripción del producto 101'),
(16, 'Producto 102', 'prueba', 'P102', 50, 9, 'Descripción del producto 102'),
(17, 'Producto 103', 'prueba', 'P103', 45, 10, 'Descripción del producto 103'),
(18, 'Producto 104', 'prueba', 'P104', 20, 11, 'Descripción del producto 104'),
(19, 'Producto 105', 'prueba', 'P105', 40, 70, 'Descripción del producto 105'),
(20, 'Producto 106', 'prueba', 'P106', 40, 8, 'Descripción del producto 106'),
(21, 'Producto 107', 'prueba', 'P107', 40, 12, 'Descripción del producto 107'),
(22, 'Producto 108', 'prueba', 'P108', 60, 10, 'Descripción del producto 108'),
(23, 'Producto 109', 'prueba', 'P109', 35, 8, 'Descripción del producto 109'),
(24, 'Producto 110', 'prueba', 'P110', 10, 10, 'Descripción del producto 110'),
(25, 'Producto 111', 'prueba', 'P111', 30, 12, 'Descripción del producto 111'),
(26, 'Producto 112', 'prueba', 'P112', 40, 13, 'Descripción del producto 112'),
(27, 'Producto 113', 'prueba', 'P113', 30, 7, 'Descripción del producto 113'),
(28, 'Producto 114', 'prueba', 'P114', 35, 13, 'Descripción del producto 114'),
(29, 'Producto 115', 'prueba', 'P115', 50, 9, 'Descripción del producto 115');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `nombre_usuario` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contraseña` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `nombre_usuario`, `email`, `contraseña`) VALUES
(1, 'jimmy', 'jimmy', 'jimmy@gmail.com', '$2y$10$TjzacouD2D6Hd3dIgNv9ZOnBzUCrfskIzi5K79f5IhNGzEQ.BOgI6'),
(2, 'carlos', 'carlos', 'carlos@gmail.com', '$2y$10$GUWCEtsv2eRWbS2a/HB8FOIlBFv3xx6Nz3nY3LEL77mUiyl63P.t6'),
(3, 'pete', 'pete', 'pete@gmail.com', 'pete');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `cliente` varchar(255) NOT NULL,
  `producto` varchar(255) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad_vendida` int(11) NOT NULL,
  `total_venta` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `fecha`, `cliente`, `producto`, `producto_id`, `cantidad_vendida`, `total_venta`) VALUES
(37, '2021-06-16', 'jimmy', '', 6, 10, 150.00),
(86, '2023-01-15', 'prueba', 'Producto A', 4, 10, 800.00),
(87, '2023-02-15', 'prueba', 'Producto B', 5, 20, 100.00),
(88, '2023-03-15', 'prueba', 'Producto C', 6, 30, 450.00),
(89, '2023-04-15', 'prueba', 'Producto D', 7, 40, 2800.00),
(90, '2023-05-15', 'prueba', 'Producto E', 8, 5, 175.00),
(91, '2023-06-15', 'prueba', 'Producto F', 9, 50, 3000.00),
(92, '2023-07-15', 'prueba', 'Producto G', 10, 10, 600.00),
(93, '2023-08-15', 'prueba', 'Producto H', 11, 40, 2000.00),
(94, '2023-09-15', 'prueba', 'Producto I', 12, 5, 225.00),
(95, '2023-10-15', 'prueba', 'Producto J', 13, 20, 1600.00),
(96, '2023-11-15', 'prueba', 'Producto 101', 15, 10, 130.00),
(97, '2023-12-15', 'prueba', 'Producto 102', 16, 15, 135.00),
(98, '2024-01-15', 'prueba', 'Producto 103', 17, 10, 100.00),
(99, '2024-02-15', 'prueba', 'Producto 104', 18, 10, 110.00),
(100, '2024-03-15', 'prueba', 'Producto 105', 19, 30, 2100.00),
(101, '2024-04-15', 'prueba', 'Producto 106', 20, 20, 160.00),
(102, '2024-05-15', 'prueba', 'Producto 107', 21, 15, 180.00),
(103, '2024-06-15', 'prueba', 'Producto 108', 22, 20, 200.00),
(104, '2024-07-15', 'prueba', 'Producto 109', 23, 10, 80.00),
(105, '2024-08-15', 'prueba', 'Producto 110', 24, 5, 50.00),
(106, '2024-09-15', 'prueba', 'Producto 111', 25, 10, 120.00),
(107, '2024-10-15', 'prueba', 'Producto 112', 26, 20, 260.00),
(108, '2024-11-15', 'prueba', 'Producto 113', 27, 10, 70.00),
(109, '2024-12-15', 'prueba', 'Producto 114', 28, 15, 195.00);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `codigo` (`codigo`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
