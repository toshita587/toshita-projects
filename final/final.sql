-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2025 at 02:00 PM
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
-- Database: `final`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `username` varchar(50) NOT NULL,
  `id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`username`, `id`) VALUES
('haniya', 20);

-- --------------------------------------------------------

--
-- Table structure for table `adoption`
--

CREATE TABLE `adoption` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `address` varchar(50) NOT NULL,
  `contact` int(10) NOT NULL,
  `pet` varchar(50) NOT NULL,
  `time` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adoption`
--

INSERT INTO `adoption` (`id`, `name`, `email`, `address`, `contact`, `pet`, `time`) VALUES
(1, 'Toshita patel', 'toshitapatel91@gmail', 'dvsdfv', 124345, 'Cat', '2024-11-22 13:32:00.000000'),
(2, 'Toshita patel', 'toshitapatel91@gmail', 'qw1eer', 124345, 'Small Mammal', '2024-11-20 13:34:00.000000'),
(3, 'Toshita patel', 'toshitapatel91@gmail', 'sdwedeq', 124345, 'Dog, Cat', '2024-11-14 13:35:00.000000'),
(4, 'Toshita patel', 'toshitapatel91@gmail', 'sdwedeq', 1323434, 'Small Mammal, Reptile', '2024-11-24 18:42:00.000000'),
(5, 'fatema', 'gg@dcwejfku', 'cwef', 11, 'Cat', '2024-11-29 13:44:00.000000'),
(6, 'fatema', 'gg@dcwejfku', 'manipur', 11, 'Bird', '2024-11-24 17:40:00.000000'),
(7, 'saima', 'saimamomin@gamil.com', 'manipur', 11, 'Dog, Cat', '2024-12-06 19:42:00.000000'),
(8, 'Toshita patel', 'toshitapatel91@gmail', 'sdwedeq', 1323434, 'Cat', '2024-12-22 22:51:00.000000'),
(9, 'Toshita patel', 'toshitapatel91@gmail', 'qw1eer', 36576, 'Bird, Small Mammal', '2024-12-20 09:00:00.000000'),
(10, 'max', 'max@gmail.com', 'AHMEDA.ABD', 1243456789, 'Cat, Bird', '2024-12-08 12:54:00.000000');

-- --------------------------------------------------------

--
-- Table structure for table `animals`
--

CREATE TABLE `animals` (
  `name` varchar(10) NOT NULL,
  `age` int(10) NOT NULL,
  `type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `image` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `animals`
--

INSERT INTO `animals` (`name`, `age`, `type`, `description`, `image`) VALUES
('rosy', 2, 'Dog', 'dfegw', 0x363734646532356265653736375f7065742e6a7067),
('rosy', 2, 'Bird', 'ygbcdsc', 0x363734653762393739373436315f7065742e6a7067),
('rosy', 2, 'Bird', 'bhghszr', 0x363734653862363036383631665f70686f746f2e6a7067),
('rosy', 2, 'Dog', 'csawea', 0x75706c6f6164732f363734653933613330323836355f70686f746f2e6a7067);

-- --------------------------------------------------------

--
-- Table structure for table `animalsname, age, type, description, image`
--

CREATE TABLE `animalsname, age, type, description, image` (
  `name` varchar(10) NOT NULL,
  `age` int(10) NOT NULL,
  `type` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `image` blob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(40) NOT NULL,
  `contact` int(10) NOT NULL,
  `appointment_time` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `name`, `email`, `contact`, `appointment_time`) VALUES
(1, 'Toshita patel', 'toshitapatel91@gmail.com', 215165, '2024-11-04 13:02:00.000000'),
(4, 'saima', 'saimamomin@gamil.com', 75993465, '2024-11-20 20:02:00.000000'),
(5, 'fatema', 'gg@dcwejfku', 11, '2024-11-16 18:23:00.000000'),
(6, 'saima', 'saimamomin@gamil.com', 11, '2024-12-02 19:44:00.000000'),
(7, 'Toshita patel', 'toshitapatel91@gmail.com', 0, '2024-12-06 22:50:00.000000'),
(8, 'Toshita patel', 'toshitapatel91@gmail.com', 0, '2024-12-05 08:59:00.000000'),
(9, 'fatema', 'fatemamomin@gmail.com', 1234567890, '2024-12-21 10:53:00.000000'),
(10, 'fatema', 'fatemamomin@gmail.com', 1234567890, '2024-12-03 11:46:00.000000'),
(11, 'haniya', 'haniya@gmail.com', 1234567890, '2024-12-22 12:52:00.000000'),
(12, 'toshita', 'toshitapatel91@gmail.com', 2147483647, '2025-07-24 17:24:00.000000');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `message` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `message`) VALUES
(1, 'fatema', 'gg@dcwejfku', 'awsfetgteg'),
(2, 'Toshita patel', 'toshitapatel91@gmail', '9876mfjfyt'),
(3, 'Toshita patel', 'toshitapatel91@gmail', '9876mfjfyt'),
(4, 'Toshita patel', 'toshitapatel91@gmail', 'nbjuygkug'),
(5, 'fatema', 'fatema@gmail', 'hello');

-- --------------------------------------------------------

--
-- Table structure for table `dog_sitter_request`
--

CREATE TABLE `dog_sitter_request` (
  `id` int(2) NOT NULL,
  `name` varchar(20) NOT NULL,
  `phone` int(10) NOT NULL,
  `city` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `service_type` enum('overnight','daycare') NOT NULL,
  `start_date` int(6) NOT NULL,
  `end_date` date NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dog_sitter_request`
--

INSERT INTO `dog_sitter_request` (`id`, `name`, `phone`, `city`, `email`, `service_type`, `start_date`, `end_date`, `message`) VALUES
(1, '0', 97831239, 'udaipur', 'toshitapatel91@gmail.com', 'daycare', 2024, '2024-12-05', 'take care of my pet'),
(2, 'Toshita patel', 97831239, 'udaipur', 'toshitapatel91@gmail.com', 'daycare', 2024, '2024-12-05', 'take care of my pet'),
(3, 'Toshita patel', 97831239, 'udaipur', 'toshitapatel91@gmail.com', 'daycare', 2024, '2024-12-05', 'take care of my pet'),
(4, 'Toshita patel', 97831239, 'udaipur', 'toshitapatel91@gmail.com', 'daycare', 2024, '2024-12-05', 'take care of my pet'),
(5, 'Toshita patel', 97831239, 'udaipur', 'toshitapatel91@gmail.com', 'daycare', 2024, '2024-12-11', 'helo'),
(6, 'Toshita patel', 97831239, 'udaipur', 'toshitapatel91@gmail.com', 'daycare', 2024, '2024-12-15', 'hello'),
(7, 'Toshita patel', 97831239, 'udaipur', 'toshitapatel91@gmail.com', 'daycare', 2024, '2024-12-28', 'cgdhg'),
(8, 'Toshita patel', 97831239, 'udaipur', 'toshitapatel91@gmail.com', 'daycare', 2024, '2024-12-12', 'fgz dnsfb'),
(9, 'fatema', 1234567890, '380001', 'fatema@dcwejfku', 'daycare', 2024, '2024-12-22', 'hello'),
(10, 'TOSHITA', 1234578960, '38001', 'toshitapatel91@gmail.com', 'daycare', 2024, '2024-12-13', 'HI');

-- --------------------------------------------------------

--
-- Table structure for table `reg1`
--

CREATE TABLE `reg1` (
  `email` varchar(40) NOT NULL,
  `password` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reg1`
--

INSERT INTO `reg1` (`email`, `password`) VALUES
('23002501210031@mail.ljku.edu.in', '123'),
('toshitapatel91@gmail.com', '123'),
('toshitapatel91@gmail.com', '123'),
('toshitapatel91@gmail.com', '123'),
('toshitapatel91@gmail.com', '123'),
('bvjhv@gmail.com', '345'),
('toshitapatel91@gmail.com', '123'),
('toshitapatel337@gmail.com', '123456'),
('toshitapatel91@gmail.com', '123'),
('9783165851@gmail.com', '12345'),
('toshitapatel91@gmail.com', '123'),
('toshitapatel91@gmail.com', 'toshita2005'),
('toshitapatel91@gmail.com', '1234'),
('toshitapatel91@gmail.com', '123'),
('23002501210031@mail.ljku.edu.in', '123'),
('23002501210023@gmail.com', '#fatema123'),
('23002501210031@mail.ljku.edu.in', 'fatema'),
('fatema@gmail.com', '#123'),
('toshitapatel91@gmail.com', 'bh');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(2) NOT NULL,
  `username` varchar(20) NOT NULL,
  `review_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `username`, `review_text`) VALUES
(8, 'toshita', 'hello '),
(9, 'toshita', 'hello '),
(10, 'fatema', 'good'),
(11, 'fatema', 'good');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `adoption`
--
ALTER TABLE `adoption`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dog_sitter_request`
--
ALTER TABLE `dog_sitter_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `adoption`
--
ALTER TABLE `adoption`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dog_sitter_request`
--
ALTER TABLE `dog_sitter_request`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
