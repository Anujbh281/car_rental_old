<?php
/**
 * User Authentication Check
 * 
 * This file is included at the top of every user page that requires login
 * It checks if the user has a valid session
 * If not logged in, user is redirected to login page
 * 
 * USAGE: Include this at the top of protected pages
 * require_once '../includes/auth_check.php';
 */

// Check if session has been started
// session_status() returns PHP_SESSION_ACTIVE if session is running
if (session_status() === PHP_SESSION_NONE) {
    // No session started yet - start one
    session_start();
}

// Check if user_id exists in the session
// isset() returns true if the variable is set and not null
// If user_id is NOT set, it means user is not logged in
if (!isset($_SESSION['user_id'])) {
    
    // User is not logged in - redirect to login page
    // header() sends an HTTP redirect response to the browser
    header("Location: /car_rental/login.php");
    
    // Stop script execution immediately after redirect
    // This prevents the rest of the page from loading
    exit();
}

// If we reach this point, user is logged in
// The page will continue loading normally
// The session variables are now available:
// - $_SESSION['user_id'] contains the logged-in user's ID
// - $_SESSION['user_name'] contains their name
// - $_SESSION['user_email'] contains their email
?>
