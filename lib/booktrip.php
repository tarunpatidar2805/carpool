<?php
session_start();
require 'connect.php';

// ✅ PHPMailer include (correct path)
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ✅ Check user login
if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to book a trip.");
}

$user_id = $_SESSION['user_id'];
$trip_id = $_POST['trip_id'] ?? null;

if (!$trip_id) {
    die("Invalid trip ID.");
}

// ✅ Step 1: Insert booking into DB
$sql = "INSERT INTO booked_trips (user_id, trip_id, booking_date) VALUES (?, ?, NOW())";
$stmt = $con->prepare($sql);

if (!$stmt) {
    die("SQL Error (Insert): " . $con->error);
}

$stmt->bind_param("ii", $user_id, $trip_id);

if (!$stmt->execute()) {
    die("Error booking trip: " . $stmt->error);
}
$stmt->close();

// ✅ Step 2: Get user email + username
$sql = "SELECT email, username FROM users WHERE user_id = ?";
$stmt = $con->prepare($sql);

if (!$stmt) {
    die("SQL Error (User Fetch): " . $con->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$user_name = $user['username'] ?? 'User';
$user_email = $user['email'] ?? '';
$stmt->close();

// ✅ Step 3: Get driver + trip details (with price, mobile, departure, destination)
$sql = "SELECT u.username as driver_name, 
               u.mobile as driver_mobile,   -- 👈 make sure 'mobile' column exists in users table
               t.departure, 
               t.destination,
               t.price
        FROM carsharetrips t 
        JOIN users u ON t.user_id = u.user_id 
        WHERE t.trip_id = ?";
$stmt = $con->prepare($sql);

if (!$stmt) {
    die("SQL Error (Driver Fetch): " . $con->error);
}

$stmt->bind_param("i", $trip_id);
$stmt->execute();
$result = $stmt->get_result();
$driver = $result->fetch_assoc();
$stmt->close();

// ✅ Step 4: Send confirmation email
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = "smtp.gmail.com";
    $mail->SMTPAuth   = true;

    // ⚠️ Apna Gmail + App Password yahan dalna
    $mail->Username   = "tarunpatidar870@gmail.com";     
    $mail->Password   = "ximb tycl tpjd gcyl";        

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom("tarunpatidar870@gmail.com", "CarPool Booking");
    $mail->addAddress($user_email, $user_name);
    $mail->isHTML(true);

    $mail->Subject = "✅ Trip Successfully Booked!";
    $mail->Body = "
        Hi {$user_name},<br><br>
        Your trip has been successfully booked.<br><br>

        <b>Trip Details:</b><br>
        Route: {$driver['departure']} → {$driver['destination']} <br>
        Price: ₹{$driver['price']} <br><br>

        <b>Driver Details:</b><br>
        Name: {$driver['driver_name']} <br>
        Mobile: {$driver['driver_mobile']} <br><br>

        Thank you for booking with us!<br>
        <b>CarPool Team</b>
    ";

    $mail->send();

    echo "✅ Your trip has been successfully booked! A confirmation email (with driver details & route) has been sent to {$user_email}.";

} catch (Exception $e) {
    echo "⚠️ Trip booked, but email could not be sent. Error: {$mail->ErrorInfo}";
}
?>
