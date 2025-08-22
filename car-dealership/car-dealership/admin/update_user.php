<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['user_id'])) {
        $_SESSION['admin_alert_message'] = "User ID is missing.";
        $_SESSION['admin_alert_type'] = "danger";
        header("Location: manage_users.php");
        exit;
    }

$user_id = (int)$_POST['user_id'];

    if ($user_id <= 0) {
        $_SESSION['admin_alert_message'] = "Invalid User ID.";
        $_SESSION['admin_alert_type'] = "danger";
        header("Location: manage_users.php");
        exit;
    }

    // Prevent admin from changing their own role or deleting themselves here if needed
    if ($user_id === (int)$_SESSION['user_id']) {
        $_SESSION['admin_alert_message'] = "You cannot update your own account here.";
        $_SESSION['admin_alert_type'] = "danger";
        header("Location: manage_users.php");
        exit;
    }

    // Sanitize and validate inputs
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $role = $_POST['role'] ?? 'user';
    $new_password = $_POST['new_password'] ?? '';

    if (empty($first_name) || empty($last_name) || empty($email)) {
        $_SESSION['admin_alert_message'] = "First name, last name, and email are required.";
        $_SESSION['admin_alert_type'] = "danger";
        header("Location: manage_users.php");
        exit;
    }

    // Validate role
    $valid_roles = ['admin', 'user'];
    if (!in_array($role, $valid_roles)) {
        $_SESSION['admin_alert_message'] = "Invalid role selected.";
        $_SESSION['admin_alert_type'] = "danger";
        header("Location: manage_users.php");
        exit;
    }

    // Check if email is unique for other users
    $stmt = mysqli_prepare($mysqli, "SELECT id FROM users WHERE email = ? AND id != ?");
    mysqli_stmt_bind_param($stmt, 'si', $email, $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) > 0) {
        $_SESSION['admin_alert_message'] = "Email is already in use by another user.";
        $_SESSION['admin_alert_type'] = "danger";
        mysqli_stmt_close($stmt);
        header("Location: manage_users.php");
        exit;
    }
    mysqli_stmt_close($stmt);

    // Update user data
    if (!empty($new_password)) {
        // Hash new password
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($mysqli, "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ?, role = ?, password = ?, updated_at = NOW() WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'sssssssi', $first_name, $last_name, $email, $phone, $address, $role, $password_hash, $user_id);
    } else {
        $stmt = mysqli_prepare($mysqli, "UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, address = ?, role = ?, updated_at = NOW() WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'ssssssi', $first_name, $last_name, $email, $phone, $address, $role, $user_id);
    }

    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($result) {
        log_activity($mysqli, $_SESSION['user_id'], 'update_user', "Updated user ID: {$user_id}");
        $_SESSION['admin_alert_message'] = "User updated successfully.";
        $_SESSION['admin_alert_type'] = "success";
    } else {
        $_SESSION['admin_alert_message'] = "Failed to update user.";
        $_SESSION['admin_alert_type'] = "danger";
    }

    header("Location: manage_users.php");
    exit;
} else {
    // Invalid request method
    $_SESSION['admin_alert_message'] = "Invalid request.";
    $_SESSION['admin_alert_type'] = "danger";
    header("Location: manage_users.php");
    exit;
}
