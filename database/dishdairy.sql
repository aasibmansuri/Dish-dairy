-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 05:31 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dishdairy`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `catogary` text NOT NULL,
  `description` text NOT NULL,
  `blogimage` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `catogary`, `description`, `blogimage`, `date`, `email`) VALUES
(1, 'testing blog', 'burger', 'this is delicusis burger', './blog-image/slider1.png', '2025-09-30', 'test1@123'),
(2, 'soup', 'soup', 'thiss is soup\r\n', './blog-image/slider2.png', '2025-09-30', 'test1@123'),
(3, 'veg pulav', 'Veg', 'this is veg pulav', './blog-image/slider3.png', '2025-09-30', 'test1@123'),
(4, 'pulao', 'Veg', 'this is veg pulav from aasib', './blog-image/new-blogimage/image.png', '2025-09-30', 'mansuriaasib48@gmail.com'),
(5, 'burger', 'burger', 'this is bufrger from aasib', './blog-image/new-blogimage/burger1.jpeg', '2025-09-30', 'mansuriaasib48@gmail.com'),
(6, 'soupppp', 'soup', 'this is soup from aasib', './blog-image/new-blogimage/kiran adhar.jpg', '2025-09-30', 'mansuriaasib48@gmail.com'),
(7, 'Sandwich', 'sandwich', 'this is tosted sandwich , which is made of full of delisious test', './blog-image/snadwich22.jpeg', '2025-09-30', 'mansuriaasib48@gmail.com'),
(8, 'pulav', 'Veg', 'this is pulav', './blog-image/pulav1.jpeg', '2025-10-01', 'shahnawaz@123'),
(10, 'chole bhature', 'Veg', 'this is my favourite blog', './blog-image/chole.jpeg', '2025-10-02', 'sijan@123'),
(11, 'tttttt', 'burger', 'dde', './blog-image/generated-image.png', '2025-10-03', 'mansuriaasib48@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` text NOT NULL,
  `lastname` text NOT NULL,
  `email` varchar(25) NOT NULL,
  `password` varchar(20) NOT NULL,
  `profileimage` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `password`, `profileimage`) VALUES
(1, 'aasib', 'mansuri', 'mansuriaasib48@gmail.com', '123', './uploaded-Image/user-newIamge/image.png'),
(2, 'aasib', '2', 'test1@123', '1234', './uploaded-image/pasport size .jpg'),
(3, 'shahnawaz', 'bheda', 'shahnawaz@123', 'shah123', './uploaded-image/shahnawazbheda.jpeg'),
(4, 'sijan', 'dodiya', 'sijan@123', 'sijan', './uploaded-Image/user-newIamge/Screenshot 2025-10-01 152117.png'),
(5, 'anis', 'kaida', 'anis@123', 'anis', './uploaded-image/Screenshot 2025-10-01 152247.png'),
(7, 'hemil', 'lathigara', 'hemil@lathi.com', '123', './uploaded-image/soup3.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `catogary` text NOT NULL,
  `description` text NOT NULL,
  `blogtitle` text NOT NULL,
  `blogimage` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `catogary`, `description`, `blogtitle`, `blogimage`, `email`) VALUES
(2, 'burger', 'this is bufrger from aasib', 'burger', '0', 'test@gmail.com'),
(6, 'burger', 'this is delicusis burger', 'testing blog', './blog-image/slider1.png', 'sijan@123'),
(7, 'Veg', 'this is veg pulav', 'veg pulav', './blog-image/slider3.png', 'sijan@123'),
(9, 'Veg', 'this is veg pulav from aasib', 'pulav', './blog-image/pulav1.jpeg', 'sijan@123'),
(19, 'burger', 'this is delicusis burger', 'testing blog', './blog-image/slider1.png', 'mansuriaasib48@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`,`email`),
  ADD KEY `useremail` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `useremail` FOREIGN KEY (`email`) REFERENCES `users` (`email`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
