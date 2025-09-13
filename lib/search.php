<?php
session_start();
require 'connect.php';

$errors = "";

// Error messages
$missingdeparture   = '<p><strong>Please enter a departure!</strong></p>';
$missingdestination = '<p><strong>Please enter your destination!</strong></p>';

// Get inputs
$departure   = isset($_POST['departure']) ? trim($_POST['departure']) : '';
$destination = isset($_POST['destination']) ? trim($_POST['destination']) : '';

// Validate inputs
if (empty($departure)) {
    $errors .= $missingdeparture;
} else {
    $departure = htmlspecialchars($departure, ENT_QUOTES, 'UTF-8');
}

if (empty($destination)) {
    $errors .= $missingdestination;
} else {
    $destination = htmlspecialchars($destination, ENT_QUOTES, 'UTF-8');
}

// Show errors if any
if ($errors) {
    echo '<div class="alert alert-danger">' . $errors . '</div>';
    exit;
}

// ✅ Success/Error messages from booktrip.php
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo '<div class="alert alert-success text-center">🎉 Trip booked successfully!</div>';
}

if (isset($_GET['error'])) {
    if ($_GET['error'] == "notfound") {
        echo '<div class="alert alert-danger text-center">❌ Trip not found!</div>';
    } elseif ($_GET['error'] == "not_enough_seats") {
        echo '<div class="alert alert-warning text-center">⚠️ Not enough seats available!</div>';
    } elseif ($_GET['error'] == "login_required") {
        echo '<div class="alert alert-info text-center">🔑 Please login to book a trip.</div>';
    } else {
        echo '<div class="alert alert-danger text-center">⚠️ Something went wrong, please try again.</div>';
    }
}

// ✅ Search trips with JOIN
$sql = "SELECT t.*, u.first_name, u.last_name, u.phonenumber
        FROM carsharetrips t
        JOIN users u ON t.user_id = u.user_id
        WHERE t.departure LIKE '%$departure%'
        AND t.destination LIKE '%$destination%'";

$result = mysqli_query($con, $sql);

if (!$result) {
    echo "ERROR: Unable to execute query. " . mysqli_error($con);
    exit;
}

if (mysqli_num_rows($result) == 0) {
    echo '<div class="alert alert-info text-center mb-5">No trip found for your search.</div>';
    exit;
}

// ✅ Display results
echo '<div class="alert alert-info text-start fw-bold mb-5">Search Results for ' . $departure . ' → ' . $destination . '</div>';

while ($row = mysqli_fetch_assoc($result)) {
    $driverName = htmlspecialchars($row['first_name'] . ' ' . $row['last_name'], ENT_QUOTES, 'UTF-8');
    $seats      = (int)$row['seatsavailable'];

    echo "
    <div class='border p-3 mb-3 rounded'>
        <div><strong>From:</strong> " . htmlspecialchars($row['departure']) . "</div>
        <div><strong>To:</strong> " . htmlspecialchars($row['destination']) . "</div>
        <div><strong>Price:</strong> ₹ " . htmlspecialchars($row['price']) . "</div>
        <div><strong>Seats Left:</strong> {$seats}</div>
        <div><strong>Date:</strong> " . htmlspecialchars($row['date']) . " at " . htmlspecialchars($row['time']) . "</div>
        <hr>
        <div><strong>Driver:</strong> {$driverName}</div>
        <div><strong>Mobile:</strong> " . htmlspecialchars($row['phonenumber']) . "</div>
    ";

    // ✅ Show booking form only if seats available
    if ($seats > 0) {
        echo "
        <form method='POST' action='lib/booktrip.php'>
            <input type='hidden' name='trip_id' value='{$row['trip_id']}'>
            <input type='number' name='seats' value='1' min='1' max='{$row['seatsavailable']}' required class='form-control mt-2'>
            <button type='submit' class='btn btn-success mt-2'>Book Trip</button>
        </form>
        ";
    } else {
        echo "<div class='alert alert-secondary mt-2'>❌ Fully Booked</div>";
    }

    echo "</div>";
}
?>
