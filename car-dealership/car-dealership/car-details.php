<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
// require_once 'includes/auth.php';

//  require_login(); // Enforce login to view car details

// Get car ID from URL
$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Redirect if invalid ID
if ($car_id <= 0) {
    redirect('index.php');
}

// Fetch car details
$car = get_car_by_id($mysqli, $car_id);

if (!$car) {
    $_SESSION['alert_message'] = "Car not found.";
    $_SESSION['alert_type'] = "danger";
    redirect(location: 'index.php');
}

// Set page title
$page_title = htmlspecialchars(string: $car['year'] . ' ' . $car['make'] . ' ' . $car['model']);

// Include header
include 'includes/header.php';
?>

<div class="container page-container">
    <h1><?php echo $page_title; ?></h1>
    <div class="car-details">
        <div class="car-image" style="background-image: url('<?php echo !empty($car['image']) ? htmlspecialchars($car['image']) : 'https://via.placeholder.com/600x400?text=No+Image'; ?>'); height: 400px; background-size: cover; background-position: center; border-radius: 8px; margin-bottom: 20px;"></div>
        <ul class="list-group mb-4" style="font-size: 1.1rem; color: #333;">
            <li class="list-group-item"><strong>Make:</strong> <?php echo htmlspecialchars($car['make']); ?></li>
            <li class="list-group-item"><strong>Model:</strong> <?php echo htmlspecialchars($car['model']); ?></li>
            <li class="list-group-item"><strong>Year:</strong> <?php echo htmlspecialchars($car['year']); ?></li>
            <li class="list-group-item"><strong>Price:</strong> $<?php echo number_format($car['price'], 2); ?></li>
            <li class="list-group-item"><strong>Mileage:</strong> <?php echo number_format($car['mileage']); ?> mi</li>
            <li class="list-group-item"><strong>Fuel Type:</strong> <?php echo htmlspecialchars($car['fuel_type']); ?></li>
            <li class="list-group-item"><strong>Transmission:</strong> <?php echo htmlspecialchars($car['transmission']); ?></li>
            <li class="list-group-item"><strong>Status:</strong> <?php echo htmlspecialchars($car['status']); ?></li>
            <li class="list-group-item"><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($car['description'])); ?></li>
        </ul>
        <div class="d-flex gap-3">
            <a href="buy_process.php?id=<?php echo $car['id']; ?>" class="btn btn-success">Buy</a>
            <a href="rent_process.php?id=<?php echo $car['id']; ?>" class="btn btn-warning">Rent</a>
            <a href="booking.php?car_id=<?php echo $car['id']; ?>" class="btn btn-info">Book</a>
            <a href="index.php" class="btn btn-primary">Back to Home</a>
        </div>
    </div>
</div>
<style>
    /* Container and Header */
.container.page-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
}

/* Car Image Styling */
.car-details .car-image {
    width: 100%;
    height: 400px;
    background-size: cover;
    background-position: center;
    border-radius: 8px;
    margin-bottom: 20px;
}

/* List Group Styling */
ul.list-group {
    padding: 0;
    margin: 0 0 20px 0;
    list-style: none;
    border: 1px solid #ddd;
    border-radius: 6px;
}

.list-group-item {
    padding: 12px 16px;
    border-bottom: 1px solid #ddd;
    background-color: #fff;
    font-size: 1.1rem;
    color: #333;
}

.list-group-item:last-child {
    border-bottom: none;
}

/* Buttons Styling */
.d-flex.gap-3 {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.d-flex.gap-3 a.btn {
    padding: 10px 20px;
    font-weight: 500;
    border-radius: 6px;
    transition: background-color 0.2s ease-in-out;
}

.btn-success {
    background-color: #28a745;
    color: white;
}

.btn-success:hover {
    background-color: #218838;
}

.btn-warning {
    background-color: #ffc107;
    color: black;
}

.btn-warning:hover {
    background-color: #e0a800;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0069d9;
}


</style>
