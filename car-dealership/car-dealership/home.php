<?php /* Home after login */ ?>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Welcome to your Dashboard</h1>
        <a href="logout.php">Logout</a>
    </header>
    <section>
        <h2>Your Cars</h2>
        <div id="car-list">
            <!-- List of cars for sale or rent will appear here -->
        </div>
    </section>
</body>
</html>
