-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 09, 2025 at 11:32 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `icecream_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_logs`
--

CREATE TABLE `inventory_logs` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `action` varchar(20) NOT NULL,
  `old_quantity` int(11) NOT NULL,
  `new_quantity` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `payment_method`, `payment_status`, `created_at`) VALUES
(1, 1, 124.20, 'pending', 'credit_card', 'pending', '2025-10-07 13:50:07');

-- --------------------------------------------------------

--
-- Table structure for table `order_addresses`
--

CREATE TABLE `order_addresses` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip_code` varchar(20) NOT NULL,
  `country` varchar(100) DEFAULT 'USA',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_addresses`
--

INSERT INTO `order_addresses` (`id`, `order_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `city`, `state`, `zip_code`, `country`, `created_at`) VALUES
(1, 1, 'Admin User', 'admin', 'admin@gmail.com', '09876543213', 'chentharai', 'Karungal', 'kaniya kumari', '629193', 'UK', '2025-10-07 13:50:07');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `feedback_submitted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `feedback_submitted`) VALUES
(1, 1, 3, 1, 35.00, 0),
(2, 1, 6, 1, 80.00, 0);

-- --------------------------------------------------------

--
-- Table structure for table `payment_transactions`
--

CREATE TABLE `payment_transactions` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `error_message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `featured` tinyint(1) DEFAULT 0,
  `average_rating` decimal(3,2) DEFAULT 0.00,
  `stock_quantity` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `category`, `featured`, `average_rating`, `stock_quantity`, `created_at`) VALUES
(1, 'Orange creamy', 'A creamy, cold dessert with a bright, sweet, and tangy citrus flavor, often evoking feelings of freshness and summer.', 30.00, '1759306853_orange.jpg', 'classic', 1, 0.00, 31, '2025-10-01 08:20:53'),
(2, 'Orange', 'An \"orange lolly ice cream\" is a frozen dessert on a stick that combines the characteristics of an orange-flavored ice lolly (a popsicle) with a creamy element, such as ice cream or milk.', 20.00, '1759306980_orangestick.jpg', 'specialty', 0, 0.00, 16, '2025-10-01 08:23:00'),
(3, 'Blueberry creamy', 'A sweet, creamy dessert characterized by its beautiful purple hue and burst of fresh, sweet-tart blueberry flavor from real fruit. It features a smooth, luscious texture with the added depth of fruit.', 35.00, '1759307172_2.jpg', 'classic', 1, 0.00, 23, '2025-10-01 08:26:12'),
(4, 'Vanilla Creamy', 'A classic, frozen dessert featuring a sweet, creamy texture and the distinct, delicate flavor of vanilla, derived from vanilla extract or beans.', 35.00, '1759307675_3.jpg', 'specialty', 0, 0.00, 6, '2025-10-01 08:34:35'),
(5, 'Choclate Creamy', 'A popular frozen dessert made with a base of cream, sugar, and chocolate flavoring, usually from cocoa powder or melted chocolate.', 38.00, '1759307799_4.jpg', 'chocolate', 0, 0.00, 26, '2025-10-01 08:36:39'),
(6, 'Dubai Pistachio Choco Bar', 'A gourmet milk or dark chocolate bar filled with a creamy, sweet pistachio paste (often with tahini for depth) and crunchy, shredded kunafa or kataifi pastry.', 80.00, '1759307892_dubai-pistachio-chocolate-ice-cream-bars.jpg', 'nut', 1, 0.00, 30, '2025-10-01 08:38:12'),
(7, 'Strawberry Creamy', 'A creamy, cold dessert that typically features a pink or light red color and a sweet, fruity flavor from fresh strawberries or strawberry flavoring', 32.00, '1759308119_5.jpg', 'seasonal', 0, 0.00, 63, '2025-10-01 08:41:59'),
(8, 'Regular Choclate Chip', 'A frozen dessert with a creamy base, typically vanilla, infused with small, sweet chocolate chips that provide a delightful contrast of textures and flavors.', 36.00, '1759308234_6.jpg', 'chocolate', 0, 0.00, 4, '2025-10-01 08:43:54'),
(9, 'Mint Choclate Chip', 'A popular ice cream flavor made by blending mint-flavored ice cream with small pieces of chocolate, often resulting in a green-colored dessert.', 28.00, '1759308341_7.jpg', 'chocolate', 0, 0.00, 52, '2025-10-01 08:45:41'),
(10, 'Cookies & Cream', 'A vanilla-based ice cream mixed with crumbled chocolate sandwich cookies, like Oreos, offering a creamy and crunchy texture.', 37.00, '1759308461_8.webp', 'nut', 0, 0.00, 27, '2025-10-01 08:47:41'),
(11, 'Rocky Road', 'A popular American flavor consisting of a chocolate ice cream base with mixed-in marshmallows and nuts (typically almonds or peanuts). It combines sweet, chewy, and crunchy textures into a rich dessert.', 40.00, '1759308586_9.jpg', 'specialty', 0, 0.00, 47, '2025-10-01 08:49:46'),
(12, 'Coffee Icecream', 'A rich, cold dessert that combines the sweet creaminess of ice cream with the distinct bitter, roasted flavor of coffee, often with a hint of caffeine.', 36.00, '1759308750_coffee.webp', 'fruit', 0, 0.00, 32, '2025-10-01 08:52:30'),
(13, 'Coffee with Frappuccino', 'A blended coffee drink made by combining coffee, milk, ice, and coffee ice cream, then blending until smooth.', 50.00, '1759309072_coffee-ice-cream-frappe-frappuccino-3.jpg', 'seasonal', 1, 0.00, 12, '2025-10-01 08:57:52'),
(14, 'Pistachio iceccream', 'Pistachio ice cream is a frozen dessert featuring the distinct, rich, and slightly salty taste of pistachios, often with a pale green color and a creamy texture.', 37.00, '1759309263_11.jpg', 'specialty', 0, 0.00, 21, '2025-10-01 09:01:03'),
(15, 'Caramel Toffee Chunk Icecream', 'A rich, sweet, and creamy frozen dessert featuring the distinctive sweet and slightly bitter flavor of caramel, often swirled with caramel sauce or featuring caramel candy pieces for added texture.', 45.00, '1759323915_12.jpg', 'classic', 1, 0.00, 32, '2025-10-01 13:05:15'),
(16, 'Peanut Butter', 'A food paste made from dry-roasted peanuts, often with added salt, sweeteners, or emulsifiers, and comes in smooth or crunchy varieties.', 46.00, '1759324035_13.jpg', 'nut', 0, 0.00, 22, '2025-10-01 13:07:15'),
(17, 'Blackberry', 'A frozen dessert featuring the distinct, rich, and sweet-tart flavor of blackberries, often infused into a creamy base like vanilla or a custard, and sometimes complemented by other ingredients such as chocolate or chamomile.', 32.00, '1759324128_14.jpg', 'fruit', 1, 0.00, 44, '2025-10-01 13:08:48'),
(18, 'Cherry creamy', 'A creamy dessert flavored with whole, chopped, or pureed cherries, often featuring a blend of sweet and tart tastes.', 38.00, '1759324261_15.jpg', 'fruit', 1, 0.00, 12, '2025-10-01 13:11:01'),
(19, 'Mango', 'Mango Ice Cream is a delightful tropical dessert with a refreshing, rich and fruity flavor. Mango Ice Cream is an quick and easy recipe needing few ingredients.', 34.00, '1759325651_16.jpg', 'fruit', 1, 0.00, 53, '2025-10-01 13:34:11'),
(20, 'Raspberry', 'Creamy raspberry ice cream made from a custard base of egg yolks and cream. This easy recipe is made with fresh or frozen raspberries and uses an ample amount to bring out their tart flavor.', 32.00, '1759326146_17.jpg', 'fruit', 1, 0.00, 5, '2025-10-01 13:42:26'),
(21, 'Lemon creamy', 'A refreshing, tangy, and creamy frozen dessert, often made with fresh lemon juice and zest, sugar, and a dairy base like milk and cream, sometimes including egg yolks for a richer, custard-like texture.', 25.00, '1759326510_18.jpg', 'fruit', 1, 0.00, 12, '2025-10-01 13:48:30'),
(22, 'Banana split', 'An American ice cream-based dessert consisting of a peeled banana cut in half lengthwise, and served with ice cream and sauce between the two pieces.', 150.00, '1759326775_19.jpg', 'nut', 1, 0.00, 29, '2025-10-01 13:52:55'),
(23, 'Malai kulfi', 'Creamy Malai Kufi is a delicious summer treat! Made with simple ingredients, this eggless Indian ice cream is flavored with cardamom, dried milk solids and nuts!', 60.00, '1759327420_20.jpeg', 'nut', 1, 0.00, 39, '2025-10-01 14:03:40'),
(24, 'Mango  kulfi', 'The traditional way to make kulfi involves cooking the milk until it thickens up quite a bit. Then milk solids are added to the kulfi to make it creamier and its then flavored with cardamom, nuts, saffron.', 50.00, '1759327992_21.jpg', 'specialty', 0, 0.00, 58, '2025-10-01 14:13:12'),
(25, 'Rose Kulfi', 'Rose Kulfi is an aromatic, chill bar made by flavouring milk, simmering it to malai consistency and freezing it. Rose Kulfi is a surprise delight dessert for family after weekend lunches and during summer holidays.', 58.00, '1759328261_22.jpg', 'specialty', 0, 0.00, 62, '2025-10-01 14:17:41'),
(26, 'Cardamom Kulfi', 'A dense, creamy, frozen Indian dessert featuring a distinctive sweet, floral, and slightly peppery aroma and flavor from cardamom, often paired with pistachios and saffron.', 45.00, '1759328395_23.jpg', 'classic', 1, 0.00, 43, '2025-10-01 14:19:55'),
(27, 'Pistachio Yummy Nuts Kulfi', 'Made using reduced milk, sweetener, cardamom, and pistachios this thick, creamy, nutty Indian ice cream is a perfect summer treat.', 58.00, '1759328729_24.jpg', 'nut', 0, 0.00, 38, '2025-10-01 14:25:29'),
(28, 'Saffron Kulfi', 'A dense, rich, and creamy Indian frozen dessert infused with the distinct floral and earthy aroma and flavor of saffron (kesar), often complemented by nuts like pistachios and almonds, and other spices such as cardamom.', 80.00, '1759328879_25.jpg', 'seasonal', 0, 0.00, 43, '2025-10-01 14:27:59'),
(29, 'Vanilla family pack', 'A large container of rich, creamy vanilla-flavored frozen dessert designed for sharing with family and friends, offering a classic, indulgent taste that appeals to a wide audience.(750 ml)', 200.00, '1759329337_30.webp', 'specialty', 1, 0.00, 21, '2025-10-01 14:35:37'),
(30, 'Kesar Pista family pack', 'A Kesar Pista family pack ice cream offers a rich, creamy experience with the luxurious, aromatic flavor of saffron (kesar) and the delightful nutty crunch of pistachios (pista).(700ml)', 199.00, '1759329489_29.webp', 'nut', 0, 0.00, 28, '2025-10-01 14:38:09'),
(31, 'Choclate family pack', 'A larger portion of rich, creamy chocolate-flavored frozen dessert, designed for sharing with family and friends, offering a convenient and indulgent treat.', 160.00, '1759329715_28.webp', 'chocolate', 0, 0.00, 18, '2025-10-01 14:41:55'),
(32, 'Butterscotch family pack', 'A generous-sized, indulgent frozen dessert featuring a creamy, rich base with a sweet, buttery flavor and often, caramel swirls or crunchy butterscotch pieces.', 212.00, '1759329832_27.jpg', 'specialty', 1, 0.00, 36, '2025-10-01 14:43:52'),
(33, 'Strawberry family pack', 'A creamy, frozen dessert that captures the fresh, sweet, and slightly tart flavor of ripe strawberries, often containing visible fruit chunks for texture and concentrated bursts of flavor.', 204.00, '1759329959_26.webp', 'fruit', 0, 0.00, 16, '2025-10-01 14:45:59'),
(34, 'Ice cream Gallon', 'A gallon-sized container (approximately 3.78 liters) of ice cream, a large volume of the sweetened frozen dessert primarily intended for commercial use, such as in ice cream shops and restaurants, or for serving large groups and stocking up on favorite flavors.', 572.00, '1759330162_31.webp', 'classic', 0, 0.00, 24, '2025-10-01 14:49:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin User', 'admin@gmail.com', '$2y$10$Z/lAfBvf6DZzNrYcstGDZeOyYQ2LUv5RvZngRgQasz45ilJ8SfTwO', 'admin', '2025-09-27 05:40:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_inventory_logs_product` (`product_id`),
  ADD KEY `idx_inventory_logs_admin` (`admin_id`),
  ADD KEY `idx_inventory_logs_date` (`created_at`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_addresses`
--
ALTER TABLE `order_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_addresses_order` (`order_id`),
  ADD KEY `idx_order_addresses_email` (`email`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_payment_transactions_order` (`order_id`),
  ADD KEY `idx_payment_transactions_status` (`status`),
  ADD KEY `idx_payment_transactions_created` (`created_at`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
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
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_addresses`
--
ALTER TABLE `order_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inventory_logs`
--
ALTER TABLE `inventory_logs`
  ADD CONSTRAINT `inventory_logs_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventory_logs_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_addresses`
--
ALTER TABLE `order_addresses`
  ADD CONSTRAINT `order_addresses_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
  ADD CONSTRAINT `payment_transactions_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
