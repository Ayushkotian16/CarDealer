<?php
session_start();
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once '../includes/admin_header.php';


// Check if admin is logged in
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Handle delete car request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $mysqli->prepare("DELETE FROM cars WHERE id = ?");
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $stmt->close();
    header('Location: manage_cars.php');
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

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Cars</title>
    <link rel="stylesheet" href="../assets/css/admin.css" />
    <style>
        .action-icons a {
            margin-right: 10px;
            text-decoration: none;
            font-size: 1.2rem;
        }
        .action-icons a.delete {
            color: red;
        }
        .action-icons a.edit {
            color: green;
        }
        /* Custom confirm dialog style */
        .custom-confirm {
            font-weight: bold;
            color: #d9534f;
        }
        /* Add button styling similar to manage users */
        .btn-add {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 16px;
            background-color: #0275d8;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
        }
        .btn-add:hover {
            background-color: #025aa5;
            color: white;
        }
        /* Table header styling */
        table thead tr {
            background-color: #f8f9fa;
            font-weight: 600;
        }
    </style>
    <script>
        function confirmDelete() {
            return confirm('Are you sure you want to delete this car?');
        }
    </script>
</head>
<body>
    <h1>Manage Cars</h1>
<a href="add_car_custom.php" class="btn-add">Add New Car</a>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>Image</th>
                <th>Make</th>
                <th>Model</th>
                <th>Year</th>
                <th>Price ($)</th>
                <th>Mileage</th>
                <th>Fuel Type</th>
                <th>Transmission</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($cars)): ?>
                <tr><td colspan="10">No cars found.</td></tr>
            <?php else: ?>
                <?php foreach ($cars as $car): ?>
                    <tr>
                        <td>
                            <?php if (!empty($car['image'])): ?>
                                <img src="<?php echo htmlspecialchars($car['image']); ?>" alt="Car Image" style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <span>No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($car['make']); ?></td>
                        <td><?php echo htmlspecialchars($car['model']); ?></td>
                        <td><?php echo htmlspecialchars($car['year']); ?></td>
                        <td><?php echo number_format($car['price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($car['mileage']); ?></td>
                        <td><?php echo htmlspecialchars($car['fuel_type']); ?></td>
                        <td><?php echo htmlspecialchars($car['transmission']); ?></td>
                        <td><?php echo htmlspecialchars($car['status']); ?></td>
                        <td class="action-icons">
                            <a href="../car-details.php?id=<?php echo $car['id']; ?>" class="btn btn-action btn-view" title="View" target="_blank">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="edit_car.php?id=<?php echo $car['id']; ?>" class="edit" title="Edit">&#9998;</a>
                            <a href="manage_cars.php?delete_id=<?php echo $car['id']; ?>" class="delete custom-confirm" title="Delete" onclick="return confirmDelete();">&#10060;</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
