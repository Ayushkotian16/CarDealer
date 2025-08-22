<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5" data-aos="fade-up">Featured Cars</h2>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php if (empty($featured_cars)): ?>
                <div class="col-12 text-center">
                    <p>No featured cars available at the moment.</p>
                </div>
            <?php else: ?>
                <?php foreach ($featured_cars as $car): ?>
                    <div class="col" data-aos="fade-up" data-aos-delay="<?php echo $delay = 100 * array_search($car, $featured_cars); ?>">
                        <div class="car-card h-100">
                            <div class="car-image" style="background-image: url('<?php echo !empty($car['image']) ? htmlspecialchars($car['image']) : 'https://images.unsplash.com/photo-1591278169757-deac26e49555'; ?>');"></div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']); ?></h5>
                                <div class="car-price"><?php echo format_price($car['price']); ?></div>
                                <div class="car-features mb-auto">
                                    <div class="car-feature">
                                        <i class="fas fa-road"></i> <?php echo number_format($car['mileage']); ?> mi
                                    </div>
                                    <div class="car-feature">
                                        <i class="fas fa-gas-pump"></i> <?php echo htmlspecialchars($car['fuel_type']); ?>
                                    </div>
                                    <div class="car-feature">
                                        <i class="fas fa-cog"></i> <?php echo htmlspecialchars($car['transmission']); ?>
                                    </div>
                                </div>
                                <a href="car-details.php?id=<?php echo $car['id']; ?>" class="btn btn-primary mt-3">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
            <div class="text-center mt-4" data-aos="fade-up">
                <a href="C:\xampp\htdocs\car-dealership\car-details.php" class="btn btn-outline-primary">View All Cars</a>
            </div>
    </div>
</section>
<?php
// Include database connection and functions
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Set page title and current page for header
$page_title = "Admin Dashboard";
$current_page = "dashboard";

// Ensure user is admin
require_admin();

// Fetch all cars from cars table
$query = "SELECT * FROM cars ORDER BY created_at DESC";
$result = $mysqli->query($query);
$cars = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $cars[] = $row;
    }
    $result->free();
} else {
    die("Error fetching cars: " . $mysqli->error);
}

// Include admin header
include '../includes/admin_header.php';
?>

<div class="row">
    <?php if (empty($cars)): ?>
        <p class="text-center">No cars found.</p>
    <?php else: ?>
        <?php foreach ($cars as $car): ?>
            <div class="col-md-4 mb-4">
                <div class="car-card">
<?php
if (!function_exists('get_car_image_url')) {
    function get_car_image_url($image) {
        if (empty($image)) {
            return '../assets/images/default-car.png'; // default image path
        }
        if (preg_match('/^https?:\/\//', $image)) {
            return $image;
        }
        return '../uploads/' . $image;
    }
}
?>
<div class="car-image" style="background-image: url('<?php echo htmlspecialchars(get_car_image_url($car['image'])); ?>');"></div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']); ?></h5>
                        <p class="car-price">$<?php echo number_format($car['price'], 2); ?></p>
                        <div class="car-features">
                            <div class="car-feature"><i class="fas fa-tachometer-alt"></i> <?php echo htmlspecialchars($car['mileage']); ?> mi</div>
                            <div class="car-feature"><i class="fas fa-gas-pump"></i> <?php echo htmlspecialchars($car['fuel_type']); ?></div>
                            <div class="car-feature"><i class="fas fa-cogs"></i> <?php echo htmlspecialchars($car['transmission']); ?></div>
                        </div>
                        <a href="edit_car.php?id=<?php echo $car['id']; ?>" class="btn btn-primary btn-sm me-2">Edit</a>
                        <a href="dashboard.php?delete_id=<?php echo $car['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this car?');">Delete</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include '../includes/admin_footer.php'; ?>

<!-- button cars detail buy and rebd -->
 <a href="buy_process.php?id=<?php echo $car['id']; ?>" class="btn btn-success">Buy</a>
            <a href="rent_process.php?id=<?php echo $car['id']; ?>" class="btn btn-warning">Rent</a>

            <!-- footer -->
             </main>

<!-- Footer -->
<footer class="bg-dark text-white py-5 mt-5">
    <div class="container">
        <div class="row">
            <!-- Company Info -->
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="mb-4"><i class="fas fa-car me-2"></i>Car Dealership</h5>
                <p>Providing quality second-hand cars at competitive prices. Our commitment is to offer reliable vehicles and exceptional customer service.</p>
                <div class="social-icons mt-3">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-md-4 mb-4 mb-md-0">
                <h5 class="mb-4">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Home</a></li>
                    <li class="mb-2"><a href="index.php#cars" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Cars</a></li>
                    <li class="mb-2"><a href="index.php#about" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>About Us</a></li>
                    <li class="mb-2"><a href="index.php#contact" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Contact</a></li>
                    <li><a href="login.php" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Login/Register</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-md-4">
                <h5 class="mb-4">Contact Us</h5>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-map-marker-alt me-2"></i>123 Dealership Street, City, Country</li>
                    <li class="mb-3"><i class="fas fa-phone me-2"></i>+1 234 567 8900</li>
                    <li class="mb-3"><i class="fas fa-envelope me-2"></i>info@cardealership.com</li>
                    <li><i class="fas fa-clock me-2"></i>Mon-Sat: 9:00 AM - 6:00 PM</li>
                </ul>
            </div>
        </div>
        
        <hr class="my-4 bg-light">
        
        <!-- Copyright -->
        <div class="row">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Car Dealership. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="text-white text-decoration-none me-3">Privacy Policy</a>
                <a href="#" class="text-white text-decoration-none">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" id="backToTop"><i class="fas fa-chevron-up"></i></a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- AOS Animation Library -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>
<?php if (isset($include_validation_js) && $include_validation_js): ?>
<script src="assets/js/validation.js"></script>
<?php endif; ?>
</body>
</html>
<!-- booking -->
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
    if (empty($car_id) || empty($booking_type) || empty($mobile_number) || empty($address) || empty($dl_number)) {
        $message = "Please fill in all required fields.";
    }

if (empty($message)) {
        // Generate random 6-character booking code
        $booking_code = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);

        // Prepare and bind
        $stmt = $mysqli->prepare("INSERT INTO bookings (booking_code, user_id, car_id, booking_date, mobile_number, address, dl_number, other_info, status, rent_from, rent_to, charge_amount) VALUES (?, NULL, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?)");
        $stmt->bind_param("sissssssdd", $booking_code, $car_id, $booking_date, $mobile_number, $address, $dl_number, $other_info, $rent_from, $rent_to, $charge_amount);

        if ($stmt->execute()) {
            if ($booking_type === 'rent') {
                $message = "Booking successful!";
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
