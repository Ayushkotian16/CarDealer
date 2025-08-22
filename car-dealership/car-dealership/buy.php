<?php /* Buy process */ ?>
<?php
include 'includes/db_connect.php';

if (isset($_GET['car_id'])) {
    $car_id = $_GET['car_id'];

    // Handle the buying process here (e.g., email confirmation)
    echo "Thank you for purchasing the car!";
}
?>
