-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 04, 2025 at 09:58 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `campus_vehicle_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `log_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `action_time` datetime NOT NULL,
  `details` text,
  PRIMARY KEY (`log_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`log_id`, `user_id`, `action`, `action_time`, `details`) VALUES
(1, 1, 'Login', '2025-11-20 08:00:00', 'User logged in'),
(2, 2, 'Booked a seat', '2025-11-20 08:20:00', 'Booking ID 1'),
(3, 3, 'Cancelled booking', '2025-11-20 09:10:00', 'Booking ID 4'),
(4, 4, 'Viewed schedule', '2025-11-20 10:05:00', 'Schedule ID 2'),
(5, 5, 'Updated profile', '2025-11-20 11:45:00', 'Changed phone number'),
(6, 6, 'Added route', '2025-11-20 12:30:00', 'Route ID 3'),
(7, 7, 'Added bus', '2025-11-20 13:10:00', 'Bus ID 5'),
(8, 8, 'Checked bookings', '2025-11-20 14:50:00', 'Viewed booking list'),
(9, 9, 'Viewed stops', '2025-11-20 15:25:00', 'Route ID 4'),
(10, 10, 'Logged out', '2025-11-20 16:00:00', 'User successfully logged out');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `booking_id` int NOT NULL AUTO_INCREMENT,
  `schedule_id` int NOT NULL,
  `user_id` int NOT NULL,
  `payment_id` int DEFAULT NULL,
  `booking_time` datetime NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  PRIMARY KEY (`booking_id`),
  KEY `user_id` (`user_id`),
  KEY `payment_id` (`payment_id`),
  KEY `fk_booking_schedule` (`schedule_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `schedule_id`, `user_id`, `payment_id`, `booking_time`, `status`) VALUES
(1, 1, 1, NULL, '2025-11-20 08:15:00', 'confirmed'),
(2, 1, 2, NULL, '2025-11-20 08:18:00', 'pending'),
(3, 2, 3, NULL, '2025-11-20 09:05:00', 'confirmed'),
(4, 3, 4, NULL, '2025-11-20 07:45:00', 'cancelled'),
(5, 4, 5, NULL, '2025-11-20 12:10:00', 'confirmed'),
(6, 5, 6, NULL, '2025-11-20 16:55:00', 'confirmed'),
(7, 6, 7, NULL, '2025-11-20 13:40:00', 'pending'),
(8, 7, 8, NULL, '2025-11-20 08:35:00', 'confirmed'),
(9, 8, 9, NULL, '2025-11-20 15:15:00', 'confirmed'),
(10, 9, 10, NULL, '2025-11-20 17:50:00', 'pending');

--
-- Triggers `bookings`
--
DROP TRIGGER IF EXISTS `trg_booking_insert`;
DELIMITER $$
CREATE TRIGGER `trg_booking_insert` AFTER INSERT ON `bookings` FOR EACH ROW INSERT INTO Audit_Logs (user_id, action, action_time, details)
VALUES (NEW.user_id, 'New Booking Created', NOW(),
        CONCAT('Booking ID: ', NEW.booking_id))
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `buses`
--

DROP TABLE IF EXISTS `buses`;
CREATE TABLE IF NOT EXISTS `buses` (
  `bus_id` int NOT NULL AUTO_INCREMENT,
  `reg_no` varchar(50) NOT NULL,
  `model` varchar(100) NOT NULL,
  `status` enum('active','inactive','maintenance') DEFAULT 'active',
  PRIMARY KEY (`bus_id`),
  UNIQUE KEY `reg_no` (`reg_no`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `buses`
--

INSERT INTO `buses` (`bus_id`, `reg_no`, `model`, `status`) VALUES
(1, 'BUS-101', 'Toyota Coaster', 'active'),
(2, 'BUS-102', 'Hino Express', 'active'),
(3, 'BUS-103', 'Suzuki APV', 'inactive'),
(4, 'BUS-104', 'Hiace Van', 'active'),
(5, 'BUS-105', 'Hino RN', 'maintenance'),
(6, 'BUS-106', 'Toyota Hiace', 'active'),
(7, 'BUS-107', 'Hyundai County', 'inactive'),
(8, 'BUS-108', 'Coaster Mini', 'active'),
(9, 'BUS-109', 'Daewoo Van', 'active'),
(10, 'BUS-110', 'Hino Prime', 'maintenance');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `booking_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('paid','unpaid','refunded') DEFAULT 'unpaid',
  PRIMARY KEY (`payment_id`),
  KEY `booking_id` (`booking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `booking_id`, `amount`, `status`) VALUES
(1, 1, 100.00, 'paid'),
(2, 2, 100.00, 'unpaid'),
(3, 3, 120.00, 'paid'),
(4, 4, 90.00, 'unpaid'),
(5, 5, 100.00, 'paid'),
(6, 6, 110.00, 'paid'),
(7, 7, 100.00, 'unpaid'),
(8, 8, 120.00, 'paid'),
(9, 9, 130.00, 'paid'),
(10, 10, 100.00, 'unpaid');

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

DROP TABLE IF EXISTS `routes`;
CREATE TABLE IF NOT EXISTS `routes` (
  `route_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `origin` varchar(100) NOT NULL,
  `destination` varchar(100) NOT NULL,
  `description` text,
  PRIMARY KEY (`route_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `routes`
--

INSERT INTO `routes` (`route_id`, `name`, `origin`, `destination`, `description`) VALUES
(1, 'Campus Loop', 'Gate A', 'Gate A', 'Circular campus route'),
(2, 'City Shuttle', 'Campus', 'City Center', 'Daily shuttle service'),
(3, 'Hostel Route', 'Hostel Gate', 'Main Building', 'Hostel transport'),
(4, 'Library Route', 'Gate B', 'Library', 'Route for library access'),
(5, 'Sports Route', 'Ground', 'Sports Complex', 'Evening transport'),
(6, 'Faculty Loop', 'Admin Block', 'Academic Block', 'Faculty transportation'),
(7, 'Morning Shuttle', 'Gate A', 'Academic Area', 'Morning classes route'),
(8, 'Evening Shuttle', 'Academic Area', 'Gate A', 'Evening return route'),
(9, 'Parking Shuttle', 'Parking Lot', 'Campus', 'Parking transport'),
(10, 'City Return', 'City Center', 'Campus', 'Return shuttle service'),
(11, '', 'Block B', 'Block C', NULL),
(12, '', 'Block A', 'Block B', 'FSM to EE');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

DROP TABLE IF EXISTS `schedules`;
CREATE TABLE IF NOT EXISTS `schedules` (
  `schedule_id` int NOT NULL AUTO_INCREMENT,
  `route_id` int NOT NULL,
  `bus_id` int NOT NULL,
  `departure_datetime` datetime NOT NULL,
  `arrival_datetime` datetime NOT NULL,
  `status` enum('scheduled','cancelled','completed') DEFAULT 'scheduled',
  PRIMARY KEY (`schedule_id`),
  KEY `route_id` (`route_id`),
  KEY `fk_schedule_bus` (`bus_id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`schedule_id`, `route_id`, `bus_id`, `departure_datetime`, `arrival_datetime`, `status`) VALUES
(1, 1, 1, '2025-12-01 08:00:00', '2025-12-01 08:20:00', 'scheduled'),
(2, 1, 2, '2025-12-01 09:00:00', '2025-12-01 09:20:00', 'scheduled'),
(3, 2, 3, '2025-12-01 10:00:00', '2025-12-01 11:00:00', 'scheduled'),
(4, 3, 4, '2025-12-01 07:30:00', '2025-12-01 07:50:00', 'scheduled'),
(5, 4, 5, '2025-12-01 12:00:00', '2025-12-01 12:10:00', 'scheduled'),
(6, 5, 6, '2025-12-01 17:00:00', '2025-12-01 17:10:00', 'scheduled'),
(7, 6, 7, '2025-12-01 13:00:00', '2025-12-01 13:25:00', 'scheduled'),
(8, 7, 8, '2025-12-01 08:30:00', '2025-12-01 08:45:00', 'scheduled'),
(9, 8, 9, '2025-12-01 15:00:00', '2025-12-01 15:20:00', 'scheduled'),
(10, 9, 10, '2025-12-01 18:00:00', '2025-12-01 18:15:00', 'scheduled'),
(11, 1, 1, '2025-12-04 03:15:00', '2025-12-04 03:30:00', 'scheduled');

--
-- Triggers `schedules`
--
DROP TRIGGER IF EXISTS `trg_schedule_update`;
DELIMITER $$
CREATE TRIGGER `trg_schedule_update` AFTER UPDATE ON `schedules` FOR EACH ROW INSERT INTO Audit_Logs (user_id, action, action_time, details)
VALUES (NULL, 'Schedule Updated', NOW(),
        CONCAT('Schedule ID: ', NEW.schedule_id))
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `schedule_overview`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `schedule_overview`;
CREATE TABLE IF NOT EXISTS `schedule_overview` (
`arrival_datetime` datetime
,`bus_reg_no` varchar(50)
,`departure_datetime` datetime
,`route_name` varchar(100)
,`schedule_id` int
,`status` enum('scheduled','cancelled','completed')
);

-- --------------------------------------------------------

--
-- Table structure for table `stops`
--

DROP TABLE IF EXISTS `stops`;
CREATE TABLE IF NOT EXISTS `stops` (
  `stop_id` int NOT NULL AUTO_INCREMENT,
  `route_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`stop_id`),
  KEY `fk_stop_route` (`route_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `stops`
--

INSERT INTO `stops` (`stop_id`, `route_id`, `name`) VALUES
(1, 1, 'Gate A'),
(2, 1, 'Gate B'),
(3, 1, 'Admin Block'),
(4, 2, 'Campus'),
(5, 2, 'City Center'),
(6, 3, 'Hostel Gate'),
(7, 3, 'Main Building'),
(8, 4, 'Gate B'),
(9, 4, 'Library'),
(10, 5, 'Sports Complex'),
(11, 0, 'CS ground'),
(12, 11, 'CS ground');

-- --------------------------------------------------------

--
-- Stand-in structure for view `student_booking_view`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `student_booking_view`;
CREATE TABLE IF NOT EXISTS `student_booking_view` (
`booking_id` int
,`departure_datetime` datetime
,`route` varchar(100)
,`student_name` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL,
  `role` enum('student','admin') NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`, `phone`, `department`) VALUES
(1, 'Abdullah Ali', 'abdullah@fast.edu.pk', 'pass1', 'student', '03001234567', 'EE'),
(2, 'Hamza Khan', 'hamza@fast.edu.pk', 'pass2', 'student', '03001230001', 'CS'),
(3, 'Ahmed Raza', 'ahmed@fast.edu.pk', 'pass3', 'student', '03001111222', 'BBA'),
(4, 'Sara Malik', 'sara@fast.edu.pk', 'pass4', 'student', '03005556677', 'EE'),
(5, 'Zain Ali', 'zain@fast.edu.pk', 'pass5', 'student', '03002223344', 'CE'),
(6, 'Admin User', 'admin1@fast.edu.pk', 'admin1', 'admin', '03009998888', 'Admin'),
(7, 'Support Staff', 'support@fast.edu.pk', 'pass6', 'admin', '03004445566', 'Transport'),
(8, 'Hina Tariq', 'hina@fast.edu.pk', 'pass7', 'student', '03007778899', 'SE'),
(9, 'Bilal Ahmed', 'bilal@fast.edu.pk', 'pass8', 'student', '03006667788', 'CS'),
(10, 'Maria Khan', 'maria@fast.edu.pk', 'pass9', 'student', '03001001001', 'EE'),
(11, 'Abdullah Ali', 'admin@mail.com', 'codeastro.com', 'admin', '03145559604', 'EE'),
(12, 'Zain', 'Student@mail.com', 'codeastro.com', 'student', '054634345545', 'EE');

-- --------------------------------------------------------

--
-- Structure for view `schedule_overview`
--
DROP TABLE IF EXISTS `schedule_overview`;

DROP VIEW IF EXISTS `schedule_overview`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `schedule_overview`  AS SELECT `s`.`schedule_id` AS `schedule_id`, `r`.`name` AS `route_name`, `b`.`reg_no` AS `bus_reg_no`, `s`.`departure_datetime` AS `departure_datetime`, `s`.`arrival_datetime` AS `arrival_datetime`, `s`.`status` AS `status` FROM ((`schedules` `s` join `routes` `r` on((`s`.`route_id` = `r`.`route_id`))) join `buses` `b` on((`s`.`bus_id` = `b`.`bus_id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `student_booking_view`
--
DROP TABLE IF EXISTS `student_booking_view`;

DROP VIEW IF EXISTS `student_booking_view`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `student_booking_view`  AS SELECT `u`.`name` AS `student_name`, `b`.`booking_id` AS `booking_id`, `s`.`departure_datetime` AS `departure_datetime`, `r`.`name` AS `route` FROM (((`bookings` `b` join `users` `u` on((`b`.`user_id` = `u`.`user_id`))) join `schedules` `s` on((`b`.`schedule_id` = `s`.`schedule_id`))) join `routes` `r` on((`s`.`route_id` = `r`.`route_id`))) ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
