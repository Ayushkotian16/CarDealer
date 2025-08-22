<?php
require_once 'includes/db_connect.php';

$stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM cars");
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$count = $row['count'];

echo "Number of cars in the database: " . $count;
?>
