<?php
require_once '../includes/admin_auth_check.php';
require_once '../config/db.php';

// Count stats
$total_users    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM user"))[0];
$total_cars     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM car"))[0];
$total_rentals  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM rental"))[0];
$total_revenue  = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) FROM payment"))[0];

// Recent rentals
$recent = mysqli_query($conn, "
    SELECT r.rental_id, u.name, c.brand, c.model, r.total_amount, r.rental_status, r.created_at
    FROM rental r
    JOIN user u ON r.user_id = u.user_id
    JOIN car c  ON r.car_id  = c.car_id
    ORDER BY r.created_at DESC LIMIT 5
");
?>
<?php include 'header.php'; ?>

<h4 class="font-weight-bold mb-4">
    <i class="fas fa-tachometer-alt mr-2 text-primary"></i>Dashboard Overview
</h4>

<!-- Stat Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-card-blue">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 small" style="opacity:0.8;">Total Users</p>
                    <p class="stat-number mb-0"><?php echo $total_users; ?></p>
                </div>
                <i class="fas fa-users stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-card-orange">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 small" style="opacity:0.8;">Total Cars</p>
                    <p class="stat-number mb-0"><?php echo $total_cars; ?></p>
                </div>
                <i class="fas fa-car stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-card-red">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 small" style="opacity:0.8;">Total Rentals</p>
                    <p class="stat-number mb-0"><?php echo $total_rentals; ?></p>
                </div>
                <i class="fas fa-key stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-card-green">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 small" style="opacity:0.8;">Total Revenue</p>
                    <p class="stat-number mb-0">रु.<?php echo number_format($total_revenue, 0); ?></p>
                </div>
                <span style="font-weight:bold">रु.</span><i class="d-none stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Rentals Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white font-weight-bold">
        <i class="fas fa-clock mr-2 text-primary"></i>Recent Rentals
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th><th>User</th><th>Car</th><th>Amount</th><th>Status</th><th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($r = mysqli_fetch_assoc($recent)): ?>
                    <tr>
                        <td>#<?php echo $r['rental_id']; ?></td>
                        <td><?php echo htmlspecialchars($r['name']); ?></td>
                        <td><?php echo htmlspecialchars($r['brand'].' '.$r['model']); ?></td>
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
                        <td><?php echo date('Y-m-d', strtotime($r['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
