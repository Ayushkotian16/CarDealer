<?php
// Include database connection and functions
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Set page title and current page for header
$page_title = "Admin Dashboard";
$current_page = "dashboard";

// Ensure user is admin
require_admin();

// Handle delete car request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $mysqli->prepare("DELETE FROM cars WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('i', $delete_id);
        $result = $stmt->execute();
        $stmt->close();
        if ($result) {
            if (isset($_SESSION['user_id'])) {
                log_activity($mysqli, $_SESSION['user_id'], 'delete_car', "Deleted car ID: {$delete_id}");
            }
            $_SESSION['admin_alert_message'] = "Car deleted successfully.";
            $_SESSION['admin_alert_type'] = "success";
        } else {
            $_SESSION['admin_alert_message'] = "Failed to delete car.";
            $_SESSION['admin_alert_type'] = "danger";
        }
    } else {
        $_SESSION['admin_alert_message'] = "Failed to prepare delete statement.";
        $_SESSION['admin_alert_type'] = "danger";
    }
    header("Location: dashboard.php");
    exit;
}

// Fetch all cars from cars table
$query = "SELECT * FROM cars ORDER BY created_at DESC";
$result = $mysqli->query($query);
$cars = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }
    $result->free();
} else {
    die("Error fetching cars: " . $mysqli->error);
}

// Include admin header
include '../includes/admin_header.php';

// Remove references to reports and settings pages if they are linked in dashboard.php or scripts
// (No changes needed here if dashboard.php does not reference these pages)
?>

<div class="row">
    <?php if (empty($cars)): ?>
        <p class="text-center">No cars found.</p>
    <?php else: ?>
        <?php foreach ($cars as $car): ?>
            <div class="col-md-4 mb-4">
                <div class="car-card">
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
<div class="car-image" style="background-image: url('<?php echo htmlspecialchars(get_car_image_url($car['image'])); ?>');"></div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']); ?></h5>
                        <p class="car-price">$<?php echo number_format($car['price'], 2); ?></p>
                        <div class="car-features">
                            <div class="car-feature"><i class="fas fa-tachometer-alt"></i> <?php echo htmlspecialchars($car['mileage']); ?> mi</div>
                            <div class="car-feature"><i class="fas fa-gas-pump"></i> <?php echo htmlspecialchars($car['fuel_type']); ?></div>
                            <div class="car-feature"><i class="fas fa-cogs"></i> <?php echo htmlspecialchars($car['transmission']); ?></div>
                        </div>
                        <a href="edit_car.php?id=<?php echo $car['id']; ?>" class="btn btn-primary btn-sm me-2">Edit</a>
                        <a href="dashboard.php?delete_id=<?php echo $car['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this car?');">Delete</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include '../includes/admin_footer.php'; ?>
