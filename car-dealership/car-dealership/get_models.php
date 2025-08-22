<?php
// get_models.php - returns JSON array of models for a given make

header('Content-Type: application/json');

if (!isset($_GET['make']) || empty($_GET['make'])) {
    echo json_encode([]);
    exit;
}

require_once 'includes/db_connect.php';

$make = $mysqli->real_escape_string($_GET['make']);

$query = "SELECT DISTINCT model FROM cars WHERE make = '$make' ORDER BY model ASC";
$result = $mysqli->query($query);

$models = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $models[] = $row['model'];
    }
    $result->free();
}

echo json_encode($models);
?>
