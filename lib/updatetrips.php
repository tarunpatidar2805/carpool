<?php
session_start();
require 'connect.php';
$errors = '';

// Error messages
$missingdeparture = '<p><strong>Please enter a departure!</strong></p>';
$missingdestination = '<p><strong>Please enter your destination!</strong></p>';
$missingPrice = '<p><strong>Please enter a Price!</strong></p>';
$invalidPrice = '<p><strong>Please enter the value only in number!</strong></p>';
$missingseatavailable = '<p><strong>Please enter the seat available</strong></p>';
$invalidseatavailable = '<p><strong>Please enter the value only in number!</strong></p>';

// Inputs
$trip_id = $_POST['trip_id'] ?? '';
$departure = $_POST['departure2'] ?? '';
$destination = $_POST['destination2'] ?? '';
$price = $_POST['price2'] ?? '';
$seatsavailable = $_POST['seatsavailable2'] ?? '';
$departureLatitude = $_POST['departureLatitude'] ?? '';
$departureLongitude = $_POST['departureLongitude'] ?? '';
$destinationLatitude = $_POST['destinationLatitude'] ?? '';
$destinationLongitude = $_POST['destinationLongitude'] ?? '';

// Validate
if (empty($departure)) $errors .= $missingdeparture;
if (empty($destination)) $errors .= $missingdestination;
if (empty($price)) {
    $errors .= $missingPrice;
} elseif (!is_numeric($price)) {
    $errors .= $invalidPrice;
}
if (empty($seatsavailable)) {
    $errors .= $missingseatavailable;
} elseif (!ctype_digit($seatsavailable)) {
    $errors .= $invalidseatavailable;
}

// If errors -> stop
if ($errors) {
    echo '<div class="alert alert-danger">' . $errors . '</div>';
    exit;
}

// Escape inputs
$trip_id = mysqli_real_escape_string($con, $trip_id);
$departure = mysqli_real_escape_string($con, $departure);
$destination = mysqli_real_escape_string($con, $destination);
$price = mysqli_real_escape_string($con, $price);
$seatsavailable = mysqli_real_escape_string($con, $seatsavailable);
$departureLatitude = mysqli_real_escape_string($con, $departureLatitude);
$departureLongitude = mysqli_real_escape_string($con, $departureLongitude);
$destinationLatitude = mysqli_real_escape_string($con, $destinationLatitude);
$destinationLongitude = mysqli_real_escape_string($con, $destinationLongitude);

// Update query
$sql = "UPDATE carsharetrips 
        SET departure='$departure', departureLongitude='$departureLongitude', departureLatitude='$departureLatitude',
            destination='$destination', destinationLongitude='$destinationLongitude', destinationLatitude='$destinationLatitude',
            price='$price', seatsavailable='$seatsavailable'
        WHERE trip_id='$trip_id' LIMIT 1";

$results = mysqli_query($con, $sql);

// Check result
if (!$results) {
    echo '<div class="alert alert-danger">Error Updating Trip: ' . mysqli_error($con) . '</div>';
} else {
    echo '<div class="alert alert-success">Trip updated successfully!</div>';
}
?>
