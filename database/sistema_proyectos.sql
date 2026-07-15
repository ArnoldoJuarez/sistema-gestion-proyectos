-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-06-2026 a las 04:59:41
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
-- Base de datos: `if0_40254510_arnolddev_proyectos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int(11) NOT NULL,
  `contenido` text NOT NULL,
  `tarea_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `comentarios`
--

INSERT INTO `comentarios` (`id`, `contenido`, `tarea_id`, `usuario_id`, `fecha_creacion`) VALUES
(7, 'hacer BBB', 13, 4, '2025-11-02 21:06:57'),
(8, 'hacer BBB', 13, 4, '2025-11-02 21:06:59'),
(9, 'Este es otro coemtario hola', 13, 4, '2025-11-02 21:10:57'),
(10, 'Este es otro coemtario hola', 13, 4, '2025-11-02 21:10:59'),
(11, 'NUEVO HOLA EDITADO  EDITADO dos vecesw', 13, 4, '2025-11-02 21:15:33');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proyectos`
--

CREATE TABLE `proyectos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` datetime DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proyectos`
--

INSERT INTO `proyectos` (`id`, `nombre`, `descripcion`, `fecha_creacion`, `fecha_actualizacion`, `usuario_id`) VALUES
(1, 'Aplicacion web', 'sss', '2025-10-26 03:18:42', NULL, 1),
(2, 'Aplicacion web', 'App web dinamica con CSS', '2025-10-26 03:30:20', NULL, 1),
(3, 'Aplicacion web', 'App web dinamica con CSS', '2025-10-26 03:37:22', NULL, 1),
(4, 'Crear app movil', 'que se conecte a MYSQL', '2025-10-26 23:31:09', NULL, 1),
(7, 'crear app movil con PHP 8 actualizado', 'con MySQL Y crear API REST', '2025-10-27 00:45:49', '2025-11-02 17:05:54', 4),
(11, 'Crear  una app movil', 'Con java y Jdk 21', '2025-11-02 03:02:00', '2025-11-01 21:02:26', 4),
(12, 'Crear  una app movil', 'Con Flutter', '2025-11-02 23:59:12', NULL, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tareas`
--

CREATE TABLE `tareas` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` enum('pendiente','en_progreso','completada') DEFAULT 'pendiente',
  `prioridad` enum('baja','media','alta') DEFAULT 'media',
  `fecha_vencimiento` date DEFAULT NULL,
  `proyecto_id` int(11) DEFAULT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tareas`
--

INSERT INTO `tareas` (`id`, `titulo`, `descripcion`, `estado`, `prioridad`, `fecha_vencimiento`, `proyecto_id`, `usuario_id`, `fecha_creacion`) VALUES
(1, 'Comenzar a  hacer requerimientos del cliente. EDITAR 2', 'Hacer EDITAR2', 'en_progreso', 'media', '2025-11-10', 7, 4, '2025-11-02 03:33:41'),
(2, 'Comenzar a  hacer requerimientos del cliente', 'Hacer requerimiento funcionales', 'pendiente', 'media', '2025-11-12', 7, 4, '2025-11-02 03:34:39'),
(3, 'Comenzar a  hacer requerimientos del cliente EDITAR ACTUALIZADA', 'Hacer requerimiento funcionales por favor urge EDITAR', 'pendiente', 'alta', '2025-11-16', 7, 4, '2025-11-02 03:34:41'),
(6, 'Comenzar a  hacer requerimientos del cliente 2', 'Hacer requerimientos funcionales', 'pendiente', 'media', '2025-11-13', 7, 4, '2025-11-02 03:36:13'),
(7, 'Comenzar a  hacer requerimientos del cliente', 'HACER', 'en_progreso', 'media', '2025-11-10', 7, 4, '2025-11-02 03:44:00'),
(11, 'Comenzar a  hacer requerimientos del cliente app php 8', 'Urge', 'pendiente', 'media', '2025-11-09', 7, 4, '2025-11-02 15:45:46'),
(12, 'Comenzar a  hacer requerimientos del cliente app php 8', 'Urge', 'pendiente', 'media', '2025-11-09', 7, 4, '2025-11-02 15:45:48'),
(13, 'HACER BASE DE DATOS EL DISEÑO', 'HACER DIAGRAMA ENTIDAD RELACION HISTORIS DE USUARIO', 'pendiente', 'alta', '2025-11-16', 7, 4, '2025-11-02 16:06:27');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `rol` enum('admin','manager','miembro','cliente') DEFAULT 'miembro',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `email`, `password`, `nombre`, `rol`, `fecha_registro`) VALUES
(1, 'admin@test.com', '$2y$10$N/zUglpF31T1qpoPp7/4t.QD02eKr.IcYsnajN83MxRg8aY2dPqE6', 'Administrador', 'admin', '2025-10-25 19:47:26'),
(4, 'juan23@gmail.com', '$2y$10$TkX5sw5te9Y1jNTikOx64e6NiYuWNWH3WK2Hw3uDCON/ohWzR6aGS', 'Juan Carlos Diaz', 'cliente', '2025-10-26 23:32:25'),
(6, 'carlosarnoldo976@gmail.com', '$2y$10$4l.PKct6JoeelIoxmbSDyOJPOylj9voMyGTuT2vKDi.bDJ0DILzma', 'Carlos Gomez', 'cliente', '2025-11-03 03:50:10');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tarea_id` (`tarea_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `proyectos`
--
ALTER TABLE `proyectos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `tareas`
--
ALTER TABLE `tareas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proyecto_id` (`proyecto_id`),
  ADD KEY `usuario_id` (`usuario_id`);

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
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `proyectos`
--
ALTER TABLE `proyectos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `tareas`
--
ALTER TABLE `tareas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`tarea_id`) REFERENCES `tareas` (`id`),
  ADD CONSTRAINT `comentarios_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `proyectos`
--
ALTER TABLE `proyectos`
  ADD CONSTRAINT `proyectos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `tareas`
--
ALTER TABLE `tareas`
  ADD CONSTRAINT `tareas_ibfk_1` FOREIGN KEY (`proyecto_id`) REFERENCES `proyectos` (`id`),
  ADD CONSTRAINT `tareas_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
