<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once 'config/db.php';
$result = mysqli_query($conn, "SELECT * FROM car WHERE status='available' LIMIT 4");
?>
<?php include 'includes/header.php'; ?>

<div class="hero-section text-center mb-0">
    <div class="container">
        <h1><i class="fas fa-car mr-3"></i>Rent Your Dream Car</h1>
        <p class="mb-4">Affordable, reliable car rentals across Nepal. Book in minutes.</p>
        <a href="user/cars.php" class="btn btn-light btn-lg font-weight-bold px-5">
            <i class="fas fa-search mr-2"></i>Browse Cars
        </a>
        <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="register.php" class="btn btn-outline-light btn-lg ml-3 px-5">
            <i class="fas fa-user-plus mr-2"></i>Register Free
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="row text-center my-5">
    <div class="col-md-4">
        <div class="p-4">
            <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
            <h5 class="font-weight-bold">Fully Insured</h5>
            <p class="text-muted">Every rental comes with full insurance coverage.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4">
            <div style="font-size: 3rem; color: #28a745; margin-bottom: 1rem; font-weight: bold;">रु</div>
            <h5 class="font-weight-bold">Pay with eSewa</h5>
            <p class="text-muted">Fast and secure digital payments via eSewa.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="p-4">
            <i class="fas fa-headset fa-3x text-warning mb-3"></i>
            <h5 class="font-weight-bold">24/7 Support</h5>
            <p class="text-muted">Our team is always available to help you.</p>
        </div>
    </div>
</div>

<h3 class="font-weight-bold mb-4"><i class="fas fa-car mr-2 text-primary"></i>Available Cars</h3>
<div class="row">
    <?php while ($car = mysqli_fetch_assoc($result)):
        $img_file = !empty($car['image']) ? $car['image'] : 'default_car.jpg';
        $img_src  = '/car_rental/assets/images/' . htmlspecialchars($img_file);
        $placeholder = '/car_rental/assets/images/no_image.jpg';
    ?>
    <div class="col-md-3 mb-4">
        <div class="card car-card h-100">
            <img src="<?php echo $img_src; ?>"
                 onerror="this.src='<?php echo $placeholder; ?>'"
                 alt="<?php echo htmlspecialchars($car['brand'].' '.$car['model']); ?>"
                 style="width:100%;height:200px;object-fit:cover;">
            <div class="card-body">
                <h5 class="card-title font-weight-bold">
                    <?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>
                </h5>
                <p class="text-muted mb-1"><i class="fas fa-gas-pump mr-1"></i><?php echo $car['fuel_type']; ?></p>
                <span class="price-badge">रु. <?php echo number_format($car['price_per_day'], 0); ?>/day</span>
                <div class="mt-3">
                    <a href="user/car_detail.php?id=<?php echo $car['car_id']; ?>" class="btn btn-primary btn-block">View & Rent</a>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<div class="text-center mt-3 mb-5">
    <a href="user/cars.php" class="btn btn-outline-primary btn-lg">
        <i class="fas fa-th mr-2"></i>View All Cars
    </a>
</div>

<?php include 'includes/footer.php'; ?>
