-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 19, 2026 at 11:22 PM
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
-- Database: `tea_crop_diagnosis`
--

-- --------------------------------------------------------

--
-- Table structure for table `diagnosis`
--

CREATE TABLE `diagnosis` (
  `diagnosis_id` int(11) NOT NULL,
  `image_id` int(11) NOT NULL,
  `disease_id` int(11) NOT NULL,
  `confidence_score` decimal(5,2) NOT NULL,
  `diagnosis_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diagnosis`
--

INSERT INTO `diagnosis` (`diagnosis_id`, `image_id`, `disease_id`, `confidence_score`, `diagnosis_date`) VALUES
(1, 6, 3, 75.21, '2026-07-19 19:54:13'),
(2, 7, 5, 99.99, '2026-07-19 19:55:15'),
(3, 8, 4, 73.37, '2026-07-19 19:56:47'),
(4, 9, 4, 69.13, '2026-07-19 19:57:38'),
(5, 10, 3, 92.61, '2026-07-19 19:58:29'),
(6, 11, 3, 99.76, '2026-07-19 19:59:30'),
(7, 12, 5, 99.99, '2026-07-19 20:00:34'),
(8, 19, 4, 73.37, '2026-07-19 20:11:06'),
(9, 21, 3, 89.14, '2026-07-19 20:14:20'),
(10, 29, 3, 89.14, '2026-07-19 20:23:15'),
(11, 30, 4, 73.37, '2026-07-19 20:23:47'),
(12, 34, 3, 98.47, '2026-07-19 21:01:33'),
(13, 35, 3, 82.33, '2026-07-19 21:03:08'),
(14, 36, 3, 93.51, '2026-07-19 21:04:57'),
(15, 37, 3, 85.74, '2026-07-19 21:05:57'),
(16, 38, 5, 99.74, '2026-07-19 21:08:02'),
(17, 39, 3, 88.64, '2026-07-19 21:10:52');

-- --------------------------------------------------------

--
-- Table structure for table `disease`
--

CREATE TABLE `disease` (
  `disease_id` int(11) NOT NULL,
  `disease_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `disease`
--

INSERT INTO `disease` (`disease_id`, `disease_name`, `description`) VALUES
(1, 'Healthy Leaf', 'The tea leaf is healthy with no signs of disease.'),
(2, 'Red Leaf Spot', 'Fungal infection causing red/brown spots on leaves. Common during humid conditions.'),
(3, 'Brown Blight', 'Fungal disease causing brown lesions on leaves. Can spread quickly in wet weather.'),
(4, 'Gray Light', 'Early stage fungal infection causing gray discoloration on leaf surface.'),
(5, 'healthy', 'Detected by AI');

-- --------------------------------------------------------

--
-- Table structure for table `farmer`
--

CREATE TABLE `farmer` (
  `farmer_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `farmer`
--

INSERT INTO `farmer` (`farmer_id`, `user_id`, `full_name`, `phone`, `location`, `created_at`) VALUES
(1, 1, 'Mitchel Wawira', '0783838383', '', '2026-07-19 19:18:58'),
(2, 2, 'Grace wanjira', '02827337773', 'Kisumu county', '2026-07-19 19:19:34'),
(3, 3, 'Anthony Mwaura', '0738299999', 'Kericho', '2026-07-19 19:20:11'),
(4, 4, 'Hope Wangui', '072727772', 'Kenya, Nairobi City, Nairobi', '2026-07-19 19:20:47'),
(5, 5, 'Jake Jomba', '074545555', 'Kericho', '2026-07-19 19:21:25'),
(6, 6, 'Ashley Kawera', '0706639899', 'Limuru', '2026-07-19 19:22:06'),
(7, 7, 'Alex Maina', '0825730511', 'Busia', '2026-07-19 19:22:50'),
(8, 8, 'Chichi', '0734345444', 'Kitui', '2026-07-19 19:23:35'),
(9, 9, 'Harleen Muli', '0743884545', 'Limuru', '2026-07-19 19:24:33'),
(10, 10, 'Jeniffer Kathooko', '0116154741', 'kinangop', '2026-07-19 19:25:21'),
(11, 11, 'John Mutiso', '07373777777', '', '2026-07-19 19:26:56'),
(12, 12, 'Justus Wathe', '0710807074', '', '2026-07-19 19:27:44'),
(13, 13, 'Anthony Muheria', '079882233', '', '2026-07-19 19:28:42'),
(14, 14, 'Jane Mugure', '0743884555', '', '2026-07-19 20:44:42'),
(15, 15, 'Abigail Mungai', '07899990000', '', '2026-07-19 21:02:41'),
(16, 16, 'John Gachoka', '0799900009', '', '2026-07-19 21:04:27');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `role` varchar(20) DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `fullname`, `email`, `password`, `phone`, `role`, `created_at`) VALUES
(1, 'Mitchel Wawira', 'Wawira@gmail.com', '$2y$10$kRBTP71fywQrSkfzjM/YEusv5DmijvE2EAiXPNmEQFH.kN0ILK2nS', '0783838383', 'user', '2026-07-19 19:18:58'),
(2, 'Grace wanjira', 'Grace@gmail.com', '$2y$10$XhkxAK2xbVa2lhA.eWCpHutcXtgfjldmg6.9W8ElJPXAYbhLmAQPS', '02827337773', 'user', '2026-07-19 19:19:34'),
(3, 'Anthony Mwaura', 'Antony@gmail.com', '$2y$10$5LEwL0p0R6oOrt8NW8JrHO0c3SZRb.TgXyksa7MicdyLImrxwoLka', '0738299999', 'user', '2026-07-19 19:20:11'),
(4, 'Hope Wangui', 'Hope@gmail.com', '$2y$10$VrYSgh1/LDyh5ZONjbVLYO6UCsJX6K.QWCfnnZpm1OrngCdNM3uFK', '072727772', 'user', '2026-07-19 19:20:47'),
(5, 'Jake Jomba', 'Jake@gmail.com', '$2y$10$dJ9PUwbz2NCfHeRionRkwO4/mVj.yRRT5NN.j1b5E0j3m0cV7fcUu', '074545555', 'user', '2026-07-19 19:21:25'),
(6, 'Ashley Kawera', 'Ashley@gmail.com', '$2y$10$mR9TcK9JorN0o4oolomTwOGpGhLkUZOvMNmNFP6ptarf8IPPCZn7O', '0706639899', 'user', '2026-07-19 19:22:06'),
(7, 'Alex Maina', 'Alex@gmail.com', '$2y$10$5kobP1kvBclSIQSmAxV1H.bZ5oKfio6Pm0Yjnl8u6gfLp87W/0EHu', '0825730511', 'user', '2026-07-19 19:22:50'),
(8, 'Chichi', 'Chichi@gmail.com', '$2y$10$k2rVD65eb5UpKBagCXc0oe5PNa5A4E2dkIKZys.KpYRZFM7rB6Pk2', '0734345444', 'user', '2026-07-19 19:23:35'),
(9, 'Harleen Muli', 'Harleen@gmail.com', '$2y$10$K2kipvyOas1oOLyje.OL6.qcD0Wo6EZebhpyk6WTmXqIpkir2Pcay', '0743884545', 'user', '2026-07-19 19:24:33'),
(10, 'Jeniffer Kathooko', 'Jeniffer@gmail.com', '$2y$10$4lVzAjjBkNWNKG3C1scsBOowF5.HrKdL7JoSNioPnbu0U9vkHiDsi', '0116154741', 'user', '2026-07-19 19:25:21'),
(11, 'John Mutiso', 'John@gmail.com', '$2y$10$DkHeyR6zQQ.a7hgId33Bo.ykwjDT9ciAgpfSQbtz9FacAkJBiZHJC', '07373777777', 'user', '2026-07-19 19:26:56'),
(12, 'Justus Wathe', 'Justus@gmail.com', '$2y$10$865QREwVWIf0CclDuUNOKea5cwz..oOMDAME342yZ9Q299AnhF5x6', '0710807074', 'user', '2026-07-19 19:27:44'),
(13, 'Anthony Muheria', 'Muheria@gmail.com', '$2y$10$4FxJb28MdSC6gagJm9qCUuonU9IBhW9S8cpatKJ/xRnFjXgAC7lQ6', '079882233', 'user', '2026-07-19 19:28:42'),
(14, 'Jane Mugure', 'mugure@gmail.com', '$2y$10$nIuVggwwCdYXl6sAT0946OObdn9U2b5kshevfSqzIwGqfIMfClBjq', '0743884555', 'user', '2026-07-19 20:44:42'),
(15, 'Abigail Mungai', 'Abigail@gmail.com', '$2y$10$Xtl/hX5bdwEjL65elps3LOazhtrBv8lr75mEUXQuMkkBAcIBdlfVi', '07899990000', 'user', '2026-07-19 21:02:41'),
(16, 'John Gachoka', 'Gachoka@gmail.com', '$2y$10$Wd/NCFKRMfQJEwmhh2yImOnz5thK6O2trKUz57pGCm/LEXX9kZhSC', '0799900009', 'user', '2026-07-19 21:04:27');

-- --------------------------------------------------------

--
-- Table structure for table `tealeafimage`
--

CREATE TABLE `tealeafimage` (
  `image_id` int(11) NOT NULL,
  `farmer_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tealeafimage`
--

INSERT INTO `tealeafimage` (`image_id`, `farmer_id`, `image_path`, `upload_date`) VALUES
(1, 7, '../uploads/download1.jpg', '2026-07-19 19:32:13'),
(2, 7, '../uploads/download1.jpg', '2026-07-19 19:34:01'),
(3, 7, '../uploads/download1.jpg', '2026-07-19 19:36:09'),
(4, 7, '../uploads/download1.jpg', '2026-07-19 19:42:09'),
(5, 9, '../uploads/download1.jpg', '2026-07-19 19:46:00'),
(6, 9, '../uploads/download2.jpg', '2026-07-19 19:53:07'),
(7, 8, '../uploads/download5.jpg', '2026-07-19 19:54:58'),
(8, 2, '../uploads/gray_blight_00050.jpg', '2026-07-19 19:55:46'),
(9, 4, '../uploads/download4.jpg', '2026-07-19 19:57:20'),
(10, 5, '../uploads/image5.jpeg', '2026-07-19 19:58:12'),
(11, 10, '../uploads/download1.jpg', '2026-07-19 19:59:12'),
(12, 3, '../uploads/download5.jpg', '2026-07-19 20:00:14'),
(13, 3, '../uploads/images (6).jpg', '2026-07-19 20:07:44'),
(14, 3, '../uploads/images (4).jpg', '2026-07-19 20:08:21'),
(15, 3, '../uploads/images (5).jpg', '2026-07-19 20:08:51'),
(16, 3, '../uploads/images (3).jpg', '2026-07-19 20:09:19'),
(17, 3, '../uploads/images (8).jpg', '2026-07-19 20:09:51'),
(18, 3, '../uploads/images (18).jpg', '2026-07-19 20:10:17'),
(19, 3, '../uploads/gray_blight_00050.jpg', '2026-07-19 20:10:48'),
(20, 5, '../uploads/images (25).jpg', '2026-07-19 20:12:47'),
(21, 5, '../uploads/images.jpg', '2026-07-19 20:14:07'),
(22, 12, '../uploads/images (32).jpg', '2026-07-19 20:17:06'),
(23, 12, '../uploads/images (33).jpg', '2026-07-19 20:20:26'),
(24, 12, '../uploads/images (34).jpg', '2026-07-19 20:20:50'),
(25, 12, '../uploads/images (35).jpg', '2026-07-19 20:21:25'),
(26, 12, '../uploads/images (36).jpg', '2026-07-19 20:21:50'),
(27, 12, '../uploads/images (37).jpg', '2026-07-19 20:22:16'),
(28, 12, '../uploads/images (38).jpg', '2026-07-19 20:22:41'),
(29, 12, '../uploads/images.jpg', '2026-07-19 20:23:02'),
(30, 12, '../uploads/gray_blight_00050.jpg', '2026-07-19 20:23:34'),
(31, 14, '../uploads/dnd (1).jpg', '2026-07-19 20:45:17'),
(32, 14, '../uploads/dnd (3).jpg', '2026-07-19 20:45:43'),
(33, 14, '../uploads/dnd (4).jpg', '2026-07-19 20:46:10'),
(34, 14, '../uploads/bnp.jpg', '2026-07-19 21:01:19'),
(35, 15, '../uploads/bnp3.jpg', '2026-07-19 21:02:55'),
(36, 16, '../uploads/bnp2.jpg', '2026-07-19 21:04:43'),
(37, 16, '../uploads/bnp4.jpg', '2026-07-19 21:05:43'),
(38, 16, '../uploads/bnp5.jpg', '2026-07-19 21:07:47'),
(39, 16, '../uploads/bnp6.jpg', '2026-07-19 21:10:38');

-- --------------------------------------------------------

--
-- Table structure for table `treatment`
--

CREATE TABLE `treatment` (
  `treatment_id` int(11) NOT NULL,
  `disease_id` int(11) NOT NULL,
  `treatment_description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `treatment`
--

INSERT INTO `treatment` (`treatment_id`, `disease_id`, `treatment_description`) VALUES
(1, 1, 'No treatment needed. The plant is healthy. Continue regular monitoring.'),
(2, 2, 'Apply copper-based fungicide. Remove and destroy affected leaves. Improve air circulation around plants.'),
(3, 3, 'Apply appropriate fungicide. Remove infected leaves. Ensure proper drainage. Avoid overhead watering.'),
(4, 4, 'Remove affected leaves immediately. Monitor for progression. Apply preventive fungicide if needed.'),
(5, 5, 'No specific treatment available. Please consult an agricultural expert.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `diagnosis`
--
ALTER TABLE `diagnosis`
  ADD PRIMARY KEY (`diagnosis_id`),
  ADD KEY `image_id` (`image_id`),
  ADD KEY `disease_id` (`disease_id`);

--
-- Indexes for table `disease`
--
ALTER TABLE `disease`
  ADD PRIMARY KEY (`disease_id`);

--
-- Indexes for table `farmer`
--
ALTER TABLE `farmer`
  ADD PRIMARY KEY (`farmer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tealeafimage`
--
ALTER TABLE `tealeafimage`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `farmer_id` (`farmer_id`);

--
-- Indexes for table `treatment`
--
ALTER TABLE `treatment`
  ADD PRIMARY KEY (`treatment_id`),
  ADD KEY `disease_id` (`disease_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `diagnosis`
--
ALTER TABLE `diagnosis`
  MODIFY `diagnosis_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `disease`
--
ALTER TABLE `disease`
  MODIFY `disease_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `farmer`
--
ALTER TABLE `farmer`
  MODIFY `farmer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tealeafimage`
--
ALTER TABLE `tealeafimage`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `treatment`
--
ALTER TABLE `treatment`
  MODIFY `treatment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `diagnosis`
--
ALTER TABLE `diagnosis`
  ADD CONSTRAINT `diagnosis_ibfk_1` FOREIGN KEY (`image_id`) REFERENCES `tealeafimage` (`image_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `diagnosis_ibfk_2` FOREIGN KEY (`disease_id`) REFERENCES `disease` (`disease_id`) ON DELETE CASCADE;

--
-- Constraints for table `farmer`
--
ALTER TABLE `farmer`
  ADD CONSTRAINT `farmer_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `register` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tealeafimage`
--
ALTER TABLE `tealeafimage`
  ADD CONSTRAINT `tealeafimage_ibfk_1` FOREIGN KEY (`farmer_id`) REFERENCES `farmer` (`farmer_id`) ON DELETE CASCADE;

--
-- Constraints for table `treatment`
--
ALTER TABLE `treatment`
  ADD CONSTRAINT `treatment_ibfk_1` FOREIGN KEY (`disease_id`) REFERENCES `disease` (`disease_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
