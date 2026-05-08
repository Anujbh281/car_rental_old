<?php
require_once '../includes/admin_auth_check.php';
require_once '../config/db.php';

$sql = "SELECT p.*, u.name AS user_name, r.rental_start_date, r.rental_end_date
        FROM payment p
        JOIN user u    ON p.user_id   = u.user_id
        JOIN rental r  ON p.rental_id = r.rental_id
        ORDER BY p.payment_date DESC";
$payments = mysqli_query($conn, $sql);

$total = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) FROM payment"))[0];
?>
<?php include 'header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="font-weight-bold mb-0">
        <i class="fas fa-credit-card mr-2 text-primary"></i>Payment Records
    </h4>
    <div class="card border-0 bg-success text-white px-4 py-2 rounded-lg shadow-sm">
        <small>Total Revenue</small>
        <strong>रु. <?php echo number_format($total, 2); ?></strong>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Payment ID</th><th>User</th><th>Rental ID</th>
                        <th>Amount</th><th>Method</th><th>Transaction ID</th><th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 0;
                    while ($p = mysqli_fetch_assoc($payments)):
                        $count++;
                    ?>
                    <tr>
                        <td>#<?php echo $p['payment_id']; ?></td>
                        <td><?php echo htmlspecialchars($p['user_name']); ?></td>
                        <td>#<?php echo $p['rental_id']; ?></td>
                        <td><strong class="text-success">रु. <?php echo number_format($p['amount'], 2); ?></strong></td>
                        <td><span class="badge badge-info"><?php echo $p['payment_method']; ?></span></td>
                        <td><small class="text-muted"><?php echo htmlspecialchars($p['transaction_id'] ?? '-'); ?></small></td>
                        <td><?php echo date('Y-m-d H:i', strtotime($p['payment_date'])); ?></td>
                    </tr>
                    <?php endwhile; ?>

                    <?php if ($count === 0): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No payments recorded yet.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
