<?php /* Rent process */ ?>
<?php
include 'includes/db.php';

if (isset($_GET['car_id'])) {
    $car_id = $_GET['car_id'];

    // Handle the renting process here (e.g., email confirmation)
    echo "Thank you for renting the car!";
}
?>
