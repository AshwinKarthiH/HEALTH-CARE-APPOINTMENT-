-- Database: `healthcare`
-- This script creates the database, tables, and inserts sample data

CREATE DATABASE IF NOT EXISTS healthcare;
USE healthcare;

-- Table structure for table `doctors`
CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL AUTO_INCREMENT,
  `doctor_name` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `available_days` varchar(100) NOT NULL, -- e.g., 'Monday,Wednesday,Friday'
  `available_time` varchar(50) NOT NULL, -- e.g., '09:00-17:00'
  PRIMARY KEY (`doctor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ensure existing installs are patched with required password columns
ALTER TABLE `doctors` ADD COLUMN IF NOT EXISTS `password` varchar(255) NOT NULL DEFAULT '';

-- Table structure for table `patients`
CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`patient_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `patients` ADD COLUMN IF NOT EXISTS `password` varchar(255) NOT NULL DEFAULT '';

-- Table structure for table `appointments`
CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending', -- Pending, Confirmed, Cancelled
  PRIMARY KEY (`appointment_id`),
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`patient_id`),
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`doctor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `payments`
CREATE TABLE IF NOT EXISTS `payments` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `appointment_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'Pending',
  `transaction_id` varchar(100) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  PRIMARY KEY (`payment_id`),
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`appointment_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data into doctors
INSERT INTO `doctors` (`doctor_name`, `specialization`, `phone`, `email`, `password`, `available_days`, `available_time`) VALUES
('Dr. John Smith', 'Cardiology', '1234567890', 'john@example.com', '$2y$10$5gaifiShE404P8a7kuPuL.EmHWqoUT2p2KUcFHZaJLRngtSMIuUhC', 'Monday,Wednesday,Friday', '09:00-17:00'),
('Dr. Emily Davis', 'Dermatology', '0987654321', 'emily@example.com', '$2y$10$5gaifiShE404P8a7kuPuL.EmHWqoUT2p2KUcFHZaJLRngtSMIuUhC', 'Tuesday,Thursday', '10:00-16:00'),
('Dr. Michael Brown', 'Orthopedics', '1122334455', 'michael@example.com', '$2y$10$5gaifiShE404P8a7kuPuL.EmHWqoUT2p2KUcFHZaJLRngtSMIuUhC', 'Monday,Tuesday,Wednesday', '08:00-15:00');

-- Insert sample data into patients
INSERT INTO `patients` (`patient_name`, `age`, `gender`, `phone`, `email`, `password`) VALUES
('Alice Johnson', 30, 'Female', '1112223333', 'alice@example.com', '$2y$10$5gaifiShE404P8a7kuPuL.EmHWqoUT2p2KUcFHZaJLRngtSMIuUhC'),
('Bob Wilson', 45, 'Male', '4445556666', 'bob@example.com', '$2y$10$5gaifiShE404P8a7kuPuL.EmHWqoUT2p2KUcFHZaJLRngtSMIuUhC');

-- Insert sample data into appointments
INSERT INTO `appointments` (`patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `status`) VALUES
(1, 1, '2023-10-01', '10:00:00', 'Confirmed'),
(2, 2, '2023-10-02', '11:00:00', 'Pending');

-- Update passwords for existing sample data (in case database already has records)
UPDATE `doctors` SET `password` = '$2y$10$5gaifiShE404P8a7kuPuL.EmHWqoUT2p2KUcFHZaJLRngtSMIuUhC' WHERE `doctor_id` = 1;
UPDATE `doctors` SET `password` = '$2y$10$5gaifiShE404P8a7kuPuL.EmHWqoUT2p2KUcFHZaJLRngtSMIuUhC' WHERE `doctor_id` = 2;
UPDATE `doctors` SET `password` = '$2y$10$5gaifiShE404P8a7kuPuL.EmHWqoUT2p2KUcFHZaJLRngtSMIuUhC' WHERE `doctor_id` = 3;

UPDATE `patients` SET `password` = '$2y$10$5gaifiShE404P8a7kuPuL.EmHWqoUT2p2KUcFHZaJLRngtSMIuUhC' WHERE `patient_id` = 1;
UPDATE `patients` SET `password` = '$2y$10$5gaifiShE404P8a7kuPuL.EmHWqoUT2p2KUcFHZaJLRngtSMIuUhC' WHERE `patient_id` = 2;