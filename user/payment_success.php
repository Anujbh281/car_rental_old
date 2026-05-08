<?php
require_once '../includes/auth_check.php';
require_once '../config/db.php';

if (!isset($_GET['rental_id']) || !is_numeric($_GET['rental_id'])) {
    header("Location: cars.php");
    exit();
}

$rental_id = (int)$_GET['rental_id'];
$user_id   = $_SESSION['user_id'];

// Get full rental + car + user info
$sql = "SELECT r.*, c.brand, c.model, c.fuel_type, c.price_per_day, u.name, u.email, u.phone
        FROM rental r
        JOIN car c  ON r.car_id  = c.car_id
        JOIN user u ON r.user_id = u.user_id
        WHERE r.rental_id=$rental_id AND r.user_id=$user_id
        LIMIT 1";
$result = mysqli_query($conn, $sql);
$rental = mysqli_fetch_assoc($result);

if (!$rental) {
    header("Location: my_rentals.php");
    exit();
}

$transaction_id = isset($_GET['transaction_uuid'])
    ? mysqli_real_escape_string($conn, $_GET['transaction_uuid'])
    : (isset($_GET['oid']) ? mysqli_real_escape_string($conn, $_GET['oid']) : 'ESW-' . strtoupper(uniqid()));

// ALWAYS update to paid when landing on this page (eSewa redirected here = payment done)
if ($rental['rental_status'] !== 'paid') {
    mysqli_query($conn, "UPDATE rental SET rental_status='paid' WHERE rental_id=$rental_id AND user_id=$user_id");
    $amount  = $rental['total_amount'];
    $tx_safe = mysqli_real_escape_string($conn, $transaction_id);
    // Check if payment record already exists
    $exists = mysqli_fetch_row(mysqli_query($conn, "SELECT payment_id FROM payment WHERE rental_id=$rental_id"));
    if (!$exists) {
        mysqli_query($conn, "INSERT INTO payment (rental_id, user_id, amount, transaction_id, payment_method)
                             VALUES ($rental_id, $user_id, $amount, '$tx_safe', 'eSewa')");
    }
}

// Re-fetch updated data
$result = mysqli_query($conn, $sql);
$rental = mysqli_fetch_assoc($result);

$pay_result = mysqli_query($conn, "SELECT * FROM payment WHERE rental_id=$rental_id AND user_id=$user_id ORDER BY payment_id DESC LIMIT 1");
$payment    = mysqli_fetch_assoc($pay_result);
$pay_date   = $payment ? date('d M Y, h:i A', strtotime($payment['payment_date'])) : date('d M Y, h:i A');
$pay_tx     = $payment['transaction_id'] ?? $transaction_id;
?>
<?php include '../includes/header.php'; ?>

<div class="row justify-content-center mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm" style="border-radius:15px;overflow:hidden;">
            <div class="card-body text-center py-4" style="background:linear-gradient(135deg,#56ab2f,#a8e063);">
                <i class="fas fa-check-circle fa-4x text-white mb-3"></i>
                <h3 class="font-weight-bold text-white mb-1">Payment Successful!</h3>
                <p class="text-white mb-0" style="opacity:0.9;">Your booking is confirmed. Enjoy your ride!</p>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow" style="border-radius:15px;" id="receipt">
            <div class="card-header text-center py-4" style="background:#1a1a2e;border-radius:15px 15px 0 0;">
                <h4 class="text-white font-weight-bold mb-1"><i class="fas fa-car mr-2"></i>CarRental Nepal</h4>
                <p class="text-white mb-0 small" style="opacity:0.7;">Official Payment Receipt</p>
            </div>
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <p class="mb-0 text-muted small">Receipt No.</p>
                        <h6 class="font-weight-bold mb-0">#RCP-<?php echo str_pad($rental_id, 5, '0', STR_PAD_LEFT); ?></h6>
                    </div>
                    <div class="text-right">
                        <p class="mb-0 text-muted small">Payment Date</p>
                        <h6 class="font-weight-bold mb-0"><?php echo $pay_date; ?></h6>
                    </div>
                </div>
                <hr>
                <h6 class="font-weight-bold text-muted text-uppercase mb-3" style="font-size:0.75rem;letter-spacing:1px;"><i class="fas fa-user mr-1"></i> Customer Details</h6>
                <div class="row mb-3">
                    <div class="col-6"><p class="mb-1 text-muted small">Full Name</p><p class="font-weight-bold mb-0"><?php echo htmlspecialchars($rental['name']); ?></p></div>
                    <div class="col-6"><p class="mb-1 text-muted small">Phone</p><p class="font-weight-bold mb-0"><?php echo htmlspecialchars($rental['phone']); ?></p></div>
                    <div class="col-12 mt-2"><p class="mb-1 text-muted small">Email</p><p class="font-weight-bold mb-0"><?php echo htmlspecialchars($rental['email']); ?></p></div>
                </div>
                <hr>
                <h6 class="font-weight-bold text-muted text-uppercase mb-3" style="font-size:0.75rem;letter-spacing:1px;"><i class="fas fa-car mr-1"></i> Car Details</h6>
                <div class="row mb-3">
                    <div class="col-6"><p class="mb-1 text-muted small">Car</p><p class="font-weight-bold mb-0"><?php echo htmlspecialchars($rental['brand'].' '.$rental['model']); ?></p></div>
                    <div class="col-6"><p class="mb-1 text-muted small">Fuel Type</p><p class="font-weight-bold mb-0"><?php echo $rental['fuel_type']; ?></p></div>
                    <div class="col-6 mt-2"><p class="mb-1 text-muted small">Pickup Date</p><p class="font-weight-bold mb-0"><?php echo date('d M Y', strtotime($rental['rental_start_date'])); ?></p></div>
                    <div class="col-6 mt-2"><p class="mb-1 text-muted small">Return Date</p><p class="font-weight-bold mb-0"><?php echo date('d M Y', strtotime($rental['rental_end_date'])); ?></p></div>
                </div>
                <hr>
                <h6 class="font-weight-bold text-muted text-uppercase mb-3" style="font-size:0.75rem;letter-spacing:1px;"><span style="font-weight:bold">रु.</span><i class="d-none mr-1"></i> Payment Breakdown</h6>
                <table class="table table-borderless table-sm mb-0">
                    <tr><td class="text-muted pl-0">Price Per Day</td><td class="text-right pr-0">रु. <?php echo number_format($rental['price_per_day'], 2); ?></td></tr>
                    <tr><td class="text-muted pl-0">Total Days</td><td class="text-right pr-0"><?php echo $rental['total_days']; ?> days</td></tr>
                    <tr><td class="text-muted pl-0">Tax</td><td class="text-right pr-0">रु. 0.00</td></tr>
                    <tr style="border-top:2px solid #dee2e6;">
                        <td class="pl-0 pt-2"><strong>Total Paid</strong></td>
                        <td class="text-right pr-0 pt-2"><strong class="text-success" style="font-size:1.2rem;">रु. <?php echo number_format($rental['total_amount'], 2); ?></strong></td>
                    </tr>
                </table>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="mb-1 text-muted small">Payment Method</p><span class="badge badge-success px-3 py-2"><i class="fas fa-wallet mr-1"></i> eSewa</span></div>
                    <div class="text-right"><p class="mb-1 text-muted small">Transaction ID</p><p class="font-weight-bold mb-0 small"><?php echo htmlspecialchars($pay_tx); ?></p></div>
                </div>
                <hr>
                <div class="text-center py-2" style="background:#f0fff4;border-radius:10px;">
                    <i class="fas fa-check-circle text-success mr-2"></i>
                    <strong class="text-success">Payment Confirmed &amp; Booking Active</strong>
                </div>
            </div>
            <div class="card-footer text-center text-muted small py-3" style="background:#f8f9fa;border-radius:0 0 15px 15px;">
                Thank you for choosing CarRental Nepal!
            </div>
        </div>

        <div class="row mt-4 mb-5">
            <div class="col-md-4 mb-2">
                <button onclick="window.print()" class="btn btn-dark btn-block">
                    <i class="fas fa-print mr-2"></i>Print Receipt
                </button>
            </div>
            <div class="col-md-4 mb-2">
                <a href="my_rentals.php" class="btn btn-primary btn-block">
                    <i class="fas fa-list mr-2"></i>My Rentals
                </a>
            </div>
            <div class="col-md-4 mb-2">
                <a href="cars.php" class="btn btn-outline-primary btn-block">
                    <i class="fas fa-car mr-2"></i>Rent Another
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #receipt, #receipt * { visibility: visible; }
    #receipt { position: fixed; top: 0; left: 0; width: 100%; }
    .navbar, footer, .btn { display: none !important; }
}
</style>

<?php include '../includes/footer.php'; ?>
