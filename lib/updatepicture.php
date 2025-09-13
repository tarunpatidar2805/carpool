<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Function to upload profile picture
function uploadProfilePicture($id, $file, $ext, $con)
{
    // File save hone ka naam
    $folder = "profilepicture/"; // browser accessible folder
    $filename = uniqid("pp_", true) . "." . strtolower($ext);

    // File move hone ka actual server path
    $serverPath = "../" . $folder . $filename;

    // Browser ke liye DB me yeh path store karenge
    $dbPath = $folder . $filename;

    if (move_uploaded_file($file, $serverPath)) {
        // Update DB with browser-accessible path
        $sql = "UPDATE users SET profilepicture = ? WHERE user_id = ?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "si", $dbPath, $id);
        $result = mysqli_stmt_execute($stmt);

        if (!$result) {
            echo '<div class="alert alert-danger">Unable to update database. Please try again!</div>';
        } else {
            // Redirect to profile after success
            header("Location: profile.php?upload=success");
            exit;
        }
    } else {
        echo '<div class="alert alert-warning">Unable to upload file. Please try again!</div>';
    }
}

$errors = '';
// Error messages
$noFiletoUpload = "<p><strong>Please select a file to upload!</strong></p>";
$wrongFormat    = "<p><strong>Sorry, you can only upload JPEG, JPG, and PNG files!</strong></p>";
$fileTooLarge   = "<p><strong>You can only upload files smaller than 3MB!</strong></p>";

// File details
$name      = $_FILES["picture"]["name"] ?? '';
$type      = $_FILES["picture"]["type"] ?? '';
$size      = $_FILES["picture"]["size"] ?? 0;
$fileerror = $_FILES["picture"]["error"] ?? 4;
$tmp_name  = $_FILES["picture"]["tmp_name"] ?? '';
$extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

// Allowed formats
$allowedExtensions = ["jpeg", "jpg", "png"];

// ✅ Validation
if ($fileerror == 4) {
    $errors .= $noFiletoUpload;
} else {
    if (!in_array($extension, $allowedExtensions)) {
        $errors .= $wrongFormat;
    } elseif ($size > 3 * 1024 * 1024) {
        $errors .= $fileTooLarge;
    }
}

// Show errors or upload
if ($errors) {
    echo '<div class="alert alert-danger">' . $errors . '</div>';
} else {
    uploadProfilePicture($user_id, $tmp_name, $extension, $con);
}
?>
