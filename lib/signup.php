<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'cred.php';

session_start();
require 'connect.php';

$errors = "";

// ------------------- Error Messages -------------------
$missingUsername   = '<p><strong>Please enter a username!</strong></p>';
$missingEmail      = '<p><strong>Please enter your email address!</strong></p>';
$invalidEmail      = '<p><strong>Please enter a valid email address!</strong></p>';
$missingPassword   = '<p><strong>Please enter a Password!</strong></p>';
$invalidPassword   = '<p><strong>Your password should be at least 6 characters long and include one capital letter and one number!</strong></p>';
$differentPassword = '<p><strong>Passwords don\'t match!</strong></p>';
$missingPassword2  = '<p><strong>Please confirm your password</strong></p>';
$missingfirstname  = '<p><strong>Please enter your firstname!</strong></p>';
$missinglastname   = '<p><strong>Please enter your lastname!</strong></p>';
$missingPhone      = '<p><strong>Please enter your phone number!</strong></p>';
$invalidPhoneNumber= '<p><strong>Please enter a valid phone number (digits only and less than 15 long)!</strong></p>';
$missinggender     = '<p><strong>Please select your gender</strong></p>';
$missinginformaton = '<p><strong>Please share a few more words about yourself.</strong></p>';

// ------------------- Validate Inputs -------------------

// Username
if(empty($_POST["username"])){
    $errors .= $missingUsername;
}else{
    $username = htmlspecialchars($_POST["username"]);
}

// Firstname
if(empty($_POST["firstname"])){
    $errors .= $missingfirstname;
}else{
    $firstname = htmlspecialchars($_POST["firstname"]);
}

// Lastname
if(empty($_POST["lastname"])){
    $errors .= $missinglastname;
}else{
    $lastname = htmlspecialchars($_POST["lastname"]);
}

// Email
if(empty($_POST["email"])){
    $errors .= $missingEmail;   
}else{
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors .= $invalidEmail;   
    }
}

// Passwords
if(empty($_POST["password"])){
    $errors .= $missingPassword; 
}elseif(!(strlen($_POST["password"]) > 6 
        && preg_match('/[A-Z]/', $_POST["password"]) 
        && preg_match('/[0-9]/', $_POST["password"]))){
    $errors .= $invalidPassword; 
}else{
    $password = htmlspecialchars($_POST["password"]); 
    if(empty($_POST["confirm_password"])){
        $errors .= $missingPassword2;
    }else{
        $password2 = $_POST["confirm_password"];
        if($password !== $password2){
            $errors .= $differentPassword;
        }
    }
}

// Phone
if(empty($_POST["phonenumber"])){
    $errors .= $missingPhone;
}elseif(preg_match('/\D/', $_POST["phonenumber"])){
    $errors .= $invalidPhoneNumber;    
}else{
    $phonenumber = htmlspecialchars($_POST["phonenumber"]);
}

// Gender
if(empty($_POST["gender"])){
    $errors .= $missinggender;
}else{
    $gender = $_POST["gender"];
}

// More information
if(empty($_POST["moreinformation"])){
    $errors .= $missinginformaton;
}else{
    $moreinformation = htmlspecialchars($_POST["moreinformation"]);
}

// ------------------- Handle Errors -------------------
if($errors){
    echo '<div class="alert alert-danger">' . $errors . '</div>';
    exit;
}

// ------------------- Database Insert -------------------

// Sanitize for DB
$email    = mysqli_real_escape_string($con, $email);
$password = mysqli_real_escape_string($con, $password);

// Check if email already exists
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($con, $sql);
if(!$result){
    echo '<div class="alert alert-danger">Error running the query!</div>'; 
    exit;
}
if(mysqli_num_rows($result) > 0){
    echo '<div class="alert alert-danger">That email is already registered. Please log in?</div>';  
    exit;
}

// Create activation key
$activationKey = bin2hex(openssl_random_pseudo_bytes(16));

// Insert user
$sql = "INSERT INTO users (`username`, `email`, `password`, `activation`, `first_name`, `last_name`, `phonenumber`, `gender`, `moreinformation`) 
        VALUES ('$username', '$email', '$password', '$activationKey', '$firstname', '$lastname', '$phonenumber', '$gender', '$moreinformation')";

$result = mysqli_query($con, $sql);
if(!$result){
    echo '<div class="alert alert-danger">There was an error inserting the user details in the database!</div>'; 
    exit;
}

// ------------------- Send Activation Email -------------------

$link = "http://localhost/carpool/lib/activate.php?email=" . urlencode($email) . "&key=$activationKey";

$message  = "Please click on this link to activate your account:<br><br>";
$message .= "<a href='$link'>Activate Account</a>";

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = MYEMAIL;
    $mail->Password   = MYPASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom(MYEMAIL, 'Hansa Innovations');
    $mail->addAddress($email, $firstname);
    $mail->addReplyTo(MYEMAIL, 'Information');

    $mail->isHTML(true);
    $mail->Subject = 'Confirm your Registration';
    $mail->Body    = $message;
    $mail->AltBody = "Please open this link to activate your account: $link";

    $mail->send();
    echo "<div class='alert alert-success'>
            Thanks for registering! A confirmation email has been sent to <b>$email</b>. 
            Please click on the activation link to activate your account.
          </div>";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
