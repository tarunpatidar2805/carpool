<?php
// session start karne se pehle check karo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'connect.php';

if (!isset($_SESSION['user_id'])) {
    // Agar user login nahi hai to redirect kar do
    header("Location: index.php?logout=1");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get username and profile picture
$sql = "SELECT username, profilepicture FROM users WHERE user_id = ? LIMIT 1";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    $username = $row['username'];
    $picture  = $row['profilepicture'];
} else {
    $username = "Guest";
    $picture  = "";
}
?>
<nav class="navbar navbar-expand-sm navbar-light bg-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="/"><img src="../img/logocar.png" alt="CarPool" class="rounded-pill" style="height: 30px;width:80px"></a>
        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId"
            aria-controls="collapsibleNavId" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavId">
            <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="/index.php" aria-current="page">Search <span class="visually-hidden">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/profile.php">My Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/loggedin.php">My Trips</a>
                </li>
            </ul>
            <div class="d-flex">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li>
                        <a href="profile.php" class="text-decoration-none text-capitalize text-muted fw-bold mx-3">
                            <?php echo htmlspecialchars($username); ?>
                        </a>
                    </li>
                    <li>
                        <a href="profile.php">
                            <?php 
                                if (empty($picture)) {
                                    echo "<div><img class='rounded-pill' style='height: 30px;width:30px' src='../profilepicture/avatar.jpg' alt='Avatar'></div>";
                                } else {
                                    echo "<div><img class='rounded-pill' style='height: 30px;width:30px' src='" . htmlspecialchars($picture) . "' alt='PP'></div>";
                                }
                            ?>
                        </a>
                    </li>
                    <li>
                        <a href="logout.php" class="btn btn-primary btn-md mx-3">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
