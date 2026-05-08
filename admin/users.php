<?php
require_once '../includes/admin_auth_check.php';
require_once '../config/db.php';

$msg   = '';
$error = '';

// Delete user
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $uid = (int)$_GET['delete'];

    // Step 1: Free all cars rented by this user (pending or paid) back to available
    $rented = mysqli_query($conn,
        "SELECT DISTINCT car_id FROM rental
         WHERE user_id=$uid AND rental_status IN ('pending','paid')"
    );
    $freed = 0;
    while ($row = mysqli_fetch_assoc($rented)) {
        $car_id = (int)$row['car_id'];
        mysqli_query($conn, "UPDATE car SET status='available' WHERE car_id=$car_id");
        $freed++;
    }

    // Step 2: Delete payments by this user
    mysqli_query($conn, "DELETE FROM payment WHERE user_id=$uid");

    // Step 3: Delete rentals by this user
    mysqli_query($conn, "DELETE FROM rental WHERE user_id=$uid");

    // Step 4: Delete the user
    mysqli_query($conn, "DELETE FROM user WHERE user_id=$uid");

    $msg = 'User deleted successfully.' . ($freed > 0 ? " $freed car(s) have been freed and are available again." : '');
}

$users = mysqli_query($conn, "SELECT u.*,
    COUNT(r.rental_id) as total_rentals,
    SUM(CASE WHEN r.rental_status='pending' THEN 1 ELSE 0 END) as pending_rentals
    FROM user u
    LEFT JOIN rental r ON u.user_id = r.user_id
    GROUP BY u.user_id
    ORDER BY u.user_id DESC");
?>
<?php include 'header.php'; ?>

<h4 class="font-weight-bold mb-4">
    <i class="fas fa-users mr-2 text-primary"></i>Manage Users
</h4>

<?php if ($msg): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-2"></i><?php echo $msg; ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Rentals</th>
                        <th>Active</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 0;
                    while ($user = mysqli_fetch_assoc($users)):
                        $count++;
                        $has_active = $user['pending_rentals'] > 0;
                    ?>
                    <tr>
                        <td><?php echo $user['user_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['phone']); ?></td>
                        <td>
                            <span class="badge badge-info"><?php echo $user['total_rentals']; ?> rentals</span>
                        </td>
                        <td>
                            <?php if ($has_active): ?>
                                <span class="badge badge-warning text-dark">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    <?php echo $user['pending_rentals']; ?> pending
                                </span>
                            <?php else: ?>
                                <span class="badge badge-secondary">None</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="users.php?delete=<?php echo $user['user_id']; ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('<?php echo $has_active
                                   ? "⚠️ WARNING: This user has active/pending rentals!\\n\\nDeleting will:\\n• Cancel all their rentals\\n• Free all their rented cars\\n• Remove all payment records\\n\\nAre you sure?"
                                   : "Delete this user and all their rental history?"; ?>')">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>

                    <?php if ($count === 0): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-users fa-2x mb-2 d-block"></i>
                            No users registered yet.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="alert alert-warning mt-3">
    <i class="fas fa-exclamation-triangle mr-2"></i>
    <strong>Note:</strong> Deleting a user will automatically free all their rented cars back to
    <strong>Available</strong> status and remove all their rental and payment records.
</div>

<?php include 'footer.php'; ?>
