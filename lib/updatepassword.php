<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo '<div class="alert alert-danger">You must be logged in.</div>';
    exit();
}

$user_id = $_SESSION['user_id'];

// Get form data
$currentpassword = $_POST['currentpassword'] ?? '';
$newpassword     = $_POST['newpassword'] ?? '';
$confirmpassword = $_POST['confirmpassword'] ?? '';

// Check empty fields
if (empty($currentpassword) || empty($newpassword) || empty($confirmpassword)) {
    echo '<div class="alert alert-danger">All fields are required.</div>';
    exit();
}

// Match new password & confirm
if ($newpassword !== $confirmpassword) {
    echo '<div class="alert alert-danger">New password and confirmation do not match.</div>';
    exit();
}

// Password validation (min 6 chars, at least 1 uppercase and 1 number)
if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{6,}$/', $newpassword)) {
    echo '<div class="alert alert-danger">Password must be at least 6 characters and include 1 capital letter and 1 number.</div>';
    exit();
}

// Fetch current password from DB
$sql = "SELECT password FROM users WHERE user_id = ? LIMIT 1";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $dbpassword = $row['password'];

    // Verify current password (plain text)
    if ($currentpassword !== $dbpassword) {
        echo '<div class="alert alert-danger">Current password is incorrect.</div>';
        exit();
    }

    // Update password in DB (plain text)
    $updateSql = "UPDATE users SET password = ? WHERE user_id = ?";
    $updateStmt = mysqli_prepare($con, $updateSql);
    mysqli_stmt_bind_param($updateStmt, "si", $newpassword, $user_id);

    if (mysqli_stmt_execute($updateStmt)) {
        echo '<div class="alert alert-success">Password updated successfully.</div>';
    } else {
        echo '<div class="alert alert-danger">Error updating password.</div>';
    }
} else {
    echo '<div class="alert alert-danger">User not found.</div>';
}
