-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3307
-- Час створення: Січ 08 2026 р., 01:19
-- Версія сервера: 10.4.32-MariaDB
-- Версія PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База даних: `publishing_house`
--

-- --------------------------------------------------------

--
-- Структура таблиці `authors`
--

CREATE TABLE `authors` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `bio` text DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `authors`
--

INSERT INTO `authors` (`id`, `full_name`, `bio`, `contact_email`, `phone`, `country`, `photo`) VALUES
(1, 'Тарас Шевченко', 'Символ української нації.', 'kobzar@ukr.net', NULL, 'Україна', '1765493572_cdb07fe52edfc220cecf3f84017ef78e_L.jpeg'),
(2, 'Рей Бредбері', 'Майстер наукової фантастики.', 'ray@books.us', NULL, 'США', '1765493480_Ray_Bradbury_(1975)_-cropped-.jpg'),
(3, 'Джордж Орвелл', 'Автор культових антиутопій.', 'orwell@books.uk', NULL, 'Великобританія', '1765493416_George_Orwell,_c._1940_(41928180381).jpg'),
(4, 'Джоан Роулінг', 'Мама Гаррі Поттера.', 'joanne@potter.uk', NULL, 'Великобританія', '1765493383_file_15_4.jpg'),
(5, 'Стівен Кінг', 'Король жахів та трилерів.', 'king@horror.us', NULL, 'США', '1765493528_Stephen_King_at_the_2024_Toronto_International_Film_Festival_2_(cropped).jpg'),
(6, 'Агата Крісті', 'Королева детективу.', 'agatha@detective.uk', NULL, 'Великобританія', '1765493344_Agatha_Christie.png'),
(7, 'Іван Франко', 'Каменяр української літератури.', 'franko@ukr.net', NULL, 'Україна', '1765493312_Іван_Якович_Франко.jpg.webp'),
(8, 'Ліна Костенко', 'Сучасна українська поетеса.', 'lina@ukr.net', NULL, 'Україна', '1765493456_5665ce76bc729194ba1ea3aa0c856e82.jpg'),
(9, 'Еріх Марія Ремарк', 'Письменник втраченого покоління.', 'remark@books.de', NULL, 'Німеччина', '1765493176_cb714a89525d0e480ee205ef6d9453ad.jpg');

-- --------------------------------------------------------

--
-- Структура таблиці `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `author_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL,
  `publication_year` int(4) DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `pages_count` int(11) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `pages` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `books`
--

INSERT INTO `books` (`id`, `title`, `author_id`, `genre_id`, `publication_year`, `isbn`, `price`, `pages_count`, `stock_quantity`, `pages`) VALUES
(1, 'Кобзар', 1, 3, 1840, '978-966-001', 350.00, NULL, 0, 720),
(2, '451 градус за Фаренгейтом', 2, 4, 1953, '978-001-002', 450.00, NULL, 0, 176),
(3, 'Марсіанські хроніки', 2, 1, 1950, '978-001-003', 390.00, NULL, 0, 254),
(4, '1984', 3, 4, 1949, '978-002-001', 310.00, NULL, 0, 328),
(5, 'Колгосп тварин', 3, 4, 1945, '978-002-002', 220.00, NULL, 0, 112),
(6, 'Гаррі Поттер і філософський камінь', 4, 5, 1997, '978-003-001', 500.00, NULL, 0, 336),
(7, 'Сяйво', 5, 1, 1977, '978-004-001', 420.00, NULL, 0, 640),
(8, 'Воно', 5, 1, 1986, '978-004-002', 600.00, NULL, 0, 1376),
(9, 'Вбивство у східному експресі', 6, 2, 1934, '978-005-001', 290.00, NULL, 0, 256),
(10, 'Захар Беркут', 7, 3, 1883, '978-966-002', 250.00, NULL, 0, 288),
(11, 'Маруся Чурай', 8, 6, 1979, '978-966-003', 320.00, NULL, 0, 192),
(12, 'Три товариші', 9, 8, 1936, '978-006-001', 400.00, NULL, 0, 496),
(13, 'На західному фронті без змін', 9, 8, 1929, '978-006-002', 380.00, NULL, 0, 296);

-- --------------------------------------------------------

--
-- Структура таблиці `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL,
  `genre_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `genres`
--

INSERT INTO `genres` (`id`, `genre_name`, `description`) VALUES
(1, 'Фантастика', 'Наукова фантастика, космос та майбутнє'),
(2, 'Детектив', 'Розслідування, злочини та таємниці'),
(3, 'Класика', 'Перевірена часом література'),
(4, 'Антиутопія', 'Похмурі картини тоталітарного майбутнього'),
(5, 'Фентезі', 'Магія, дракони та вигадані світи'),
(6, 'Поезія', 'Віршовані твори'),
(7, 'Драма', 'Серйозні сюжети, п\'єси'),
(8, 'Роман', 'Великі прозові історії');

-- --------------------------------------------------------

--
-- Структура таблиці `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `order_date` date NOT NULL,
  `status` varchar(50) DEFAULT 'New',
  `delivery_address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `orders`
--

INSERT INTO `orders` (`id`, `book_id`, `customer_name`, `quantity`, `total_price`, `order_date`, `status`, `delivery_address`) VALUES
(1, 2, 'test!', 10, 4500.00, '2025-12-11', 'Shipped', 'Львів, Вул. Бандери, 12'),
(2, 2, 'reader_max', 1, 450.00, '2023-12-01', 'Completed', 'Львів, НП №1'),
(3, 6, 'olga_books', 1, 500.00, '2023-12-10', 'Processing', 'Київ, НП №50'),
(4, 1, 'student_lviv', 2, 700.00, '2025-12-11', 'New', 'Тернопіль, вул. Руська 15'),
(6, 12, 'reader_max', 1, 400.00, '2025-12-11', 'Processing', 'Львів, НП №1'),
(7, 12, 'test!', 4, 1600.00, '2025-12-12', 'New', 'Київ, Вул. Бандери, 12'),
(8, 11, 'taras', 10, 3200.00, '2025-12-12', 'Processing', 'Івано-Франківськ, Вул. Бандери 12'),
(9, 10, 'pavlo', 50, 12500.00, '2025-12-15', 'Shipped', 'Ужгород, Вул. Бандери 12'),
(10, 10, 'test!', 5, 1250.00, '2025-12-19', 'New', 'Львів, Вул. Бандери, 12');

-- --------------------------------------------------------

--
-- Структура таблиці `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `rating` int(1) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `book_id` int(11) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `reviews`
--

INSERT INTO `reviews` (`id`, `user_name`, `rating`, `comment`, `created_at`, `book_id`, `author_id`) VALUES
(1, 'reader_max', 5, 'Чудовий сайт! \"451 градус за Фаренгейтом\" — це класика, яку має прочитати кожен. Доставили за 2 дні.', '2025-12-11 19:36:10', NULL, NULL),
(2, 'olga_books', 5, 'Дякую за швидку доставку. Книги були гарно запаковані, жодних пошкоджень.', '2025-12-11 19:36:10', NULL, NULL),
(3, 'Ігор', 4, 'Все супер, але хотілося б більше книг у жанрі Фентезі. Чекаю на новинки!', '2025-12-11 19:36:10', NULL, NULL),
(4, 'student_lviv', 5, 'Купував Кобзар на подарунок. Видання дуже якісне. Рекомендую це видавництво.', '2025-12-11 19:36:10', NULL, NULL),
(5, 'book_lover_99', 3, 'Трохи затримали відправку, але менеджер вибачився. Книгою задоволений.', '2025-12-11 19:36:10', NULL, NULL),
(6, 'taras', 5, 'Чудовий сайт!', '2025-12-12 11:32:48', NULL, NULL),
(7, 'pavlo ', 5, 'Чудовий автор!', '2025-12-19 00:04:57', NULL, 7),
(8, 'pavlo ', 5, 'Чудова книга!', '2025-12-19 00:06:25', 10, NULL);

-- --------------------------------------------------------

--
-- Структура таблиці `support_messages`
--

CREATE TABLE `support_messages` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `response` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'New',
  `book_id` int(11) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `support_messages`
--

INSERT INTO `support_messages` (`id`, `user_name`, `email`, `message`, `created_at`, `response`, `status`, `book_id`, `author_id`) VALUES
(1, 'Ольга', 'olga@gmail.com', 'Добрий день! Скажіть, будь ласка, коли очікується поставка книг Стівена Кінга?', '2025-12-11 19:36:10', NULL, 'New', NULL, NULL),
(2, 'Максим', 'max@ukr.net', 'Я помилився відділенням Нової Пошти у замовленні #3. Можна змінити на відділення №5?', '2025-12-11 19:36:10', NULL, 'New', NULL, NULL),
(3, 'Андрій', 'andrew@mail.com', 'У вас не працює кнопка виходу на мобільному телефоні, подивіться будь ласка.', '2025-12-11 19:36:10', NULL, 'New', NULL, NULL),
(4, 'Софія', 'sofi@test.com', 'Дякую за вашу роботу! Дуже зручний сайт.', '2025-12-11 19:36:10', NULL, 'New', NULL, NULL),
(6, 'taras', 'Local Account', '123', '2025-12-12 11:32:37', '123', 'Replied', NULL, NULL),
(7, 'pavlo', 'Local Account', 'Скільки чекати на доставку?', '2025-12-15 15:18:47', 'Добрий день, достатньо.', 'Replied', NULL, NULL),
(8, 'test!', '', 'Доброї ночі! Це повне видання книги?', '2025-12-18 23:53:39', NULL, 'New', 10, NULL),
(9, 'pavlo ', '', 'Доброї ночі! Коли будуть нові книги цього автора?', '2025-12-18 23:56:41', NULL, 'New', NULL, 7);

-- --------------------------------------------------------

--
-- Структура таблиці `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'viewer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', 'admin', 'admin', '2025-12-07 19:12:16'),
(2, 'manager_ivan', 'pass123', 'client', '2025-12-07 19:12:16'),
(3, 'editor_olia', 'edit777', 'client', '2025-12-07 19:12:16'),
(4, 'guest_user', 'guest', 'client', '2025-12-07 19:12:16'),
(5, 'test_account', 'test', 'client', '2025-12-07 19:12:16'),
(6, 'test!', 'test!', 'client', '2025-12-08 05:31:05'),
(7, 'test5', 'test5', 'client', '2025-12-08 05:49:12'),
(8, 'reader_max', '12345', 'client', '2025-12-11 19:36:10'),
(9, 'olga_books', '12345', 'client', '2025-12-11 19:36:10'),
(10, 'student_lviv', '12345', 'client', '2025-12-11 19:36:10'),
(11, 'book_lover_99', '12345', 'client', '2025-12-11 19:36:10'),
(12, 'taras', 'taras', 'client', '2025-12-12 11:32:31'),
(13, 'pavlo', 'pavlo', 'client', '2025-12-15 15:16:55');

--
-- Індекси збережених таблиць
--

--
-- Індекси таблиці `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_idx` (`author_id`),
  ADD KEY `genre_idx` (`genre_id`);

--
-- Індекси таблиці `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_idx` (`book_id`);

--
-- Індекси таблиці `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `support_messages`
--
ALTER TABLE `support_messages`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для збережених таблиць
--

--
-- AUTO_INCREMENT для таблиці `authors`
--
ALTER TABLE `authors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблиці `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблиці `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблиці `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблиці `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблиці `support_messages`
--
ALTER TABLE `support_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблиці `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Обмеження зовнішнього ключа збережених таблиць
--

--
-- Обмеження зовнішнього ключа таблиці `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_book_author` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_book_genre` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE;

--
-- Обмеження зовнішнього ключа таблиці `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
