<?php
// Include database connection and functions
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Set page title and current page for header
$page_title = "Add New Car";
$current_page = "manage_cars";

// Ensure user is admin
require_admin();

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
    $description = sanitize_input($_POST['description'] ?? '');
    $status = sanitize_input($_POST['status'] ?? 'available');
    
    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/images/cars/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $tmp_name = $_FILES['image']['tmp_name'];
        $filename = basename($_FILES['image']['name']);
        $target_file = $upload_dir . $filename;
        if (move_uploaded_file($tmp_name, $target_file)) {
            $image_path = 'assets/images/cars/' . $filename;
        } else {
            $error = "Failed to upload image.";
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
    } else {
        // Insert new car
        $stmt = $mysqli->prepare("
            INSERT INTO cars (
                make, model, year, price, mileage, color, transmission, fuel_type, body_style, 
                interior_color, engine, drive_type, description, status, image, created_at, updated_at
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW()
            )
        ");
        
        $image_to_store = $image_path ?: 'assets/images/example.jpg';
        
        $result = $stmt->bind_param(
            "ssidissssssssss",
            $make, $model, $year, $price, $mileage, $color, $transmission, $fuel_type, $body_style,
            $interior_color, $engine, $drive_type, $description, $status, $image_to_store
        );
        
        if ($result) {
            if ($stmt->execute()) {
                $car_id = $mysqli->insert_id;
                
                // Log activity
                log_activity($mysqli, $_SESSION['user_id'], 'add_car', "Added new car: {$year} {$make} {$model}");
                
                $_SESSION['admin_alert_message'] = "Car added successfully.";
                $_SESSION['admin_alert_type'] = "success";
                
                // Redirect to manage cars page
                header("Location: manage_cars.php");
                exit;
            } else {
                $error = "Failed to add car. Please try again.";
            }
        } else {
            $error = "Failed to bind parameters.";
        }
    }
}

// Include admin header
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
        <form method="POST" action="add_car.php" class="needs-validation" novalidate>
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
                <select class="form-select" id="fuel_type" name="fuel_type">
                    <option value="">Select Fuel Type</option>
                    <option value="Gasoline">Gasoline</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Electric">Electric</option>
                    <option value="Hybrid">Hybrid</option>
                </select>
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
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                <small class="text-muted">Upload an image of the car. If left empty, a default image will be used.</small>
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
