-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2026 at 04:25 PM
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
-- Database: `hospital_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL,
  `image` varchar(100) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `image`, `status`) VALUES
('admin001', 'Admin', 'admin@denticare.com', 'admin123', 'default-admin.png', '');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `number` text NOT NULL,
  `gender` varchar(40) NOT NULL,
  `departments` varchar(100) NOT NULL,
  `doctor_id` varchar(20) NOT NULL,
  `date` date NOT NULL,
  `time` varchar(40) NOT NULL,
  `booking_status` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `reg_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `name`, `email`, `number`, `gender`, `departments`, `doctor_id`, `date`, `time`, `booking_status`, `status`, `reg_date`) VALUES
('4WbvWeeEerKbO0IXFNtV', '', 'MARRIUM ANEES', 'the.marrium1998@gmail.com', '03094474224', 'Female', 'Teeth Whitening', 'doc004', '2026-06-24', '10:00 AM', 'Pending', 'Pending', '2026-06-21'),
('gsmFwZFgyWqP1QwOInhR', '', 'Mahnoor Anees', 'mahnooranees210@gmail.com', '03274963184', 'Female', 'General Checkups & Cleaning', 'doc003', '2026-06-24', '11:00 AM', 'Pending', 'Pending', '2026-06-21'),
('sufG4x5TaknGRQAabCsA', '', 'waqas', 'waqas@gmail.com', '34213', 'Male', 'General Checkups & Cleaning', 'doc002', '2026-06-26', '12:00 PM', 'Pending', 'Pending', '2026-06-22');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `education` varchar(225) NOT NULL,
  `experience` int(225) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `number` text NOT NULL,
  `profile_desk` text NOT NULL,
  `profile` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL,
  `date_reg` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `specialization`, `education`, `experience`, `gender`, `email`, `password`, `number`, `profile_desk`, `profile`, `status`, `date_reg`) VALUES
('doc001', 'Dr. Richard Smith', 'Orthodontist', 'DDS, Harvard School of Dental Medicine', 15, 'Male', 'richard.smith@denticare.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '123-456-7001', 'Specializes in braces and clear aligners, helping patients of all ages achieve straighter, healthier smiles.', 'doctor 1.avif', 'Active', '2026-06-21'),
('doc002', 'Dr. James Wilson', 'Oral & Maxillofacial Surgeon', 'DMD, MD, University of Pennsylvania', 12, 'Male', 'james.wilson@denticare.com', 'Demo@1234', '123-456-7002', 'Handles complex extractions, jaw surgery, and facial trauma with a calm, reassuring approach.', 'doctor 3.jpg', 'Active', '2026-06-21'),
('doc003', 'Dr. Michael Johnson', 'Dental Surgeon', 'DDS, NYU College of Dentistry', 10, 'Male', 'michael.johnson@denticare.com', 'Demo@1234', '123-456-7003', 'Focuses on restorative and surgical dentistry, from root canals to dental implants.', 'doctor 3.webp', 'Active', '2026-06-21'),
('doc004', 'Dr. Emily Davis', 'Pediatric Dentist', 'DDS, UCLA School of Dentistry', 8, 'Female', 'emily.davis@denticare.com', 'Demo@1234', '123-456-7004', 'Gentle, kid-friendly care designed to keep young patients calm and comfortable at every visit.', 'doctor 4.avif', 'Active', '2026-06-21');

-- --------------------------------------------------------

--
-- Table structure for table `doc_message`
--

CREATE TABLE `doc_message` (
  `id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `income`
--

CREATE TABLE `income` (
  `id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `doctor` varchar(100) NOT NULL,
  `patient` varchar(100) NOT NULL,
  `amount_paid` int(100) NOT NULL,
  `description` text NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `date_discharge` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `insurance`
--

CREATE TABLE `insurance` (
  `id` varchar(20) NOT NULL,
  `patient_id` varchar(20) NOT NULL,
  `patient_name` varchar(50) NOT NULL,
  `dob` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `treatment` varchar(100) NOT NULL,
  `disease` varchar(100) NOT NULL,
  `amount` int(50) NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `approval_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `dob` date NOT NULL DEFAULT current_timestamp(),
  `email` varchar(255) NOT NULL,
  `status` varchar(50) DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `password`, `contact`, `dob`, `email`, `status`) VALUES
(11, 'mahnoor', 'demo@123', '345213', '0000-00-00', 'mahnoor@gmail.com', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `prescription`
--

CREATE TABLE `prescription` (
  `id` varchar(20) NOT NULL,
  `appointment_id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `age` varchar(50) NOT NULL,
  `diagnosis` text NOT NULL,
  `medication` text NOT NULL,
  `instruction` text NOT NULL,
  `status` varchar(50) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `id` varchar(20) NOT NULL,
  `patient_id` varchar(20) NOT NULL,
  `doctor_id` varchar(20) NOT NULL,
  `msg` text NOT NULL,
  `reply` text NOT NULL,
  `delivered_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(50) NOT NULL,
  `department` varchar(100) NOT NULL,
  `services_detail` text NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
