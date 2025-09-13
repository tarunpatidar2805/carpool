<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'cred.php';  // contains MYEMAIL and MYPASS

// Start session
session_start();
require 'connect.php';

$errors = '';
$missingEmail = '<p><strong>Please enter your email address!</strong></p>';
$invalidEmail = '<p><strong>Please enter a valid email address!</strong></p>';

// Get email
if (empty($_POST["forgetemail"])) {
    $errors .= $missingEmail;   
} else {
    $email = filter_var($_POST["forgetemail"], FILTER_SANITIZE_EMAIL);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors .= $invalidEmail;   
    }
}

// If there are any errors, print and exit
if ($errors) {
    $resultMessage = '<div class="alert alert-danger">' . $errors . '</div>';
    echo $resultMessage;
    exit;
}

// Escape input
$email = mysqli_real_escape_string($con, $email);

// Check if user exists
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($con, $sql);
if (!$result) {
    echo '<div class="alert alert-danger">Error running the query!</div>'; 
    exit;
}
$results = mysqli_num_rows($result);
if ($results != 1) {
    echo '<div class="alert alert-danger">That email does not exist in our database.</div>';  
    exit;
}

$row = mysqli_fetch_array($result, MYSQLI_ASSOC);
$user_id = $row['user_id'];

// Create reset key
$key = bin2hex(openssl_random_pseudo_bytes(16));
$time = time();
$status = 'pending';

// Insert reset request
$sql = "INSERT INTO forgotpassword (`user_id`, `rkey`, `time`, `status`) 
        VALUES ('$user_id', '$key', '$time', '$status')";
$result = mysqli_query($con, $sql);
if (!$result) {
    echo '<div class="alert alert-danger">There was an error inserting the reset request!</div>'; 
    exit;
}

// Email body
$message = "
    <p>Please click on the link below to reset your password:</p>
    <p><a href='http://localhost:3000/lib/resetpassword.php?user_id=$user_id&key=$key'>
    Reset Your Password</a></p>
    <p>If you cannot click, copy and paste this URL in your browser:</p>
    <p>http://localhost:3000/carpool/lib/resetpassword.php?user_id=$user_id&key=$key</p>
";

// Create PHPMailer instance
$mail = new PHPMailer(true);

try {
    // Server settings
    //$mail->SMTPDebug = PHPMailer::DEBUG_SERVER;   // Debug mode
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';     // Hostinger SMTP server
    $mail->SMTPAuth   = true;
    $mail->Username   = MYEMAIL;                  // From cred.php
    $mail->Password   = MYPASS;                   // From cred.php
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
    $mail->Port       = 587; // TLS

    // If TLS fails, try SSL (465)
    // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    // $mail->Port       = 465;

    // Recipients
    $mail->setFrom(MYEMAIL, 'Hansa Innovations');
    $mail->addAddress($email);
    $mail->addReplyTo(MYEMAIL, 'Information');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Reset your Password';
    $mail->Body    = $message;
    $mail->AltBody = strip_tags($message);

    $mail->send();
    echo "<div class='alert alert-success'>An email has been sent to <strong>$email</strong>. Please check your inbox and click the reset link.</div>";
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>Message could not be sent. Mailer Error: {$mail->ErrorInfo}</div>";
}
?>
