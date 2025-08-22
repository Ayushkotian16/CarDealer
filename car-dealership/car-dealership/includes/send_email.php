<?php
// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Function to send emails
function send_email($to, $subject, $message, $from_name = "Car Dealership") {
    // Create a new PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.example.com'; // Replace with your SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = 'your_email@example.com'; // Replace with your email
        $mail->Password = 'your_password'; // Replace with your email password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('your_email@example.com', $from_name);
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        
        // Plain text alternative
        $mail->AltBody = strip_tags(str_replace('<br>', "\n", $message));

        // Send the email
        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log error
        error_log("Email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

// Function to send purchase confirmation email
function send_purchase_confirmation($user_email, $user_name, $car_details, $transaction_details) {
    $subject = "Your Car Purchase Confirmation";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #3a3a3a; color: #fff; padding: 10px 20px; text-align: center; }
            .content { padding: 20px; background-color: #f9f9f9; border: 1px solid #ddd; }
            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
            th { background-color: #f2f2f2; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Car Purchase Confirmation</h1>
            </div>
            <div class='content'>
                <p>Dear $user_name,</p>
                <p>Thank you for your purchase! This email confirms that your order has been received and is being processed.</p>
                
                <h2>Car Details:</h2>
                <table>
                    <tr>
                        <th>Make</th>
                        <td>{$car_details['make']}</td>
                    </tr>
                    <tr>
                        <th>Model</th>
                        <td>{$car_details['model']}</td>
                    </tr>
                    <tr>
                        <th>Year</th>
                        <td>{$car_details['year']}</td>
                    </tr>
                    <tr>
                        <th>Color</th>
                        <td>{$car_details['color']}</td>
                    </tr>
                </table>
                
                <h2>Transaction Details:</h2>
                <table>
                    <tr>
                        <th>Reference Number</th>
                        <td>{$transaction_details['reference']}</td>
                    </tr>
                    <tr>
                        <th>Date</th>
                        <td>{$transaction_details['date']}</td>
                    </tr>
                    <tr>
                        <th>Amount</th>
                        <td>$" . number_format($transaction_details['amount'], 2) . "</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>{$transaction_details['status']}</td>
                    </tr>
                </table>
                
                <p>Our team will contact you shortly to arrange pickup or delivery of your new car. If you have any questions, please don't hesitate to contact us.</p>
                
                <p>Best regards,<br>The Car Dealership Team</p>
            </div>
            <div class='footer'>
                <p>© " . date('Y') . " Car Dealership. All rights reserved.</p>
                <p>This is an automated email, please do not reply to this message.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return send_email($user_email, $subject, $message);
}

// Function to send rental confirmation email
function send_rental_confirmation($user_email, $user_name, $car_details, $rental_details) {
    $subject = "Your Car Rental Confirmation";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #3a3a3a; color: #fff; padding: 10px 20px; text-align: center; }
            .content { padding: 20px; background-color: #f9f9f9; border: 1px solid #ddd; }
            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
            th { background-color: #f2f2f2; }
            .highlight { background-color: #ffffcc; padding: 10px; border: 1px solid #e0e0e0; margin: 15px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Car Rental Confirmation</h1>
            </div>
            <div class='content'>
                <p>Dear $user_name,</p>
                <p>Thank you for choosing our car rental service! Your rental has been confirmed.</p>
                
                <h2>Car Details:</h2>
                <table>
                    <tr>
                        <th>Make</th>
                        <td>{$car_details['make']}</td>
                    </tr>
                    <tr>
                        <th>Model</th>
                        <td>{$car_details['model']}</td>
                    </tr>
                    <tr>
                        <th>Year</th>
                        <td>{$car_details['year']}</td>
                    </tr>
                    <tr>
                        <th>Color</th>
                        <td>{$car_details['color']}</td>
                    </tr>
                </table>
                
                <h2>Rental Details:</h2>
                <table>
                    <tr>
                        <th>Reference Number</th>
                        <td>{$rental_details['reference']}</td>
                    </tr>
                    <tr>
                        <th>Pickup Date</th>
                        <td>{$rental_details['pickup_date']}</td>
                    </tr>
                    <tr>
                        <th>Return Date</th>
                        <td>{$rental_details['return_date']}</td>
                    </tr>
                    <tr>
                        <th>Duration</th>
                        <td>{$rental_details['duration']} days</td>
                    </tr>
                    <tr>
                        <th>Total Amount</th>
                        <td>$" . number_format($rental_details['amount'], 2) . "</td>
                    </tr>
                </table>
                
                <div class='highlight'>
                    <p><strong>Important Information:</strong></p>
                    <p>Please bring the following when you pick up your rental car:</p>
                    <ul>
                        <li>Valid driver's license</li>
                        <li>Credit card in your name</li>
                        <li>This confirmation email (printed or digital)</li>
                    </ul>
                </div>
                
                <p>If you need to modify or cancel your reservation, please contact us at least 24 hours before your scheduled pickup time.</p>
                
                <p>We look forward to serving you!</p>
                
                <p>Best regards,<br>The Car Dealership Team</p>
            </div>
            <div class='footer'>
                <p>© " . date('Y') . " Car Dealership. All rights reserved.</p>
                <p>This is an automated email, please do not reply to this message.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return send_email($user_email, $subject, $message);
}

// Function to send registration confirmation email
function send_registration_confirmation($user_email, $user_name) {
    $subject = "Welcome to Car Dealership";
    
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #3a3a3a; color: #fff; padding: 10px 20px; text-align: center; }
            .content { padding: 20px; background-color: #f9f9f9; border: 1px solid #ddd; }
            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #777; }
            .button { display: inline-block; padding: 10px 20px; background-color: #4CAF50; color: white; text-decoration: none; border-radius: 5px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Welcome to Car Dealership</h1>
            </div>
            <div class='content'>
                <p>Dear $user_name,</p>
                <p>Thank you for registering with Car Dealership! Your account has been successfully created.</p>
                
                <p>With your new account, you can:</p>
                <ul>
                    <li>Browse our extensive collection of quality used cars</li>
                    <li>Save your favorite cars for later viewing</li>
                    <li>Purchase cars online</li>
                    <li>Rent cars for short-term use</li>
                    <li>Track your transactions and rental history</li>
                </ul>
                
                <p>If you have any questions or need assistance, please don't hesitate to contact our customer support team.</p>
                
                <p style='text-align: center; margin: 30px 0;'>
                    <a href='http://your-website.com/login.php' class='button'>Log in to Your Account</a>
                </p>
                
                <p>Best regards,<br>The Car Dealership Team</p>
            </div>
            <div class='footer'>
                <p>© " . date('Y') . " Car Dealership. All rights reserved.</p>
                <p>This is an automated email, please do not reply to this message.</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return send_email($user_email, $subject, $message);
}
?>
