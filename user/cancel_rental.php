<?php
require_once '../includes/auth_check.php';
require_once '../config/db.php';

if (!isset($_GET['rental_id']) || !is_numeric($_GET['rental_id'])) {
    header("Location: my_rentals.php");
    exit();
}

$rental_id = (int)$_GET['rental_id'];
$user_id   = $_SESSION['user_id'];

// Only allow cancelling PENDING rentals that belong to this user
$sql    = "SELECT * FROM rental WHERE rental_id=$rental_id AND user_id=$user_id AND rental_status='pending' LIMIT 1";
$result = mysqli_query($conn, $sql);
$rental = mysqli_fetch_assoc($result);

if (!$rental) {
    // Already paid or doesn't belong to this user
    header("Location: my_rentals.php?msg=cancel_failed");
    exit();
}

// Cancel the rental
mysqli_query($conn, "UPDATE rental SET rental_status='cancelled' WHERE rental_id=$rental_id AND user_id=$user_id");

// Free the car back to available
$car_id = $rental['car_id'];
mysqli_query($conn, "UPDATE car SET status='available' WHERE car_id=$car_id");

header("Location: my_rentals.php?msg=cancelled");
exit();
?>
