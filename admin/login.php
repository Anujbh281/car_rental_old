<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../config/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$msg   = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please enter email and password.';
    } else {
        $sql    = "SELECT * FROM admin WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        $admin  = mysqli_fetch_assoc($result);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']    = $admin['admin_id'];
            $_SESSION['admin_email'] = $admin['email'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = 'Invalid admin credentials.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | CarRental Nepal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="/car_rental/assets/css/style.css">
</head>
<body class="bg-dark">

<div class="auth-card card" style="margin-top:100px;">
    <div class="card-header" style="background:linear-gradient(135deg,#1a1a2e,#0f3460);">
        <h3><i class="fas fa-shield-alt mr-2"></i>Admin Login</h3>
        <p class="mb-0 mt-1" style="opacity:0.8;">CarRental Nepal — Admin Panel</p>
    </div>
    <div class="card-body p-4">
        <?php if ($msg): ?>
            <div class="alert alert-warning"><?php echo $msg; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="alert alert-info small">
            <strong>Default credentials:</strong><br>
            Email: admin@carrental.com<br>
            Password: password
        </div>

        <form method="POST" action="">
            <div class="form-group">
                <label><i class="fas fa-envelope mr-1"></i>Admin Email</label>
                <input type="email" name="email" class="form-control" placeholder="Admin email" required
                       value="admin@carrental.com">
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock mr-1"></i>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Admin password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block mt-3">
                <i class="fas fa-sign-in-alt mr-2"></i>Login as Admin
            </button>
        </form>
        <hr>
        <p class="text-center mb-0 small">
            <a href="/car_rental/index.php">← Back to main site</a>
        </p>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
