<?php
include '../includes/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_user = $_POST['admin_user'];
    $admin_pass = $_POST['admin_pass'];

    $sql = "SELECT id, password FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $admin_user);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hashed_password);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && password_verify($admin_pass, $hashed_password)) {
        $_SESSION['admin_id'] = $id;
        header("Location: dashboard.php");
    } else {
        echo "Invalid admin credentials.";
    }
}
?>
<!-- HTML form for admin login -->
<form method="post" action="">
    <input type="text" name="admin_user" required>
    <input type="password" name="admin_pass" required>
    <button type="submit">Login</button>
</form>
