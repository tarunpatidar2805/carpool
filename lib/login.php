<?php
// Start session
session_start();
require 'connect.php';

$errors = '';

// Error messages
$missingEmail = '<p><strong>Please enter your email address!</strong></p>';
$missingPassword = '<p><strong>Please enter your password!</strong></p>'; 

// Get email and password
if (empty($_POST["loginemail"])) {
    $errors .= $missingEmail;   
} else {
    $email = filter_var($_POST["loginemail"], FILTER_SANITIZE_EMAIL);
}

if (empty($_POST["loginpassword"])) {
    $errors .= $missingPassword;   
} else {
    $password = htmlspecialchars($_POST["loginpassword"]);
}

// If there are errors
if ($errors) {
    echo '<div class="alert alert-danger">' . $errors . '</div>';
    exit;
}

// Prepare for query
$email = mysqli_real_escape_string($con, $email);
$password = mysqli_real_escape_string($con, $password);

// Run query (no hashing now)
$sql = "SELECT * FROM users WHERE email='$email' AND password='$password' AND activation='activated'";
$result = mysqli_query($con, $sql);

if (!$result) {
    echo '<div class="alert alert-danger">Error running the query!</div>';
    exit;
}

// Check email & password match
$count = mysqli_num_rows($result);
if ($count !== 1) {
    echo '<div class="alert alert-danger">Wrong Username or Password</div>';
} else {
    // Log the user in
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['email']   = $row['email'];
    $_SESSION['username'] = $row['username'];


    if (empty($_POST['rememberme'])) {
        // Remember me not checked
        echo "success";
    } else {
        // Create remember me tokens
        $authentificator1 = bin2hex(openssl_random_pseudo_bytes(10));
        $authentificator2 = openssl_random_pseudo_bytes(20);

        function f1($a, $b) {
            return $a . "," . bin2hex($b);
        }
        $cookieValue = f1($authentificator1, $authentificator2);

        setcookie("rememberme", $cookieValue, time() + 1296000);

        function f2($a) {
            return hash('sha256', $a);
        }
        $f2authentificator2 = f2($authentificator2);
        $user_id = $_SESSION['user_id'];
        $expiration = date('Y-m-d H:i:s', time() + 1296000);

        $sql = "INSERT INTO rememberme (`authentificator`, `f2authentificator`, `user_id`, `expires`)
                VALUES ('$authentificator1', '$f2authentificator2', '$user_id', '$expiration')";
        $result = mysqli_query($con, $sql);

        if (!$result) {
            echo '<div class="alert alert-danger">There was an error storing data to remember you next time.</div>';  
        } else {
            echo "success";   
        }
    }
}
?>
