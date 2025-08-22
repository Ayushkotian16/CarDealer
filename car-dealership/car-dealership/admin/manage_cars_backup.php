<?php
// Include database connection and functions
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Set page title and current page for header
$page_title = "Manage Cars";
$current_page = "manage_cars";

// Ensure user is admin
require_admin();

// Process car deletion if requested
if (isset($_GET['delete'])) {
    $car_id = (int)$_GET['delete'];
    
// Check if car exists
$car = get_car_by_id($mysqli, $car_id);

if ($car) {
    // Delete car
    $stmt = mysqli_prepare($mysqli, "DELETE FROM cars WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $car_id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
        if ($result) {
            // Log activity
            $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
            log_activity($mysqli, $user_id, 'delete_car', "Deleted car: {$car['year']} {$car['make']} {$car['model']}");
            
            $_SESSION['admin_alert_message'] = "Car deleted successfully.";
            $_SESSION['admin_alert_type'] = "success";
        } else {
            $_SESSION['admin_alert_message'] = "Failed to delete car.";
            $_SESSION['admin_alert_type'] = "danger";
        }
} else {
    $_SESSION['admin_alert_message'] = "Car not found.";
    $_SESSION['admin_alert_type'] = "danger";
}
    
    // Redirect to prevent resubmission
    header("Location: manage_cars.php");
    exit;
}

// Process status update if requested
if (isset($_GET['action']) && $_GET['action'] === 'update_status' && isset($_GET['id']) && isset($_GET['status'])) {
    $car_id = (int)$_GET['id'];
    $status = $_GET['status'];
    
    // Validate status
    $valid_statuses = ['available', 'sold', 'rented'];
    if (in_array($status, $valid_statuses)) {
// Update car status
$stmt = mysqli_prepare($mysqli, "UPDATE cars SET status = ?, updated_at = NOW() WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'si', $status, $car_id);
$result = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($result) {
    // Log activity
    log_activity($mysqli, $_SESSION['user_id'], 'update_car_status', "Updated car ID: {$car_id} status to {$status}");
    
    $_SESSION['admin_alert_message'] = "Car status updated successfully.";
    $_SESSION['admin_alert_type'] = "success";
} else {
    $_SESSION['admin_alert_message'] = "Failed to update car status.";
    $_SESSION['admin_alert_type'] = "danger";
}
    } else {
        $_SESSION['admin_alert_message'] = "Invalid status.";
        $_SESSION['admin_alert_type'] = "danger";
    }
    
    // Redirect to prevent resubmission
    header("Location: manage_cars.php");
    exit;
}

$result = mysqli_query($mysqli, "SELECT * FROM cars ORDER BY created_at DESC");
$cars = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $cars[] = $row;
    }
    mysqli_free_result($result);
}

include '../includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Manage Cars</h1>
    <a href="add_car.php" class="btn btn-success">
        <i class="fas fa-plus me-2"></i>Add New Car
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Car</th>
                        <th>Year</th>
                        <th>Price</th>
                        <th>Mileage</th>
                        <th>Status</th>
                        <th>Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($cars)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No cars found in the database.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($cars as $car): ?>
                            <tr data-car-id="<?php echo $car['id']; ?>">
                                <td><?php echo $car['id']; ?></td>
                                <td>
                                    <?php if (!empty($car['image'])): ?>
                                        <div class="d-flex align-items-center">
                                            <div style="width: 40px; height: 40px; background-image: url('<?php echo htmlspecialchars($car['image']); ?>'); background-size: cover; background-position: center; border-radius: 4px;" class="me-2"></div>
                                            <span><?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?></span>
                                        </div>
                                    <?php else: ?>
                                        <?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $car['year']; ?></td>
                                <td><?php echo format_price($car['price']); ?></td>
                                <td><?php echo number_format($car['mileage']); ?> mi</td>
                                <td>
                                    <div class="dropdown">
                                        <?php
                                        $status_class = '';
                                        if ($car['status'] === 'available') {
                                            $status_class = 'success';
                                        } elseif ($car['status'] === 'sold') {
                                            $status_class = 'danger';
                                        } elseif ($car['status'] === 'rented') {
                                            $status_class = 'warning';
                                        }
                                        ?>
                                        <button class="btn btn-sm btn-<?php echo $status_class; ?> dropdown-toggle" type="button" id="dropdownStatus<?php echo $car['id']; ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <?php echo ucfirst($car['status']); ?>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownStatus<?php echo $car['id']; ?>">
                                            <li><a class="dropdown-item <?php echo $car['status'] === 'available' ? 'active' : ''; ?>" href="?action=update_status&id=<?php echo $car['id']; ?>&status=available">Available</a></li>
                                            <li><a class="dropdown-item <?php echo $car['status'] === 'sold' ? 'active' : ''; ?>" href="?action=update_status&id=<?php echo $car['id']; ?>&status=sold">Sold</a></li>
                                            <li><a class="dropdown-item <?php echo $car['status'] === 'rented' ? 'active' : ''; ?>" href="?action=update_status&id=<?php echo $car['id']; ?>&status=rented">Rented</a></li>
                                        </ul>
                                    </div>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($car['created_at'])); ?></td>
                                <td>
                                    <div class="d-flex">
<a href="../car-details.php?id=<?php echo $car['id']; ?>" class="btn btn-action btn-view" title="View" target="_blank">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit_car.php?id=<?php echo $car['id']; ?>" class="btn btn-action btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?php echo $car['id']; ?>" class="btn btn-action btn-delete" title="Delete" data-confirm="Are you sure you want to delete this car?">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>
