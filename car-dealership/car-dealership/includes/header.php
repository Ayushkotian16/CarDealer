<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <title><?php echo isset($page_title) ? $page_title . ' - Car Dealership' : 'Car Dealership'; ?></title>
        <link rel="stylesheet" href="assets/css/styles.css" />
        <link rel="stylesheet" href="assets/css/login_register.css" />
        <link rel="stylesheet" href="assets/css/page_styles.css" />
    </head>
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="navbar-brand">Car Dealership</a>
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
                    <?php if ($is_logged_in): ?>
                        <li class="nav-item"><a href="profile.php" class="nav-link">Profile</a></li>
                        <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
                        <li class="nav-item"><a href="register.php" class="nav-link">Register</a></li>
                        <li class="nav-item"><a href="admin/login.php" class="nav-link">Admin Login</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a href="index.php#contact" class="nav-link">Contact Us</a></li>
                    <li class="nav-item"><a href="index.php#about" class="nav-link">About Us</a></li>
                </ul>
            </div>
        </nav>
    </header>
</body>
</html>
