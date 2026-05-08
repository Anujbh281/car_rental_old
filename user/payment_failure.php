<?php
require_once '../includes/auth_check.php';
require_once '../config/db.php';

$rental_id = isset($_GET['rental_id']) ? (int)$_GET['rental_id'] : 0;
$user_id   = $_SESSION['user_id'];

// If payment fails, cancel rental and free the car
if ($rental_id > 0) {
    $sql    = "SELECT * FROM rental WHERE rental_id=$rental_id AND user_id=$user_id LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $rental = mysqli_fetch_assoc($result);

    if ($rental && $rental['rental_status'] === 'pending') {
        mysqli_query($conn, "UPDATE rental SET rental_status='cancelled' WHERE rental_id=$rental_id");
        mysqli_query($conn, "UPDATE car SET status='available' WHERE car_id={$rental['car_id']}");
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6 text-center">
        <div class="card border-0 shadow-sm rounded-lg p-5 mt-4">
            <div class="mb-4">
                <i class="fas fa-times-circle fa-5x text-danger"></i>
            </div>
            <h3 class="font-weight-bold text-danger">Payment Failed</h3>
            <p class="text-muted">Your payment was not completed. Your booking has been cancelled and the car is available again.</p>
            <div class="mt-4">
                <a href="cars.php" class="btn btn-primary btn-lg mr-2">
                    <i class="fas fa-car mr-2"></i>Browse Cars Again
                </a>
                <a href="my_rentals.php" class="btn btn-outline-secondary btn-lg">
                    <i class="fas fa-list mr-2"></i>My Rentals
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
