<?php
session_start();
require 'connect.php';
?>
<!doctype html>
<html lang="en">
<head>
  <title>CarPool Website - Activation</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-sm navbar-light bg-light fixed-top">
      <div class="container">
        <a class="navbar-brand" href="/"><img src="../img/logocar.png" alt="CarPool" class="rounded-pill" style="height:30px;width:80px"></a>
        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId"
          aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavId">
          <ul class="navbar-nav me-auto mt-2 mt-lg-0">
            <li class="nav-item">
              <a class="nav-link active" href="/index.php">Search</a>
            </li>
            <li class="nav-item"><a class="nav-link" href="#">Help</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Contact Us</a></li>
          </ul>
        </div>
      </div>
    </nav>  
  </header>

  <main class="container" style="margin-top:100px;">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-8">
        <div class="text-center">
          <h1 class="mb-4">Account Activation</h1>
          <?php
          // Check if email and key are present
          if(!isset($_GET['email']) || !isset($_GET['key'])){
              echo '<div class="alert alert-danger">Invalid activation link. Please use the link from your email.</div>';
              exit;
          }

          // Store and sanitize
          $email = mysqli_real_escape_string($con, $_GET['email']);
          $key   = mysqli_real_escape_string($con, $_GET['key']);

          // Update query
          $sql = "UPDATE users 
                  SET activation='activated' 
                  WHERE email='$email' AND activation='$key' 
                  LIMIT 1";
          $result = mysqli_query($con, $sql);

          if(!$result){
              echo '<div class="alert alert-danger">Database error: '.mysqli_error($con).'</div>';
              exit;
          }

          // Success or failure
          if(mysqli_affected_rows($con) == 1){
              echo '<div class="alert alert-success">🎉 Your account has been successfully activated.</div>';
              echo '<a href="/index.php" class="btn btn-success btn-lg mt-3">Log In</a>';
          } else {
              echo '<div class="alert alert-danger">⚠️ This activation link is invalid or already used.</div>';
          }
          ?>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-light text-center text-lg-start mt-auto">
    <div class="text-center p-3 footer">
      <p>Hansa Innovations Copyright &copy; 
        <?php $today=date("Y"); echo $today; ?>.
      </p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="../js/bootstrap.min.js"></script>
</body>
</html>
