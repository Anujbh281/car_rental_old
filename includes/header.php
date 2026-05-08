<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental Nepal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="/car_rental/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <a class="navbar-brand font-weight-bold" href="/car_rental/index.php">
        <i class="fas fa-car mr-2"></i>CarRental Nepal
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="/car_rental/index.php"><i class="fas fa-home mr-1"></i>Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/car_rental/user/cars.php"><i class="fas fa-car mr-1"></i>Cars</a>
            </li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="/car_rental/user/my_rentals.php"><i class="fas fa-list mr-1"></i>My Rentals</a>
                </li>
                <li class="nav-item">
                    <span class="nav-link text-warning"><i class="fas fa-user mr-1"></i><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/car_rental/logout.php"><i class="fas fa-sign-out-alt mr-1"></i>Logout</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="/car_rental/login.php"><i class="fas fa-sign-in-alt mr-1"></i>Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/car_rental/register.php"><i class="fas fa-user-plus mr-1"></i>Register</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<div class="container mt-4">
