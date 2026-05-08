<?php
require_once '../includes/auth_check.php';
require_once '../config/db.php';

if (!isset($_GET['rental_id']) || !is_numeric($_GET['rental_id'])) {
    header("Location: cars.php");
    exit();
}

$rental_id = (int)$_GET['rental_id'];
$user_id   = $_SESSION['user_id'];

// Fetch rental with car details - must belong to current user
$sql = "SELECT r.*, c.brand, c.model, c.price_per_day
        FROM rental r
        JOIN car c ON r.car_id = c.car_id
        WHERE r.rental_id=$rental_id AND r.user_id=$user_id
        LIMIT 1";
$result = mysqli_query($conn, $sql);
$rental = mysqli_fetch_assoc($result);

if (!$rental) {
    header("Location: my_rentals.php");
    exit();
}

// eSewa Sandbox Configuration
$esewa_url    = "https://rc-epay.esewa.com.np/api/epay/main/v2/form"; // sandbox URL
$merchant_id  = "EPAYTEST"; // sandbox merchant ID
$success_url  = "http://localhost/car_rental/user/payment_success.php";
$failure_url  = "http://localhost/car_rental/user/payment_failure.php?rental_id=$rental_id";
$amount       = $rental['total_amount'];
$tax_amount   = 0;
$service_charge = 0;
$delivery_charge = 0;
$total_amount  = $amount;
$transaction_uuid = "RENTAL-" . $rental_id . "-" . time();
$product_code  = "EPAYTEST";
$product_service_charge = 0;
$product_delivery_charge = 0;

// For sandbox, signature is not strictly required but included for completeness
// In production: generate HMAC-SHA256 signature
$signed_field_names = "total_amount,transaction_uuid,product_code";
$signature_message  = "total_amount=$total_amount,transaction_uuid=$transaction_uuid,product_code=$product_code";
$secret             = "8gBm/:&EnhH.1/q"; // sandbox secret
$signature          = base64_encode(hash_hmac('sha256', $signature_message, $secret, true));
?>
<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-lg">
            <div class="card-header bg-success text-white rounded-top">
                <h5 class="mb-0"><i class="fas fa-credit-card mr-2"></i>Complete Payment</h5>
            </div>
            <div class="card-body p-4">

                <!-- Booking Summary -->
                <div class="rental-summary mb-4">
                    <h6 class="font-weight-bold mb-3"><i class="fas fa-receipt mr-2"></i>Booking Summary</h6>
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td class="text-muted">Car</td>
                            <td><strong><?php echo htmlspecialchars($rental['brand'].' '.$rental['model']); ?></strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">From</td>
                            <td><strong><?php echo $rental['rental_start_date']; ?></strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">To</td>
                            <td><strong><?php echo $rental['rental_end_date']; ?></strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Days</td>
                            <td><strong><?php echo $rental['total_days']; ?> days</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Price/Day</td>
                            <td><strong>रु. <?php echo number_format($rental['price_per_day'], 2); ?></strong></td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>Total Amount</strong></td>
                            <td><strong class="text-success h5">रु. <?php echo number_format($rental['total_amount'], 2); ?></strong></td>
                        </tr>
                    </table>
                </div>

                <!-- eSewa Payment Form -->
                <form action="<?php echo $esewa_url; ?>" method="POST">
                    <input type="hidden" name="amount"                   value="<?php echo $amount; ?>">
                    <input type="hidden" name="tax_amount"               value="<?php echo $tax_amount; ?>">
                    <input type="hidden" name="total_amount"             value="<?php echo $total_amount; ?>">
                    <input type="hidden" name="transaction_uuid"         value="<?php echo $transaction_uuid; ?>">
                    <input type="hidden" name="product_code"             value="<?php echo $product_code; ?>">
                    <input type="hidden" name="product_service_charge"   value="<?php echo $product_service_charge; ?>">
                    <input type="hidden" name="product_delivery_charge"  value="<?php echo $product_delivery_charge; ?>">
                    <input type="hidden" name="success_url"              value="<?php echo $success_url . '?rental_id='.$rental_id; ?>">
                    <input type="hidden" name="failure_url"              value="<?php echo $failure_url; ?>">
                    <input type="hidden" name="signed_field_names"       value="<?php echo $signed_field_names; ?>">
                    <input type="hidden" name="signature"                value="<?php echo $signature; ?>">

                    <button type="submit" class="btn-esewa">
                        <i class="fas fa-wallet mr-2"></i>Pay रु. <?php echo number_format($total_amount, 2); ?> via eSewa
                    </button>
                </form>

                <div class="text-center mt-3">
                    <small class="text-muted">
                        <i class="fas fa-lock mr-1"></i>Secured by eSewa. Sandbox/Test mode active.
                    </small>
                </div>

                <hr>
                <a href="my_rentals.php" class="btn btn-outline-secondary btn-block">
                    <i class="fas fa-arrow-left mr-2"></i>Back to My Rentals
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
