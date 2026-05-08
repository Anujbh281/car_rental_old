<?php
require_once '../includes/auth_check.php';
require_once '../config/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: cars.php");
    exit();
}

$car_id = (int)$_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM car WHERE car_id=$car_id LIMIT 1");
$car    = mysqli_fetch_assoc($result);

if (!$car) {
    header("Location: cars.php");
    exit();
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id    = $_SESSION['user_id'];
    $start_date = mysqli_real_escape_string($conn, $_POST['rental_start_date']);
    $end_date   = mysqli_real_escape_string($conn, $_POST['rental_end_date']);
    $total_days = (int)$_POST['total_days'];
    $total_amt  = (float)$_POST['total_amount'];

    if (empty($start_date) || empty($end_date) || $total_days <= 0) {
        $error = 'Please select valid rental dates.';
    } elseif ($car['status'] !== 'available') {
        $error = 'Sorry, this car is no longer available.';
    } else {
        // Check car is still available
        $check = mysqli_query($conn, "SELECT car_id FROM car WHERE car_id=$car_id AND status='available'");
        if (mysqli_num_rows($check) === 0) {
            $error = 'This car is not available right now.';
        } else {
            $sql = "INSERT INTO rental (user_id, car_id, rental_start_date, rental_end_date, total_days, total_amount, rental_status)
                    VALUES ($user_id, $car_id, '$start_date', '$end_date', $total_days, $total_amt, 'pending')";
            if (mysqli_query($conn, $sql)) {
                $rental_id = mysqli_insert_id($conn);
                // Mark car as rented
                mysqli_query($conn, "UPDATE car SET status='rented' WHERE car_id=$car_id");
                // Redirect to payment page
                header("Location: payment.php?rental_id=$rental_id");
                exit();
            } else {
                $error = 'Booking failed. Please try again.';
            }
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb bg-transparent pl-0">
        <li class="breadcrumb-item"><a href="cars.php">Cars</a></li>
        <li class="breadcrumb-item active"><?php echo htmlspecialchars($car['brand'].' '.$car['model']); ?></li>
    </ol>
</nav>

<div class="row">
    <!-- Car Info -->
    <div class="col-md-5 mb-4">
        <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
            <img src="/car_rental/assets/images/<?php echo htmlspecialchars($car['image'] ?? 'default_car.jpg'); ?>"
                 onerror="this.src='/car_rental/assets/images/no_image.jpg'"
                 class="card-img-top" style="height:280px;object-fit:cover;"
                 alt="<?php echo htmlspecialchars($car['brand'].' '.$car['model']); ?>">
            <div class="card-body">
                <h3 class="font-weight-bold">
                    <?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>
                </h3>
                <table class="table table-borderless mt-2">
                    <tr>
                        <td><i class="fas fa-gas-pump mr-2 text-muted"></i>Fuel Type</td>
                        <td><strong><?php echo $car['fuel_type']; ?></strong></td>
                    </tr>
                    <tr>
                        <td><span style="font-weight:bold">रु.</span><i class="d-none mr-2 text-muted"></i>Price/Day</td>
                        <td><strong class="text-primary">रु. <?php echo number_format($car['price_per_day'], 2); ?></strong></td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-circle mr-2 text-muted"></i>Status</td>
                        <td>
                            <?php if ($car['status'] === 'available'): ?>
                                <span class="status-badge-available">Available</span>
                            <?php else: ?>
                                <span class="status-badge-rented">Not Available</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Rental Form -->
    <div class="col-md-7">
        <?php if ($car['status'] !== 'available'): ?>
            <div class="alert alert-danger">
                <i class="fas fa-times-circle mr-2"></i>
                This car is currently not available for rental. <a href="cars.php">Browse other cars.</a>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-lg">
                <div class="card-header bg-primary text-white rounded-top">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Book This Car</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <!-- Hidden price per day for JS calculation -->
                        <input type="hidden" id="price_per_day" value="<?php echo $car['price_per_day']; ?>">

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label><i class="fas fa-calendar-check mr-1"></i>Start Date</label>
                                <input type="date" name="rental_start_date" id="rental_start_date"
                                       class="form-control" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label><i class="fas fa-calendar-times mr-1"></i>End Date</label>
                                <input type="date" name="rental_end_date" id="rental_end_date"
                                       class="form-control" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label><i class="fas fa-clock mr-1"></i>Total Days</label>
                                <input type="number" name="total_days" id="total_days"
                                       class="form-control" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label><span style="font-weight:bold">रु.</span><i class="d-none mr-1"></i>Total Amount (रु.)</label>
                                <input type="number" name="total_amount" id="total_amount"
                                       class="form-control" readonly>
                            </div>
                        </div>

                        <div class="rental-summary mt-3 mb-4">
                            <p class="mb-1 font-weight-bold"><i class="fas fa-info-circle mr-2"></i>Rental Summary</p>
                            <p class="mb-0 text-muted small">
                                Dates will be confirmed after payment via eSewa.<br>
                                You will be redirected to eSewa payment after booking.
                            </p>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            <i class="fas fa-check mr-2"></i>Confirm Booking & Pay
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
