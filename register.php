<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'config/db.php';

// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    header("Location: user/cars.php");
    exit();
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $name     = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $email    = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $phone    = trim(mysqli_real_escape_string($conn, $_POST['phone']));
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email already exists
        $check = mysqli_query($conn, "SELECT user_id FROM user WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'This email is already registered. Please login.';
        } else {
            // Hash the password (compatible with PHP 7.0)
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO user (name, email, password, phone)
                    VALUES ('$name', '$email', '$hashed', '$phone')";
            if (mysqli_query($conn, $sql)) {
                $success = 'Registration successful! You can now login.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="auth-card card">
    <div class="card-header">
        <h3><i class="fas fa-user-plus mr-2"></i>Create Account</h3>
        <p class="mb-0 mt-1" style="opacity:0.8;">Join CarRental Nepal today</p>
    </div>
    <div class="card-body p-4">
        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
                <a href="login.php">Login here</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label><i class="fas fa-user mr-1"></i>Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your full name"
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-envelope mr-1"></i>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-phone mr-1"></i>Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="e.g. 98XXXXXXXX"
                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock mr-1"></i>Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Min. 6 characters" required>
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock mr-1"></i>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control"
                       placeholder="Re-enter password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block mt-3">
                <i class="fas fa-user-plus mr-2"></i>Register
            </button>
        </form>
        <hr>
        <p class="text-center mb-0">Already have an account?
            <a href="login.php" class="font-weight-bold">Login here</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
