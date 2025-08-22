<?php
// Include database connection and functions
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Set page title and current page for header
$page_title = "Edit Car";
$current_page = "manage_cars";

// Ensure user is admin
require_admin();

// Get car ID from URL
$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// If no valid car ID, redirect to manage cars page
if ($car_id <= 0) {
    $_SESSION['admin_alert_message'] = "Invalid car ID.";
    $_SESSION['admin_alert_type'] = "danger";
    header("Location: manage_cars.php");
    exit;
}

// Get car details
$car = get_car_by_id($mysqli, $car_id);

// If car doesn't exist, redirect to manage cars page
if (!$car) {
    $_SESSION['admin_alert_message'] = "Car not found.";
    $_SESSION['admin_alert_type'] = "danger";
    header("Location: manage_cars.php");
    exit;
}

// Initialize variables
$error = "";
$success = "";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize input data
    $make = sanitize_input($_POST['make'] ?? '');
    $model = sanitize_input($_POST['model'] ?? '');
    $year = (int)($_POST['year'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $mileage = (int)($_POST['mileage'] ?? 0);
    $color = sanitize_input($_POST['color'] ?? '');
    $transmission = sanitize_input($_POST['transmission'] ?? '');
    $fuel_type = sanitize_input($_POST['fuel_type'] ?? '');
    $body_style = sanitize_input($_POST['body_style'] ?? '');
    $interior_color = sanitize_input($_POST['interior_color'] ?? '');
    $engine = sanitize_input($_POST['engine'] ?? '');
    $drive_type = sanitize_input($_POST['drive_type'] ?? '');
    $fuel_economy = sanitize_input($_POST['fuel_economy'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $status = sanitize_input($_POST['status'] ?? 'available');
    
    // Handle file upload for image
    $image = $car['image']; // default to existing image
    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $error = "Error uploading image.";
        } elseif (!in_array($_FILES['image']['type'], $allowed_types)) {
            $error = "Invalid image type. Only JPG, PNG, and GIF are allowed.";
        } elseif ($_FILES['image']['size'] > $max_size) {
            $error = "Image size exceeds 2MB limit.";
        } else {
            $upload_dir = __DIR__ . '/../uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_filename = uniqid('car_', true) . '.' . $ext;
            $destination = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $image = $new_filename;
            } else {
                $error = "Failed to move uploaded file.";
            }
        }
    }
    
    // Validate required fields
    if (empty($make) || empty($model) || empty($year) || empty($price)) {
        $error = "Please fill in all required fields.";
    } elseif ($price <= 0) {
        $error = "Price must be greater than zero.";
    } elseif ($year < 1950 || $year > date('Y') + 1) {
        $error = "Please enter a valid year.";
    } elseif ($mileage < 0) {
        $error = "Mileage cannot be negative.";
    }
    
    if (empty($error)) {
        // Update car
        $stmt = mysqli_prepare($mysqli, "
            UPDATE cars SET
                make = ?, model = ?, year = ?, price = ?, mileage = ?, color = ?, 
                transmission = ?, fuel_type = ?, body_style = ?, interior_color = ?, 
                engine = ?, drive_type = ?, fuel_economy = ?, description = ?, 
                status = ?, image = ?, updated_at = NOW()
            WHERE id = ?
        ");
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssidssssssssssssi', $make, $model, $year, $price, $mileage, $color, $transmission, $fuel_type, $body_style, $interior_color, $engine, $drive_type, $fuel_economy, $description, $status, $image, $car_id);
            $result = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } else {
            $result = false;
        }
        
if ($result) {
    // Log activity if user_id is set
    if (isset($_SESSION['user_id'])) {
        log_activity($mysqli, $_SESSION['user_id'], 'edit_car', "Updated car: {$year} {$make} {$model}");
    }
    
    // Set success message
    $_SESSION['admin_alert_message'] = "Car updated successfully.";
    $_SESSION['admin_alert_type'] = "success";
    
    // Refresh car data
    $car = get_car_by_id($mysqli, $car_id);
    
    // Optional: Redirect to manage cars page
    // header("Location: manage_cars.php");
    // exit;
    
    $success = "Car updated successfully.";
} else {
    $error = "Failed to update car. Please try again.";
}
    }
}

// Include admin header
include '../includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Edit Car</h1>
    <a href="manage_cars.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Cars
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<?php
// Removed local success message display to avoid duplicate messages
// Success messages are handled via session alerts in admin_header.php
?>

<div class="card">
    <div class="card-body">
<form method="POST" action="edit_car.php?id=<?php echo $car_id; ?>" class="needs-validation" novalidate enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="make" class="form-label">Make*</label>
                    <input type="text" class="form-control" id="make" name="make" value="<?php echo htmlspecialchars($car['make']); ?>" required>
                    <div class="invalid-feedback">Please enter the car make.</div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="model" class="form-label">Model*</label>
                    <input type="text" class="form-control" id="model" name="model" value="<?php echo htmlspecialchars($car['model']); ?>" required>
                    <div class="invalid-feedback">Please enter the car model.</div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="year" class="form-label">Year*</label>
                    <input type="number" class="form-control" id="year" name="year" min="1950" max="<?php echo date('Y') + 1; ?>" value="<?php echo $car['year']; ?>" required>
                    <div class="invalid-feedback">Please enter a valid year.</div>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="price" class="form-label">Price ₹*</label>
                    <input type="number" class="form-control" id="price" name="price" min="1" step="0.01" value="<?php echo $car['price']; ?>" required>
                    <div class="invalid-feedback">Please enter a valid price.</div>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="mileage" class="form-label">Mileage*</label>
                    <input type="number" class="form-control" id="mileage" name="mileage" min="0" value="<?php echo $car['mileage']; ?>" required>
                    <div class="invalid-feedback">Please enter the mileage.</div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="color" class="form-label">Exterior Color</label>
                    <input type="text" class="form-control" id="color" name="color" value="<?php echo htmlspecialchars($car['color'] ?? ''); ?>">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="interior_color" class="form-label">Interior Color</label>
                    <input type="text" class="form-control" id="interior_color" name="interior_color" value="<?php echo htmlspecialchars($car['interior_color'] ?? ''); ?>">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="body_style" class="form-label">Body Style</label>
                    <select class="form-select" id="body_style" name="body_style">
                        <option value="">Select Body Style</option>
                        <option value="Sedan" <?php echo ($car['body_style'] ?? '') === 'Sedan' ? 'selected' : ''; ?>>Sedan</option>
                        <option value="SUV" <?php echo ($car['body_style'] ?? '') === 'SUV' ? 'selected' : ''; ?>>SUV</option>
                        <option value="Coupe" <?php echo ($car['body_style'] ?? '') === 'Coupe' ? 'selected' : ''; ?>>Coupe</option>
                        <option value="Convertible" <?php echo ($car['body_style'] ?? '') === 'Convertible' ? 'selected' : ''; ?>>Convertible</option>
                        <option value="Hatchback" <?php echo ($car['body_style'] ?? '') === 'Hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                        <option value="Wagon" <?php echo ($car['body_style'] ?? '') === 'Wagon' ? 'selected' : ''; ?>>Wagon</option>
                        <option value="Truck" <?php echo ($car['body_style'] ?? '') === 'Truck' ? 'selected' : ''; ?>>Truck</option>
                        <option value="Van" <?php echo ($car['body_style'] ?? '') === 'Van' ? 'selected' : ''; ?>>Van</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="transmission" class="form-label">Transmission</label>
                    <select class="form-select" id="transmission" name="transmission">
                        <option value="">Select Transmission</option>
                        <option value="Automatic" <?php echo ($car['transmission'] ?? '') === 'Automatic' ? 'selected' : ''; ?>>Automatic</option>
                        <option value="Manual" <?php echo ($car['transmission'] ?? '') === 'Manual' ? 'selected' : ''; ?>>Manual</option>
                        <option value="CVT" <?php echo ($car['transmission'] ?? '') === 'CVT' ? 'selected' : ''; ?>>CVT</option>
                        <option value="Semi-Automatic" <?php echo ($car['transmission'] ?? '') === 'Semi-Automatic' ? 'selected' : ''; ?>>Semi-Automatic</option>
                    </select>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="fuel_type" class="form-label">Fuel Type</label>
                    <select class="form-select" id="fuel_type" name="fuel_type">
                        <option value="">Select Fuel Type</option>
                        <option value="Gasoline" <?php echo ($car['fuel_type'] ?? '') === 'Gasoline' ? 'selected' : ''; ?>>Petrol</option>
                        <option value="Diesel" <?php echo ($car['fuel_type'] ?? '') === 'Diesel' ? 'selected' : ''; ?>>Diesel</option>
                        <option value="Hybrid" <?php echo ($car['fuel_type'] ?? '') === 'Hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                        <option value="Electric" <?php echo ($car['fuel_type'] ?? '') === 'Electric' ? 'selected' : ''; ?>>Electric</option>
                        <option value="Flex-Fuel" <?php echo ($car['fuel_type'] ?? '') === 'Flex-Fuel' ? 'selected' : ''; ?>>Flex-Fuel</option>
                    </select>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="drive_type" class="form-label">Drive Type</label>
                    <select class="form-select" id="drive_type" name="drive_type">
                        <option value="">Select Drive Type</option>
                        <option value="FWD" <?php echo ($car['drive_type'] ?? '') === 'FWD' ? 'selected' : ''; ?>>FWD</option>
                        <option value="RWD" <?php echo ($car['drive_type'] ?? '') === 'RWD' ? 'selected' : ''; ?>>RWD</option>
                        <option value="AWD" <?php echo ($car['drive_type'] ?? '') === 'AWD' ? 'selected' : ''; ?>>AWD</option>
                        <option value="4WD" <?php echo ($car['drive_type'] ?? '') === '4WD' ? 'selected' : ''; ?>>4WD</option>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="engine" class="form-label">Engine</label>
                    <input type="text" class="form-control" id="engine" name="engine" value="<?php echo htmlspecialchars($car['engine'] ?? ''); ?>" placeholder="e.g. 2.0L 4-Cylinder">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="fuel_economy" class="form-label">Fuel Economy (MPG)</label>
                    <input type="text" class="form-control" id="fuel_economy" name="fuel_economy" value="<?php echo htmlspecialchars($car['fuel_economy'] ?? ''); ?>" placeholder="e.g. 25 city / 32 highway">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="5"><?php echo htmlspecialchars($car['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label">Upload Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    <small class="text-muted">Upload an image of the car. If left empty, the current image will be kept.</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="available" <?php echo $car['status'] === 'available' ? 'selected' : ''; ?>>Available</option>
                        <option value="sold" <?php echo $car['status'] === 'sold' ? 'selected' : ''; ?>>Sold</option>
                        <option value="rented" <?php echo $car['status'] === 'rented' ? 'selected' : ''; ?>>Rented</option>
                    </select>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <a href="manage_cars.php" class="btn btn-secondary me-md-2">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Car</button>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($car['image'])): ?>
<?php
if (!function_exists('get_car_image_url')) {
    function get_car_image_url($image) {
        if (empty($image)) {
            return '../assets/images/default-car.png'; // default image path
        }
        if (preg_match('/^https?:\/\//', $image)) {
            return $image;
        }
        return '../uploads/' . $image;
    }
}
?>
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Current Image Preview</h5>
    </div>
    <div class="card-body">
        <div class="text-center">
            <div style="max-width: 400px; height: 300px; background-image: url('<?php echo htmlspecialchars(get_car_image_url($car['image'])); ?>'); background-size: contain; background-position: center; background-repeat: no-repeat; margin: 0 auto;"></div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.needs-validation');
    
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        form.classList.add('was-validated');
    }, false);
});
</script>

<?php include '../includes/admin_footer.php'; ?>
