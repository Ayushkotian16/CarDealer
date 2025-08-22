<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Ensure user is admin
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Access denied. Admins only.");
}

// Sample cars data with images
$cars = [
    [
        'make' => 'Toyota',
        'model' => 'Corolla',
        'year' => 2019,
        'price' => 18000,
        'mileage' => 30000,
        'fuel_type' => 'Gasoline',
        'transmission' => 'Automatic',
        'image' => 'https://images.unsplash.com/photo-1549924231-f129b911e442',
        'status' => 'available',
    ],
    [
        'make' => 'Honda',
        'model' => 'Accord',
        'year' => 2018,
        'price' => 22000,
        'mileage' => 25000,
        'fuel_type' => 'Gasoline',
        'transmission' => 'Automatic',
        'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70',
        'status' => 'available',
    ],
    [
        'make' => 'Ford',
        'model' => 'Focus',
        'year' => 2020,
        'price' => 17000,
        'mileage' => 20000,
        'fuel_type' => 'Gasoline',
        'transmission' => 'Manual',
        'image' => 'https://images.unsplash.com/photo-1511914265872-7f3f1a7a0f3a',
        'status' => 'available',
    ],
    [
        'make' => 'Chevrolet',
        'model' => 'Malibu',
        'year' => 2017,
        'price' => 16000,
        'mileage' => 40000,
        'fuel_type' => 'Gasoline',
        'transmission' => 'Automatic',
        'image' => 'https://images.unsplash.com/photo-1525609004556-c46c7d6cf023',
        'status' => 'available',
    ],
    [
        'make' => 'Nissan',
        'model' => 'Sentra',
        'year' => 2021,
        'price' => 19000,
        'mileage' => 15000,
        'fuel_type' => 'Gasoline',
        'transmission' => 'Automatic',
        'image' => 'https://images.unsplash.com/photo-1502877338535-766e1452684a',
        'status' => 'available',
    ],
];

// Insert sample cars
foreach ($cars as $car) {
    $stmt = mysqli_prepare($mysqli, "INSERT INTO cars (make, model, year, price, mileage, fuel_type, transmission, image, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    mysqli_stmt_bind_param($stmt, 'ssidissss', $car['make'], $car['model'], $car['year'], $car['price'], $car['mileage'], $car['fuel_type'], $car['transmission'], $car['image'], $car['status']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

echo "Sample cars with images inserted successfully.";
?>
