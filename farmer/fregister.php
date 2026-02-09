<?php
include('fregisterScript.php');
require_once("../sql.php");
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="../assets/img/logo.png" />
  <title>Agriculture Portal</title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.6/css/all.css">

  <style>
    /* BACKGROUND IMAGE + DARK OVERLAY */
   /* BACKGROUND IMAGE + LIGHTER OVERLAY */
body {
  background: url("https://images.unsplash.com/photo-1501004318641-b39e6451bec6")
              no-repeat center center/cover;
  position: relative;
  font-family: "Poppins", sans-serif;
  color: #e6edf3;
  min-height: 100vh;
}

/* NEW LIGHTER OVERLAY (SEE-THROUGH) */
body::before {
  content: "";
  position: absolute;
  top: 0; 
  left: 0;
  width: 100%; 
  height: 100%;

  /* LIGHT TRANSPARENT GRADIENT OVERLAY */
  background: linear-gradient(
      rgba(0, 0, 0, 0.45),   /* top */
      rgba(0, 0, 0, 0.65)    /* bottom */
  );

  backdrop-filter: blur(2px); /* VERY LIGHT BLUR */
  z-index: 0;
}


    /* All content must stay above overlay */
    * {
      position: relative;
      z-index: 2;
    }

    /* NAVBAR */
    .navbar {
      background: rgba(10, 14, 19, 0.85) !important;
      border-bottom: 1px solid #1f2a32;
      backdrop-filter: blur(6px);
    }

    .nav-link {
      color: #e6edf3 !important;
      font-weight: 500;
    }
    .nav-link:hover {
      color: #41ff8b !important;
    }

    .badge-info {
      background: #41ff8b !important;
      color: #0d1117 !important;
      padding: 8px 18px;
      border-radius: 25px;
      box-shadow: 0 0 12px rgba(65, 255, 139, 0.4);
    }

    .tab-header {
      background: linear-gradient(90deg, #1b5e20, #2e7d32);
      color: white;
      border-radius: 10px;
      padding: 12px;
      font-size: 18px;
      font-weight: 600;
      text-align: center;
      margin-bottom: 25px;
      box-shadow: 0 0 12px rgba(46, 125, 50, 0.4);
    }

    /* REGISTRATION CARD */
    .reg-card {
      background: rgba(22, 27, 34, 0.92);
      border-radius: 16px;
      padding: 35px;
      border: 1px solid #21262d;
      backdrop-filter: blur(8px);
      box-shadow: 0 0 18px rgba(0, 0, 0, 0.5);
    }

    label {
      color: #9aa5b1;
      font-weight: 500;
    }

    .form-control {
      background: #0d1117;
      border: 1px solid #30363d;
      color: #e6edf3;
      border-radius: 10px;
    }

    .form-control:focus {
      border-color: #41ff8b;
      box-shadow: 0 0 10px rgba(65, 255, 139, 0.4);
    }

    /* SUBMIT BUTTON */
    .btn-success {
      background: linear-gradient(90deg, #41ff8b, #20d46d) !important;
      color: #0d1117 !important;
      border-radius: 30px;
      padding: 12px;
      font-size: 18px;
      border: none;
      font-weight: 600;
      transition: 0.3s ease;
      box-shadow: 0 0 15px rgba(65, 255, 139, 0.6);
    }
    .btn-success:hover {
      transform: scale(1.03) translateY(-2px);
      box-shadow: 0 0 20px rgba(65, 255, 139, 1);
    }

    footer {
      background: rgba(10, 14, 19, 0.9);
      color: #9aa5b1;
      text-align: center;
      padding: 15px;
      margin-top: 50px;
      border-top: 1px solid #1f2a32;
      backdrop-filter: blur(6px);
    }
  </style>

  <script src="//ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>

  <script>
    function getdistrict(val) {
      $.ajax({
        type: "POST",
        url: "fget_district.php",
        data: 'state_id=' + val,
        success: function(data){
          $("#district-list").html(data);
        }
      });
    }
  </script>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a href="../index.php" class="navbar-brand">
      <img src="../assets/img/nav.png" height="50">
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar_global">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbar_global">
      <ul class="navbar-nav ml-auto">

        <li class="nav-item"><a href="../contact.php" class="nav-link"><i class="fas fa-address-card"></i> Contact</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
            <i class="fas fa-user-plus"></i> Sign Up
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="fregister.php">Farmer</a>
            <a class="dropdown-item" href="../customer/cregister.php">Customer</a>
          </div>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
            <i class="fas fa-sign-in-alt"></i> Login
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="flogin.php">Farmer</a>
            <a class="dropdown-item" href="../customer/clogin.php">Customer</a>
            <a class="dropdown-item" href="../admin/alogin.php">Admin</a>
          </div>
        </li>

      </ul>
    </div>
  </div>
</nav>

<!-- PAGE CONTENT -->
<div class="container mt-5">

  <div class="row">
    <div class="col-md-8 mx-auto text-center">
      <span class="badge badge-info">Farmer Registration</span>
    </div>
  </div>

  <div class="tab-header">Farmer Signup Form</div>

  <div class="row">
    <div class="col-md-10 mx-auto">

      <div class="reg-card">

        <form name="insert" method="post">

          <div id="success"><?php echo $error; ?></div>
          <script>
            $("#success").fadeTo(2000, 500).slideUp(500);
          </script>

          
          <div class="form-group">
            <label>Farmer Name *</label>
            <input class="form-control" type="text" name="name" required>
          </div>

          <div class="form-group">
            <label>Email Address *</label>
            <input class="form-control" type="email" name="email" required>
          </div>

          <div class="form-group">
            <label>Mobile No *</label>
            <input class="form-control" type="number" name="mobile" required>
          </div>

          <div class="form-group">
            <label>Gender</label>
            <select class="form-control" name="gender">
              <option>Male</option>
              <option>Female</option>
            </select>
          </div>

          <div class="form-group">
            <label>DOB</label>
            <input class="form-control" type="date" name="dob">
          </div>

          <div class="form-group">
            <label>State *</label>
            <select class="form-control" name="state" onChange="getdistrict(this.value);">
              <option value="">Select State</option>
              <?php
                $query = mysqli_query($conn,"SELECT * FROM state");
                while($row = mysqli_fetch_array($query)) {
              ?>
                <option value="<?= $row['StCode']; ?>"><?= $row['StateName']; ?></option>
              <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label>District *</label>
            <select class="form-control" name="district" id="district-list">
              <option value="">Select District</option>
            </select>
          </div>

          <div class="form-group">
            <label>City *</label>
            <input class="form-control" name="city" type="text" required>
          </div>

          <div class="form-group">
            <label>Password *</label>
            <input class="form-control" type="password" name="password" required>
          </div>

          <div class="form-group">
            <label>Confirm Password *</label>
            <input class="form-control" type="password" name="confirmpassword" required>
          </div>

          <button name="farmerregister" class="btn btn-success btn-block">Submit</button>

        </form>
      </div>

    </div>
  </div>
</div>

<footer>
  <p>&copy; 2023 AGRICULTURE PORTAL - All Rights Reserved</p>
</footer>

</body>
</html>
