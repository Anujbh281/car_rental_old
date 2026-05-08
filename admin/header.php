<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | CarRental Nepal</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="/car_rental/assets/css/style.css">
</head>
<body>

<div class="d-flex">

<!-- Sidebar -->
<div class="admin-sidebar d-none d-md-flex flex-column" style="width:240px;min-width:240px;">
    <div class="sidebar-header">
        <i class="fas fa-car mr-2"></i>Admin Panel
    </div>
    <nav class="nav flex-column mt-3">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])==='dashboard.php'?'active':''; ?>"
           href="/car_rental/admin/dashboard.php">
            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])==='cars.php'?'active':''; ?>"
           href="/car_rental/admin/cars.php">
            <i class="fas fa-car mr-2"></i>Manage Cars
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])==='users.php'?'active':''; ?>"
           href="/car_rental/admin/users.php">
            <i class="fas fa-users mr-2"></i>Manage Users
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])==='rentals.php'?'active':''; ?>"
           href="/car_rental/admin/rentals.php">
            <i class="fas fa-list mr-2"></i>Rentals
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])==='payments.php'?'active':''; ?>"
           href="/car_rental/admin/payments.php">
            <i class="fas fa-credit-card mr-2"></i>Payments
        </a>
        <hr style="border-color:rgba(255,255,255,0.15); margin:10px;">
        <a class="nav-link" href="/car_rental/admin/logout.php">
            <i class="fas fa-sign-out-alt mr-2"></i>Logout
        </a>
    </nav>
</div>

<!-- Main Content -->
<div class="flex-grow-1" style="min-height:100vh;background:#f8f9fa;">
    <!-- Top Bar -->
    <div class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center shadow-sm">
        <h6 class="mb-0 font-weight-bold text-dark">
            <i class="fas fa-user-shield mr-2 text-primary"></i>
            <?php echo htmlspecialchars($_SESSION['admin_email']); ?>
        </h6>
        <a href="/car_rental/admin/logout.php" class="btn btn-sm btn-outline-danger">
            <i class="fas fa-sign-out-alt mr-1"></i>Logout
        </a>
    </div>
    <div class="p-4">
