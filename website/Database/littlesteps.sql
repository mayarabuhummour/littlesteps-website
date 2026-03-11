-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2024 at 04:08 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `littlesteps`
--

-- --------------------------------------------------------

--
-- Table structure for table `balloons`
--

CREATE TABLE `balloons` (
  `id` int(11) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_desc` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `balloons`
--

INSERT INTO `balloons` (`id`, `product_name`, `product_desc`, `product_image`, `product_price`) VALUES
(13, 'Giraffe baby girl balloon decorations', 'Giraffes have been seen always as a symbol of love, strength, and compassion! Giraffes baby celebrations are a fun, unique way to welcome your little one', 'https://i.pinimg.com/564x/06/55/b2/0655b264859e3f2c33d933e87645574f.jpg', 60),
(14, 'Golden Green Oh Baby Elegance Balloon Set', 'Elevate your celebration with our Golden Green Oh Baby Elegance Balloon Set. This enchanting set features a delightful combination of gold and green balloons, creating a sophisticated and vibrant atmosphere.', 'https://i.pinimg.com/564x/40/a1/1e/40a11e68b3467152a4c1a68464a743cd.jpg', 80),
(15, 'Teddy Tale Balloon Set', 'A sweet ensemble of brown, baby blue, and white balloons adorned with charming teddy bears, creating an adorable and dreamy atmosphere for your newborns celebration', 'https://i.pinimg.com/564x/40/19/0d/40190d11abfa556b305462f3887f6dd4.jpg', 120),
(16, 'Blossom Bliss Celebration Set', 'Welcome your little one with the enchanting elegance of our Blossom Bliss Celebration Set, adorned in shades of pink and gold, accentuated with delicate flowers. Transform any space into a whimsical wonderland for your newborn joyous arrival.', 'https://i.pinimg.com/564x/dc/5e/4a/dc5e4ac546c7213f58ec4949db584a34.jpg', 150),
(17, 'Enchanting Meadow Bloom Celebration Set', 'Welcome your little one with the gentle elegance of our Enchanting Meadow Bloom Celebration Set. Featuring a delightful blend of beige, gold, and green balloons, adorned with a (We Can Barely Wait) sign and blooming flowers, it\'s a whimsical way to celebr', 'https://i.pinimg.com/564x/12/03/dc/1203dc1a8ce26bae7f146823b98601b9.jpg', 95),
(18, 'Blue Balloon Arch Kit', 'Create a serene atmosphere for celebrating the arrival of a newborn with our \"Heavenly Harmony\" Blue Balloon Arch Kit. This enchanting set features a blend of pastel blue, sand white, and soft gray latex balloons, bringing a touch of elegance to your baby', 'https://img.kwcdn.com/product/Fancyalgo/VirtualModelMatting/ff6598a724b1bd2a636e18d78064b79e.jpg?imageView2/2/w/800/q/70/format/webp', 100);

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_price` int(11) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `product_name`, `product_price`, `product_image`, `product_quantity`, `name`) VALUES
(15, 'Enchanting', 95, 'https://i.pinimg.com/564x/12/03/dc/1203dc1a8ce26bae7f146823b98601b9.jpg', 1, 'lamarabuhummour'),
(16, 'Teddy', 120, 'https://i.pinimg.com/564x/40/19/0d/40190d11abfa556b305462f3887f6dd4.jpg', 1, 'lamarabuhummour'),
(17, 'Sapphire', 50, 'https://i.pinimg.com/564x/92/20/46/922046384aec9e4bfc563e354424a906.jpg', 2, 'lamarabuhummour'),
(20, 'Sweet', 60, 'https://i.pinimg.com/564x/87/5d/6e/875d6e468e254337536476b050f81864.jpg', 3, 'rana'),
(25, 'Precious', 40, 'https://i.pinimg.com/564x/d2/57/0d/d2570df5e9f83045ef1ec11f53dc11e5.jpg', 1, 'Lamoora');

-- --------------------------------------------------------

--
-- Table structure for table `choclates`
--

CREATE TABLE `choclates` (
  `id` int(11) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_desc` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `choclates`
--

INSERT INTO `choclates` (`id`, `product_name`, `product_desc`, `product_image`, `product_price`) VALUES
(3, 'Blossom Delights', 'Blossom Delights are a sweet symphony of joy, featuring vibrant and colorful chocolates adorned with delicate edible flowers. ', 'https://i.pinimg.com/564x/ce/e8/f4/cee8f4cee6924990e99a0ca5dd631fdc.jpg', 65),
(4, 'Little Bundle of Joy Delights', 'Welcome the newest member of your family with our Little Bundle of Joy Delights collection. These sweet and charming baby boy chocolates are adorned with adorable blue and white designs, featuring delicate footsteps, playful balloons, and tiny baby clothe', 'https://i.pinimg.com/564x/96/f4/fd/96f4fdc371bc214c45e5a3fe27bd9f64.jpg', 50),
(5, 'Sweet Blossoms Delight', 'Indulge in the enchanting world of Sweet Blossoms Delight, a delightful collection of baby pink chocolates designed for the little princess in your life. ', 'https://i.pinimg.com/564x/87/5d/6e/875d6e468e254337536476b050f81864.jpg', 60),
(6, 'Royal Blue Bliss', 'Our Royal Blue Bliss chocolates are a delightful treat fit for a little prince. Indulge in the rich, creamy goodness of fine chocolate, elegantly wrapped in baby blue hues, and crowned with sweetness.', 'https://i.pinimg.com/564x/1f/30/8c/1f308ce6badb997dcd30ea60b9616f46.jpg', 70),
(7, 'Garden Whispers', 'Garden Whispers presents a delightful collection of chocolates designed for your baby girl. Experience the enchantment of green and pink chocolates, gracefully adorned with edible flowers. ', 'https://i.pinimg.com/564x/11/34/bb/1134bb4dccaa4d70689521202402d7da.jpg', 75),
(8, 'Moonlit Menagerie Marvels', 'Immerse yourself in the whimsical world of Moonlit Menagerie Marvels, a delightful assortment of baby boy chocolates adorned with enchanting designs featuring playful elephants, giraffes, and a radiant moon. ', 'https://i.pinimg.com/564x/b9/dd/94/b9dd94d4a050dca4c8353694f49f0c38.jpg', 85);

-- --------------------------------------------------------

--
-- Table structure for table `souvenirs`
--

CREATE TABLE `souvenirs` (
  `id` int(11) NOT NULL,
  `product_name` varchar(50) NOT NULL,
  `product_desc` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `souvenirs`
--

INSERT INTO `souvenirs` (`id`, `product_name`, `product_desc`, `product_image`, `product_price`) VALUES
(1, 'Celestial Blue Confections', 'Introducing Celestial Blue Confections, a splendid souvenir that transcends the ordinary. Encased in an enchanting circular box, divided into four sections, this delightful creation unveils a symphony of heavenly flavors (20 pieces).', 'https://i.pinimg.com/564x/7b/8d/e2/7b8de2904c3ac3637785ed841798dbc4.jpg', 40),
(2, 'Rosy Blossom Elegance Candles', 'Unveil the charm of Rosy Blossom Elegance Candles, a collection that epitomizes sophistication and grace. Adorned in gentle hues of pink, each candle is a symbol of refined beauty (30 pieces).', 'https://i.pinimg.com/564x/86/7d/b1/867db1b7036725f4cce35ad308f790bb.jpg', 30),
(3, 'Sapphire Serenity Crystal Perfume', 'Indulge in the luxurious aura of Sapphire Serenity Crystal Perfume. This exquisite fragrance is encapsulated within a crystal-clear bottle, adorned with captivating blue decorations (10 pieces).', 'https://i.pinimg.com/564x/92/20/46/922046384aec9e4bfc563e354424a906.jpg', 50),
(5, ' Sweet Baby Blossom Gift Set', ' Celebrate the arrival of a precious little one with our Sweet Baby Blossom Gift Set. This delightful ensemble combines the tenderness of baby lotions, the sweetness of artisanal chocolates, and charming room decorations (45 pieces).', 'https://i.pinimg.com/564x/1c/53/e2/1c53e2d7355842d2cd718058d5512a1a.jpg', 110),
(7, 'Little Explorer Masbaha Set', 'Embark on a journey of joy and discovery with our Little Explorer Masbaha Decor Set. This set combines decorations with a traditional touch. The highlight is a beautifully crafted masbaha, adding a touch of cultural charm to the room (15 pieces).', 'https://i.pinimg.com/564x/eb/82/f3/eb82f34301d2881ef98b946759283bb5.jpg', 25),
(8, 'Precious Beginnings Gift Cradle', 'Our Precious Beginnings Gift Cradle is a harmonious blend of elegance and sentimentality. This exquisite cradle-shaped gift box is adorned with intricate details and pastel hues, embodying the joy and tenderness of welcoming a new life (10 pieces).', 'https://i.pinimg.com/564x/d2/57/0d/d2570df5e9f83045ef1ec11f53dc11e5.jpg', 40);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `ID` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `confirmpassword` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`ID`, `name`, `email`, `password`, `confirmpassword`) VALUES
(5, 'Mayar Abu Hummour', 'mayar.auhummour@yahoo.com', 'mayar123', 'mayar123'),
(42, 'Lamar', 'mayar.auhummour@yahoo.com', '123', '123'),
(43, 'Rana', 'rana.alamayreh@yahoo.com', 'rana2002', 'rana2002'),
(44, 'jude', 'judeabuhummour@gmail.com', '1234', '1234'),
(45, 'wasfi', 'wasfi.hmor@yahoo.com', '123', '123'),
(46, 'wasfi123', 'wasfi.hmor@yahoo.com', '123', '123'),
(47, 'Mayar Abu Hummour', 'mayar.auhummour@yahoo.com', '123', '123'),
(48, 'asma', 'asma@yahoo.com', '12345', '12345'),
(49, 'User Comm', 'mayar.auhummour@yahoo.com', '123', '123'),
(50, 'meme', 'majdamayreh@yahoo.com', 'majd', 'majd'),
(51, 'najd', 'najd.r@yahoo.com', '1567', '1567'),
(52, 'Lujain', 'lujain.abuhummour@yahoo.com', 'lujain', 'lujain'),
(53, 'rita', 'rita@gmail.com', 'rita', 'rita'),
(55, 'rana', 'rana1234@yahoo.com', '123', '123'),
(56, 'Lamoora', 'lamar.abuhummour@yahoo.com', '234', '234');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `balloons`
--
ALTER TABLE `balloons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `choclates`
--
ALTER TABLE `choclates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `souvenirs`
--
ALTER TABLE `souvenirs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `balloons`
--
ALTER TABLE `balloons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `choclates`
--
ALTER TABLE `choclates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `souvenirs`
--
ALTER TABLE `souvenirs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
