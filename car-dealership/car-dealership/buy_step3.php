<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
require_once 'includes/send_email.php';

require_login();

session_start();

if (!isset($_SESSION['buy_process'])) {
    header('Location: buy_step1.php?id=' . urlencode($_GET['id']));
    exit;
}

$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($car_id <= 0) {
    header('Location: index.php');
    exit;
}

$car = get_car_by_id($mysqli, $car_id);
if (!$car || $car['status'] !== 'available') {
    $_SESSION['alert_message'] = "Car is not available for purchase.";
    $_SESSION['alert_type'] = "danger";
    header('Location: index.php');
    exit;
}

$buy_data = $_SESSION['buy_process'];
$user = get_user_by_id($mysqli, $_SESSION['user_id']);

$page_title = "Buy - Step 3: Confirmation";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['confirm_purchase'])) {
        $error = "You must confirm your purchase.";
    } else {
        // Create transaction
        $reference = generate_reference();
        $transaction_id = create_transaction($mysqli, $_SESSION['user_id'], $car_id, 'purchase', $car['price'], $reference);

        if ($transaction_id) {
            // Insert into purchases table
            $payment = $buy_data['payment'];
            $card_number_last4 = null;
            if ($payment['payment_method'] === 'credit_card' && !empty($payment['card_number'])) {
                $card_number_last4 = substr(preg_replace('/\D/', '', $payment['card_number']), -4);
            }

            $stmt = $mysqli->prepare("INSERT INTO purchases (transaction_id, user_id, car_id, payment_method, card_name, card_number_last4, visit_date, visit_time, shipping_address, phone, terms_agreed, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
            $stmt->bind_param(
                "iiissssssis",
                $transaction_id,
                $_SESSION['user_id'],
                $car_id,
                $payment['payment_method'],
                $payment['card_name'],
                $card_number_last4,
                $payment['visit_date'],
                $payment['visit_time'],
                $buy_data['address'],
                $buy_data['phone'],
                $buy_data['terms_agree']
            );
            $stmt->execute();
            $stmt->close();

            // Update car status to sold
            $stmt = $mysqli->prepare("UPDATE cars SET status = 'sold', updated_at = NOW() WHERE id = ?");
            $stmt->bind_param("i", $car_id);
            $stmt->execute();
            $stmt->close();

            // Send purchase confirmation email
            $car_details = [
                'make' => $car['make'],
                'model' => $car['model'],
                'year' => $car['year'],
                'color' => $car['color']
            ];
            $transaction_details = [
                'reference' => $reference,
                'date' => date('Y-m-d H:i:s'),
                'amount' => $car['price'],
                'status' => 'completed'
            ];
            send_purchase_confirmation($user['email'], $user['first_name'] . ' ' . $user['last_name'], $car_details, $transaction_details);

            // Log activity
            log_activity($mysqli, $_SESSION['user_id'], 'purchase', "Purchased car ID: {$car_id}");

            // Clear session buy process data
            unset($_SESSION['buy_process']);

            // Store purchase reference and amount in session for confirmation page
            $_SESSION['purchase_reference'] = $reference;
            $_SESSION['purchase_amount'] = $car['price'];

            header('Location: purchase_confirmation.php');
            exit;
        } else {
            $error = "Failed to complete the transaction. Please try again.";
        }
    }
}

include 'includes/header.php';
?>

<style>
/* Combined CSS from styles.css, login_register.css, and page_styles.css */

/* Flipkart Inspired Global Stylesheet for Car Dealership Website */

/* CSS Variables */
:root {
  --primary-color: #2874f0;
  --secondary-color: #fbbc04;
  --accent-color: #fb641b;
  --background-color: #f1f3f6;
  --text-color: #212121;
  --light-text-color: #878787;
  --border-radius: 4px;
  --transition: all 0.3s ease;
  --shadow-light: 0 2px 8px rgba(0, 0, 0, 0.1);
  --shadow-hover: 0 8px 20px rgba(0, 0, 0, 0.15);
  --font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Reset */
*,
*::before,
*::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: var(--font-family);
  background-color: var(--background-color);
  color: var(--text-color);
  line-height: 1.5;
  min-height: 100vh;
}

/* Container */
.container {
  width: 90%;
  max-width: 1200px;
  margin: 0 auto;
}

/* Header */
header {
  background-color: white;
  box-shadow: var(--shadow-light);
  position: sticky;
  top: 0;
  z-index: 1000;
  padding: 0.75rem 0;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.navbar-brand {
  font-size: 1.8rem;
  font-weight: 700;
  color: var(--primary-color);
  text-decoration: none;
  padding-left: 1rem;
  transition: var(--transition);
}

.navbar-brand:hover {
  color: var(--accent-color);
}

.navbar-nav {
  list-style: none;
  display: flex;
  gap: 1.5rem;
  padding-right: 1rem;
  align-items: center;
}

.nav-item {
  position: relative;
}

.nav-link {
  text-decoration: none;
  color: var(--text-color);
  font-weight: 600;
  padding: 0.5rem 1rem;
  border-radius: var(--border-radius);
  transition: var(--transition);
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
}

.nav-link:hover,
.nav-link.active {
  background-color: var(--primary-color);
  color: white;
  box-shadow: var(--shadow-hover);
  transform: translateY(-2px);
}

/* User Box */
.user-box {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background-color: var(--primary-color);
  color: white;
  padding: 0.3rem 0.8rem;
  border-radius: var(--border-radius);
  cursor: pointer;
  user-select: none;
  transition: var(--transition);
}

.user-box:hover {
  background-color: var(--accent-color);
}

.user-name {
  font-weight: 700;
  font-size: 1rem;
}

.logout-btn {
  background: transparent;
  border: none;
  color: white;
  cursor: pointer;
  font-size: 1.2rem;
  display: flex;
  align-items: center;
  padding: 0;
  transition: var(--transition);
}

.logout-btn:hover {
  color: var(--secondary-color);
}

.logout-icon {
  width: 18px;
  height: 18px;
  fill: currentColor;
}

/* Hero Section */
.hero-section {
  background: url('https://images.unsplash.com/photo-1683728960304-4e0c299359bf') center/cover no-repeat;
  color: white;
  padding: 8rem 0 6rem;
  text-align: center;
  position: relative;
  overflow: hidden;
  animation: fadeIn 1s ease forwards;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.hero-section::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(40, 116, 240, 0.75);
  z-index: 0;
}

.hero-content {
  position: relative;
  z-index: 1;
  max-width: 700px;
  margin: 0 auto;
}

.hero-content h1 {
  font-size: 3.5rem;
  font-weight: 700;
  margin-bottom: 1rem;
  text-shadow: 0 3px 8px rgba(0, 0, 0, 0.5);
}

.hero-content p {
  font-size: 1.25rem;
  margin-bottom: 2rem;
  text-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
}

/* Filter Section */
.filter-section {
  background-color: white;
  padding: 1rem 1.5rem;
  border-radius: var(--border-radius);
  box-shadow: var(--shadow-light);
  margin: 0 auto 2rem auto;
  max-width: 1200px;
  display: flex;
  gap: 1rem;
  align-items: center;
  justify-content: flex-start;
  overflow-x: auto;
  scrollbar-width: thin;
  scrollbar-color: var(--primary-color) transparent;
}

.filter-section::-webkit-scrollbar {
  height: 8px;
}

.filter-section::-webkit-scrollbar-thumb {
  background-color: var(--primary-color);
  border-radius: 4px;
}

/* Car Cards Container */
.car-cards-container {
  display: flex;
  flex-wrap: wrap;
  gap: 1.5rem;
  margin-bottom: 3rem;
  justify-content: flex-start;
  max-width: 1280px;
  margin-left: auto;
  margin-right: auto;
}

/* Car Card */
.car-card {
  background-color: white;
  border-radius: var(--border-radius);
  box-shadow: var(--shadow-light);
  overflow: hidden;
  transition: var(--transition);
  display: flex;
  flex-direction: column;
  width: calc((100% / 3) - 1rem);
  min-width: 280px;
  max-width: 350px;
  cursor: pointer;
  position: relative;
  animation: fadeInUp 0.6s ease forwards;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.car-card:hover {
  box-shadow: var(--shadow-hover);
  transform: translateY(-8px);
}

.car-image {
  height: 180px;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  border-top-left-radius: var(--border-radius);
  border-top-right-radius: var(--border-radius);
  transition: transform 0.4s ease;
}

.car-card:hover .car-image {
  transform: scale(1.05);
}

.card-body {
  padding: 1.5rem;
  flex-grow: 1;
  display: flex;
  flex-direction: column;
}

.card-title {
  font-size: 1.4rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  color: var(--primary-color);
  transition: color 0.3s ease;
}

.card-title:hover {
  color: var(--accent-color);
}

.car-price {
  font-size: 1.6rem;
  font-weight: 700;
  color: var(--secondary-color);
  margin-bottom: 1rem;
}

.car-features {
  display: flex;
  gap: 1rem;
  margin-bottom: 1rem;
  color: var(--light-text-color);
  font-size: 0.95rem;
}

.car-feature {
  display: flex;
  align-items: center;
  gap: 0.4rem;
}

.car-feature i {
  color: var(--accent-color);
}

/* Buttons inside cards */
.btn.w-100 {
  width: 100%;
}

/* Sections */
section {
  padding: 4rem 0;
}

/* Animations */
@keyframes pulse {
  0%,
  100% {
    transform: scale(1);
    box-shadow: 0 0 0 0 rgba(251, 198, 4, 0.7);
  }
  50% {
    transform: scale(1.05);
    box-shadow: 0 0 15px 5px rgba(251, 198, 4, 0.7);
  }
}

/* Login and Register Forms */
.auth-container {
  max-width: 400px;
  margin: 3rem auto 5rem auto;
  background-color: white;
  padding: 2rem 2.5rem;
  border-radius: var(--border-radius);
  box-shadow: var(--shadow-light);
  animation: fadeInUp 0.6s ease forwards;
}

.auth-container h2 {
  text-align: center;
  margin-bottom: 1.5rem;
  color: #0077cc;
  font-weight: 700;
}

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

.auth-form label {
  font-weight: 600;
  color: #222222;
}

.auth-form input[type="text"],
.auth-form input[type="email"],
.auth-form input[type="password"] {
  padding: 0.6rem 1rem;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-size: 1rem;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.auth-form input[type="text"]:focus,
.auth-form input[type="email"]:focus,
.auth-form input[type="password"]:focus {
  border-color: #0077cc;
  outline: none;
  box-shadow: 0 0 8px rgba(0, 119, 204, 0.5);
}

.auth-form button {
  background-color: #0077cc;
  color: white;
  font-weight: 700;
  padding: 0.75rem 1rem;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.auth-form button:hover,
.auth-form button:focus {
  background-color: #00cc99;
  box-shadow: 0 8px 24px rgba(0, 204, 153, 0.15);
  transform: translateY(-3px);
  outline: none;
}

.auth-error {
  background-color: #ffdddd;
  color: #cc0000;
  padding: 0.75rem 1rem;
  border-radius: 10px;
  margin-bottom: 1rem;
  font-weight: 600;
  text-align: center;
  animation: pulse 1.5s infinite;
}

/* Responsive */
@media (max-width: 576px) {
  .auth-container {
    margin: 2rem 1rem 4rem 1rem;
    padding: 1.5rem 1.5rem;
  }
}

/* General page container */
.page-container {
  max-width: 1100px;
  margin: 3rem auto 5rem auto;
  background-color: white;
  padding: 2rem 2.5rem;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  animation: fadeInUp 0.6s ease forwards;
}

/* Headings */
.page-container h1,
.page-container h2,
.page-container h3 {
  color: #0077cc;
  font-weight: 700;
  margin-bottom: 1.5rem;
}

/* Paragraphs */
.page-container p {
  color: #333333;
  font-size: 1rem;
  line-height: 1.5;
  margin-bottom: 1rem;
}

/* Forms */
.page-container form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

.page-container label {
  font-weight: 600;
  color: #222222;
}

.page-container input[type="text"],
.page-container input[type="email"],
.page-container input[type="password"],
.page-container textarea,
.page-container select {
  padding: 0.6rem 1rem;
  border: 1px solid #ccc;
  border-radius: 10px;
  font-size: 1rem;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.page-container input[type="text"]:focus,
.page-container input[type="email"]:focus,
.page-container input[type="password"]:focus,
.page-container textarea:focus,
.page-container select:focus {
  border-color: #0077cc;
  outline: none;
  box-shadow: 0 0 8px rgba(0, 119, 204, 0.5);
}

/* Buttons */
.page-container button,
.page-container input[type="submit"] {
  background-color: #0077cc;
  color: white;
  font-weight: 700;
  padding: 0.75rem 1rem;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.page-container button:hover,
.page-container button:focus,
.page-container input[type="submit"]:hover,
.page-container input[type="submit"]:focus {
  background-color: #00cc99;
  box-shadow: 0 8px 24px rgba(0, 204, 153, 0.15);
  transform: translateY(-3px);
  outline: none;
}

/* Error messages */
.page-container .error-message {
  background-color: #ffdddd;
  color: #cc0000;
  padding: 0.75rem 1rem;
  border-radius: 10px;
  font-weight: 600;
  text-align: center;
  animation: pulse 1.5s infinite;
}

/* Responsive */
@media (max-width: 576px) {
  .page-container {
    margin: 2rem 1rem 4rem 1rem;
    padding: 1.5rem 1.5rem;
  }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            form.classList.add('was-validated');
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
