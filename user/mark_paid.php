<?php
require_once '../includes/auth_check.php';
require_once '../config/db.php';

if (!isset($_GET['rental_id']) || !is_numeric($_GET['rental_id'])) {
    header("Location: my_rentals.php");
    exit();
}

$rental_id = (int)$_GET['rental_id'];
$user_id   = $_SESSION['user_id'];

// Get rental - must belong to this user and be pending
$sql    = "SELECT * FROM rental WHERE rental_id=$rental_id AND user_id=$user_id AND rental_status='pending' LIMIT 1";
$result = mysqli_query($conn, $sql);
$rental = mysqli_fetch_assoc($result);

if (!$rental) {
    header("Location: my_rentals.php?msg=already_processed");
    exit();
}

// Mark as paid
mysqli_query($conn, "UPDATE rental SET rental_status='paid' WHERE rental_id=$rental_id AND user_id=$user_id");

// Insert payment record if not exists
$exists = mysqli_fetch_row(mysqli_query($conn, "SELECT payment_id FROM payment WHERE rental_id=$rental_id"));
if (!$exists) {
    $amount = $rental['total_amount'];
    $tx     = 'MANUAL-' . strtoupper(uniqid());
    mysqli_query($conn, "INSERT INTO payment (rental_id, user_id, amount, transaction_id, payment_method)
                         VALUES ($rental_id, $user_id, $amount, '$tx', 'eSewa')");
}

// Redirect to receipt
header("Location: payment_success.php?rental_id=$rental_id");
exit();
?>
