-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-06-2024 a las 07:35:48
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
-- Base de datos: `cartayatravel`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `datosempresa`
--

CREATE TABLE `datosempresa` (
  `id_datosempresa` int(11) NOT NULL,
  `tipo` enum('email','telefono','fijo','ubicacion') NOT NULL,
  `contenido` varchar(255) NOT NULL,
  `imagen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `datosempresa`
--

INSERT INTO `datosempresa` (`id_datosempresa`, `tipo`, `contenido`, `imagen`) VALUES
(1, 'telefono', '+34 959-39-10-86', 'mdi-phone'),
(2, 'email', 'info@cartayatravel.es', 'mdi-map-marker'),
(3, 'ubicacion', 'C/Ermita de las Reliquias N:1 LOCAL', 'mdi-email');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `nuestrosservicios`
--

CREATE TABLE `nuestrosservicios` (
  `id_servicio` int(11) NOT NULL,
  `titulo` varchar(25) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `imagen` varchar(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `nuestrosservicios`
--

INSERT INTO `nuestrosservicios` (`id_servicio`, `titulo`, `descripcion`, `imagen`) VALUES
(1, 'Boletos de Avión', 'En nuestra agencia de viajes, puedes reservar boletos d', 'mdi-airplane'),
(2, 'Viajes y Cruceros', 'Además de los tours y excursiones regulares, también of', 'mdi-map'),
(5, 'Reservas de Hotel', 'Ofrecemos una amplia selección de hoteles que van desde los de 5 estrellas hasta propiedades pequeñas ubicadas en todo el mundo para que puedas reservar un hotel que te guste.', 'mdi-city'),
(6, 'Tours de Verano Personali', 'Nuestra agencia ofrece una variedad de tours, incluidos tours de verano personalizados para clientes que buscan unas vacaciones exclusivas e inolvidables.', 'mdi-beach');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ofertas`
--

CREATE TABLE `ofertas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `precio` double NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp(),
  `num_personas` int(11) NOT NULL,
  `fecha_fin` date NOT NULL,
  `fecha_inicio` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ofertas`
--

INSERT INTO `ofertas` (`id`, `titulo`, `descripcion`, `precio`, `imagen`, `fecha_subida`, `num_personas`, `fecha_fin`, `fecha_inicio`) VALUES
(6, 'VIAJE POR VENECIA ', 'DISFRUTA DE UN MARAVILLOSO VIAJE A ITALIA, NAVEGA POR LAS CALLES DE VENECIA A UN PRECIO INCREIBLE', 500, 'italia.jpg', '2024-06-10 16:49:19', 3, '2024-06-11', '2024-06-13'),
(11, 'VENTE A MEXICO', 'EL MEJOR PAIS DE LATAM', 1500, 'mexico.jpg', '2024-06-10 16:53:44', 2, '2024-08-06', '2024-08-10'),
(22, 'VENTE A DUBAI', 'VAMONOS A LA CIUDAD DE LOS LUJOS, GASTAS TU DINEROS CON NOSOTROS EN DUBAI', 5000, 'dubai.jpg', '2024-06-11 10:40:28', 5, '2024-09-09', '2024-09-10'),
(23, 'VENTE A MADRID', 'VAMONOS A LA CIUDAD DE LOS LUJOS, GASTAS TU DINEROS CON NOSOTROS EN DUBAI', 185, 'madrid.jpg', '2024-06-11 10:40:52', 5, '2024-08-13', '2024-08-17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `redessociales`
--

CREATE TABLE `redessociales` (
  `id_redsoacial` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `enlace` varchar(255) NOT NULL,
  `imagen` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `redessociales`
--

INSERT INTO `redessociales` (`id_redsoacial`, `nombre`, `enlace`, `imagen`) VALUES
(1, 'facebook', '#', 'mdi-facebook'),
(2, 'twitter', '#', 'mdi-twitter'),
(3, 'instagram', '#', 'mdi-instagram');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id` int(11) NOT NULL,
  `tipo` varchar(10) NOT NULL,
  `ciudad_destino` varchar(100) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `check_in` varchar(10) NOT NULL,
  `check_out` varchar(10) NOT NULL,
  `precio` double NOT NULL,
  `clienteid` int(11) DEFAULT NULL,
  `nombrecliente` varchar(255) NOT NULL,
  `telefonocliente` int(9) NOT NULL,
  `pais` varchar(100) NOT NULL,
  `emailcliente` varchar(255) NOT NULL,
  `dni` varchar(9) NOT NULL,
  `hora_reserva` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id`, `tipo`, `ciudad_destino`, `fecha_inicio`, `fecha_fin`, `check_in`, `check_out`, `precio`, `clienteid`, `nombrecliente`, `telefonocliente`, `pais`, `emailcliente`, `dni`, `hora_reserva`) VALUES
(6, 'RV', 'Valencia', '2024-06-17', '2024-06-17', '07:05:00', '08:05:00', 617, 48, 'Carmelo Ponce Diaz', 673523238, 'España', 'carmelo.ponce.2000@gmail.com', '49278371c', '2024-06-14 03:29:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas_vuelos`
--

CREATE TABLE `reservas_vuelos` (
  `id` int(11) NOT NULL,
  `numerovuelo` int(255) NOT NULL,
  `operador` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `ciudad_salida` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reservas_vuelos`
--

INSERT INTO `reservas_vuelos` (`id`, `numerovuelo`, `operador`, `token`, `ciudad_salida`) VALUES
(6, 4063, 'Air Europa', 'd7699_H4sIAAAAAAAA_y2Qb0_CMBDGPw2-cl3bNZSSNAbZRIUNlQ3EN80oZcw_zKzF4T69l83c5Z7fPS8uT-7o3Lcd-_7hsyyOznpni4rKVUXuDNLVl3-oYeyq6qM8FX5e1n48CdeLKeGPWUIxDJ9eE-57UHq8vTEX59lay6tyZ1AuPSFEj1bL0T_VcoiCNRHZZr7sLF05yRB7nMWLaJ6Owt6s5WwzSoNht-1lPG0uy3Zi49A2yzbiSbrlSfR9n', 'Madrid');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reserva_hoteles`
--

CREATE TABLE `reserva_hoteles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `id_hotel` varchar(10) NOT NULL,
  `descripcion` varchar(255) NOT NULL,
  `cancelacion` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `cod_usuario` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `dni` varchar(9) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `telefono` int(11) NOT NULL,
  `pais` varchar(50) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `usuario` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('User','Trabajador','Admin','') NOT NULL DEFAULT 'User',
  `estado` tinyint(1) NOT NULL DEFAULT 0,
  `img_perfil` varchar(255) NOT NULL,
  `fecha_alta` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`cod_usuario`, `nombre`, `dni`, `fecha_nacimiento`, `telefono`, `pais`, `direccion`, `email`, `usuario`, `password`, `rol`, `estado`, `img_perfil`, `fecha_alta`) VALUES
(66, 'carmelo', '', '2000-08-06', 0, 'asdasd', '', 'asd654@gmail.com', 'asdad', '456789', 'User', 0, '', '2024-06-09 13:31:45'),
(69, 'qwe', '', '2000-08-06', 0, 'qwe', '', 'qwe@gmail.com', 'qwe', 'qwe', 'User', 0, '', '2024-06-09 13:31:45'),
(74, 'cponced', '49278371c', '2000-06-06', 673523238, 'España', 'c/Lentisvo 26', 'carmelo.ponce.2000@gmail.com', 'cponced', '123456789', 'Admin', 0, '', '2024-06-14 05:01:38'),
(75, 'Francisco', '29798419x', '2000-05-04', 650045154, 'España', 'c/ moreno 25', 'fran@gmail.com', 'fran', '123456789', 'User', 0, '', '2024-06-14 05:02:32'),
(76, 'Paula Nevado', '153489666', '2014-06-09', 673523236, 'España', 'c/lentisco 26', 'paula@gamail.com', 'paula', 'paula', 'User', 0, '', '2024-06-14 05:34:03'),
(77, 'Mari Carmen Diaz', '29497985x', '1970-05-05', 650185454, 'España', 'c/ Tomillo 26', 'mari@gmail.com', 'mari', 'mari', 'User', 0, '', '2024-06-14 05:34:03'),
(78, 'Paula Nevado', '15348966l', '2014-06-09', 673523236, 'España', 'c/lentisco 26', 'paula@gamail.com', 'paula', 'paula', 'User', 0, '', '2024-06-14 05:34:15'),
(79, 'Mari Carmen Diaz', '29497985x', '1970-05-05', 650185454, 'España', 'c/ Tomillo 26', 'mari@gmail.com', 'mari', 'mari', 'User', 0, '', '2024-06-14 05:34:15');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `datosempresa`
--
ALTER TABLE `datosempresa`
  ADD PRIMARY KEY (`id_datosempresa`);

--
-- Indices de la tabla `nuestrosservicios`
--
ALTER TABLE `nuestrosservicios`
  ADD PRIMARY KEY (`id_servicio`);

--
-- Indices de la tabla `ofertas`
--
ALTER TABLE `ofertas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `redessociales`
--
ALTER TABLE `redessociales`
  ADD PRIMARY KEY (`id_redsoacial`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reservas_vuelos`
--
ALTER TABLE `reservas_vuelos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reserva_hoteles`
--
ALTER TABLE `reserva_hoteles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`cod_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `datosempresa`
--
ALTER TABLE `datosempresa`
  MODIFY `id_datosempresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `nuestrosservicios`
--
ALTER TABLE `nuestrosservicios`
  MODIFY `id_servicio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `ofertas`
--
ALTER TABLE `ofertas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `redessociales`
--
ALTER TABLE `redessociales`
  MODIFY `id_redsoacial` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `cod_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `reservas_vuelos`
--
ALTER TABLE `reservas_vuelos`
  ADD CONSTRAINT `reservas_vuelos_ibfk_1` FOREIGN KEY (`id`) REFERENCES `reservas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `reserva_hoteles`
--
ALTER TABLE `reserva_hoteles`
  ADD CONSTRAINT `reserva_hoteles_ibfk_1` FOREIGN KEY (`id`) REFERENCES `reservas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
