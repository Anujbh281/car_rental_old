<?php
require_once '../includes/auth_check.php';
require_once '../config/db.php';

$fuel_filter = isset($_GET['fuel']) ? mysqli_real_escape_string($conn, $_GET['fuel']) : '';
$filter = $fuel_filter ? "WHERE fuel_type='$fuel_filter' AND status='available'" : "WHERE status='available'";
$result = mysqli_query($conn, "SELECT * FROM car $filter ORDER BY car_id DESC");
?>
<?php include '../includes/header.php'; ?>

<h3 class="font-weight-bold mb-4">
    <i class="fas fa-car mr-2 text-primary"></i>Available Cars
</h3>

<!-- Filter Bar -->
<div class="mb-4">
    <a href="cars.php" class="btn btn-sm <?php echo !$fuel_filter ? 'btn-primary' : 'btn-outline-primary'; ?> mr-2">All</a>
    <a href="cars.php?fuel=Petrol"   class="btn btn-sm <?php echo $fuel_filter==='Petrol'   ? 'btn-primary':'btn-outline-primary'; ?> mr-2">Petrol</a>
    <a href="cars.php?fuel=Diesel"   class="btn btn-sm <?php echo $fuel_filter==='Diesel'   ? 'btn-primary':'btn-outline-primary'; ?> mr-2">Diesel</a>
    <a href="cars.php?fuel=Electric" class="btn btn-sm <?php echo $fuel_filter==='Electric' ? 'btn-primary':'btn-outline-primary'; ?> mr-2">Electric</a>
    <a href="cars.php?fuel=Hybrid"   class="btn btn-sm <?php echo $fuel_filter==='Hybrid'   ? 'btn-primary':'btn-outline-primary'; ?>">Hybrid</a>
</div>

<div class="row">
    <?php
    $count = 0;
    while ($car = mysqli_fetch_assoc($result)):
        $count++;
        $img_file = !empty($car['image']) ? $car['image'] : 'default_car.jpg';
        $img_src  = '/car_rental/assets/images/' . htmlspecialchars($img_file);
        $placeholder = '/car_rental/assets/images/no_image.jpg';
    ?>
    <div class="col-md-4 mb-4">
        <div class="card car-card h-100">
            <img src="<?php echo $img_src; ?>"
                 onerror="this.src='<?php echo $placeholder; ?>'"
                 alt="<?php echo htmlspecialchars($car['brand'].' '.$car['model']); ?>"
                 style="width:100%;height:220px;object-fit:cover;">
            <div class="card-body">
                <h5 class="font-weight-bold mb-1">
                    <?php echo htmlspecialchars($car['brand'] . ' ' . $car['model']); ?>
                </h5>
                <p class="text-muted small mb-2">
                    <i class="fas fa-gas-pump mr-1"></i><?php echo $car['fuel_type']; ?>
                    &nbsp;|&nbsp;
                    <span class="status-badge-available"><?php echo $car['status']; ?></span>
                </p>
                <div class="d-flex align-items-center justify-content-between mt-3">
                    <span class="price-badge">रु. <?php echo number_format($car['price_per_day'], 0); ?>/day</span>
                    <a href="car_detail.php?id=<?php echo $car['car_id']; ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-eye mr-1"></i>View & Rent
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>

    <?php if ($count === 0): ?>
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-3 d-block"></i>
            No cars available. <a href="cars.php">View all cars</a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
