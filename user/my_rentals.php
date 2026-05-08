<?php
require_once '../includes/auth_check.php';
require_once '../config/db.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT r.*, c.brand, c.model, p.transaction_id, p.payment_date
        FROM rental r
        JOIN car c ON r.car_id = c.car_id
        LEFT JOIN payment p ON r.rental_id = p.rental_id
        WHERE r.user_id=$user_id
        ORDER BY r.created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<?php include '../includes/header.php'; ?>

<h3 class="font-weight-bold mb-4">
    <i class="fas fa-list mr-2 text-primary"></i>My Rentals
</h3>

<?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'cancelled'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            <strong>Rental cancelled!</strong> The car has been released and is available again.
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php elseif ($_GET['msg'] === 'cancel_failed'): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <strong>Cannot cancel.</strong> Only pending rentals can be cancelled. Paid rentals cannot be cancelled.
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php elseif ($_GET['msg'] === 'already_processed'): ?>
        <div class="alert alert-info">This rental has already been processed.</div>
    <?php endif; ?>
<?php endif; ?>

<?php if (mysqli_num_rows($result) === 0): ?>
    <div class="alert alert-info text-center py-5">
        <i class="fas fa-car fa-3x mb-3 d-block text-muted"></i>
        <h5>No rentals yet!</h5>
        <p>You haven't booked any car yet.</p>
        <a href="cars.php" class="btn btn-primary">
            <i class="fas fa-search mr-2"></i>Browse Cars
        </a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover shadow-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Car</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Days</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $r['rental_id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($r['brand'].' '.$r['model']); ?></strong></td>
                    <td><?php echo date('d M Y', strtotime($r['rental_start_date'])); ?></td>
                    <td><?php echo date('d M Y', strtotime($r['rental_end_date'])); ?></td>
                    <td><?php echo $r['total_days']; ?></td>
                    <td><strong>रु. <?php echo number_format($r['total_amount'], 2); ?></strong></td>
                    <td>
                        <?php if ($r['rental_status'] === 'paid'): ?>
                            <span class="badge badge-success px-2 py-1">
                                <i class="fas fa-check mr-1"></i>Paid
                            </span>
                        <?php elseif ($r['rental_status'] === 'pending'): ?>
                            <span class="badge badge-warning text-dark px-2 py-1">
                                <i class="fas fa-clock mr-1"></i>Pending
                            </span>
                        <?php else: ?>
                            <span class="badge badge-danger px-2 py-1">
                                <i class="fas fa-times mr-1"></i>Cancelled
                            </span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($r['rental_status'] === 'pending'): ?>
                            <!-- Pay Now -->
                            <a href="payment.php?rental_id=<?php echo $r['rental_id']; ?>"
                               class="btn btn-sm btn-success mb-1">
                                <i class="fas fa-credit-card mr-1"></i>Pay Now
                            </a>
                            <br>
                            <!-- Already Paid -->
                            <a href="mark_paid.php?rental_id=<?php echo $r['rental_id']; ?>"
                               class="btn btn-sm btn-outline-secondary mb-1"
                               style="font-size:0.7rem;"
                               onclick="return confirm('Only click this if you already completed eSewa payment. Continue?')">
                                <i class="fas fa-check mr-1"></i>Already Paid?
                            </a>
                            <br>
                            <!-- Cancel Rental -->
                            <a href="cancel_rental.php?rental_id=<?php echo $r['rental_id']; ?>"
                               class="btn btn-sm btn-danger"
                               style="font-size:0.7rem;"
                               onclick="return confirm('Are you sure you want to cancel this rental? This cannot be undone.')">
                                <i class="fas fa-times mr-1"></i>Cancel
                            </a>

                        <?php elseif ($r['rental_status'] === 'paid'): ?>
                            <!-- Print Receipt -->
                            <a href="receipt.php?rental_id=<?php echo $r['rental_id']; ?>"
                               class="btn btn-sm btn-dark" target="_blank">
                                <i class="fas fa-print mr-1"></i>Receipt
                            </a>

                        <?php else: ?>
                            <span class="text-muted small">Cancelled</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Legend -->
    <div class="mt-3 p-3 bg-light rounded small text-muted">
        <i class="fas fa-info-circle mr-1"></i>
        <strong>Note:</strong> You can only cancel <strong>Pending</strong> rentals (before payment).
        Paid rentals cannot be cancelled. If you paid via eSewa but status shows Pending, click
        <strong>"Already Paid?"</strong> to update it.
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
