<?php
// Include database connection
require_once __DIR__ . '/../includes/db_connect.php';

// Run ALTER TABLE to add last_login column if not exists
$query = "SHOW COLUMNS FROM users LIKE 'last_login'";
$result = mysqli_query($mysqli, $query);

if (mysqli_num_rows($result) === 0) {
    $alter_query = "ALTER TABLE users ADD COLUMN last_login DATETIME NULL";
    if (mysqli_query($mysqli, $alter_query)) {
        echo "Column last_login added successfully.";
    } else {
        echo "Error adding column last_login: " . mysqli_error($mysqli);
    }
} else {
    echo "Column last_login already exists.";
}
?>
