<?php
require_once '../includes/auth_check.php';
require_once '../config/db.php';

if (!isset($_GET['rental_id']) || !is_numeric($_GET['rental_id'])) {
    header("Location: my_rentals.php");
    exit();
}

$rental_id = (int)$_GET['rental_id'];
$user_id   = $_SESSION['user_id'];

$sql = "SELECT r.*, c.brand, c.model, c.fuel_type, c.price_per_day,
               u.name, u.email, u.phone,
               p.transaction_id, p.payment_date, p.payment_method
        FROM rental r
        JOIN car c  ON r.car_id  = c.car_id
        JOIN user u ON r.user_id = u.user_id
        LEFT JOIN payment p ON r.rental_id = p.rental_id
        WHERE r.rental_id=$rental_id AND r.user_id=$user_id AND r.rental_status='paid'
        LIMIT 1";
$result = mysqli_query($conn, $sql);
$r      = mysqli_fetch_assoc($result);

if (!$r) {
    header("Location: my_rentals.php");
    exit();
}

$pay_date = $r['payment_date'] ? date('d M Y, h:i A', strtotime($r['payment_date'])) : date('d M Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #RCP-<?php echo str_pad($rental_id, 5, '0', STR_PAD_LEFT); ?> | CarRental Nepal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }

        .receipt-wrapper {
            max-width: 680px;
            margin: 30px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            overflow: hidden;
        }

        .receipt-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #0f3460 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .receipt-header h3 { font-weight: 800; margin-bottom: 4px; }
        .receipt-header p  { opacity: 0.7; margin: 0; font-size: 0.9rem; }

        .receipt-body { padding: 30px; }

        .receipt-meta {
            display: flex;
            justify-content: space-between;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 25px;
        }

        .receipt-meta .label { font-size: 0.75rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; }
        .receipt-meta .value { font-weight: 700; font-size: 1rem; color: #1a1a2e; }

        .section-title {
            font-size: 0.72rem;
            font-weight: 700;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 25px;
        }

        .info-item .label { font-size: 0.75rem; color: #6c757d; margin-bottom: 2px; }
        .info-item .value { font-weight: 600; color: #1a1a2e; }

        .breakdown-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .breakdown-table td { padding: 8px 0; }
        .breakdown-table td:last-child { text-align: right; font-weight: 600; }
        .breakdown-table .total-row td {
            border-top: 2px solid #dee2e6;
            padding-top: 12px;
            font-size: 1.1rem;
            font-weight: 700;
        }
        .breakdown-table .total-row td:last-child { color: #28a745; font-size: 1.3rem; }

        .payment-method-box {
            background: #f0fff4;
            border: 1px solid #c3e6cb;
            border-radius: 10px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .status-confirmed {
            background: linear-gradient(135deg, #56ab2f, #a8e063);
            color: white;
            border-radius: 10px;
            padding: 14px;
            text-align: center;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 20px;
        }

        .receipt-footer {
            background: #f8f9fa;
            padding: 15px 30px;
            text-align: center;
            font-size: 0.8rem;
            color: #6c757d;
            border-top: 1px dashed #dee2e6;
        }

        .divider {
            border: none;
            border-top: 1px dashed #dee2e6;
            margin: 20px 0;
        }

        /* Print Styles */
        @media print {
            body { background: white; }
            .no-print { display: none !important; }
            .receipt-wrapper {
                box-shadow: none;
                border-radius: 0;
                margin: 0;
                max-width: 100%;
            }
            .receipt-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        @media (max-width: 576px) {
            .info-grid { grid-template-columns: 1fr; }
            .receipt-meta { flex-direction: column; gap: 10px; }
        }
    </style>
</head>
<body>

<!-- Print / Back Buttons -->
<div class="text-center pt-4 pb-2 no-print">
    <button onclick="window.print()" class="btn btn-dark mr-2 px-4">
        <i class="fas fa-print mr-2"></i>Print Receipt
    </button>
    <a href="my_rentals.php" class="btn btn-outline-secondary px-4">
        <i class="fas fa-arrow-left mr-2"></i>Back to My Rentals
    </a>
</div>

<!-- Receipt -->
<div class="receipt-wrapper">

    <!-- Header -->
    <div class="receipt-header">
        <h3><i class="fas fa-car mr-2"></i>CarRental Nepal</h3>
        <p>Official Payment Receipt</p>
    </div>

    <div class="receipt-body">

        <!-- Receipt Meta -->
        <div class="receipt-meta">
            <div>
                <div class="label">Receipt No.</div>
                <div class="value">#RCP-<?php echo str_pad($rental_id, 5, '0', STR_PAD_LEFT); ?></div>
            </div>
            <div>
                <div class="label">Rental ID</div>
                <div class="value">#<?php echo $rental_id; ?></div>
            </div>
            <div class="text-right">
                <div class="label">Payment Date</div>
                <div class="value"><?php echo $pay_date; ?></div>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="section-title"><i class="fas fa-user mr-1"></i> Customer Details</div>
        <div class="info-grid">
            <div class="info-item">
                <div class="label">Full Name</div>
                <div class="value"><?php echo htmlspecialchars($r['name']); ?></div>
            </div>
            <div class="info-item">
                <div class="label">Phone</div>
                <div class="value"><?php echo htmlspecialchars($r['phone']); ?></div>
            </div>
            <div class="info-item" style="grid-column:1/-1;">
                <div class="label">Email</div>
                <div class="value"><?php echo htmlspecialchars($r['email']); ?></div>
            </div>
        </div>

        <hr class="divider">

        <!-- Car Details -->
        <div class="section-title"><i class="fas fa-car mr-1"></i> Car Details</div>
        <div class="info-grid">
            <div class="info-item">
                <div class="label">Car</div>
                <div class="value"><?php echo htmlspecialchars($r['brand'] . ' ' . $r['model']); ?></div>
            </div>
            <div class="info-item">
                <div class="label">Fuel Type</div>
                <div class="value"><?php echo $r['fuel_type']; ?></div>
            </div>
            <div class="info-item">
                <div class="label">Pickup Date</div>
                <div class="value"><?php echo date('d M Y', strtotime($r['rental_start_date'])); ?></div>
            </div>
            <div class="info-item">
                <div class="label">Return Date</div>
                <div class="value"><?php echo date('d M Y', strtotime($r['rental_end_date'])); ?></div>
            </div>
        </div>

        <hr class="divider">

        <!-- Payment Breakdown -->
        <div class="section-title"><span style="font-weight:bold">रु.</span><i class="d-none mr-1"></i> Payment Breakdown</div>
        <table class="breakdown-table">
            <tr>
                <td class="text-muted">Price Per Day</td>
                <td>रु. <?php echo number_format($r['price_per_day'], 2); ?></td>
            </tr>
            <tr>
                <td class="text-muted">Total Days</td>
                <td><?php echo $r['total_days']; ?> days</td>
            </tr>
            <tr>
                <td class="text-muted">Subtotal</td>
                <td>रु. <?php echo number_format($r['total_amount'], 2); ?></td>
            </tr>
            <tr>
                <td class="text-muted">Tax / Service Charge</td>
                <td>रु. 0.00</td>
            </tr>
            <tr class="total-row">
                <td>Total Paid</td>
                <td>रु. <?php echo number_format($r['total_amount'], 2); ?></td>
            </tr>
        </table>

        <!-- Payment Method -->
        <div class="payment-method-box">
            <div>
                <div style="font-size:0.75rem;color:#6c757d;">Payment Method</div>
                <div style="font-weight:700;color:#28a745;">
                    <i class="fas fa-wallet mr-1"></i>
                    <?php echo htmlspecialchars($r['payment_method'] ?? 'eSewa'); ?>
                </div>
            </div>
            <div class="text-right">
                <div style="font-size:0.75rem;color:#6c757d;">Transaction ID</div>
                <div style="font-weight:600;font-size:0.85rem;">
                    <?php echo htmlspecialchars($r['transaction_id'] ?? 'N/A'); ?>
                </div>
            </div>
        </div>

        <!-- Confirmed Status -->
        <div class="status-confirmed">
            <i class="fas fa-check-circle mr-2"></i>
            Payment Confirmed — Booking Active
        </div>

        <!-- Note -->
        <p class="text-muted small text-center mb-0">
            Please keep this receipt as proof of payment. Present it when picking up your car.
        </p>

    </div><!-- end receipt-body -->

    <!-- Footer -->
    <div class="receipt-footer">
        CarRental Nepal &nbsp;|&nbsp; support@carrental.com.np &nbsp;|&nbsp;
        Generated on <?php echo date('d M Y, h:i A'); ?>
    </div>

</div><!-- end receipt-wrapper -->

<div class="text-center py-4 no-print">
    <button onclick="window.print()" class="btn btn-dark mr-2 px-4">
        <i class="fas fa-print mr-2"></i>Print Receipt
    </button>
    <a href="my_rentals.php" class="btn btn-outline-secondary px-4">
        <i class="fas fa-arrow-left mr-2"></i>Back to My Rentals
    </a>
</div>

</body>
</html>
