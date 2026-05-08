<?php
/**
 * Database Configuration File
 * 
 * This file establishes a connection to the MySQL database
 * It contains all database credentials and connection logic
 * This file is included in every PHP page that needs database access
 */

// Start output buffering to prevent header issues
ob_start();

// Start PHP session for user authentication tracking
// Sessions allow us to remember logged-in users across different pages
// Check if session is not already started to avoid "session already active" error
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection parameters
$servername = "localhost";     // MySQL server address (localhost = same machine as web server)
$username   = "root";          // MySQL username (default XAMPP username)
$password   = "";              // MySQL password (default XAMPP has no password)
$dbname     = "car_rental_db"; // Name of our database

// Create connection to MySQL database using MySQLi extension
// mysqli_connect() attempts to establish a connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check if connection was successful
// If mysqli_connect() failed, $conn will be false
if (!$conn) {
    // Connection failed - display error message and stop script execution
    die("Connection failed: " . mysqli_connect_error());
}

// If we reach here, connection was successful
// The $conn variable now contains an active database connection
// Other files can include this file and use $conn to run queries
?>
