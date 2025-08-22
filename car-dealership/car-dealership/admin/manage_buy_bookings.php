<?php
include '../includes/db_connect.php';

// Start session and check admin authentication
session_start();
if (!isset($_SESSION['admin_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php?error=unauthorized');
    exit;
}

$message = '';

// Handle delete booking
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $mysqli->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $message = "Booking deleted successfully.";
    } else {
        $message = "Error deleting booking: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all buy bookings with car and user details
$query = "SELECT b.id, b.booking_code, b.booking_date, b.status, b.mobile_number, b.rent_from, b.rent_to, b.charge_amount,
          c.make, c.model, c.year, c.image,
          b.user_name,
          CASE WHEN b.rent_from IS NULL AND b.rent_to IS NULL THEN 'Buy' ELSE 'Rent' END AS book_for
          FROM bookings b
          LEFT JOIN cars c ON b.car_id = c.id
          WHERE b.rent_from IS NULL AND b.rent_to IS NULL
          ORDER BY b.booking_date DESC";

$result = $mysqli->query($query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Buy Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .booking-code {
            font-size: 1.5em;
            font-weight: bold;
            color: #7a4e1e;
        }
        .car-img {
            width: 100px;
            height: auto;
            border-radius: 6px;
        }
        .action-btn {
            margin-right: 5px;
        }
    </style>
</head>
<body>
<?php include '../includes/admin_header.php'; ?>
<div class="container mt-4">
    <h2>Manage Buy Bookings</h2>
    <?php if ($message): ?>
        <div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Booking Code</th>
                <th>Booking Date</th>
                <th>Status</th>
                <th>Car</th>
                <th>User Name</th>
                <th>Mobile Number</th>
                <th>Book For</th>
                <th>Driving License</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($booking = $result->fetch_assoc()): ?>
            <tr>
                <td class="booking-code"><?php echo htmlspecialchars($booking['booking_code']); ?></td>
                <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                <td><?php echo htmlspecialchars($booking['status']); ?></td>
                <td>
                    <?php if ($booking['image']): ?>
                        <img src="<?php echo htmlspecialchars($booking['image']); ?>" alt="Car Image" class="car-img"><br>
                    <?php endif; ?>
                    <?php echo htmlspecialchars($booking['make'] . ' ' . $booking['model'] . ' (' . $booking['year'] . ')'); ?>
                </td>
                <td><?php echo isset($booking['user_name']) && $booking['user_name'] !== '' ? htmlspecialchars($booking['user_name']) : 'Guest'; ?></td>
                <td><?php echo htmlspecialchars($booking['mobile_number']); ?></td>
                <td><?php echo htmlspecialchars($booking['book_for']); ?></td>
                <td><?php echo isset($booking['dl_number']) ? htmlspecialchars($booking['dl_number']) : ''; ?></td>
                <td>
                    <a href="edit_booking.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-primary action-btn">Edit</a>
                    <a href="manage_buy_bookings.php?delete_id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-danger action-btn" onclick="return confirm('Are you sure you want to delete this booking?');">Remove</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
