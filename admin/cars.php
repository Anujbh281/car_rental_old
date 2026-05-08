<?php
require_once '../includes/admin_auth_check.php';
require_once '../config/db.php';

$msg   = '';
$error = '';

$upload_dir = '../assets/images/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if (isset($_POST['add_car'])) {
    $brand  = mysqli_real_escape_string($conn, trim($_POST['brand']));
    $model  = mysqli_real_escape_string($conn, trim($_POST['model']));
    $price  = (float)$_POST['price_per_day'];
    $fuel   = mysqli_real_escape_string($conn, $_POST['fuel_type']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $image  = 'default_car.jpg';

    if (isset($_FILES['car_image']) && $_FILES['car_image']['error'] === 0) {
        $allowed  = ['jpg', 'jpeg', 'png', 'webp'];
        $file_ext = strtolower(pathinfo($_FILES['car_image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, $allowed)) {
            $new_name = 'car_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            if (move_uploaded_file($_FILES['car_image']['tmp_name'], $upload_dir . $new_name)) {
                $image = $new_name;
            } else {
                $error = 'Image upload failed. Make sure assets/images/ folder exists and has write permission.';
            }
        } else {
            $error = 'Only JPG, JPEG, PNG, WEBP images are allowed.';
        }
    }

    if (!$error && $brand && $model && $price > 0) {
        $img_esc = mysqli_real_escape_string($conn, $image);
        $sql = "INSERT INTO car (brand, model, price_per_day, fuel_type, status, image)
                VALUES ('$brand','$model',$price,'$fuel','$status','$img_esc')";
        mysqli_query($conn, $sql) ? $msg = 'Car added successfully!' : $error = 'Database error: ' . mysqli_error($conn);
    } elseif (!$error) {
        $error = 'Please fill in all required fields.';
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $car_id = (int)$_GET['delete'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM car WHERE car_id=$car_id"));
    if ($row && $row['image'] !== 'default_car.jpg' && file_exists($upload_dir . $row['image'])) {
        unlink($upload_dir . $row['image']);
    }
    mysqli_query($conn, "DELETE FROM car WHERE car_id=$car_id");
    $msg = 'Car deleted.';
}

if (isset($_POST['edit_car'])) {
    $car_id = (int)$_POST['car_id'];
    $brand  = mysqli_real_escape_string($conn, trim($_POST['brand']));
    $model  = mysqli_real_escape_string($conn, trim($_POST['model']));
    $price  = (float)$_POST['price_per_day'];
    $fuel   = mysqli_real_escape_string($conn, $_POST['fuel_type']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $cur    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM car WHERE car_id=$car_id"));
    $image  = $cur['image'] ?? 'default_car.jpg';

    if (isset($_FILES['car_image']) && $_FILES['car_image']['error'] === 0) {
        $allowed  = ['jpg', 'jpeg', 'png', 'webp'];
        $file_ext = strtolower(pathinfo($_FILES['car_image']['name'], PATHINFO_EXTENSION));
        if (in_array($file_ext, $allowed)) {
            $new_name = 'car_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            if (move_uploaded_file($_FILES['car_image']['tmp_name'], $upload_dir . $new_name)) {
                if ($image !== 'default_car.jpg' && file_exists($upload_dir . $image)) unlink($upload_dir . $image);
                $image = $new_name;
            } else {
                $error = 'Image upload failed. Check folder permissions.';
            }
        } else {
            $error = 'Only JPG, JPEG, PNG, WEBP images are allowed.';
        }
    }

    if (!$error) {
        $img_esc = mysqli_real_escape_string($conn, $image);
        $sql = "UPDATE car SET brand='$brand', model='$model', price_per_day=$price,
                fuel_type='$fuel', status='$status', image='$img_esc' WHERE car_id=$car_id";
        mysqli_query($conn, $sql) ? $msg = 'Car updated!' : $error = 'Update failed: ' . mysqli_error($conn);
    }
}

$cars = mysqli_query($conn, "SELECT * FROM car ORDER BY car_id DESC");
?>
<?php include 'header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="font-weight-bold mb-0"><i class="fas fa-car mr-2 text-primary"></i>Manage Cars</h4>
    <button class="btn btn-primary" data-toggle="modal" data-target="#addCarModal">
        <i class="fas fa-plus mr-2"></i>Add New Car
    </button>
</div>

<?php if ($msg):  echo "<div class='alert alert-success'><i class='fas fa-check-circle mr-2'></i>$msg</div>"; endif; ?>
<?php if ($error): echo "<div class='alert alert-danger'><i class='fas fa-exclamation-circle mr-2'></i>$error</div>"; endif; ?>

<?php if (!is_writable($upload_dir)): ?>
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle mr-2"></i>
    <strong>Warning:</strong> The <code>assets/images/</code> folder is not writable. Image uploads will fail.
    Right-click the folder &rarr; Properties &rarr; Security &rarr; give Full Control.
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th><th>Image</th><th>Brand</th><th>Model</th>
                        <th>Price/Day</th><th>Fuel</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $count = 0; while ($car = mysqli_fetch_assoc($cars)): $count++;
                    $img_file = $car['image'] ?? 'default_car.jpg';
                    $img_src  = '/car_rental/assets/images/' . htmlspecialchars($img_file); ?>
                    <tr>
                        <td><?php echo $car['car_id']; ?></td>
                        <td>
                            <img src="<?php echo $img_src; ?>"
                                 onerror="this.src='/car_rental/assets/images/no_image.jpg'"
                                 style="width:70px;height:45px;object-fit:cover;border-radius:6px;border:1px solid #dee2e6;">
                        </td>
                        <td><strong><?php echo htmlspecialchars($car['brand']); ?></strong></td>
                        <td><?php echo htmlspecialchars($car['model']); ?></td>
                        <td>रु. <?php echo number_format($car['price_per_day'], 2); ?></td>
                        <td><?php echo $car['fuel_type']; ?></td>
                        <td>
                            <?php if ($car['status']==='available'): ?>
                                <span class="badge badge-success">Available</span>
                            <?php elseif ($car['status']==='rented'): ?>
                                <span class="badge badge-warning text-dark">Rented</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Maintenance</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning edit-btn"
                                data-id="<?php echo $car['car_id']; ?>"
                                data-brand="<?php echo htmlspecialchars($car['brand']); ?>"
                                data-model="<?php echo htmlspecialchars($car['model']); ?>"
                                data-price="<?php echo $car['price_per_day']; ?>"
                                data-fuel="<?php echo $car['fuel_type']; ?>"
                                data-status="<?php echo $car['status']; ?>"
                                data-image="<?php echo htmlspecialchars($img_file); ?>"
                                data-toggle="modal" data-target="#editCarModal">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="cars.php?delete=<?php echo $car['car_id']; ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this car?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if ($count === 0): ?>
                    <tr><td colspan="8" class="text-center text-muted py-5">
                        <i class="fas fa-car fa-2x mb-2 d-block"></i>No cars yet. Click "Add New Car".
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ADD CAR MODAL -->
<div class="modal fade" id="addCarModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus mr-2"></i>Add New Car</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Brand</label>
                                <input type="text" name="brand" class="form-control" placeholder="e.g. Toyota" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Model</label>
                                <input type="text" name="model" class="form-control" placeholder="e.g. Corolla" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Price Per Day (रु.)</label>
                                <input type="number" name="price_per_day" class="form-control" placeholder="e.g. 2500" step="0.01" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Fuel Type</label>
                                <select name="fuel_type" class="form-control">
                                    <option>Petrol</option><option>Diesel</option>
                                    <option>Electric</option><option>Hybrid</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="available">Available</option>
                                    <option value="rented">Rented</option>
                                    <option value="maintenance">Maintenance</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-image mr-1"></i> Car Image</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="car_image"
                                   id="add_car_image" accept=".jpg,.jpeg,.png,.webp">
                            <label class="custom-file-label" for="add_car_image">Choose image...</label>
                        </div>
                        <small class="text-muted">JPG, PNG or WEBP. Leave empty to use a placeholder.</small>
                    </div>
                    <div id="add_preview_box" style="display:none;" class="mt-2">
                        <p class="small font-weight-bold text-muted mb-1">Preview:</p>
                        <img id="add_preview_img" src=""
                             style="width:100%;max-height:200px;object-fit:cover;border-radius:10px;border:2px solid #dee2e6;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_car" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i>Add Car
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT CAR MODAL -->
<div class="modal fade" id="editCarModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Car</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="car_id" id="edit_car_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Brand</label>
                                <input type="text" name="brand" id="edit_brand" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Model</label>
                                <input type="text" name="model" id="edit_model" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Price Per Day</label>
                                <input type="number" name="price_per_day" id="edit_price" class="form-control" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Fuel Type</label>
                                <select name="fuel_type" id="edit_fuel" class="form-control">
                                    <option>Petrol</option><option>Diesel</option>
                                    <option>Electric</option><option>Hybrid</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" id="edit_status" class="form-control">
                                    <option value="available">Available</option>
                                    <option value="rented">Rented</option>
                                    <option value="maintenance">Maintenance</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-image mr-1"></i> Current Image</label>
                        <img id="edit_current_img" src=""
                             onerror="this.src='/car_rental/assets/images/no_image.jpg'"
                             style="width:100%;height:180px;object-fit:cover;border-radius:10px;border:2px solid #dee2e6;">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-upload mr-1"></i> Upload New Image (optional)</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="car_image"
                                   id="edit_image_input" accept=".jpg,.jpeg,.png,.webp">
                            <label class="custom-file-label" for="edit_image_input">Choose new image...</label>
                        </div>
                        <small class="text-muted">Leave empty to keep the current image.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_car" class="btn btn-warning">
                        <i class="fas fa-save mr-1"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.custom-file-input').forEach(function(input) {
    input.addEventListener('change', function() {
        var fileName = this.files[0] ? this.files[0].name : 'Choose image...';
        this.nextElementSibling.textContent = fileName;
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            var inputId = this.id;
            reader.onload = function(e) {
                if (inputId === 'add_car_image') {
                    document.getElementById('add_preview_box').style.display = 'block';
                    document.getElementById('add_preview_img').src = e.target.result;
                } else {
                    document.getElementById('edit_current_img').src = e.target.result;
                }
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});

document.querySelectorAll('.edit-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.getElementById('edit_car_id').value = this.dataset.id;
        document.getElementById('edit_brand').value  = this.dataset.brand;
        document.getElementById('edit_model').value  = this.dataset.model;
        document.getElementById('edit_price').value  = this.dataset.price;
        document.getElementById('edit_fuel').value   = this.dataset.fuel;
        document.getElementById('edit_status').value = this.dataset.status;
        document.getElementById('edit_current_img').src =
            '/car_rental/assets/images/' + (this.dataset.image || 'default_car.jpg');
        document.querySelector('#editCarModal .custom-file-label').textContent = 'Choose new image...';
    });
});
</script>

<?php include 'footer.php'; ?>
