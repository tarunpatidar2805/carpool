<?php
session_start();
require 'lib/connect.php';
if (!isset($_SESSION['user_id'])) {
    header("location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

//get username and email
$sql = "SELECT * FROM users WHERE user_id='$user_id'";
$result = mysqli_query($con, $sql);

if ($result && mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $username = $row['username'];
    $picture = $row['profilepicture'];
} else {
    echo "There was an error retrieving the username and profile picture from the database";
}
?>
<!doctype html>
<html lang="en">

<head>
  <title>CarPool Website</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS v5.2.1 -->
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">

  <!-- Google Poppins Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

  <!-- jQuery + jQuery UI -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <link rel="stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.13.2/themes/smoothness/jquery-ui.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>

  <!-- MapmyIndia Plugin -->
  <script src="https://apis.mapmyindia.com/advancedmaps/v1/2d909a95-2449-4192-9b54-84d105f5e88d/map_load?v=1.5"></script>
  <script src="https://apis.mapmyindia.com/advancedmaps/api/2d909a95-2449-4192-9b54-84d105f5e88d/map_sdk_plugins"></script>
</head>

<body style="font-family: 'Poppins', sans-serif;">
  <header>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-sm navbar-light bg-light fixed-top shadow-sm">
      <div class="container">
        <a class="navbar-brand" href="/carpool/index.php">
          <img src="/carpool/img/logocar.png" alt="CarPool" class="rounded-pill" style="height:30px;width:80px">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavId">
          <ul class="navbar-nav me-auto mt-2 mt-lg-0">
            <li class="nav-item">
              <a class="nav-link active" href="/carpool/index.php">Search</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/carpool/profile.php">My Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/carpool/loggedin.php">My Trips</a>
            </li>
          </ul>
          <div class="d-flex">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item d-flex align-items-center">
                <span class="fw-bold text-muted me-2"><?php echo htmlspecialchars($username); ?></span>
                <a href="/carpool/profile.php">
                  <img class="rounded-pill border" style="height:30px;width:30px;object-fit:cover"
                       src="<?php echo !empty($picture) ? htmlspecialchars($picture) : '/carpool/profilepicture/avatar.jpg'; ?>">
                </a>
              </li>
              <li class="nav-item">
                <a href="/carpool/index.php?logout=1" class="btn btn-primary btn-sm ms-3">Logout</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="mt-5 pt-4">
    <div class="container">
      <div class="row justify-content-center align-items-center mt-5">
        <div class="col-lg-10 col-sm-8">
          <div>
            <button type="button" class="btn btn-success btn-lg mb-5 mt-5" data-bs-toggle="modal" data-bs-target="#addTripModal">Add Trip</button>
          </div>
          <div id="mytrips"></div>
        </div>
      </div>
    </div>
  </main>

  <!-- Add Trip Modal -->
  <form method="post" id="addtripform">
    <div class="modal fade" id="addTripModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">New Trip</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div id="results"></div>
            <div class="row justify-content-center align-items-center">
              <div id="map" class="mapIndia"></div>
            </div>
            <div class="mb-2">
              <input type="text" class="form-control" name="departure" id="departure" placeholder="Departure">
            </div>
            <div class="mb-2">
              <input type="text" class="form-control" name="destination" id="destination" placeholder="Destination">
            </div>
            <div class="mb-2">
              <input type="number" class="form-control" name="price" id="price" placeholder="Price">
            </div>
            <div class="mb-2">
              <input type="number" class="form-control" name="seatsavailable" id="seatsavailable" placeholder="Seats Available">
            </div>
            <div class="form-check form-inline mb-2">
              <label class="form-check-label me-5">Frequency</label>
              <label class="me-5"><input class="form-check-input" type="radio" name="regular" value="Y"> Regular</label>
              <label><input class="form-check-input" type="radio" name="regular" value="N"> One-off</label>
            </div>
            <div class="checkbox checkbox-inline mb-2 regular">
              <label><input type="checkbox" value="1" name="monday"> Monday</label>
              <label><input type="checkbox" value="1" name="tuesday"> Tuesday</label>
              <label><input type="checkbox" value="1" name="wednesday"> Wednesday</label>
              <label><input type="checkbox" value="1" name="thursday"> Thursday</label>
              <label><input type="checkbox" value="1" name="friday"> Friday</label>
              <label><input type="checkbox" value="1" name="saturday"> Saturday</label>
              <label><input type="checkbox" value="1" name="sunday"> Sunday</label>
            </div>
            <div class="form-inline mb-2 oneoff">
              <label for="date">Date</label>
              <input type="date" name="date" id="date" class="form-control">
            </div>
            <div class="form-inline mb-2 time">
              <label for="time">Time</label>
              <input type="time" name="time" id="time" class="form-control">
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success px-5" name="createTrip">Create Trip</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </form>

  <!-- Edit Trip Modal -->
  <form method="post" id="edittripform">
    <div class="modal fade" id="edittripModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Trip</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div id="result2"></div>
            <div class="row justify-content-center align-items-center">
              <div id="map1" class="mapIndia"></div>
            </div>
            <div class="mb-2">
              <input type="text" class="form-control" name="departure2" id="departure2" placeholder="Departure">
            </div>
            <div class="mb-2">
              <input type="text" class="form-control" name="destination2" id="destination2" placeholder="Destination">
            </div>
            <div class="mb-2">
              <input type="number" class="form-control" name="price2" id="price2" placeholder="Price">
            </div>
            <div class="mb-2">
              <input type="number" class="form-control" name="seatsavailable2" id="seatsavailable2" placeholder="Seats Available">
            </div>
            <div class="form-check form-check-inline mb-2">
              <label class="form-check-label me-5">Frequency</label>
              <label class="me-5"><input class="form-check-input" type="radio" name="regular2" value="Y"> Regular</label>
              <label><input class="form-check-input" type="radio" name="regular2" value="N"> One-off</label>
            </div>
            <div class="checkbox checkbox-inline mb-2 regular2">
              <label><input type="checkbox" value="1" name="monday2"> Monday</label>
              <label><input type="checkbox" value="1" name="tuesday2"> Tuesday</label>
              <label><input type="checkbox" value="1" name="wednesday2"> Wednesday</label>
              <label><input type="checkbox" value="1" name="thursday2"> Thursday</label>
              <label><input type="checkbox" value="1" name="friday2"> Friday</label>
              <label><input type="checkbox" value="1" name="saturday2"> Saturday</label>
              <label><input type="checkbox" value="1" name="sunday2"> Sunday</label>
            </div>
            <div class="form-inline mb-2 oneoff2">
              <label for="date2">Date</label>
              <input type="date" name="date2" id="date2" class="form-control">
            </div>
            <div class="form-inline mb-2 time2">
              <label for="time2">Time</label>
              <input type="time" name="time2" id="time2" class="form-control">
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-warning px-5" name="updateTrip">Update Trip</button>
            <button type="button" class="btn btn-danger" id="deletetrip">Delete</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </form>

  <!-- Footer -->
  <footer class="bg-light text-center text-lg-start mt-auto mb-0">
    <div class="text-center p-3 footer">
      <p>Hansa Innovations Copyright &copy; 2020-<?php echo date("Y"); ?>.</p>
    </div>
  </footer>

  <!-- Spinner -->
  <div id="spinner">
    <img src="/carpool/img/ajax-loader.gif" width="64" height="64" alt="ajax">
    <br>Loading....
  </div>

  <!-- Bootstrap JS + Custom JS -->
  <script src="js/bootstrap.min.js"></script>
  <script src="js/script.js"></script>
  <script src="js/map.js"></script>
  <script src="js/trips.js"></script>
</body>
</html>
