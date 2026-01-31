-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2025 at 01:05 PM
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
-- Database: `db1`
--

-- --------------------------------------------------------

--
-- Table structure for table `record2`
--

CREATE TABLE `record2` (
  `name` varchar(20) NOT NULL,
  `subject` varchar(30) NOT NULL,
  `phonenumber` varchar(15) NOT NULL,
  `address` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `record2`
--

INSERT INTO `record2` (`name`, `subject`, `phonenumber`, `address`) VALUES
('Sakshi Burman', 'Inquiry', '8839440009', 'Gwarighar Jabalpur'),
('Poornima Burman', 'Inquiry', '6264825295', 'Shahpura, Bhedaghat, Ghunsour');

-- --------------------------------------------------------

--
-- Table structure for table `record3`
--

CREATE TABLE `record3` (
  `complaintnumber` varchar(20) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `status` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `record3`
--

INSERT INTO `record3` (`complaintnumber`, `fullname`, `status`) VALUES
('', 'Gulab Burman', '2147483647'),
('CMS-01', 'Shlok Barman', 'In-Process');

-- --------------------------------------------------------

--
-- Table structure for table `record4`
--

CREATE TABLE `record4` (
  `complaintnumber` varchar(20) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `phonenumber` varchar(15) NOT NULL,
  `email` varchar(40) NOT NULL,
  `complainttype` varchar(30) NOT NULL,
  `describecomplaint` varchar(400) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `record4`
--

INSERT INTO `record4` (`complaintnumber`, `fullname`, `phonenumber`, `email`, `complainttype`, `describecomplaint`) VALUES
('CMS-03', 'Maya Mehra', '6254123542', 'mayamehra44@gmail.com', 'Delay', 'I want to know status of my complaint.'),
('CMS-04', 'Madan Mohan Barman', '8546798454', 'mdm55@gmail.com', 'Other', 'Lack of service issues occurs.'),
('CMS-05', 'Amit Bose', '9755792280', 'amitbose12@gmail.com', 'Other', 'I am facing technical issues.'),
('CMS-06', 'Sakshi Burman', '8839440009', 'sakshiburman00@gmail.com', 'Delay', 'I want to know status of my complaint.'),
('CMS-01', 'Shlok Barman', '7458945665', 'shlokbarman20@gmail.com', 'Other', '	I am facing technical issues.'),
('CMS-07', 'Sandeep Barman', '8819043262', 'sandeepbarman16@gmail.com', 'Service Issue', 'I am facing service issue.');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
