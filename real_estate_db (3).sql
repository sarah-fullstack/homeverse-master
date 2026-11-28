-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 28 نوفمبر 2026 الساعة 17:28
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `real_estate_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `agents`
--

CREATE TABLE `agents` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `member_since` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `agents`
--

INSERT INTO `agents` (`id`, `name`, `phone`, `email`, `image`, `member_since`, `password`) VALUES
(5, 'sarah', '555555555', 'ss@icloud.com', 'sarah.jpg', '2026-10-09 11:53:26', '$2y$10$HHyBeLxpO4MXnaI0hJkf1O8QW/FzCj5H6jNo6Pa9XNNKrwVCqXHp6'),
(6, 'farah', '77777777777', 'farah@gimel.com', 'user10.jpg', '2026-10-09 11:33:31', '$2y$10$Mj/7KchQH.NviKXduAaA2OmoC3XNQnXap13RygQ2fRmgOG.9NSt7e'),
(10, 'wwww3333', '999999999', 'tt@icloud.com', 'profile_6ac8d45b846943.19395863.jpg', '2026-10-09 11:53:41', '$2y$10$Og64RCVIEiab9qyHzdjdquDSWkVUfFdmVxdvregDAk1v4gkVP4FUe'),
(16, 'sarah999 khaled', '66666666', '999@gimel.com', 'user10.jpg', '2026-10-09 13:24:16', '$2y$10$bxnw0Izf8KfY.LUxEvwAEuFdW30kYAdhjWbkLE39B/IYCKBHbTLui'),
(18, 'sarah', '7777777', 'sarah123@gimel.com', 'profile_6acb4e2de90be5.27005854.jpg', '2026-10-11 09:44:44', '$2y$10$O4KbWgZkmUFMC7wq0x9wreMdn5ALzR4jEk7OCISiyp3.XEwkfq8Qa');

-- --------------------------------------------------------

--
-- بنية الجدول `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `author` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `content`, `image`, `author`, `created_at`) VALUES
(1, 'Tips for Finding Your Dream Home', 'Discover useful tips to help you find the perfect home that matches your needs and budget', 'blog-1.png', 'Admin', '2026-10-10 19:33:20'),
(3, 'Easy Ways to Improve Your Home', 'Learn simple and practical ways to make your home more comfortable and attractive', 'blog-2.jpg', 'Admin', '2026-10-04 14:14:16'),
(5, 'How to Choose the Right Property', 'Learn what to consider when choosing a property that suits your lifestyle and future needs.', 'blog-3.jpg', 'Admin', '2026-10-04 14:14:46');

-- --------------------------------------------------------

--
-- بنية الجدول `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_property` int(11) NOT NULL,
  `id_agents` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `cart`
--

INSERT INTO `cart` (`id`, `id_user`, `id_property`, `id_agents`) VALUES
(23, 4, 18, 6),
(24, 4, 17, 5),
(25, 27, 18, 6),
(26, 27, 17, 5),
(27, 27, 16, 6),
(28, 28, 18, 6),
(29, 28, 17, 5),
(30, 28, 16, 6);

-- --------------------------------------------------------

--
-- بنية الجدول `checks`
--

CREATE TABLE `checks` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone_number` varchar(50) NOT NULL,
  `payment_method` enum('Cash on Delivery','Credit Card','','') NOT NULL,
  `user_id` int(11) NOT NULL,
  `shopping_address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `checks`
--

INSERT INTO `checks` (`id`, `full_name`, `phone_number`, `payment_method`, `user_id`, `shopping_address`, `created_at`, `updated_at`) VALUES
(1, 'ali ali ali ali', '22222222', '', 4, 'شارع التسعين، صنعاء', '2026-10-07 18:35:54', '2026-10-07 18:44:02'),
(6, 'ww ww ww ww', '333333333', '', 11, 'ffff', '2026-10-13 15:14:31', '2026-10-13 15:14:31');

-- --------------------------------------------------------

--
-- بنية الجدول `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(55) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `message`, `created_at`) VALUES
(1, 'Wahaj', 'test@gmail.com', '786522109', 'Hello,this is a test message', '2026-10-07 17:09:00'),
(2, 'sarah khaled', 'sarahkhaled773252738@gmail.com', '7777777', 'hi', '2026-10-09 15:14:29'),
(3, 'sondos', 'sondos@gmail.com', '55555555', 'ggg', '2026-10-11 07:45:45'),
(4, 'sondos', 'sondos@gmail.com', '55555555', 'ggg', '2026-10-11 07:48:15'),
(5, 'sondos', 'sondos@gmail.com', '55555555', 'ggg', '2026-10-11 07:49:28'),
(6, 'sondos', 'sondos@gmail.com', '55555555', 'ggg', '2026-10-11 07:50:50'),
(7, 'sondos', 'sondos@gmail.com', '55555555', 'ggg', '2026-10-11 07:51:01'),
(8, 'sondos', 'sondos@gmail.com', '55555555', 'ggg', '2026-10-11 07:51:32');

-- --------------------------------------------------------

--
-- بنية الجدول `images_property`
--

CREATE TABLE `images_property` (
  `id` int(11) NOT NULL,
  `id_property` int(11) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `images_property`
--

INSERT INTO `images_property` (`id`, `id_property`, `image`) VALUES
(19, 16, 'IMAG9.jpg'),
(20, 16, 'IMG_7941.JPG'),
(21, 17, 'IMG_7949.JPG'),
(22, 17, 'IMG_7943.JPG'),
(23, 18, 'IMAGE9.JPG'),
(24, 18, 'IMG_7955.JPG');

-- --------------------------------------------------------

--
-- بنية الجدول `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `location` varchar(255) NOT NULL,
  `rooms` int(11) NOT NULL,
  `bathrooms` int(11) NOT NULL,
  `area` int(11) NOT NULL,
  `type` enum('For Rent',' For Sale','','') NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `agents_id` int(11) NOT NULL,
  `amenities` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `properties`
--

INSERT INTO `properties` (`id`, `title`, `price`, `location`, `rooms`, `bathrooms`, `area`, `type`, `image`, `description`, `agents_id`, `amenities`) VALUES
(16, 'Modern Villa', 120000, 'Sunset Boulevard, Miami', 4, 3, 3500, ' For Sale', 'IMG_7934.JPG', 'Spacious modern villa with a stunning ocean view...', 6, 'Swimming Pool'),
(17, 'Cozy Studio', 25000, 'Downtown, New York', 1, 1, 800, 'For Rent', 'IMG7.JPG', 'Fully furnished cozy studio located in the heart of the city...', 5, 'Balcony'),
(18, 'Luxury Penthouse', 250000, 'King Fahd Road, Riyadh', 6, 6, 5000, ' For Sale', 'image5.JPG', 'Exclusive luxury penthouse with private elevator and rooftop...', 6, 'Private Garden');

-- --------------------------------------------------------

--
-- بنية الجدول `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `image`, `created_at`) VALUES
(1, 'Buy a Home ', 'Find your perfect home with us ', 'service-1.png', '2026-10-09 15:25:13'),
(2, 'Rent a Home', 'Find a comfortable home to rent with ease', 'service-2.png', '2026-09-30 18:40:06'),
(3, 'Sell Home', 'Sell your property quickly and easily', 'service-3.png', '2026-09-30 18:51:49');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin','agent') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `image`) VALUES
(3, 'weam', 'weam@icloud.com', '$2y$10$Jmqh3E01CxArRvM8FBB8FumTQYov8JC6b8ngZPDAkCoEi1zuKf0Qy', 'user', '2026-10-07 14:27:36', '‏‏user2  .jpg'),
(4, 'dalal', 'dd@icloud.com', '$2y$10$cSCEnkcwbIUJ6K4fcuGTKuwWBbMGIreUE4FLuF4xekiIewxcNw1eS', 'user', '2026-10-07 17:27:35', 'profile_6ac897f42eb087.04794571.jpg'),
(5, 'ali', 'aa@icloud.com', '$2y$10$RfR.csSQ2dFcoOMawwN92uW0Cy1RSp/fdfX1gtAv28nxd9bBAOcXO', 'user', '2026-10-08 10:09:14', '‏‏user1 .jpg'),
(6, 'sarah', 'ss@icloud.com', '$2y$10$vGe17Vn/nZLpCzHaMVEhfOThgeSYG.rdIn8O2BV/wyYVCUNocHN3e', 'agent', '2026-10-08 11:44:20', 'profile_6acb4d98aeb347.01990980.jpg'),
(7, 'khaled', 'kk@icloud.com', '$2y$10$oCD5JRNLCtyDxKzZfhYjd.57xKCXcdQT25RykAGCb/nW7QHs19gJ6', 'user', '2026-10-08 12:30:05', 'user5.jpg'),
(8, 'galal', 'gg@icloud.com', '$2y$10$1I21.1ZrgHHQH8bVQrzLOugPl.UiID6KoJj7a97l3TdNGj6esvNhK', 'user', '2026-10-08 12:34:26', '‏‏user1 .jpg'),
(10, 'ali', 'ahmed@icloud.com', '$2y$10$moR5.7kp76YGW6eavwDav.IIHBBzEF.G1jJasq3xLHJPr5tHLoywu', 'user', '2026-10-09 07:47:48', 'profile_6ac89c24211413.16205163.jpg'),
(11, 'laila', 'laila@gimel.com', '$2y$10$O8Do1zjpYxSML5sNbYE.c.dvndQCCWG7t0rLmHO2R8dqWzWxJbh6q', 'admin', '2026-10-09 08:17:48', 'profile_6ac8a32c55c268.82920809.jpg'),
(12, 'farah', 'farah@gimel.com', '$2y$10$r/YQj150dzvHTDJAJ9LsceMSEZF9S9a3NMiaP81Gv9kXKP0SiSp6K', 'agent', '2026-10-09 08:27:21', 'user3.jpg'),
(18, 'dalal', 'tt@icloud.com', '$2y$10$Og64RCVIEiab9qyHzdjdquDSWkVUfFdmVxdvregDAk1v4gkVP4FUe', 'agent', '2026-10-09 11:47:39', 'profile_6ac8d45b846943.19395863.jpg'),
(27, 'sondos', 'sondos@gimel.com', '$2y$10$CQ8Y9Hw4Z/wrVlqDCaPl9.a9r4C3O8QaKZgZLbTbbeXc7i26D7keS', 'user', '2026-10-11 07:33:47', 'profile_6acb3bdb0bd379.39734807.jpg'),
(28, 'sarah', 'sarah123@icloud.com', '$2y$10$eQTZ7Jed6KiIkQmR7l8EjeaJsRLyJ9bmPYJ4f9B5uKGJGqy/dIqPi', 'user', '2026-10-11 08:51:58', 'profile_6acb4e2de90be5.27005854.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agents`
--
ALTER TABLE `agents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlist_ibfk_1` (`id_property`),
  ADD KEY `cart_ibfk_2` (`id_agents`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `checks`
--
ALTER TABLE `checks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `checks_ibfk_1` (`user_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `images_property`
--
ALTER TABLE `images_property`
  ADD PRIMARY KEY (`id`),
  ADD KEY `images_property_ibfk_1` (`id_property`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `properties_ibfk_1` (`agents_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agents`
--
ALTER TABLE `agents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `checks`
--
ALTER TABLE `checks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `images_property`
--
ALTER TABLE `images_property`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`id_property`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`id_agents`) REFERENCES `agents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cart_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `checks`
--
ALTER TABLE `checks`
  ADD CONSTRAINT `checks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `images_property`
--
ALTER TABLE `images_property`
  ADD CONSTRAINT `images_property_ibfk_1` FOREIGN KEY (`id_property`) REFERENCES `properties` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- قيود الجداول `properties`
--
ALTER TABLE `properties`
  ADD CONSTRAINT `properties_ibfk_1` FOREIGN KEY (`agents_id`) REFERENCES `agents` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
