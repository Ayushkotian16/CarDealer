<?php
include '../includes/db_connect.php';

$message = '';

// Handle form submission to update rent charges
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rent_charges'])) {
    $rent_charges = $_POST['rent_charges']; // array car_id => rent_charge_per_day

    foreach ($rent_charges as $car_id => $charge) {
        $car_id = intval($car_id);
        $charge = floatval($charge);
        $stmt = $mysqli->prepare("UPDATE cars SET rent_charge_per_day = ? WHERE id = ?");
        $stmt->bind_param("di", $charge, $car_id);
        $stmt->execute();
        $stmt->close();
    }
    $message = "Rent charges updated successfully.";
}

// Fetch all cars
$result = $mysqli->query("SELECT id, make, model, fuel_type, mileage, image, rent_charge_per_day FROM cars ORDER BY make, model");

include '../includes/admin_header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Rent Charges</title>
    <link rel="stylesheet" href="../assets/css/booking.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #f2f2f2;
        }
        img.car-img {
            width: 100px;
            height: auto;
            border-radius: 6px;
        }
        input.rent-input {
            width: 100px;
            padding: 6px;
            font-size: 14px;
        }
        .btn-submit {
            margin-top: 15px;
            background-color: #7a4e1e;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        .btn-submit:hover {
            background-color: #5a3a14;
        }
        .message {
            margin-top: 15px;
            padding: 10px;
            background-color: #4caf50;
            color: white;
            border-radius: 4px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Manage Rent Charges for Cars</h2>
        <a href="dashboard.php" class="btn btn-primary" style="margin-bottom: 15px; display: inline-block;">Admin Panel</a>
        <?php if ($message): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        <form method="post" action="manage_rent.php">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Make & Model</th>
                        <th>Fuel Type</th>
                        <th>Mileage (mi)</th>
                        <th>Rent Charge per Day (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($car = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if ($car['image']): ?>
                                <?php
                                    $img_path = $car['image'];
                                    if (!preg_match('/^(https?:)?\/\//', $img_path) && substr($img_path, 0, 1) !== '/' && substr($img_path, 0, 8) !== 'uploads/') {
                                        $img_path = 'uploads/' . ltrim($img_path, '/');
                                    }
                                ?>
                                <img src="<?php echo htmlspecialchars($img_path); ?>" alt="Car Image" class="car-img">
                            <?php else: ?>
                                No Image
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($car['make'] . ' ' . $car['model']); ?></td>
                        <td><?php echo htmlspecialchars($car['fuel_type']); ?></td>
                        <td><?php echo number_format($car['mileage']); ?></td>
                        <td>
                            <input type="number" step="0.01" min="0" name="rent_charges[<?php echo $car['id']; ?>]" value="<?php echo htmlspecialchars($car['rent_charge_per_day']); ?>" class="rent-input">
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <button type="submit" class="btn-submit">Update Rent Charges</button>
        </form>
    </div>
</body>
</html>
