-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Ноя 13 2025 г., 16:18
-- Версия сервера: 5.7.39
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `santos_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_address` text COLLATE utf8mb4_unicode_ci,
  `delivery_type` enum('delivery','pickup') COLLATE utf8mb4_unicode_ci DEFAULT 'delivery',
  `delivery_time` time DEFAULT NULL,
  `leave_at_door` tinyint(1) DEFAULT '0',
  `hand_over` tinyint(1) DEFAULT '0',
  `total_amount` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT '0.00',
  `delivery_cost` decimal(10,2) DEFAULT '0.00',
  `final_amount` decimal(10,2) NOT NULL,
  `status` enum('preparing','paid','ready','cancelled','completed') COLLATE utf8mb4_unicode_ci DEFAULT 'preparing',
  `payment_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `customer_phone`, `customer_email`, `delivery_address`, `delivery_type`, `delivery_time`, `leave_at_door`, `hand_over`, `total_amount`, `discount_amount`, `delivery_cost`, `final_amount`, `status`, `payment_id`, `created_at`, `updated_at`) VALUES
(1, 2, 'Радмила', '89871315165', 'radmilasadykova@gmail.com', '', 'delivery', NULL, 1, 0, '1260.00', '0.00', '300.00', '1560.00', 'ready', NULL, '2025-11-12 15:41:05', '2025-11-12 18:26:11'),
(10, 2, 'Радмила', '596895695', 'radmilasadykova@gmail.com', '', 'delivery', NULL, 0, 0, '240.00', '0.00', '300.00', '540.00', 'preparing', NULL, '2025-11-12 20:01:34', '2025-11-12 20:01:34'),
(11, 2, 'Радмила', '2324324234', 'radmilasadykova@gmail.com', '', 'delivery', NULL, 0, 0, '240.00', '0.00', '300.00', '540.00', 'paid', NULL, '2025-11-13 00:45:35', '2025-11-13 00:47:45'),
(12, 2, 'Радмила', '9999999999', 'radmilasadykova@gmail.com', '', 'delivery', NULL, 0, 0, '150.00', '22.50', '300.00', '427.50', 'paid', NULL, '2025-11-13 00:49:01', '2025-11-13 00:49:01'),
(13, 2, 'Радмила', '89871315165', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '470.00', '70.50', '0.00', '399.50', 'paid', NULL, '2025-11-13 01:03:07', '2025-11-13 01:03:07'),
(14, 2, 'Радмила', '54654564', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '240.00', '0.00', '0.00', '240.00', 'paid', NULL, '2025-11-13 01:06:05', '2025-11-13 01:06:05'),
(15, 2, 'Радмила', '54545454545', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '230.00', '0.00', '0.00', '230.00', 'preparing', NULL, '2025-11-13 01:18:58', '2025-11-13 01:18:58'),
(16, 2, 'Радмила', '54545454545', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '230.00', '0.00', '0.00', '230.00', 'preparing', NULL, '2025-11-13 01:25:00', '2025-11-13 01:25:00'),
(17, 2, 'Радмила', '6877676686', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '230.00', '0.00', '0.00', '230.00', 'preparing', NULL, '2025-11-13 01:25:09', '2025-11-13 01:25:09'),
(18, 2, 'Радмила', '6877676686', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '230.00', '0.00', '0.00', '230.00', 'preparing', '30a74773-000f-5000-8000-17c4be90a89e', '2025-11-13 01:26:13', '2025-11-13 01:26:13'),
(19, 2, 'Эмилия', '89899899898', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '1150.00', '0.00', '0.00', '1150.00', 'preparing', '30a747aa-000f-5000-8000-10ba12f2e325', '2025-11-13 01:27:08', '2025-11-13 01:27:09'),
(20, 2, 'Радмила', '9999999999', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '1390.00', '0.00', '0.00', '1390.00', 'preparing', '30a7b50b-000f-5000-8000-13a2faa38f5c', '2025-11-13 09:13:47', '2025-11-13 09:13:47'),
(21, 2, 'Йооооууу', '9999999', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '1390.00', '0.00', '0.00', '1390.00', 'preparing', '30a7b587-000f-5001-8000-15bce49faa55', '2025-11-13 09:15:51', '2025-11-13 09:15:51'),
(22, 2, 'Радмила', '22222222', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '1390.00', '0.00', '0.00', '1390.00', 'preparing', '30a7b7ca-000f-5001-9000-11db85fdc1c9', '2025-11-13 09:25:30', '2025-11-13 09:25:31'),
(23, 2, 'Радмила', '22222222', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '1390.00', '0.00', '0.00', '1390.00', 'preparing', '30a7b9de-000f-5001-8000-13a6210adf92', '2025-11-13 09:34:22', '2025-11-13 09:34:23'),
(24, 2, 'Радмила', '22222222', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '1390.00', '0.00', '0.00', '1390.00', 'preparing', '30a7ba89-000f-5000-b000-1ca0506a7d40', '2025-11-13 09:37:13', '2025-11-13 09:37:14'),
(25, 2, 'Радмила', '6666666666', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '1390.00', '0.00', '0.00', '1390.00', 'preparing', '30a7ba97-000f-5001-8000-1ae503999bbf', '2025-11-13 09:37:28', '2025-11-13 09:37:28'),
(26, 2, 'Радмила', '5555555', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '1390.00', '0.00', '0.00', '1390.00', 'cancelled', NULL, '2025-11-13 09:38:50', '2025-11-13 11:35:10'),
(27, 2, 'Радмила', '3333333', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '480.00', '0.00', '0.00', '480.00', 'paid', NULL, '2025-11-13 10:42:53', '2025-11-13 10:42:53'),
(28, 2, 'Радмила', '222222222', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '240.00', '0.00', '0.00', '240.00', 'paid', NULL, '2025-11-13 10:44:31', '2025-11-13 10:44:31'),
(29, 2, 'Радмила', '4444444', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '240.00', '0.00', '0.00', '240.00', 'preparing', NULL, '2025-11-13 10:59:37', '2025-11-13 10:59:37'),
(30, 2, 'Радмила', '8888888888', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '240.00', '0.00', '0.00', '240.00', 'cancelled', NULL, '2025-11-13 11:09:53', '2025-11-13 11:34:56'),
(31, 2, 'Радмила', '8888888888', 'radmilasadykova@gmail.com', 'Космонавтов', 'pickup', '17:00:00', 0, 0, '240.00', '0.00', '0.00', '240.00', 'preparing', NULL, '2025-11-13 11:14:39', '2025-11-13 11:14:39'),
(32, 2, 'Иделия', '898766677644', 'radmilasadykova@gmail.com', 'Йоу', 'delivery', '16:00:00', 1, 0, '390.00', '58.50', '300.00', '631.50', 'ready', NULL, '2025-11-13 11:21:26', '2025-11-13 11:33:15'),
(33, 2, 'Радмила', '555555555', 'radmilasadykova@gmail.com', '', 'pickup', '00:00:00', 1, 0, '390.00', '58.50', '0.00', '331.50', 'preparing', NULL, '2025-11-13 12:07:10', '2025-11-13 12:07:10');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_price`, `quantity`, `total_price`) VALUES
(1, 1, 9, 'Милкшейк Шоколадный', '150.00', 1, '150.00'),
(2, 1, 10, 'Кекс Шоколадный', '240.00', 1, '240.00'),
(3, 1, 12, 'Пончик', '150.00', 1, '150.00'),
(4, 1, 13, 'Бамбл кофе', '240.00', 3, '720.00'),
(13, 10, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(14, 11, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(15, 12, 12, 'Пончик', '150.00', 1, '150.00'),
(16, 13, 10, 'Кекс Шоколадный', '240.00', 1, '240.00'),
(17, 13, 14, 'Айс Латте', '230.00', 1, '230.00'),
(18, 14, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(19, 15, 14, 'Айс Латте', '230.00', 1, '230.00'),
(20, 16, 14, 'Айс Латте', '230.00', 1, '230.00'),
(21, 17, 14, 'Айс Латте', '230.00', 1, '230.00'),
(22, 18, 14, 'Айс Латте', '230.00', 1, '230.00'),
(23, 19, 14, 'Айс Латте', '230.00', 5, '1150.00'),
(24, 20, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(25, 20, 14, 'Айс Латте', '230.00', 5, '1150.00'),
(26, 21, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(27, 21, 14, 'Айс Латте', '230.00', 5, '1150.00'),
(28, 22, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(29, 22, 14, 'Айс Латте', '230.00', 5, '1150.00'),
(30, 23, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(31, 23, 14, 'Айс Латте', '230.00', 5, '1150.00'),
(32, 24, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(33, 24, 14, 'Айс Латте', '230.00', 5, '1150.00'),
(34, 25, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(35, 25, 14, 'Айс Латте', '230.00', 5, '1150.00'),
(36, 26, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(37, 26, 14, 'Айс Латте', '230.00', 5, '1150.00'),
(38, 27, 13, 'Бамбл кофе', '240.00', 2, '480.00'),
(39, 28, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(40, 29, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(41, 30, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(42, 31, 13, 'Бамбл кофе', '240.00', 1, '240.00'),
(43, 32, 10, 'Кекс Шоколадный', '240.00', 1, '240.00'),
(44, 32, 12, 'Пончик', '150.00', 1, '150.00'),
(45, 33, 12, 'Пончик', '150.00', 1, '150.00'),
(46, 33, 13, 'Бамбл кофе', '240.00', 1, '240.00');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `category`, `description`, `image`, `created_at`, `updated_at`) VALUES
(9, 'Милкшейк Шоколадный', '150.00', 'Холодное', 'Побалуйте себя нежностью и сладостью! Наши свежие пончики — это мгновенное наслаждение.', 'assets/img/products/690e535e2936a_1762546526.png', '2025-11-07 20:15:26', '2025-11-07 20:22:51'),
(10, 'Кекс Шоколадный', '240.00', 'Сладости', 'Эспрессо – 30 мл.\r\nЛед – 120 г.\r\nМолоко – 140 г.\r\nСироп – по вкусу.', 'assets/img/products/690e538d93cad_1762546573.png', '2025-11-07 20:16:13', '2025-11-07 20:16:13'),
(11, 'Мороженое', '230.00', 'Сладости', 'Эскимо, которое сочетает нежный кремовый пломбир, банановую глазурь и хрустящие шарики.', 'assets/img/products/690e53ae0d1fa_1762546606.png', '2025-11-07 20:16:46', '2025-11-07 20:16:46'),
(12, 'Пончик', '150.00', 'Сладости', 'Побалуйте себя нежностью и сладостью! Наши свежие пончики — это мгновенное наслаждение.', 'assets/img/products/690e53caa6658_1762546634.png', '2025-11-07 20:17:14', '2025-11-07 20:17:14'),
(13, 'Бамбл кофе', '240.00', 'Холодное', 'Эспрессо – 30 мл.\r\nЛед – 120 г.\r\nМолоко – 140 г.\r\nСироп – по вкусу.', 'assets/img/products/690e54ce8d382_1762546894.png', '2025-11-07 20:21:34', '2025-11-07 23:48:11'),
(14, 'Айс Латте', '230.00', 'Холодное', 'Эспрессо – 30 мл.\r\nЛед – 120 г.\r\nМолоко – 140 г.\r\nСироп – по вкусу.', 'assets/img/products/690e54eca7c2e_1762546924.png', '2025-11-07 20:22:04', '2025-11-07 20:22:38');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` int(11) DEFAULT '5',
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `user_name`, `user_email`, `message`, `rating`, `status`, `created_at`) VALUES
(2, 'Ккфккфкф', 'dar@mail.ru', 'hqqjjqjqjq', 5, 'pending', '2025-11-12 18:46:01'),
(3, 'Питер Динклэйдж', 'Piter@mail.ru', 'Хорошая кофейня, был уже не раз, все в целом нравится. Атмосфера очень спокойная, никакой музыки, на фоне стоит пение птиц. Еду обычно приносят оперативно, с эти м проблем не было.', 5, 'approved', '2025-11-12 18:46:53'),
(4, 'Софи Тёрнер', 'sofi@mail.ru', 'Отличное место для завтрака 🤗 кофе вкусный, вафли \"сырные\" бомбы , сырники очень нежные ))) порции большие', 5, 'approved', '2025-11-12 18:47:28'),
(5, 'Эмилия Кларк', 'emela@mail.ru', 'Очень приятное место. Вкусно, аппетитно, уютно. Кабачковые вафли с Красной рыбой, авокадо и зеленью просто огонь. Рекомендую!', 5, 'approved', '2025-11-12 18:48:01'),
(6, 'Ккфккфкф', 'dar@mail.ru', 'вавпвппва', 5, 'rejected', '2025-11-12 19:27:23'),
(7, 'Кларк', 'clark@mail.ru', 'Не очень', 5, 'rejected', '2025-11-13 11:37:16');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','user','client') COLLATE utf8mb4_unicode_ci DEFAULT 'client',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `email`, `name`, `phone`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin@santos.ru', 'Администратор', NULL, '$2y$12$00df9ueCJCJaObZI6nQVzOc9p2maR4jIzWh/bhRRZskpToIb.dZTK', 'admin', '2025-11-08 14:50:24', '2025-11-08 14:50:24'),
(2, 'radmilasadykova@gmail.com', 'Радмила', '89871315165', '$2y$10$BnjlrKG5khtHeSv5B746auc25PzYEy7KNC0x3jcnuywwar6alwZn2', 'client', '2025-11-08 16:27:33', '2025-11-12 19:59:01'),
(3, 'w@w.w', 'Круэлла', '89600417642', '$2y$10$SikbqXO8KxKBdLW/J5.4nuKFror/cqyn4Ys483JNyB7K.1jI3ty96', 'client', '2025-11-12 22:33:10', '2025-11-12 22:33:10'),
(4, 'lala@gmail.com', 'reeer', '22', '$2y$10$DZ7zE0ynHDXw5cfmSPx1BuQFrD1jsZELNebfyFXd5vj0mTiTEHqhS', 'client', '2025-11-12 22:44:13', '2025-11-12 22:44:13'),
(5, 'w@w.ww', 'fkfkkfkfk', '123456789', '$2y$10$Qmaql/WBXB0YP/vg7A0D7e72WGKcVwacmBxMPLuWNMfeZuxGOHXMC', 'client', '2025-11-12 22:46:11', '2025-11-12 22:46:11');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
