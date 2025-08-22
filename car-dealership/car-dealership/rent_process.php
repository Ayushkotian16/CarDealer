<?php
// Include database connection and functions
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
require_once 'includes/send_email.php';

// Require login to access this page
require_login();

// Get car ID from URL
$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// If no valid car ID, redirect to home
if ($car_id <= 0) {
    redirect(location: 'index.php');
}

// Get car details
$car = get_car_by_id(mysqli: $mysqli, car_id: $car_id);

// If car doesn't exist or is not available, redirect to home
if (!$car || $car['status'] !== 'available') {
    $_SESSION['alert_message'] = "Car is not available for rental.";
    $_SESSION['alert_type'] = "danger";
    redirect(location: 'index.php');
}

// Get user details
$user = get_user_by_id(mysqli: $mysqli, user_id: $_SESSION['user_id']);

// Set page title
$page_title = "Rent " . $car['year'] . ' ' . $car['make'] . ' ' . $car['model'];

// Set validation JS flag for header
$include_validation_js = true;

// Initialize variables
$current_step = 1;
$max_steps = 4;
$error = "";
$success = "";

// Calculate daily rental rate
$daily_rate = calculate_rental_price(car_price: $car['price'], days: 1);

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'next_step') {
        $posted_step = isset($_POST['current_step']) ? (int)$_POST['current_step'] : 1;
        $current_step = $posted_step + 1;
        
        // Validate inputs for each step
        if ($posted_step == 1) {
            // First step validation (rental details)
            $pickup_date = $_POST['pickup_date'] ?? '';
            $return_date = $_POST['return_date'] ?? '';
            
            if (empty($pickup_date) || empty($return_date)) {
                $error = "Please select both pickup and return dates.";
                $current_step = 1;
            } else {
                $pickup_time = strtotime($pickup_date);
                $return_time = strtotime($return_date);
                
                if ($pickup_time < strtotime('today')) {
                    $error = "Pickup date cannot be in the past.";
                    $current_step = 1;
                } elseif ($return_time <= $pickup_time) {
                    $error = "Return date must be after pickup date.";
                    $current_step = 1;
                } elseif (($return_time - $pickup_time) / (60 * 60 * 24) > 30) {
                    $error = "Maximum rental period is 30 days.";
                    $current_step = 1;
                }
            }
        } 
        elseif ($posted_step == 2) {
            // Second step validation (personal details)
            if (empty($_POST['phone']) || !preg_match('/^\+?[0-9\s\-]{7,15}$/', $_POST['phone'])) {
                $error = "Please provide a valid phone number.";
                $current_step = 2;
            } elseif (empty($_POST['address'])) {
                $error = "Please provide your address.";
                $current_step = 2;
            } elseif (empty($_POST['drivers_license'])) {
                $error = "Please provide your driver's license number.";
                $current_step = 2;
            } elseif (empty($_POST['terms_agree'])) {
                $error = "You must agree to the terms and conditions.";
                $current_step = 2;
            } else {
                // Update address if changed
                if (!empty($_POST['address']) && $user['address'] !== $_POST['address']) {
                    $update_result = update_user_profile($mysqli, $_SESSION['user_id'], [
                        'address' => sanitize_input($_POST['address'])
                    ]);
                    
                    if (!$update_result['success']) {
                        $error = "Failed to update your address.";
                        $current_step = 2;
                    }
                }
            }
        } 
        elseif ($posted_step == 3) {
            // Third step validation (review and final submission)
            if (empty($_POST['confirm_rental'])) {
                $error = "You must confirm your rental.";
                $current_step = 3;
            } else {
                $pickup_date = $_POST['pickup_date'] ?? '';
                $return_date = $_POST['return_date'] ?? '';
                $rental_duration = (int)($_POST['rental_duration'] ?? 0);
                $rental_amount = (float)($_POST['rental_amount'] ?? 0);
                
                $reference = generate_reference();
                $transaction_id = create_transaction($mysqli, $_SESSION['user_id'], $car_id, 'rental', $rental_amount, $reference);
                
                if ($transaction_id) {
                    // Update car status to rented
                    $stmt = mysqli_prepare($mysqli, "UPDATE cars SET status = 'rented', updated_at = NOW() WHERE id = ?");
                    mysqli_stmt_bind_param($stmt, 'i', $car_id);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                    
                    // Create rental record
                    $stmt = mysqli_prepare($mysqli, "
                        INSERT INTO rentals (transaction_id, car_id, user_id, pickup_date, return_date, duration, amount, status, created_at) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed', NOW())
                    ");
                    mysqli_stmt_bind_param($stmt, 'iiissid', $transaction_id, $car_id, $_SESSION['user_id'], $pickup_date, $return_date, $rental_duration, $rental_amount);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                    
                    // Send confirmation email
                    $car_details = [
                        'make' => $car['make'],
                        'model' => $car['model'],
                        'year' => $car['year'],
                        'color' => $car['color']
                    ];
                    
                    $rental_details = [
                        'reference' => $reference,
                        'pickup_date' => date('F j, Y', strtotime($pickup_date)),
                        'return_date' => date('F j, Y', strtotime($return_date)),
                        'duration' => $rental_duration,
                        'amount' => $rental_amount
                    ];
                    
                    send_rental_confirmation($user['email'], $user['first_name'] . ' ' . $user['last_name'], $car_details, $rental_details);
                    
                    // Log activity
                    log_activity($mysqli, $_SESSION['user_id'], 'rental', "Rented car ID: {$car_id} for {$rental_duration} days");
                    
                    // Set success message and redirect to confirmation page
                    $_SESSION['rental_reference'] = $reference;
                    $_SESSION['rental_pickup_date'] = $pickup_date;
                    $_SESSION['rental_return_date'] = $return_date;
                    $_SESSION['rental_amount'] = $rental_amount;
                    redirect('rental_confirmation.php');
                } else {
                    $error = "Failed to complete the rental transaction. Please try again.";
                    $current_step = 3;
                }
            }
        }
    } 
    elseif ($action === 'prev_step') {
        $current_step = max(1, (int)$_POST['current_step'] - 1);
    }
}

// Include header
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow" data-aos="fade-up">
                <div class="card-header bg-primary text-white py-3">
                    <h2 class="mb-0">Rent a Car</h2>
                </div>
                <div class="card-body p-4">
                    <!-- Progress Steps -->
<div class="process-steps mb-5">
    <div class="process-line"></div>
    <div class="row">
        <div class="col-4 process-step <?php echo $current_step >= 1 ? 'active' : ''; ?>">
            <div class="process-step-number">1</div>
            <div class="process-step-name">Rental Details</div>
        </div>
        <div class="col-4 process-step <?php echo $current_step >= 2 ? 'active' : ''; ?>">
            <div class="process-step-number">2</div>
            <div class="process-step-name">Your Details</div>
        </div>
        <div class="col-4 process-step <?php echo $current_step >= 3 ? 'active' : ''; ?>">
            <div class="process-step-number">3</div>
            <div class="process-step-name">Confirmation</div>
        </div>
    </div>
</div>
                    
                    <!-- Alert Messages -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger mb-4">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success mb-4">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Car Information -->
                    <div class="mb-4 p-3 bg-light rounded">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <div style="width: 100%; height: 80px; background-image: url('<?php echo !empty($car['image']) ? htmlspecialchars($car['image']) : 'https://images.unsplash.com/photo-1465805139202-a644e217f00e'; ?>'); background-size: cover; background-position: center; border-radius: 8px;"></div>
                            </div>
                            <div class="col-md-7">
                                <h5 class="mb-1"><?php echo htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']); ?></h5>
                                <p class="mb-0 text-muted">
                                    <small>
                                        <i class="fas fa-road me-1"></i><?php echo number_format($car['mileage']); ?> mi
                                        <i class="fas fa-gas-pump ms-2 me-1"></i><?php echo htmlspecialchars($car['fuel_type']); ?>
                                        <i class="fas fa-cog ms-2 me-1"></i><?php echo htmlspecialchars($car['transmission']); ?>
                                    </small>
                                </p>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <h5 class="mb-0 text-primary">$<?php echo number_format($daily_rate, 2); ?> / day</h5>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step Forms -->
                    <form method="POST" action="rent_process.php?id=<?php echo $car_id; ?>" id="rentForm" class="needs-validation" novalidate>
                        <input type="hidden" name="current_step" value="<?php echo $current_step; ?>">
                        <input type="hidden" name="price_per_day" id="pricePerDay" value="<?php echo $daily_rate; ?>">
                        
                        <!-- Step 1: Rental Details -->
<div class="step-content <?php echo $current_step == 1 ? 'active' : ''; ?>" id="step1" style="display: <?php echo $current_step == 1 ? 'block' : 'none'; ?>;">
                            <h4 class="mb-4">Rental Details</h4>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="pickupDate" class="form-label">Pickup Date</label>
                                    <input type="date" class="form-control" id="pickupDate" name="pickup_date" 
                                           min="<?php echo date('Y-m-d'); ?>" 
                                           value="<?php echo isset($_POST['pickup_date']) ? htmlspecialchars($_POST['pickup_date']) : date('Y-m-d'); ?>" 
                                           data-future-only="true" 
                                           required>
                                    <div class="invalid-feedback">
                                        Please select a valid pickup date.
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="returnDate" class="form-label">Return Date</label>
                                    <input type="date" class="form-control" id="returnDate" name="return_date" 
                                           min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" 
                                           value="<?php echo isset($_POST['return_date']) ? htmlspecialchars($_POST['return_date']) : date('Y-m-d', strtotime('+3 days')); ?>" 
                                           data-future-only="true" 
                                           required>
                                    <div class="invalid-feedback">
                                        Please select a valid return date.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-info mb-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Daily Rate:</strong> $<?php echo number_format($daily_rate, 2); ?></p>
                                        <p class="mb-1"><strong>Rental Duration:</strong> <span id="rentalDays">3</span> days</p>
                                    </div>
                                    <div class="col-md-6 text-md-end">
                                        <p class="mb-1"><strong>Total Price:</strong> <span id="totalRentalPrice">$<?php echo number_format($daily_rate * 3, 2); ?></span></p>
                                    </div>
                                </div>
                            </div>
                            
                            <input type="hidden" name="rental_duration" id="rentalDuration" value="3">
                            <input type="hidden" name="rental_amount" id="rentalAmount" value="<?php echo $daily_rate * 3; ?>">
                            
                            <div class="mb-3">
                                <label for="rentalPurpose" class="form-label">Purpose of Rental</label>
                                <select class="form-select" id="rentalPurpose" name="rental_purpose" required>
                                    <option value="">Select Purpose</option>
                                    <option value="business">Business</option>
                                    <option value="leisure">Leisure</option>
                                    <option value="moving">Moving</option>
                                    <option value="other">Other</option>
                                </select>
                                <div class="invalid-feedback">
                                    Please select a purpose.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="additionalDrivers" class="form-label">Additional Drivers</label>
                                <select class="form-select" id="additionalDrivers" name="additional_drivers">
                                    <option value="0">No additional drivers</option>
                                    <option value="1">1 additional driver</option>
                                    <option value="2">2 additional drivers</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="specialRequests" class="form-label">Special Requests (optional)</label>
                                <textarea class="form-control" id="specialRequests" name="special_requests" rows="3"></textarea>
                            </div>
                        </div>
                        
                        <!-- Step 2: Personal Information -->
<div class="step-content <?php echo $current_step == 2 ? 'active' : ''; ?>" id="step2" style="display: <?php echo $current_step == 2 ? 'block' : 'none'; ?>;">
                            <h4 class="mb-4">Your Information</h4>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="firstName" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="lastName" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required readonly>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required readonly>
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                                <div class="invalid-feedback">
                                    Please provide a valid phone number.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="address" class="form-label">Your Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                <div class="invalid-feedback">
                                    Please provide your address.
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="driversLicense" class="form-label">Driver's License Number</label>
                                <input type="text" class="form-control" id="driversLicense" name="drivers_license" required>
                                <div class="invalid-feedback">
                                    Please provide your driver's license number.
                                </div>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="termsAgree" name="terms_agree" required>
                                <label class="form-check-label" for="termsAgree">
                                    I agree to the terms and conditions of rental
                                </label>
                                <div class="invalid-feedback">
                                    You must agree to the terms and conditions.
                                </div>
                            </div>
                        </div>
                        
                        <!-- Step 3: Payment and Review -->
<div class="step-content <?php echo $current_step == 3 ? 'active' : ''; ?>" id="step3" style="display: <?php echo $current_step == 3 ? 'block' : 'none'; ?>;">
    <h4 class="mb-4">Confirm Your Rental</h4>
    
    <div class="card mb-4" style="border: 2px solid #007bff; border-radius: 10px; background-color: #f0f8ff;">
        <div class="card-header bg-primary text-white" style="border-radius: 10px 10px 0 0;">
            <h5 class="mb-0">Rental Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Car:</strong> <?php echo htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']); ?></p>
                    <p><strong>Pickup Date:</strong> <span id="reviewPickupDate">-</span></p>
                    <p><strong>Return Date:</strong> <span id="reviewReturnDate">-</span></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Rental Duration:</strong> <span id="reviewDuration">-</span> days</p>
                    <p><strong>Daily Rate:</strong> $<?php echo number_format($daily_rate, 2); ?></p>
                    <p><strong>Total Price:</strong> <span id="reviewTotalPrice">-</span></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Additional Information</h5>
        </div>
        <div class="card-body">
            <p><strong>Purpose of Rental:</strong> <span id="reviewPurpose">-</span></p>
            <p><strong>Additional Drivers:</strong> <span id="reviewAdditionalDrivers">-</span></p>
            <p><strong>Special Requests:</strong> <span id="reviewSpecialRequests">-</span></p>
        </div>
    </div>
    
    <div class="mb-4 p-3 bg-light rounded">
        <h5 class="mb-3">Rental Terms and Conditions</h5>
        <ul class="mb-0">
            <li>Full payment will be charged at the time of booking.</li>
            <li>A security deposit of $500 will be held on your card during the rental period.</li>
            <li>Free cancellation up to 48 hours before pickup, after which a fee may apply.</li>
            <li>Driver must be 25 years or older with a valid driver's license.</li>
            <li>Unlimited mileage included in the rental price.</li>
            <li>Fuel policy: Return with the same amount of fuel as provided at pickup.</li>
        </ul>
    </div>
    
    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="confirmRental" name="confirm_rental" required>
        <label class="form-check-label" for="confirmRental">
            I confirm that all details are correct and I wish to proceed with this rental
        </label>
        <div class="invalid-feedback">
            You must confirm your rental.
        </div>
    </div>
</div>
                        
                        <!-- Step 4: Confirmation -->
<div class="step-content <?php echo $current_step == 4 ? 'active' : ''; ?>" id="step4" style="display: <?php echo $current_step == 4 ? 'block' : 'none'; ?>;">
                            <div class="text-center mb-4">
                                <div class="display-1 text-success">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <h4 class="mt-3">Thank you for your rental booking!</h4>
                                <p>A confirmation email has been sent to your email address.</p>
                            </div>
                            
                            <div class="alert alert-success mb-4">
                                <p><strong>Rental Reference:</strong> <?php echo isset($_SESSION['rental_reference']) ? $_SESSION['rental_reference'] : generate_reference(); ?></p>
                                <p><strong>Pickup Date:</strong> <?php echo isset($_SESSION['rental_pickup_date']) ? date('F j, Y', strtotime($_SESSION['rental_pickup_date'])) : date('F j, Y'); ?></p>
                                <p><strong>Return Date:</strong> <?php echo isset($_SESSION['rental_return_date']) ? date('F j, Y', strtotime($_SESSION['rental_return_date'])) : date('F j, Y', strtotime('+3 days')); ?></p>
                                <p><strong>Total Amount:</strong> <?php echo isset($_SESSION['rental_amount']) ? format_price($_SESSION['rental_amount']) : format_price($daily_rate * 3); ?></p>
                            </div>
                            
                            <div class="mb-4 p-3 bg-light rounded">
                                <h5 class="mb-3">Pickup Instructions</h5>
                                <p>Please bring the following documents when you arrive to pick up your rental car:</p>
                                <ul>
                                    <li>Valid driver's license</li>
                                    <li>The credit card used for the booking</li>
                                    <li>Proof of insurance (if applicable)</li>
                                    <li>Rental confirmation (print or show email)</li>
                                </ul>
                                <p>Our location: <strong>123 Dealership Street, City, Country</strong></p>
                                <p>Opening hours: <strong>Monday - Saturday, 9:00 AM - 6:00 PM</strong></p>
                            </div>
                            
                            <p>If you have any questions or need to modify your reservation, please contact us at least 48 hours before your scheduled pickup time.</p>
                            
                            <div class="d-grid gap-2 mt-4">
                                <a href="index.php" class="btn btn-primary">Return to Home</a>
                                <a href="transactions.php" class="btn btn-outline-primary">View Your Rentals</a>
                            </div>
                        </div>
                        
                        <!-- Form Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <?php if ($current_step > 1 && $current_step < 4): ?>
                                <button type="submit" class="btn btn-secondary" name="action" value="prev_step">Previous</button>
                            <?php else: ?>
                                <div></div>
                            <?php endif; ?>
                            
                            <?php if ($current_step < $max_steps): ?>
                                <button type="submit" class="btn btn-primary" name="action" value="next_step">
                                    <?php echo $current_step == 3 ? 'Complete Rental' : 'Continue'; ?>
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calculate rental price based on selected dates
    const pickupDateInput = document.getElementById('pickupDate');
    const returnDateInput = document.getElementById('returnDate');
    
    if (pickupDateInput && returnDateInput) {
        const updateRentalPrice = function() {
            const pickupDate = new Date(pickupDateInput.value);
            const returnDate = new Date(returnDateInput.value);
            
            if (pickupDate && returnDate && returnDate > pickupDate) {
                // Calculate number of days
                const diffTime = Math.abs(returnDate - pickupDate);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                // Update display
                document.getElementById('rentalDays').textContent = diffDays;
                
                // Calculate total price
                const dailyRate = parseFloat(document.getElementById('pricePerDay').value);
                const totalPrice = dailyRate * diffDays;
                document.getElementById('totalRentalPrice').textContent = '$' + totalPrice.toFixed(2);
                
                // Update hidden fields
                document.getElementById('rentalDuration').value = diffDays;
                document.getElementById('rentalAmount').value = totalPrice.toFixed(2);
            }
        };
        
        pickupDateInput.addEventListener('change', updateRentalPrice);
        returnDateInput.addEventListener('change', updateRentalPrice);
        
        // Initial calculation
        updateRentalPrice();
    }
    
    // Update review information when proceeding to step 3
    const rentForm = document.getElementById('rentForm');
    
    if (rentForm) {
        rentForm.addEventListener('submit', function(event) {
            if (document.querySelector('input[name="action"]').value === 'next_step' && 
                document.querySelector('input[name="current_step"]').value === '2') {
                
                // Update rental details in review
                document.getElementById('reviewPickupDate').textContent = 
                    new Date(document.getElementById('pickupDate').value).toLocaleDateString();
                document.getElementById('reviewReturnDate').textContent = 
                    new Date(document.getElementById('returnDate').value).toLocaleDateString();
                document.getElementById('reviewDuration').textContent = 
                    document.getElementById('rentalDuration').value;
                document.getElementById('reviewTotalPrice').textContent = 
                    '$' + parseFloat(document.getElementById('rentalAmount').value).toFixed(2);
                
                // Update additional information in review
                const purposeSelect = document.getElementById('rentalPurpose');
                document.getElementById('reviewPurpose').textContent = 
                    purposeSelect.options[purposeSelect.selectedIndex].text;
                
                const driversSelect = document.getElementById('additionalDrivers');
                document.getElementById('reviewAdditionalDrivers').textContent = 
                    driversSelect.options[driversSelect.selectedIndex].text;
                
                const specialRequests = document.getElementById('specialRequests').value;
                document.getElementById('reviewSpecialRequests').textContent = 
                    specialRequests ? specialRequests : 'None';
            }
        });
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('rentForm');
    const steps = ['step1', 'step2', 'step3', 'step4'];
    let currentStep = <?php echo $current_step; ?>;
    let clickedAction = 'next_step'; // default action

    function showStep(step) {
        steps.forEach((id, index) => {
            document.getElementById(id).style.display = (index + 1 === step) ? 'block' : 'none';
        });
    }

    // Attach click listeners to buttons to track which was clicked
    const buttons = form.querySelectorAll('button[name="action"]');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            clickedAction = this.value;
        });
    });

    form.addEventListener('submit', function(event) {
        // Prevent default submission to handle validation and step navigation
        event.preventDefault();

        // Validate current step inputs
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        // Use clickedAction instead of event.submitter
        const action = clickedAction;

        if (action === 'next_step') {
            if (currentStep < steps.length) {
                currentStep++;
                form.querySelector('input[name="current_step"]').value = currentStep;
                showStep(currentStep);
                form.classList.remove('was-validated');
            }
        } else if (action === 'prev_step') {
            if (currentStep > 1) {
                currentStep--;
                form.querySelector('input[name="current_step"]').value = currentStep;
                showStep(currentStep);
                form.classList.remove('was-validated');
            }
        }

        // If on final step, submit form to server
        if (currentStep === steps.length && action === 'next_step') {
            form.removeEventListener('submit', arguments.callee);
            form.submit();
        }
    });

    showStep(currentStep);
});
</script>

<?php include 'includes/footer.php'; ?>
