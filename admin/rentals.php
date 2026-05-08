<?php
require_once '../includes/admin_auth_check.php';
require_once '../config/db.php';

$sql = "SELECT r.*, u.name AS user_name, c.brand, c.model
        FROM rental r
        JOIN user u ON r.user_id = u.user_id
        JOIN car c  ON r.car_id  = c.car_id
        ORDER BY r.created_at DESC";
$rentals = mysqli_query($conn, $sql);
?>
<?php include 'header.php'; ?>

<h4 class="font-weight-bold mb-4">
    <i class="fas fa-list mr-2 text-primary"></i>All Rentals
</h4>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th><th>User</th><th>Car</th>
                        <th>Start</th><th>End</th><th>Days</th>
                        <th>Amount</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 0;
                    while ($r = mysqli_fetch_assoc($rentals)):
                        $count++;
                    ?>
                    <tr>
                        <td>#<?php echo $r['rental_id']; ?></td>
                        <td><?php echo htmlspecialchars($r['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($r['brand'].' '.$r['model']); ?></td>
                        <td><?php echo $r['rental_start_date']; ?></td>
                        <td><?php echo $r['rental_end_date']; ?></td>
                        <td><?php echo $r['total_days']; ?></td>
                        <td>रु. <?php echo number_format($r['total_amount'], 2); ?></td>
                        <td>
                            <?php if ($r['rental_status']==='paid'): ?>
                                <span class="badge badge-success">Paid</span>
                            <?php elseif ($r['rental_status']==='pending'): ?>
                                <span class="badge badge-warning text-dark">Pending</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Cancelled</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>

                    <?php if ($count === 0): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No rentals found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
