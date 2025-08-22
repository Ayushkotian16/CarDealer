<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Ensure user is admin
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access denied. Admins only.");
}

$error = "";
$success = "";

// Directory to store uploaded images
$upload_dir = '../assets/images/cars/';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $make = trim($_POST['make'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = (int)($_POST['year'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $mileage = (int)($_POST['mileage'] ?? 0);
    $color = trim($_POST['color'] ?? '');
    $transmission = trim($_POST['transmission'] ?? '');
    $fuel_type = trim($_POST['fuel_type'] ?? '');
    $body_style = trim($_POST['body_style'] ?? '');
    $interior_color = trim($_POST['interior_color'] ?? '');
    $engine = trim($_POST['engine'] ?? '');
    $drive_type = trim($_POST['drive_type'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = trim($_POST['status'] ?? 'available');

    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['image']['tmp_name'];
        $filename = basename($_FILES['image']['name']);
        $target_file = $upload_dir . $filename;

        // Create upload directory if not exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Move uploaded file
        if (move_uploaded_file($tmp_name, $target_file)) {
            // Store relative path for database
            $image_path = 'assets/images/cars/' . $filename;
        } else {
            $error = "Failed to upload image.";
        }
    }

    // Basic validation
    if (empty($make) || empty($model) || $year <= 0 || $price <= 0 || $mileage < 0 || empty($status) || empty($fuel_type)) {
        $error = "Please fill in all required fields with valid values.";
    }

    if (!$error) {
        // Insert into cars table with all columns
        $stmt = mysqli_prepare($mysqli, "INSERT INTO cars (make, model, year, price, mileage, color, transmission, fuel_type, body_style, interior_color, engine, drive_type, description, status, image, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'ssidissssssssss', $make, $model, $year, $price, $mileage, $color, $transmission, $fuel_type, $body_style, $interior_color, $engine, $drive_type, $description, $status, $image_path);
            if (mysqli_stmt_execute($stmt)) {
                $success = "Car added successfully.";
            } else {
                $error = "Failed to add car: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Failed to prepare statement: " . mysqli_error($mysqli);
        }
    }
}

// Include admin header for styles and scripts
include '../includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Add New Car</h1>
    <a href="manage_cars.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Cars
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success">
        <?php echo $success; ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" action="add_car_custom.php" class="needs-validation" novalidate enctype="multipart/form-data">
            <div class="row">
            <div class="col-md-6 mb-3">
                <label for="make" class="form-label">Make*</label>
                <select class="form-select" id="make" name="make" required>
                    <option value="">Select Make</option>
                    <option value="Toyota">Toyota</option>
                    <option value="Honda">Honda</option>
                    <option value="Ford">Ford</option>
                    <option value="Chevrolet">Chevrolet</option>
                    <option value="BMW">BMW</option>
                    <option value="Mercedes-Benz">Mercedes-Benz</option>
                    <option value="Audi">Audi</option>
                    <option value="Hyundai">Hyundai</option>
                    <option value="Nissan">Nissan</option>
                    <option value="Volkswagen">Volkswagen</option>
                    <!-- Add more makes as needed -->
                </select>
                <div class="invalid-feedback">Please select the car make.</div>
            </div>
            
            <div class="col-md-6 mb-3">
                <label for="model" class="form-label">Model*</label>
                <input type="text" class="form-control" id="model" name="model" required>
                <div class="invalid-feedback">Please enter the car model.</div>
            </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="year" class="form-label">Year*</label>
                    <input type="text" class="form-control" id="year" name="year" required>
                    <div class="invalid-feedback">Please enter a valid year.</div>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="price" class="form-label">Price ($)*</label>
                    <input type="text" class="form-control" id="price" name="price" required>
                    <div class="invalid-feedback">Please enter a valid price.</div>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="mileage" class="form-label">Mileage*</label>
                    <input type="text" class="form-control" id="mileage" name="mileage" required>
                    <div class="invalid-feedback">Please enter the mileage.</div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="color" class="form-label">Exterior Color</label>
                    <input type="text" class="form-control" id="color" name="color">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="interior_color" class="form-label">Interior Color</label>
                    <input type="text" class="form-control" id="interior_color" name="interior_color">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="body_style" class="form-label">Body Style</label>
                    <input type="text" class="form-control" id="body_style" name="body_style">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                <label for="transmission" class="form-label">Transmission</label>
                <select class="form-select" id="transmission" name="transmission">
                    <option value="">Select Transmission</option>
                    <option value="Automatic">Automatic</option>
                    <option value="Manual">Manual</option>
                    <option value="CVT">CVT</option>
                    <option value="Semi-Automatic">Semi-Automatic</option>
                </select>
            </div>
            
            <div class="col-md-4 mb-3">
                <label for="fuel_type" class="form-label">Fuel Type</label>
                <select class="form-select" id="fuel_type" name="fuel_type" required>
                    <option value="">Select Fuel Type</option>
                    <option value="Petrol">Petrol</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Electric">Electric</option>
                    <option value="Hybrid">Hybrid</option>
                </select>
                <div class="invalid-feedback">Please select a fuel type.</div>
            </div>
            
            <div class="col-md-4 mb-3">
                <label for="drive_type" class="form-label">Drive Type</label>
                <select class="form-select" id="drive_type" name="drive_type">
                    <option value="">Select Drive Type</option>
                    <option value="FWD">FWD</option>
                    <option value="RWD">RWD</option>
                    <option value="AWD">AWD</option>
                    <option value="4WD">4WD</option>
                </select>
            </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="engine" class="form-label">Engine</label>
                    <input type="text" class="form-control" id="engine" name="engine" placeholder="e.g. 2.0L 4-Cylinder">
                </div>
                
                <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="5"></textarea>
            </div>
            
            <div class="mb-3">
                <label for="image" class="form-label">Car Image</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                <div class="invalid-feedback">Please upload an image of the car.</div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="available" selected>Available</option>
                        <option value="sold">Sold</option>
                        <option value="rented">Rented</option>
                    </select>
                </div>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <a href="manage_cars.php" class="btn btn-secondary me-md-2">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Car</button>
            </div>
        </form>
    </div>
</div>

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
