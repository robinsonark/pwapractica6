-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 01-06-2026 a las 04:19:33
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
-- Base de datos: `restaurante_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dishes`
--

CREATE TABLE `dishes` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `dishes`
--

INSERT INTO `dishes` (`id`, `name`, `description`, `price`) VALUES
(1, 'Carpaccio de Salmón', 'Finas láminas de salmón curado con alcaparras, eneldo fresco y toques de limón siciliano.', 45.00),
(2, 'Tartar de Atún Rojo', 'Atún aleta amarilla con aguacate, sésamo tostado y emulsión de soja y yuzu.', 52.00),
(3, 'Risotto de Setas y Trufa', 'Cremoso arroz arborio con variedad de setas, queso parmesano añejo y aceite de trufa blanca.', 48.00),
(4, 'Magret de Pato a la Naranja', 'Pato braseado servido con reducción de cítricos, puré de boniato y espárragos trigueros.', 65.00),
(5, 'Filet Mignon al Oporto', 'Medallón de lomo envuelto en panceta, reducción de vino de Oporto y milhojas de papa.', 85.00),
(6, 'Salmón Glaseado al Miso', 'Lomo de salmón al horno con glaseado de miso dulce, servido sobre cama de quinoa y bok choy.', 60.00),
(7, 'Coulant de Chocolate Negro', 'Volcán de chocolate al 70% de cacao con corazón fundido y helado de vainilla de Madagascar.', 25.00),
(8, 'Crème Brûlée de Lavanda', 'Clásico postre francés con costra de caramelo crujiente y un sutil aroma a flor de lavanda.', 22.50);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `dish_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` enum('Pending','Preparing','Ready to serve','Served') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `dish_id`, `quantity`, `status`) VALUES
(1, 4, 1, 1, 'Preparing'),
(2, 4, 2, 1, 'Preparing'),
(3, 4, 8, 1, 'Preparing'),
(4, 4, 1, 1, 'Pending'),
(5, 4, 5, 1, 'Pending'),
(6, 5, 2, 1, 'Pending'),
(7, 7, 4, 1, 'Pending'),
(8, 13, 3, 1, 'Preparing'),
(9, 13, 2, 1, 'Pending'),
(10, 13, 6, 1, 'Pending'),
(11, 13, 8, 1, 'Pending');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `name`) VALUES
(1, 'Administrator'),
(2, 'Chef'),
(3, 'Waiter'),
(4, 'Client');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role_id`) VALUES
(1, 'admin_test', 'admin@restaurante.com', 'admin123', 1),
(2, 'chef_test', 'chef@restaurante.com', 'chef123', 2),
(3, 'camarero_test', 'camarero@restaurante.com', 'waiter123', 3),
(4, 'cliente_test', 'cliente@restaurante.com', 'client123', 4),
(5, 'Alejandro_V', 'alejandro@restaurante.com', 'client123', 4),
(6, 'Sofia_L', 'sofia@restaurante.com', 'client123', 4),
(7, 'Diego_M', 'diego@restaurante.com', 'client123', 4),
(8, 'Carlos_Admin', 'carlos@restaurante.com', 'admin123', 1),
(9, 'Chef_Gordon', 'gordon@restaurante.com', 'chef123', 2),
(10, 'Chef_Massimo', 'massimo@restaurante.com', 'chef123', 2),
(11, 'Camarera_Lucia', 'lucia@restaurante.com', 'waiter123', 3),
(12, 'Camarero_Andres', 'andres@restaurante.com', 'waiter123', 3),
(13, 'Maria_Perez', 'maria@cliente.com', 'client123', 4),
(14, 'Juan_Gomez', 'juan@cliente.com', 'client123', 4),
(15, 'Elena_Ruiz', 'elena@cliente.com', 'client123', 4),
(16, 'Roberto_Diaz', 'roberto@cliente.com', 'client123', 4);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `dishes`
--
ALTER TABLE `dishes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `dish_id` (`dish_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `dishes`
--
ALTER TABLE `dishes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`dish_id`) REFERENCES `dishes` (`id`);

--
-- Filtros para la tabla `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
