<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';
require_once 'includes/auth.php';
require_once 'includes/send_email.php';

require_login();

$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($car_id <= 0) {
    redirect('index.php');
}

$car = get_car_by_id($mysqli, $car_id);
if (!$car || $car['status'] !== 'available') {
    $_SESSION['alert_message'] = "Car is not available for purchase.";
    $_SESSION['alert_type'] = "danger";
    redirect('index.php');
}

$user = get_user_by_id($mysqli, $_SESSION['user_id']);

$page_title = "Buy " . $car['year'] . ' ' . $car['make'] . ' ' . $car['model'];

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate all inputs at once
    if (empty($_POST['phone']) || !preg_match('/^\+?[0-9\s\-]{7,15}$/', $_POST['phone'])) {
        $error = "Please provide a valid phone number.";
    } elseif (empty($_POST['address'])) {
        $error = "Please provide your address.";
    } elseif (empty($_POST['terms_agree'])) {
        $error = "You must agree to the terms and conditions.";
    } else {
        $payment_method = $_POST['payment_method'] ?? '';
        if ($payment_method === 'credit_card') {
            if (empty($_POST['card_name']) || empty($_POST['card_number']) || empty($_POST['expiry_month']) || empty($_POST['expiry_year']) || empty($_POST['cvv'])) {
                $error = "Please complete all credit card details.";
            }
        } elseif (!in_array($payment_method, ['credit_card', 'bank_transfer', 'in_person'])) {
            $error = "Please select a valid payment method.";
        }
    }

    if (!$error) {
        // Update user address if changed
        if ($user['address'] !== $_POST['address']) {
            $update_result = update_user_profile($mysqli, $_SESSION['user_id'], [
                'address' => sanitize_input($_POST['address'])
            ]);
            if (!$update_result['success']) {
                $error = "Failed to update your address.";
            }
        }
    }

    if (!$error) {
        // Create transaction
        $reference = generate_reference();
        $transaction_id = create_transaction($mysqli, $_SESSION['user_id'], $car_id, 'purchase', $car['price'], $reference);
        if ($transaction_id) {
            $stmt = mysqli_prepare($mysqli, "UPDATE cars SET status = 'sold', updated_at = NOW() WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'i', $car_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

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
            log_activity($mysqli, $_SESSION['user_id'], 'purchase', "Purchased car ID: {$car_id}");

            $_SESSION['purchase_reference'] = $reference;
            $_SESSION['purchase_amount'] = $car['price'];
            redirect('purchase_confirmation.php');
        } else {
            $error = "Failed to complete the transaction. Please try again.";
        }
    }
}

include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow" data-aos="fade-up">
                <div class="card-header bg-primary text-white py-3">
                    <h2 class="mb-0">Purchase a Car</h2>
                </div>
                <div class="card-body p-4">
<div class="process-steps mb-5">
    <div class="process-line"></div>
    <div class="row">
        <div class="col-4 process-step <?php echo $current_step >= 1 ? 'active' : ''; ?>">
            <div class="process-step-number">1</div>
            <div class="process-step-name">Your Details</div>
        </div>
        <div class="col-4 process-step <?php echo $current_step >= 2 ? 'active' : ''; ?>">
            <div class="process-step-number">2</div>
            <div class="process-step-name">Payment</div>
        </div>
        <div class="col-4 process-step <?php echo $current_step >= 3 ? 'active' : ''; ?>">
            <div class="process-step-number">3</div>
            <div class="process-step-name">Confirmation</div>
        </div>
    </div>
</div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger mb-4"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success mb-4"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>

                    <div class="car-details-container">
                        <div class="row align-items-center">
                            <div class="col-md-2">
                                <div class="car-image" style="background-image: url('<?php echo !empty($car['image']) ? htmlspecialchars($car['image']) : 'https://images.unsplash.com/photo-1591278169757-deac26e49555'; ?>');"></div>
                            </div>
                            <div class="col-md-7">
                                <h5 class="car-title"><?php echo htmlspecialchars($car['year'] . ' ' . $car['make'] . ' ' . $car['model']); ?></h5>
                                <p class="car-specs">
                                    <small>
                                        <i class="fas fa-road me-1"></i><?php echo number_format($car['mileage']); ?> mi
                                        <i class="fas fa-gas-pump ms-2 me-1"></i><?php echo htmlspecialchars($car['fuel_type']); ?>
                                        <i class="fas fa-cog ms-2 me-1"></i><?php echo htmlspecialchars($car['transmission']); ?>
                                    </small>
                                </p>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <h5 class="car-price"><?php echo format_price($car['price']); ?></h5>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="buy_process.php?id=<?php echo $car_id; ?>" id="buyForm" class="needs-validation" novalidate>
                        <input type="hidden" name="current_step" value="<?php echo $current_step; ?>">

                        <div class="step-content" id="step1" style="display: <?php echo $current_step == 1 ? 'block' : 'none'; ?>;">
                            <h4 class="mb-4">Your Information</h4>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="firstName" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="firstName" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="lastName" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="lastName" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required pattern="^\+?[0-9\s\-]{7,15}$" title="Please enter a valid phone number">
                                <div class="invalid-feedback">Please provide a valid phone number.</div>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Your Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                <div class="invalid-feedback">Please provide your address.</div>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="termsAgree" name="terms_agree" required>
                                <label class="form-check-label" for="termsAgree">I agree to the terms and conditions of purchase</label>
                                <div class="invalid-feedback">You must agree to the terms and conditions.</div>
                            </div>
                        </div>

                        <div class="step-content" id="step2" style="display: <?php echo $current_step == 2 ? 'block' : 'none'; ?>;">
                            <h4 class="mb-4">Payment Information</h4>
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <div class="d-flex gap-3 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="paymentMethod1" value="credit_card" checked>
                                        <label class="form-check-label" for="paymentMethod1">Credit Card</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="paymentMethod2" value="bank_transfer">
                                        <label class="form-check-label" for="paymentMethod2">Bank Transfer</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="paymentMethod3" value="in_person">
                                        <label class="form-check-label" for="paymentMethod3">Pay in Person</label>
                                    </div>
                                </div>
                            </div>
                            <div id="creditCardForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="cardName" class="form-label">Name on Card</label>
                                        <input type="text" class="form-control" id="cardName" name="card_name" required>
                                        <div class="invalid-feedback">Please provide the name on the card.</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="cardNumber" class="form-label">Card Number</label>
                                        <input type="text" class="form-control" id="cardNumber" name="card_number" placeholder="XXXX XXXX XXXX XXXX" required>
                                        <div class="invalid-feedback">Please provide a valid card number.</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="expiryMonth" class="form-label">Expiry Month</label>
                                        <select class="form-select" id="expiryMonth" name="expiry_month" required>
                                            <option value="">Month</option>
                                            <?php for ($i = 1; $i <= 12; $i++): ?>
                                                <option value="<?php echo sprintf('%02d', $i); ?>"><?php echo sprintf('%02d', $i); ?></option>
                                            <?php endfor; ?>
                                        </select>
                                        <div class="invalid-feedback">Please select an expiry month.</div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="expiryYear" class="form-label">Expiry Year</label>
                                        <select class="form-select" id="expiryYear" name="expiry_year" required>
                                            <option value="">Year</option>
                                            <?php
                                            $current_year = (int)date('Y');
                                            for ($i = $current_year; $i <= $current_year + 10; $i++):
                                                ?>
                                                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                            <?php endfor; ?>
                                        </select>
                                        <div class="invalid-feedback">Please select an expiry year.</div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="cvv" class="form-label">CVV</label>
                                        <input type="text" class="form-control" id="cvv" name="cvv" placeholder="XXX" required>
                                        <div class="invalid-feedback">Please provide the CVV.</div>
                                    </div>
                                </div>
                            </div>
                            <div id="bankTransferForm" style="display:none;">
                                <div class="alert alert-info">
                                    <p class="mb-0">Please use the following bank details to make the transfer:</p>
                                    <ul class="mb-0 mt-2">
                                        <li>Bank Name: Example Bank</li>
                                        <li>Account Name: Car Dealership Ltd</li>
                                        <li>Account Number: 1234567890</li>
                                        <li>Routing Number: 987654321</li>
                                        <li>Reference: CAR-<?php echo $car_id; ?></li>
                                    </ul>
                                </div>
                                <p>After making the transfer, please upload proof of payment:</p>
                                <div class="mb-3">
                                    <label for="transferProof" class="form-label">Proof of Transfer</label>
                                    <input type="file" class="form-control" id="transferProof" name="transfer_proof">
                                </div>
                            </div>
                            <div id="inPersonForm" style="display:none;">
                                <div class="alert alert-info">
                                    <p class="mb-0">You have chosen to pay in person at our dealership.</p>
                                    <p class="mb-0 mt-2">Our address is: 123 Dealership Street, City, Country</p>
                                    <p class="mb-0 mt-2">Business hours: Mon-Sat: 9:00 AM - 6:00 PM</p>
                                </div>
                                <p>Please select your preferred date and time to visit:</p>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="visitDate" class="form-label">Preferred Date</label>
                                        <input type="date" class="form-control" id="visitDate" name="visit_date" min="<?php echo date('Y-m-d'); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="visitTime" class="form-label">Preferred Time</label>
                                        <input type="time" class="form-control" id="visitTime" name="visit_time">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success">Complete Purchase</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* --- Included CSS for Buy Process --- */
    body {
font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f9fa;
    color: #333;
    line-height: 1.6;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.container {
    max-width: 960px;
    margin: 30px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.process-steps {
    display: flex;
    justify-content: space-between;
    margin-bottom: 30px;
    position: relative;
}

.process-line {
    background-color: #ccc;
    height: 2px;
    width: 100%;
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 0;
}

.process-step {
    text-align: center;
    width: 33.33%;
    z-index: 1;
}

.process-step-number {
    width: 30px;
    height: 30px;
    background-color: #ccc;
    color: #fff;
    border-radius: 50%;
    line-height: 30px;
    margin: 0 auto 10px;
    font-size: 14px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.process-step.active .process-step-number {
    background-color: #007bff;
}

.process-step-name {
    font-size: 14px;
    color: #666;
}

.process-step.active .process-step-name {
    color: #007bff;
    font-weight: bold;
}

.car-details-container {
    background-color: #f9f9f9;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #eee;
}

.car-image {
    width: 100%;
    height: 100px;
    background-size: cover;
    background-position: center;
    border-radius: 4px;
}

.car-title {
    font-size: 1.5rem;
    margin-bottom: 5px;
    color: #333;
}

.car-specs {
    color: #777;
    font-size: 0.9rem;
}

.car-price {
    font-size: 1.3rem;
    color: #28a745;
    font-weight: bold;
}

.step-content {
    margin-bottom: 20px;
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background-color: #fff;
}

.form-label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
}

.form-control {
    width: 100%;
    padding: 0.75rem;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 1rem;
}

.form-control:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.form-check {
    margin-bottom: 15px;
}

.form-check-input {
    float: left;
    margin-right: 0.5rem;
}

.form-check-label {
    font-size: 1rem;
    color: #555;
}

.btn-primary {
    background-color: #007bff;
    color: #fff;
    border: none;
    padding: 0.8rem 1.5rem;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: #fff;
    border: none;
    padding: 0.8rem 1.5rem;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.alert {
    padding: 1rem;
    margin-bottom: 15px;
    border-radius: 4px;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-info {
    background-color: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
}

#creditCardForm,
#bankTransferInfo {
    margin-top: 15px;
    padding: 15px;
    border: 1px solid #eee;
    border-radius: 5px;
    background-color: #f9f9f9;
}

#bankTransferInfo p {
    margin-bottom: 10px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const creditCardForm = document.getElementById('creditCardForm');
    const bankTransferForm = document.getElementById('bankTransferForm');
    const inPersonForm = document.getElementById('inPersonForm');

    const cardNameInput = document.getElementById('cardName');
    const cardNumberInput = document.getElementById('cardNumber');
    const expiryMonthSelect = document.getElementById('expiryMonth');
    const expiryYearSelect = document.getElementById('expiryYear');
    const cvvInput = document.getElementById('cvv');

    function updatePaymentFieldsRequired(method) {
        if (method === 'credit_card') {
            cardNameInput.required = true;
            cardNumberInput.required = true;
            expiryMonthSelect.required = true;
            expiryYearSelect.required = true;
            cvvInput.required = true;
        } else {
            cardNameInput.required = false;
            cardNumberInput.required = false;
            expiryMonthSelect.required = false;
            expiryYearSelect.required = false;
            cvvInput.required = false;
        }
    }

    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            if (this.value === 'credit_card') {
                creditCardForm.style.display = 'block';
                bankTransferForm.style.display = 'none';
                inPersonForm.style.display = 'none';
                updatePaymentFieldsRequired('credit_card');
            } else if (this.value === 'bank_transfer') {
                creditCardForm.style.display = 'none';
                bankTransferForm.style.display = 'block';
                inPersonForm.style.display = 'none';
                updatePaymentFieldsRequired('bank_transfer');
            } else if (this.value === 'in_person') {
                creditCardForm.style.display = 'none';
                bankTransferForm.style.display = 'none';
                inPersonForm.style.display = 'block';
                updatePaymentFieldsRequired('in_person');
            }
        });
    });

    const buyForm = document.getElementById('buyForm');

    buyForm.addEventListener('submit', function(event) {
        if (document.querySelector('input[name="action"]').value === 'next_step' &&
            document.querySelector('input[name="current_step"]').value === '2') {

            const selectedMethod = document.querySelector('input[name="payment_method"]:checked').value;
            document.getElementById('reviewPaymentMethod').textContent =
                selectedMethod === 'credit_card' ? 'Credit Card' :
                selectedMethod === 'bank_transfer' ? 'Bank Transfer' : 'Pay in Person';

            document.getElementById('reviewCreditCard').style.display =
                selectedMethod === 'credit_card' ? 'block' : 'none';
            document.getElementById('reviewBankTransfer').style.display =
                selectedMethod === 'bank_transfer' ? 'block' : 'none';
            document.getElementById('reviewInPerson').style.display =
                selectedMethod === 'in_person' ? 'block' : 'none';

            if (selectedMethod === 'credit_card') {
                document.getElementById('reviewCardName').textContent =
                    document.getElementById('cardName').value;
                document.getElementById('reviewCardNumber').textContent =
                    'XXXX XXXX XXXX ' + document.getElementById('cardNumber').value.slice(-4);
            }

            if (selectedMethod === 'in_person') {
                const visitDate = document.getElementById('visitDate').value;
                const visitTime = document.getElementById('visitTime').value;

                document.getElementById('reviewVisitDate').textContent =
                    visitDate ? new Date(visitDate).toLocaleDateString() : 'Not specified';
                document.getElementById('reviewVisitTime').textContent =
                    visitTime ? visitTime : 'Not specified';
            }

            document.getElementById('reviewPhone').textContent =
                document.getElementById('phone').value || 'Not provided';
            document.getElementById('reviewAddress').textContent =
                document.getElementById('address').value || 'Not provided';
        }
    });
});
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('buyForm');
    const steps = ['step1', 'step2', 'step3', 'step4'];
    let currentStep = <?php echo $current_step; ?>;
    let clickedAction = 'next_step';

    function showStep(step) {
        steps.forEach((id, index) => {
            document.getElementById(id).style.display = (index + 1 === step) ? 'block' : 'none';
        });
    }

    const buttons = form.querySelectorAll('button[name="action"]');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            clickedAction = this.value;
        });
    });

    function handleSubmit(event) {
        event.preventDefault();

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        let action = event.submitter ? event.submitter.value : clickedAction;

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

        if (currentStep === steps.length && action === 'next_step') {
            form.removeEventListener('submit', handleSubmit);
            form.submit();
        }
    }

    form.addEventListener('submit', handleSubmit);

    showStep(currentStep);
});
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('buyForm');
    const steps = ['step1', 'step2', 'step3']; // Adjusted to your visible steps
    let currentStep = <?php echo $current_step; ?>;
    let clickedAction = 'next_step';

    function showStep(step) {
        steps.forEach((id, index) => {
            document.getElementById(id).style.display = (index + 1 === step) ? 'block' : 'none';
        });

        // Update button visibility based on the current step
        const prevButton = form.querySelector('button[value="prev_step"]');
        if (prevButton) {
            prevButton.style.display = currentStep > 1 ? 'inline-block' : 'none';
        }
        const nextButton = form.querySelector('button[value="next_step"]');
        if (nextButton) {
            nextButton.style.display = currentStep < steps.length ? 'inline-block' : 'none';
        }
        const submitButton = form.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.style.display = currentStep === steps.length ? 'inline-block' : 'none';
        }
    }

    const buttons = form.querySelectorAll('button[name="action"]');
    buttons.forEach(button => {
        button.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent default form submission for these buttons
            clickedAction = this.value;
            form.classList.remove('was-validated'); // Reset validation on step change

            if (clickedAction === 'next_step') {
                if (currentStep < steps.length) {
                    currentStep++;
                    form.querySelector('input[name="current_step"]').value = currentStep;
                    showStep(currentStep);
                }
            } else if (clickedAction === 'prev_step') {
                if (currentStep > 1) {
                    currentStep--;
                    form.querySelector('input[name="current_step"]').value = currentStep;
                    showStep(currentStep);
                }
            }
        });
    });

    // Initialize the display
    showStep(currentStep);

    // Add event listener for the final submit button (if needed for final validation)
    form.addEventListener('submit', function(event) {
        if (!this.checkValidity()) {
            event.preventDefault();
            this.classList.add('was-validated');
        }
        // The actual submission will happen here if the form is valid
    });
});
</script>



<div class="text-center mt-4">
    <button type="button" name="action" value="prev_step" class="btn btn-secondary" style="display: none;">Previous</button>
    <button type="button" name="action" value="next_step" class="btn btn-primary">Continue</button>
    <button type="submit" class="btn btn-success" style="display: none;">Complete Purchase</button>
</div>


<?php include 'includes/footer.php'; ?>