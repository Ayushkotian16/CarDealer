<?php
$host = 'localhost';
$user = 'root';
$password = ''; // Update with your MySQL root password if any
$database = 'car_dealership';

$mysqli_indian = new mysqli($host, $user, $password, $database);

if ($mysqli_indian->connect_errno) {
    die("Failed to connect to MySQL: (" . $mysqli_indian->connect_errno . ") " . $mysqli_indian->connect_error);
}

// Set charset to utf8mb4 for proper encoding
$mysqli_indian->set_charset("utf8mb4");
?>
