-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 09, 2024 at 12:05 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onifarm`
--

-- --------------------------------------------------------

--
-- Table structure for table `crops`
--

CREATE TABLE `crops` (
  `crop_id` int(11) NOT NULL,
  `crop_name` varchar(255) NOT NULL,
  `crop_class` varchar(255) NOT NULL,
  `crop_image` varchar(255) NOT NULL,
  `crop_desc` varchar(255) NOT NULL,
  `crop_price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `crops`
--

INSERT INTO `crops` (`crop_id`, `crop_name`, `crop_class`, `crop_image`, `crop_desc`, `crop_price`) VALUES
(94, 'Dragon Fruit', 'B', '66329efa14108_D-Fruit.jpg', 'masarap \r\n', 120),
(95, 'Talong', 'A', '66344c725807c_Eggplant.jpg', 'Nakakadiri kaiinin kahit torta pa yan\r\n', 23),
(96, 'Rambutan', 'A', '663ad41d2e638_Rambutan.jpg', 'Matam es', 120),
(97, 'Mais', 'C', '663ad433e497e_Corn.jpg', 'Matam es din to pre solid', 50),
(99, 'Papaya', '', '663bdc1345e13_Papaya.jpg', '', 80),
(100, 'Lettuce', 'A', '663bdc3d67e68_lettuce.jpg', 'Isang basgsakan, palengke, pede din i tingi\r\n', 120),
(101, 'Grapes', 'B', '663bdcc8b760c_grapes.jpg', 'Matamis, for exportation', 340);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `emp_id` int(11) NOT NULL,
  `emp_name` varchar(255) NOT NULL,
  `emp_contact` bigint(60) NOT NULL,
  `emp_pic` varchar(255) NOT NULL,
  `emp_status` varchar(255) NOT NULL DEFAULT 'un-assigned',
  `weekly_hoursworked` int(11) NOT NULL,
  `monthly_hoursworked` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`emp_id`, `emp_name`, `emp_contact`, `emp_pic`, `emp_status`, `weekly_hoursworked`, `monthly_hoursworked`) VALUES
(2, 'Ailyne', 9887237742, 'ailin.png', 'un-assigned', 65, 24),
(3, 'Randy', 98872655367, 'randi.png', 'assigned', 124, 0),
(7, 'Ronnie Llang', 9777636622, 'ronnel.png', 'un-assigned', 168, 144),
(8, 'Uwa', 9887772233, '6638e5784d142_Papaya.jpg', 'un-assigned', 2, 91),
(10, 'Luwie', 9773662224, 'luwi.png', 'un-assigned', 34, 0),
(11, 'Lester', 9777238947, 'ter.png', 'un-assigned', 98, 0);

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `expense_id` int(11) NOT NULL,
  `nature` varchar(255) NOT NULL,
  `harvest_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `expenditure` int(11) NOT NULL,
  `date_recorded` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`expense_id`, `nature`, `harvest_id`, `task_id`, `expenditure`, `date_recorded`) VALUES
(4, 'Harvest', 12, 0, 2000, '2024-05-08'),
(5, 'Harvest', 0, 0, 5000, '2024-05-08'),
(6, 'Task', 0, 0, 122, '2024-05-08'),
(7, 'Task', 0, 48, 2000, '2024-05-08'),
(8, 'Task', 0, 48, 3000, '2024-05-08'),
(9, 'Task', 0, 48, 200, '2024-05-08'),
(10, 'Task', 0, 48, 200, '2024-05-08'),
(11, 'Task', 0, 48, 6969, '2024-05-08'),
(12, 'Task', 0, 48, 900, '2024-05-08'),
(13, 'Task', 0, 49, 4569, '2024-05-08'),
(14, 'Task', 0, 0, 3400, '2024-05-08'),
(18, 'Harvest', 0, 0, 120000, '2024-05-08'),
(19, 'Harvest', 0, 0, 9000, '2024-05-08'),
(20, 'Harvest', 0, 0, 2333, '2024-05-08'),
(21, 'Harvest', 0, 0, 20000, '2024-05-08'),
(22, 'Harvest', 0, 0, 1500, '2024-05-08'),
(23, 'Harvest', 0, 0, 13000, '2024-05-08'),
(24, 'Harvest', 0, 0, 5000, '2024-05-08'),
(25, 'Harvest', 0, 0, 12000, '2024-05-09'),
(26, 'Harvest', 0, 0, 3000, '2024-05-09'),
(27, 'Harvest', 0, 0, 50000, '2024-05-09'),
(28, 'Harvest', 0, 0, 5000, '2024-05-09'),
(29, 'Harvest', 0, 0, 12000, '2024-05-09'),
(30, 'Harvest', 0, 0, 10000, '2024-05-09'),
(31, 'Harvest', 0, 0, 20000, '2024-05-09'),
(32, 'Task', 0, 0, 20000, '2024-05-09'),
(33, 'Task', 0, 0, 3000, '2024-05-09'),
(34, 'Task', 0, 0, 2333, '2024-05-09'),
(35, 'Task', 0, 0, 1, '2024-05-09'),
(36, 'Task', 0, 0, 1, '2024-05-09'),
(37, 'Task', 0, 0, 1, '2024-05-09'),
(38, 'Task', 0, 55, 12, '2024-05-09'),
(39, 'Task', 0, 56, 23, '2024-05-09'),
(40, 'Task', 0, 56, 23, '2024-05-09'),
(41, 'Task', 0, 0, 25, '2024-05-09'),
(42, 'Task', 0, 0, 25, '2024-05-09'),
(43, 'Task', 0, 0, 25, '2024-05-09');

-- --------------------------------------------------------

--
-- Table structure for table `farmland`
--

CREATE TABLE `farmland` (
  `land_id` int(11) NOT NULL,
  `crop_id` int(11) NOT NULL,
  `land_area` int(11) NOT NULL,
  `plant_date` date DEFAULT NULL,
  `harvest_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `harvests`
--

CREATE TABLE `harvests` (
  `harvest_id` int(11) NOT NULL,
  `land_name` varchar(255) NOT NULL,
  `crop_name` varchar(255) NOT NULL,
  `crop_price` int(11) NOT NULL,
  `total_harvest` int(11) NOT NULL,
  `date_harvested` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lands`
--

CREATE TABLE `lands` (
  `land_id` int(11) NOT NULL,
  `land_name` varchar(255) NOT NULL,
  `land_desc` varchar(255) NOT NULL,
  `land_area` int(11) NOT NULL,
  `have_crop` varchar(255) NOT NULL DEFAULT 'None'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lands`
--

INSERT INTO `lands` (`land_id`, `land_name`, `land_desc`, `land_area`, `have_crop`) VALUES
(20, 'Dragon Fruitan', 'Pinaka maluwang, Dragon fruits\r\n\r\n', 20000, 'None'),
(23, 'Lettuce, Grapes atbp', '', 8000, 'None'),
(24, 'Tabing daan', '', 4500, 'None'),
(25, 'Harap ng maisan', '', 6000, 'None'),
(30, 'Left bungad', 'Left wing, kamatisan baba', 3000, 'None');

-- --------------------------------------------------------

--
-- Table structure for table `registers`
--

CREATE TABLE `registers` (
  `reg_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'no'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registers`
--

INSERT INTO `registers` (`reg_id`, `email`, `password`, `status`) VALUES
(3, 'johnZeya@gmail.com', 'Zeya', 'no'),
(4, 'killjoy@gmail.com', 'alarmbot', 'no'),
(5, 'Omen@gmail.xyz', 'blinding123\r\n', 'no'),
(6, 'is0@clove.gmail.com', 'maricar', 'no');

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `resource_id` int(11) NOT NULL,
  `res_name` varchar(255) NOT NULL,
  `nature` varchar(255) NOT NULL,
  `res_desc` varchar(255) NOT NULL DEFAULT 'No description Added.',
  `quantity` int(11) NOT NULL,
  `unit` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`resource_id`, `res_name`, `nature`, `res_desc`, `quantity`, `unit`) VALUES
(3, 'Natural fertilizer', 'Perishable', 'No desc.', 9, 'pcs.'),
(4, 'Crops Supplement', 'Perishable', 'No desc.', 34, 'kg'),
(8, 'Pala', 'Equipment', 'No desc.', 5, 'pcs.'),
(10, 'Fertilizer', 'Equipment', 'No desc.', 10, 'kg'),
(11, 'Kinaret', 'Equipment', 'Pang putol ng puno', 2, 'pcs.');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `sales_id` int(11) NOT NULL,
  `land_name` varchar(255) NOT NULL,
  `crop_name` varchar(255) NOT NULL,
  `total_harvest` int(11) NOT NULL,
  `date_sold` date NOT NULL DEFAULT current_timestamp(),
  `sales_revenue` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`sales_id`, `land_name`, `crop_name`, `total_harvest`, `date_sold`, `sales_revenue`) VALUES
(1, 'Menards Playground', 'Dragon Fruit (Class A)', 250, '2024-05-08', 300000),
(11, 'Bambino', 'Dragon Fruit', 1200, '2024-05-09', 144000),
(12, '1', 'Maes', 70000, '2024-05-09', 389000);

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `task_id` int(11) NOT NULL,
  `task_title` varchar(255) NOT NULL,
  `task_desc` varchar(255) NOT NULL,
  `task_status` varchar(255) NOT NULL DEFAULT 'to do',
  `task_deadline` datetime(6) NOT NULL,
  `date_started` datetime(6) DEFAULT NULL,
  `rem_time` int(11) NOT NULL,
  `date_done` datetime(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`task_id`, `task_title`, `task_desc`, `task_status`, `task_deadline`, `date_started`, `rem_time`, `date_done`) VALUES
(57, 'Mag ani', '', 'to do', '2024-05-31 12:00:00.000000', NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `task_emp`
--

CREATE TABLE `task_emp` (
  `task_id` int(11) NOT NULL,
  `emp_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task_emp`
--

INSERT INTO `task_emp` (`task_id`, `emp_id`) VALUES
(57, 3);

-- --------------------------------------------------------

--
-- Table structure for table `task_res`
--

CREATE TABLE `task_res` (
  `task_id` int(11) NOT NULL,
  `resource_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `task_res`
--

INSERT INTO `task_res` (`task_id`, `resource_id`, `quantity`) VALUES
(57, 11, 2);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(10) NOT NULL,
  `email` varchar(255) NOT NULL,
  `nickname` varchar(255) NOT NULL,
  `user_pic` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `email`, `nickname`, `user_pic`, `password`) VALUES
(1, 'manager1@gmail.com', 'Joshuia', 'users.jpg', 'manager_01'),
(2, 'joshua@gmail.com', 'Joshua', 'WIN_20230830_21_51_54_Pro.jpg', 'kambeng'),
(3, 'slkjdalsj@gmail.com', 'Joshua', 'IMG_20220301_090210.jpg', 'matabaako1223'),
(4, 'lanwan@gmail.com', 'new registree', 'users.png', 'ishkadush');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `crops`
--
ALTER TABLE `crops`
  ADD PRIMARY KEY (`crop_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`emp_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`expense_id`);

--
-- Indexes for table `farmland`
--
ALTER TABLE `farmland`
  ADD KEY `land_id` (`land_id`),
  ADD KEY `crop_id` (`crop_id`);

--
-- Indexes for table `harvests`
--
ALTER TABLE `harvests`
  ADD PRIMARY KEY (`harvest_id`);

--
-- Indexes for table `lands`
--
ALTER TABLE `lands`
  ADD PRIMARY KEY (`land_id`);

--
-- Indexes for table `registers`
--
ALTER TABLE `registers`
  ADD PRIMARY KEY (`reg_id`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`resource_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`sales_id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`task_id`);

--
-- Indexes for table `task_emp`
--
ALTER TABLE `task_emp`
  ADD KEY `task_id` (`task_id`),
  ADD KEY `emp_id` (`emp_id`);

--
-- Indexes for table `task_res`
--
ALTER TABLE `task_res`
  ADD KEY `task_id` (`task_id`),
  ADD KEY `resource_id` (`resource_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `crops`
--
ALTER TABLE `crops`
  MODIFY `crop_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `emp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `expense_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `harvests`
--
ALTER TABLE `harvests`
  MODIFY `harvest_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `lands`
--
ALTER TABLE `lands`
  MODIFY `land_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `registers`
--
ALTER TABLE `registers`
  MODIFY `reg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `resource_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `sales_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `task_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `farmland`
--
ALTER TABLE `farmland`
  ADD CONSTRAINT `farmland_ibfk_1` FOREIGN KEY (`crop_id`) REFERENCES `crops` (`crop_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `farmland_ibfk_2` FOREIGN KEY (`land_id`) REFERENCES `lands` (`land_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `task_emp`
--
ALTER TABLE `task_emp`
  ADD CONSTRAINT `task_emp_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`task_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `task_emp_ibfk_2` FOREIGN KEY (`emp_id`) REFERENCES `employees` (`emp_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `task_res`
--
ALTER TABLE `task_res`
  ADD CONSTRAINT `task_res_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`task_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `task_res_ibfk_2` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`resource_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
