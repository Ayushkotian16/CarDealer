<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$page_title = "My Transactions";
include 'includes/header.php';
?>

<div class="container mt-5">
    <h2>My Transactions</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
    <p>Here you can view your transaction history.</p>
    <!-- Add transaction history table or details here -->
</div>

<?php include 'includes/footer.php'; ?>
