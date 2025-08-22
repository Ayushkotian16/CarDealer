<?php
require_once 'includes/db_connect.php';
require_once 'includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim(string: $_POST['first_name'] ?? '');
    $last_name = trim(string: $_POST['last_name'] ?? '');
    $email = trim(string: $_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = trim(string: $_POST['phone'] ?? '');
    $address = trim(string: $_POST['address'] ?? '');

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } else {
        $result = register_user(mysqli: $mysqli, first_name: $first_name, last_name: $last_name, email: $email, password: $password, phone: $phone, address: $address);
        if ($result['success']) {
            $success = 'Registration successful! You can now login.';
        } else {
            $error = $result['message'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="register-container">
        <h2>Register</h2>
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars(string: $error); ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars(string: $success); ?></div>
        <?php endif; ?>
        <form method="POST" action="register.php" novalidate>
            <label for="first_name">First Name:</label>
            <input type="text" id="first_name" name="first_name" required value="<?php echo htmlspecialchars(string: $_POST['first_name'] ?? ''); ?>" />
            <label for="last_name">Last Name:</label>
            <input type="text" id="last_name" name="last_name" required value="<?php echo htmlspecialchars(string: $_POST['last_name'] ?? ''); ?>" />
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars(string: $_POST['email'] ?? ''); ?>" />
            <label for="phone">Phone (optional):</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars(string: $_POST['phone'] ?? ''); ?>" />
            <label for="address">Address (optional):</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars(string: $_POST['address'] ?? ''); ?></textarea>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required />
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required />
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a>.</p>
    </div>
</body>
</html>
