<?php
// Start the session
session_start();
require 'connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo '<div class="alert alert-danger">You must be logged in to update your username.</div>';
    exit;
}

// Get user ID
$id = $_SESSION['user_id'];

// Validate username input
if (isset($_POST['username']) && !empty(trim($_POST['username']))) {
    $username = trim($_POST['username']);

    // Secure query using prepared statement
    $sql = "UPDATE users SET username = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($con, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "si", $username, $id);
        if (mysqli_stmt_execute($stmt)) {
            echo '<div class="alert alert-success">Username updated successfully!</div>';
        } else {
            echo '<div class="alert alert-danger">Error updating username. Please try again later.</div>';
        }
        mysqli_stmt_close($stmt);
    } else {
        echo '<div class="alert alert-danger">Database error. Please try again.</div>';
    }
} else {
    echo '<div class="alert alert-warning">Please enter a valid username.</div>';
}
?>
