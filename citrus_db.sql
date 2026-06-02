-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Июн 02 2026 г., 11:41
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `citrus_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `contact_requests`
--

CREATE TABLE `contact_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `message` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `contact_requests`
--

INSERT INTO `contact_requests` (`id`, `user_id`, `username`, `email`, `phone`, `message`, `status`, `created_at`) VALUES
(1, NULL, 'Анастасия', 'maksimova63307@mail.ru', '+7 (953) 732-90-25', 'генегнегенгее', 'closed', '2026-05-28 04:30:50'),
(2, NULL, 'Анастасия', 'maksimova63307@mail.ru', '+7 (953) 732-90-25', 'ыувкукйцуй', 'new', '2026-05-28 04:37:55'),
(3, NULL, 'Анастасия', 'maksimova63307@mail.ru', '+7 (953) 732-90-25', 'ыувкукйцуй', 'closed', '2026-05-28 04:55:31'),
(4, NULL, 'Анастасия', 'maksimova63307@mail.ru', '+7 (953) 732-90-25', '33333333', 'closed', '2026-05-28 05:22:52'),
(5, NULL, 'Анастасия', 'maksimova63307@mail.ru', '+7 (953) 732-90-25', 'fgdfgdfgdfgddgdfgd123', 'new', '2026-05-28 05:37:01'),
(6, 5, 'Анастасия', 'aa345t@yandex.ru', '+7 (953) 732-90-29', 'уккккцццццццццццццкккккккккккккккккккккккккккккккккк', 'closed', '2026-06-02 09:35:07');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password`, `role`, `is_active`, `created_at`, `last_login`) VALUES
(1, 'naqqm', '$2y$10$jrAbYsZEEMg0tEtt6sZRtuVjcV3eAaZtOVFROz9t1Tgu26143Z8pu', 'admin', 1, '2026-05-28 06:37:15', '2026-06-02 09:12:31'),
(5, 'naqqm2', '$2y$10$ccAG53dXboEWf2mEJLpqre2KQZaOJuIgP9Sl8K0dGU5yJC6Wf.yqO', 'user', 1, '2026-06-02 09:31:46', NULL);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `contact_requests`
--
ALTER TABLE `contact_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `contact_requests`
--
ALTER TABLE `contact_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `contact_requests`
--
ALTER TABLE `contact_requests`
  ADD CONSTRAINT `contact_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
