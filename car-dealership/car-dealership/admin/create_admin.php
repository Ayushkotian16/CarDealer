<?php
// Script to create admin user "vanshshett" with password "qwerty11"

require_once '../includes/db_connect.php';

$username = 'vanshshett';
$password_plain = 'qwerty11';

// Check if admin user already exists
$stmt = $mysqli->prepare("SELECT id FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Admin user '$username' already exists.\n";
    $stmt->close();
    exit;
}
$stmt->close();

// Hash the password
$hashed_password = password_hash($password_plain, PASSWORD_DEFAULT);

// Insert new admin user
$stmt = $mysqli->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
if (!$stmt) {
    die("Prepare failed: " . $mysqli->error);
}
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    echo "Admin user '$username' created successfully.\n";
} else {
    echo "Error creating admin user: " . $stmt->error . "\n";
}

$stmt->close();
$mysqli->close();
?>
