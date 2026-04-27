<?php
session_start();
// Database connection file
// This file establishes a connection to the MySQL database

$servername = "localhost"; // Database server (usually localhost for XAMPP)
$username = "root"; // Default username for XAMPP
$password = ""; // Default password for XAMPP (empty)
$dbname = "healthcare"; // Database name
$port = 3307; // MySQL port on XAMPP

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: Set charset to utf8mb4 for better Unicode support
mysqli_set_charset($conn, "utf8mb4");

// Ensure payments table exists for the new payment flow
$createPaymentsTable = "CREATE TABLE IF NOT EXISTS payments (
    payment_id int(11) NOT NULL AUTO_INCREMENT,
    appointment_id int(11) NOT NULL,
    amount decimal(10,2) NOT NULL,
    payment_method varchar(50) NOT NULL,
    payment_status varchar(20) NOT NULL DEFAULT 'Pending',
    transaction_id varchar(100) DEFAULT NULL,
    paid_at datetime DEFAULT NULL,
    PRIMARY KEY (payment_id),
    FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
mysqli_query($conn, $createPaymentsTable);
?>