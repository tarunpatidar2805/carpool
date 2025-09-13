<?php
session_start();
require 'lib/connect.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user info
$sql = "SELECT * FROM users WHERE user_id = ? LIMIT 1";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);
    $username = $row['username'];
    $email = $row['email'];
    $picture = $row['profilepicture'];
} else {
    die("Error retrieving user information.");
}
?>
<!doctype html>
<html lang="en">
<head>
  <title>CarPool Website - Profile</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

  <!-- jQuery & Bootstrap JS -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body style="font-family: 'Poppins', sans-serif;">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-sm navbar-light bg-light fixed-top shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <img src="../img/logocar.png" alt="CarPool" class="rounded-pill" style="height:30px;width:80px">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navId">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navId">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link active" href="../index.php">Search</a></li>
          <li class="nav-item"><a class="nav-link" href="profile.php">My Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="loggedin.php">My Trips</a></li>
        </ul>
        <ul class="navbar-nav">
          <li class="nav-item d-flex align-items-center">
            <span class="fw-bold text-muted me-2" id="navUsername"><?php echo htmlspecialchars($username); ?></span>
            <img src="<?php echo !empty($picture) ? htmlspecialchars($picture) : '../profilepicture/avatar.jpg'; ?>" 
                 class="rounded-pill border" style="height:30px;width:30px;object-fit:cover;">
          </li>
          <li class="nav-item">
            <a href="index.php?logout=1" class="btn btn-primary btn-sm ms-3">Logout</a>

          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Profile Section -->
  <main class="mt-5 pt-4">
    <div class="container">

      <!-- ✅ Success Message (on redirect after picture upload) -->
      <?php if (isset($_GET['upload']) && $_GET['upload'] === 'success'): ?>
        <div class="alert alert-success alert-dismissible fade show">
          ✅ Profile picture updated successfully!
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <h2 class="text-center text-primary my-4">General Account Settings</h2>
      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
          <tr data-bs-toggle="modal" data-bs-target="#updatepicture">
            <td>User Picture</td>
            <td class="text-center">
              <img src="<?php echo !empty($picture) ? htmlspecialchars($picture) : '../profilepicture/avatar.jpg'; ?>" 
                   class="rounded-pill border" style="height:50px;width:50px;object-fit:cover;">
            </td>
          </tr>
          <tr data-bs-toggle="modal" data-bs-target="#updateusername">
            <td>Username</td>
            <td class="text-center" id="currentUsername"><?php echo htmlspecialchars($username); ?></td>
          </tr>
          <tr data-bs-toggle="modal" data-bs-target="#updateemail">
            <td>Email</td>
            <td class="text-center" id="currentEmail"><?php echo htmlspecialchars($email); ?></td>
          </tr>
          <tr data-bs-toggle="modal" data-bs-target="#updatepassword">
            <td>Password</td>
            <td class="text-center">********</td>
          </tr>
        </table>
      </div>
    </div>
  </main>

  <!-- Update Picture Modal -->
  <form method="post" action="lib/updatepicture.php" enctype="multipart/form-data">
    <div class="modal fade" id="updatepicture" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header"><h5>Edit Profile Picture</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="file" class="form-control" name="picture" accept="image/*" required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Upload</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </form>

  <!-- Update Username Modal -->
  <form method="post" id="updateusernameform">
    <div class="modal fade" id="updateusername" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header"><h5>Edit Username</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div id="updateusernamemessage"></div>
            <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Update</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </form>

  <!-- Update Email Modal -->
  <form method="post" id="updateemailform">
    <div class="modal fade" id="updateemail" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header"><h5>Edit Email</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div id="updateemailmessage"></div>
            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Update</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </form>

  <!-- Update Password Modal -->
  <form method="post" id="updatepasswordform">
    <div class="modal fade" id="updatepassword" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header"><h5>Edit Password</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div id="updatepasswordmessage"></div>
            <input type="password" class="form-control mb-2" name="currentpassword" placeholder="Current Password" required>
            <input type="password" class="form-control mb-2" name="newpassword" placeholder="New Password" required>
            <input type="password" class="form-control" name="confirmpassword" placeholder="Confirm New Password" required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Update</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </form>

  <!-- AJAX Scripts -->
  <script>
  $(document).ready(function () {
      // Update Username
      $("#updateusernameform").submit(function (e) {
          e.preventDefault();
          $.post("lib/updateusername.php", $(this).serialize(), function (response) {
              $("#updateusernamemessage").html(response);
              if (response.toLowerCase().includes("success")) {
                  setTimeout(() => location.reload(), 1200);
              }
          });
      });

      // Update Email
      $("#updateemailform").submit(function (e) {
          e.preventDefault();
          $.post("lib/updateemail.php", $(this).serialize(), function (response) {
              $("#updateemailmessage").html(response);
              if (response.toLowerCase().includes("success")) {
                  setTimeout(() => location.reload(), 1200);
              }
          });
      });

      // Update Password
      $("#updatepasswordform").submit(function (e) {
          e.preventDefault();
          $.post("lib/updatepassword.php", $(this).serialize(), function (response) {
              $("#updatepasswordmessage").html(response);
              if (response.toLowerCase().includes("success")) {
                  setTimeout(() => location.reload(), 1500);
              }
          });
      });
  });
  </script>

</body>
</html>
