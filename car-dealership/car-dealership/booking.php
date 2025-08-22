<?php
include 'includes/db_connect.php';

$message = '';
$car = null;
$charge_per_day = 0.0;

// Get car_id from GET parameter
if (isset($_GET['car_id'])) {
    $car_id = intval($_GET['car_id']);
    // Fetch car details from cars_indian table
    $stmt = $mysqli->prepare("SELECT make, model, year, price, image, rent_charge_per_day FROM cars WHERE id = ?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $car = $result->fetch_assoc();
        $charge_per_day = floatval($car['rent_charge_per_day']);
    }
    $stmt->close();
} else {
    $message = "No car selected for booking.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $car_id = intval($_POST['car_id']);
    $booking_type = $_POST['booking_type']; // buy or rent
    $user_name = trim($_POST['user_name']);
    $mobile_number = trim($_POST['mobile_number']);
    $address = trim($_POST['address']);
    $dl_number = trim($_POST['dl_number']);
    $other_info = trim($_POST['other_info']);
    $booking_date = date('Y-m-d'); // current date as booking date

    $rent_from = null;
    $rent_to = null;
    $charge_amount = null;

    if ($booking_type === 'rent') {
        $rent_from = $_POST['rent_from'];
        $rent_to = $_POST['rent_to'];
        if (!empty($rent_from) && !empty($rent_to)) {
            $date1 = new DateTime($rent_from);
            $date2 = new DateTime($rent_to);
            $interval = $date1->diff($date2);
            $days = $interval->days;
            if ($days <= 0) {
                $message = "Rent 'From' date must be before 'To' date.";
            } else {
                $charge_amount = $days * $charge_per_day;
            }
        } else {
            $message = "Please enter rent from and to dates.";
        }
    }

    // Basic validation
    if (empty($car_id) || empty($booking_type) || empty($user_name) || empty($mobile_number) || empty($address) || empty($dl_number)) {
        $message = "Please fill in all required fields.";
    }

if (empty($message)) {
        // Generate random 6-character booking code
        $booking_code = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);

        // Prepare and bind
        $stmt = $mysqli->prepare("INSERT INTO bookings (booking_code, user_id, user_name, car_id, booking_date, mobile_number, address, dl_number, other_info, status, rent_from, rent_to, charge_amount) VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?)");
        $stmt->bind_param("ssissssssdd", $booking_code, $user_name, $car_id, $booking_date, $mobile_number, $address, $dl_number, $other_info, $rent_from, $rent_to, $charge_amount);

        if ($stmt->execute()) {
            if ($booking_type === 'rent') {
                $message = "Booking successful! Your booking code is: <span style='font-size: 1.5em; font-weight: bold;'>" . htmlspecialchars($booking_code) . "</span>";
            } else {
                $message = "Booking successful! Your booking code is: <span style='font-size: 1.5em; font-weight: bold;'>" . htmlspecialchars($booking_code) . "</span>";
            }
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Car Booking</title>
    <link rel="stylesheet" href="assets/css/booking.css">
</head>
<body>
    <div class="booking-container">
        <h2>Car Booking Form</h2>
        <?php if ($message): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <?php if ($car && empty($message)): ?>
            <div class="car-details">
        <h3><?php echo htmlspecialchars($car['make']); ?> - <?php echo htmlspecialchars($car['model']); ?></h3>
        <p>Year: <?php echo htmlspecialchars($car['year']); ?></p>
        <p>Price: ₹<?php echo number_format($car['price'], 2); ?></p>
        <?php if ($car['image']): ?>
            <img src="<?php echo htmlspecialchars($car['image']); ?>" alt="Car Image" style="max-width: 100%; height: auto; border-radius: 8px;">
        <?php endif; ?>
        <p>Rent Charge per Day: ₹<?php echo number_format($charge_per_day, 2); ?></p>
            </div>

            <form method="post" action="booking.php?car_id=<?php echo $car_id; ?>" id="bookingForm">
                <input type="hidden" name="car_id" value="<?php echo $car_id; ?>">

                <label for="user_name">Name (required):</label>
                <input type="text" id="user_name" name="user_name" required>

                <label>Booking Type:</label>
                <label><input type="radio" name="booking_type" value="buy" checked> Buy</label>
                <label><input type="radio" name="booking_type" value="rent"> Rent</label>

                <div id="rentDates" style="display:none;">
                    <label for="rent_from">Rent From (required if renting):</label>
                    <input type="date" id="rent_from" name="rent_from">

                    <label for="rent_to">Rent To (required if renting):</label>
                    <input type="date" id="rent_to" name="rent_to">

                    <p>Charge Amount: ₹<span id="chargeAmount">0.00</span></p>
                </div>

                <label for="mobile_number">Mobile Number (required):</label>
                <input type="text" id="mobile_number" name="mobile_number" required  title="Enter a valid mobile number">

                <label for="address">Address (required):</label>
                <textarea id="address" name="address" required></textarea>

                <label for="dl_number">Driving License Number (required):</label>
                <input type="text" id="dl_number" name="dl_number" required>

                <label for="other_info">Other Information (optional):</label>
                <textarea id="other_info" name="other_info"></textarea>

                <button type="submit" class="btn-submit">Book Now</button>
            </form>
        <?php elseif (empty($car) && empty($message)): ?>
            <p>No car details available.</p>
        <?php endif; ?>

        <?php if (!empty($message) && strpos($message, 'Booking successful!') === 0): ?>
            <p><a href="index.php">View Cars</a></p>
        <?php endif; ?>
    </div>
    <script src="assets/js/booking.js"></script>
    <script>
        // Show/hide rent date inputs based on booking type
        document.addEventListener('DOMContentLoaded', function() {
            const buyRadio = document.querySelector('input[name="booking_type"][value="buy"]');
            const rentRadio = document.querySelector('input[name="booking_type"][value="rent"]');
            const rentDates = document.getElementById('rentDates');
            const rentFromInput = document.getElementById('rent_from');
            const rentToInput = document.getElementById('rent_to');
            const chargeAmountSpan = document.getElementById('chargeAmount');
            const chargePerDay = <?php echo json_encode($charge_per_day); ?>;

            function updateCharge() {
                const fromDate = new Date(rentFromInput.value);
                const toDate = new Date(rentToInput.value);
                if (rentFromInput.value && rentToInput.value && toDate > fromDate) {
                    const diffTime = toDate - fromDate;
                    const diffDays = diffTime / (1000 * 60 * 60 * 24);
                    const charge = diffDays * chargePerDay;
                    chargeAmountSpan.textContent = charge.toFixed(2);
                } else {
                    chargeAmountSpan.textContent = '0.00';
                }
            }

            function toggleRentDates() {
                if (rentRadio.checked) {
                    rentDates.style.display = 'block';
                } else {
                    rentDates.style.display = 'none';
                    chargeAmountSpan.textContent = '0.00';
                    rentFromInput.value = '';
                    rentToInput.value = '';
                }
            }

            buyRadio.addEventListener('change', toggleRentDates);
            rentRadio.addEventListener('change', toggleRentDates);
            rentFromInput.addEventListener('change', updateCharge);
            rentToInput.addEventListener('change', updateCharge);

            toggleRentDates();
        });
    </script>
</body>
</html>
