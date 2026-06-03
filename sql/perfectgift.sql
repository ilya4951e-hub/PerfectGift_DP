-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Июн 03 2026 г., 22:46
-- Версия сервера: 8.0.30
-- Версия PHP: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `perfectgift`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `favorites`
--

CREATE TABLE `favorites` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `user_id` int NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `delivery_method` varchar(50) DEFAULT NULL,
  `delivery_address` text,
  `payment_method` varchar(50) DEFAULT NULL,
  `comment` text,
  `status` enum('processing','shipped','delivered','cancelled') DEFAULT 'processing',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `total`, `delivery_method`, `delivery_address`, `payment_method`, `comment`, `status`, `created_at`) VALUES
(1, 'PG1780510288932', 3, '56460.00', 'post', ', , д. ', 'cash', '123', 'processing', '2026-06-03 18:11:28'),
(2, 'PG1780513861418', 4, '45990.00', 'courier', 'Чебоксары, ул. Ивана Франко, д. 15, кв. 3', 'card', '', 'processing', '2026-06-03 19:11:01');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 15, 1, '45990.00'),
(2, 1, 16, 3, '3490.00'),
(3, 2, 1, 1, '45990.00');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(200) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `rating` int DEFAULT '5',
  `image` varchar(255) DEFAULT NULL,
  `description` text,
  `category_id` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `rating`, `image`, `description`, `category_id`, `created_at`) VALUES
(1, 'Смартфон Samsung Galaxy', 'Техника', '45990.00', 5, 'assets/images/phone.webp', 'Современный смартфон с отличной камерой', 'tech', '2026-06-03 17:01:44'),
(2, 'Духи Chanel Chance', 'Красота', '8990.00', 5, 'assets/images/chanel.webp', 'Изысканный аромат для особых случаев', 'beauty', '2026-06-03 17:01:44'),
(3, 'Умные часы Apple Watch', 'Техника', '29990.00', 5, 'assets/images/watch.jpg', 'Смарт-часы с множеством функций', 'tech', '2026-06-03 17:01:44'),
(4, 'Набор для выжигания', 'Для детей', '2490.00', 4, 'assets/images/wood.webp', 'Творческий набор для детей', 'kids', '2026-06-03 17:01:44'),
(5, 'Портативная колонка JBL', 'Техника', '5990.00', 5, 'assets/images/jbl.png.webp', 'Мощная портативная колонка', 'tech', '2026-06-03 17:01:44'),
(6, 'Сертификат в спа-салон', 'Развлечения', '5000.00', 5, 'assets/images/spa.jpg', 'Подарочный сертификат на спа', 'entertainment', '2026-06-03 17:01:44'),
(7, 'Кожаный портфель', 'Аксессуары', '12990.00', 4, 'assets/images/backpack.webp', 'Стильный кожаный портфель', 'accessories', '2026-06-03 17:01:44'),
(8, 'Подарочный набор для чая', 'Дом', '1990.00', 4, 'assets/images/tea.webp', 'Набор элитного чая', 'home', '2026-06-03 17:01:44'),
(9, 'Квест-комната сертификат', 'Развлечения', '3000.00', 5, 'assets/images/quest.jpg', 'Сертификат на квест', 'entertainment', '2026-06-03 17:01:44'),
(10, 'Фитнес-браслет Xiaomi', 'Техника', '3990.00', 4, 'assets/images/xiaomi.webp', 'Фитнес-браслет', 'tech', '2026-06-03 17:01:44'),
(11, 'Набор профессиональных красок', 'Искусство', '4490.00', 5, 'assets/images/paint.jpg', 'Профессиональные краски', 'art', '2026-06-03 17:01:44'),
(12, 'Электронная книга PocketBook', 'Техника', '15990.00', 5, 'assets/images/book.webp', 'Электронная книга', 'tech', '2026-06-03 17:01:44'),
(13, 'Ювелирное украшение', 'Ювелирка', '15990.00', 5, 'assets/images/ring.webp', 'Изящное украшение', 'jewelry', '2026-06-03 17:01:44'),
(14, 'Настольная игра', 'Развлечения', '2990.00', 5, 'assets/images/monopoly.webp', 'Увлекательная игра', 'entertainment', '2026-06-03 17:01:44'),
(15, 'Домашний кинотеатр', 'Техника', '45990.00', 5, 'assets/images/proector.webp', 'Домашний кинотеатр', 'tech', '2026-06-03 17:01:44'),
(16, 'Плед из натуральной шерсти', 'Дом', '3490.00', 4, 'assets/images/pled.webp', 'Теплый плед', 'home', '2026-06-03 17:01:44'),
(17, 'Строительство', 'Строительство', '1200000.00', 1, 'assets/1.img', '', NULL, '2026-06-03 19:15:28');

-- --------------------------------------------------------

--
-- Структура таблицы `promotions`
--

CREATE TABLE `promotions` (
  `id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text,
  `discount_percent` int DEFAULT NULL,
  `promo_code` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `valid_from` date DEFAULT NULL,
  `valid_to` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `promotions`
--

INSERT INTO `promotions` (`id`, `title`, `description`, `discount_percent`, `promo_code`, `is_active`, `valid_from`, `valid_to`, `created_at`) VALUES
(1, 'Скидка 15% на первый заказ', 'Для новых пользователей', 15, 'GIFT15', 1, NULL, '2026-07-03', '2026-06-03 17:01:44'),
(2, 'Бесплатная доставка', 'При заказе от 5000 рублей', 0, 'FREEDELIVERY', 1, NULL, '2026-06-18', '2026-06-03 17:01:44');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `registered_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `settings` json DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `role`, `registered_at`, `settings`) VALUES
(1, 'Администратор', 'admin@perfectgift.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'admin', '2026-06-03 17:01:44', NULL),
(2, 'Тестовый Пользователь', 'user@perfectgift.ru', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'user', '2026-06-03 17:01:44', NULL),
(3, 'Илья Егоров', 'ilya4951e@gmail.com', '$2y$10$SvEeSQ2XNDkP1BDFK2ERBuP1OimOajj2LIe/z6DafLeyseluQtOVq', '8(000)000-00-00', 'user', '2026-06-03 17:26:49', NULL),
(4, 'Иван', 'ex@m.rt', '$2y$10$vDvR3M.bAl1ute0WQbJZOuRx2dN3btFwo9S/hY7e84XUKswRqYF7a', NULL, 'user', '2026-06-03 19:10:19', NULL);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart_item` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorite` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT для таблицы `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
