<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Ensure user is admin
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access denied. Admins only.");
}

// Sample cars data
$cars = [
    [
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year' => 2019,
        'price' => 18000,
        'mileage' => 30000,
        'status' => 'available',
    ],
    [
        'make' => 'Honda',
        'model' => 'Accord',
        'year' => 2018,
        'price' => 22000,
        'mileage' => 25000,
        'status' => 'available',
    ],
    [
        'make' => 'Ford',
        'model' => 'Focus',
        'year' => 2020,
        'price' => 17000,
        'mileage' => 20000,
        'status' => 'available',
    ],
    [
        'make' => 'Chevrolet',
        'model' => 'Malibu',
        'year' => 2017,
        'price' => 16000,
        'mileage' => 40000,
        'status' => 'available',
    ],
    [
        'make' => 'Nissan',
        'model' => 'Sentra',
        'year' => 2021,
        'price' => 19000,
        'mileage' => 15000,
        'status' => 'available',
    ],
];

// Insert sample cars
foreach ($cars as $car) {
    $stmt = mysqli_prepare($mysqli, "INSERT INTO cars (make, model, year, price, mileage, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
    mysqli_stmt_bind_param($stmt, 'ssiddi', $car['make'], $car['model'], $car['year'], $car['price'], $car['mileage'], $car['status']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

echo "Sample cars inserted successfully.";
?>
