<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to register a new user
function register_user($mysqli, $first_name, $last_name, $email, $password, $phone = null, $address = null) {
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
    if (!$stmt) {
        return ['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error];
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        return ['success' => false, 'message' => 'Email already exists'];
    }
    $stmt->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare("INSERT INTO users (first_name, last_name, email, password, phone, address, role, created_at) VALUES (?, ?, ?, ?, ?, ?, 'user', NOW())");
    if (!$stmt) {
        return ['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error];
    }
    $stmt->bind_param("ssssss", $first_name, $last_name, $email, $hashed_password, $phone, $address);
    if ($stmt->execute()) {
        $user_id = $mysqli->insert_id;
        $stmt->close();
        return ['success' => true, 'user_id' => $user_id];
    } else {
        $error = $stmt->error;
        $stmt->close();
        return ['success' => false, 'message' => 'Registration failed: ' . $error];
    }
}

// Function to authenticate a user
function login_user($mysqli, $email, $password) {
    $stmt = $mysqli->prepare("SELECT * FROM users WHERE email = ?");
    if (!$stmt) {
        return ['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error];
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_role'] = $user['role'];

        /*
        $stmt = $mysqli->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        if (!$stmt) {
            return ['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error];
        }
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();
        $stmt->close();
        */

        return ['success' => true, 'user' => $user];
    }

    return ['success' => false, 'message' => 'Invalid email or password'];
}

// Function to log out a user
function logout_user() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

// Function to update user profile
function update_user_profile($mysqli, $user_id, $data) {
    $allowed_fields = ['first_name', 'last_name', 'phone', 'address'];
    $update_fields = [];
    $update_values = [];

    foreach ($allowed_fields as $field) {
        if (isset($data[$field])) {
            $update_fields[] = "$field = ?";
            $update_values[] = $data[$field];
        }
    }

    if (empty($update_fields)) {
        return ['success' => false, 'message' => 'No fields to update'];
    }

    $update_values[] = $user_id;

    $types = str_repeat('s', count($update_fields)) . 'i';
    $stmt = $mysqli->prepare("UPDATE users SET " . implode(', ', $update_fields) . ", updated_at = NOW() WHERE id = ?");
    if (!$stmt) {
        return ['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error];
    }
    $stmt->bind_param($types, ...$update_values);

    if ($stmt->execute()) {
        $stmt->close();
        return ['success' => true];
    } else {
        $error = $stmt->error;
        $stmt->close();
        return ['success' => false, 'message' => 'Update failed: ' . $error];
    }
}

// Function to change user password
function change_user_password($mysqli, $user_id, $current_password, $new_password) {
    $stmt = $mysqli->prepare("SELECT password FROM users WHERE id = ?");
    if (!$stmt) {
        return ['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error];
    }
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        return ['success' => false, 'message' => 'User not found'];
    }

    if (!password_verify($current_password, $user['password'])) {
        return ['success' => false, 'message' => 'Current password is incorrect'];
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
    if (!$stmt) {
        return ['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error];
    }
    $stmt->bind_param("si", $hashed_password, $user_id);

    if ($stmt->execute()) {
        $stmt->close();
        return ['success' => true];
    } else {
        $error = $stmt->error;
        $stmt->close();
        return ['success' => false, 'message' => 'Password change failed: ' . $error];
    }
}

// Function to check if user can access admin panel
function require_admin() {
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        header('Location: ../admin/login.php?error=unauthorized');
        exit;
    }
}

// Function to redirect if not logged in
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php?error=login_required');
        exit;
    }
}
?>
