<?php /* Admin login */ ?>
<?php
session_start();
include '../includes/db_connect.php';

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_user = $_POST['admin_user'];
    $admin_pass = $_POST['admin_pass'];

    $sql = "SELECT id, password FROM admins WHERE username = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $admin_user);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hashed_password);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && password_verify($admin_pass, $hashed_password)) {
        $_SESSION['admin_id'] = $id;
        $_SESSION['user_role'] = 'admin';
        $_SESSION['user_name'] = $admin_user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error_message = "Invalid admin credentials.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Car Dealership</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            max-width: 400px;
            margin: 80px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .login-title {
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2 class="login-title">Admin Login</h2>
        <?php if ($error_message): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        <form method="post" action="">
            <div class="mb-3">
                <label for="admin_user" class="form-label">Admin Username</label>
                <input type="text" class="form-control" id="admin_user" name="admin_user" required>
            </div>
            <div class="mb-3 password-toggle-container">
                <label for="admin_pass" class="form-label">Admin Password</label>
                <input type="password" class="form-control" id="admin_pass" name="admin_pass" required>
                <span class="password-toggle-icon" id="togglePassword" title="Show/Hide Password">&#128065;</span>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
    </div>
<script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const passwordInput = document.getElementById('admin_pass');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        // Toggle icon color or style if needed
        this.style.color = type === 'password' ? 'var(--gray-color)' : 'var(--secondary-color)';
    });
</script>
</body>
</html>
