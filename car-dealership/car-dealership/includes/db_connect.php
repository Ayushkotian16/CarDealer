<?php
// Database connection configuration for MySQLi
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'car_dealership';

// Create connection
$mysqli = new mysqli(hostname: $host, username: $username, password: $password, database: $dbname);
// Check connection
if ($mysqli->connect_error) {
    die("ERROR: Could not connect to the database. " . $mysqli->connect_error);
}

// Set charset to utf8mb4
$mysqli->set_charset("utf8mb4");
?>
