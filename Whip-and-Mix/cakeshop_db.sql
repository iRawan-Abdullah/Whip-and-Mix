SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

START TRANSACTION;

SET time_zone = "+00:00";


CREATE TABLE `products` (

 `id` int(11) NOT NULL,

 `name` varchar(255) NOT NULL,

 `description` text NOT NULL,

 `image` text NOT NULL,

 `price` int(11) NOT NULL

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `products` (`id`, `name`, `description`, `image`, `price`) VALUES

(19, 'Vanilla Cake', 'A timeless favorite with a light, fluffy texture and rich vanilla flavor.',
'1716065123_vanilla.jpeg', 400),

(20, 'Chocolate Cake', 'Indulgent and moist, made with the finest cocoa for a deep chocolate taste.',
'1716065155_choc.jpg', 556),

(21, 'Red Velvet Cake', 'A luxurious, velvety cake with a hint of cocoa and a striking red hue.',
'1716065212_velvet.jpeg', 875),

(22, 'Strawberry Shortcake', 'Layers of tender sponge cake with fresh strawberries and whipped cream.',
'1716065244_straw.jpeg', 654),

(23, 'Mango Passionfruit Cake', 'Tropical flavors of mango and passionfruit in a light, airy cake.',
'1716065275_images.jpeg', 744),
(24, 'Pineapple Upside-Down Cake', 'Sweet caramelized pineapple slices atop a buttery, golden cake.',
'1716065326_sa.jpeg', 532);


CREATE TABLE `user` (

 `id` int(11) NOT NULL,

 `email` varchar(100) NOT NULL DEFAULT 'admin@gmail.com',

 `password` varchar(50) NOT NULL DEFAULT 'admin123'

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `user` (`id`, `email`, `password`) VALUES

(1, 'admin@gmail.com', 'admin123');


ALTER TABLE `products`

 ADD PRIMARY KEY (`id`);

ALTER TABLE `user`

 ADD PRIMARY KEY (`id`);

ALTER TABLE `products`

 MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

ALTER TABLE `user`

 MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

COMMIT;
