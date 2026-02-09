<?php
include('cregisterScript.php');
require_once("../sql.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" type="image/png" href="../assets/img/logo.png" />
<title>Agriculture Portal</title>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

<!-- FONTS & ICONS -->
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600&display=swap" rel="stylesheet">

<script src="//ajax.googleapis.com/ajax/libs/jquery/2.0.2/jquery.min.js"></script>

<style>
/* BACKGROUND + DARK GRADIENT */
body {
    background: url("https://images.unsplash.com/photo-1501004318641-b39e6451bec6")
                no-repeat center center/cover;
    min-height: 100vh;
    font-family: Poppins, sans-serif;
    position: relative;
}
body::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.78));
    backdrop-filter: blur(3px);
    z-index: 0;
}
* { position: relative; z-index: 2; }

/* NAVBAR FIX */
.navbar {
    background: rgba(10, 15, 20, 0.92) !important;
    border-bottom: 1px solid #1f2a32;
    backdrop-filter: blur(8px);
}

.navbar-brand img {
    height: 55px !important;   /* FIX: prevents huge fallback text */
    width: auto !important;
}

.navbar-brand { font-size: 0 !important; } /* Fix large fallback text */

/* NAV LINKS */
.nav-link {
    color: #e6edf3 !important;
    font-weight: 500;
    padding: 10px 20px !important;
}
.nav-link:hover { color: #41ff8b !important; }

/* BADGE */
.badge-info {
    background: #41ff8b !important;
    color: #0d1117 !important;
    padding: 10px 22px;
    border-radius: 25px;
    font-size: 18px;
    box-shadow: 0 0 12px rgba(65,255,139,0.5);
}

/* TABS */
.nav-tabs {
    background: rgba(25,25,30,0.6);
    border-radius: 12px;
}
.nav-tabs .nav-link {
    color: #e6edf3;
}
.nav-tabs .nav-link.active {
    color: #41ff8b !important;
    border-bottom: 3px solid #41ff8b !important;
}

/* CARD */
.card-body {
    background: rgba(22,27,34,0.92) !important;
    border: 1px solid #30363d;
    border-radius: 15px;
    box-shadow: 0 0 18px rgba(0,0,0,0.55);
}

/* LABEL */
label {
    color: #c9d1d9 !important;
    font-weight: 500;
}

/* INPUT */
.form-control {
    background: #0d1117 !important;
    color: #e6edf3 !important;
    border-radius: 10px !important;
    border: 1px solid #30363d !important;
}
.form-control:focus {
    border-color: #41ff8b !important;
    box-shadow: 0 0 10px rgba(65,255,139,0.5) !important;
}

/* PASSWORD ICON */
.input-group-text {
    background: #161b22 !important;
    color: #41ff8b !important;
    border: 1px solid #30363d !important;
}

/* BUTTON */
.btn-success {
    background: linear-gradient(90deg, #41ff8b, #20d46d) !important;
    color: #0d1117 !important;
    font-weight: 600;
    border-radius: 30px;
    padding: 12px;
    box-shadow: 0 0 15px rgba(65,255,139,0.7);
    border: none;
}
.btn-success:hover {
    transform: scale(1.05);
    box-shadow: 0 0 22px rgba(65,255,139,1);
}

/* FOOTER */
.footer {
    background: rgba(10,15,20,0.95);
    border-top: 1px solid #222;
    padding: 22px 0;
}
.footer, .footer p, .footer address { color: #e6edf3 !important; }

/* SOCIAL */
.btn-icon-only {
    background: #161b22 !important;
    color: #41ff8b !important;
    border: 1px solid #30363d !important;
}
.btn-icon-only:hover {
    background: #41ff8b !important;
    color: #0d1117 !important;
}
</style>

<script>
function getdistrict(val) {
    $.ajax({
        type: "POST",
        url: "cget_district.php",
        data: 'state_id=' + val,
        success: function(data){
            $("#district-list").html(data);
        }
    });
}
</script>

</head>

<body id="top">

<!-- NAVBAR -->
<nav id="navbar-main" class="navbar navbar-main navbar-expand-lg navbar-light shadow py-1">
  <div class="container">

    <a href="../index.php" class="navbar-brand">
      <img src="../assets/img/nav.png">
    </a>

    <button class="navbar-toggler bg-white" type="button" data-toggle="collapse" data-target="#navbar_global">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbar_global">
      <ul class="navbar-nav ml-auto">

        <li class="nav-item">
          <a href="../contact.php" class="nav-link"><i class="fas fa-address-card"></i> Contact</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-success" data-toggle="dropdown">
            <i class="fas fa-user-plus"></i> Sign Up
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="../farmer/fregister.php">Farmer</a>
            <a class="dropdown-item" href="cregister.php">Customer</a>
          </div>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" data-toggle="dropdown">
            <i class="fas fa-sign-in-alt"></i> Login
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="../farmer/flogin.php">Farmer</a>
            <a class="dropdown-item" href="../customer/clogin.php">Customer</a>
            <a class="dropdown-item" href="../admin/alogin.php">Admin</a>
          </div>
        </li>

      </ul>
    </div>

  </div>
</nav>

<!-- MAIN SECTION -->
<section class="section section-shaped section-lg">
<div class="container">

  <div class="row">
    <div class="col-md-8 mx-auto text-center">
      <span class="badge badge-info badge-pill mb-3">Register</span>
    </div>
  </div>

  <div class="nav nav-tabs nav-fill mb-3">
    <a class="nav-item nav-link active font-weight-bold text-warning" id="nav-home-tab" data-toggle="tab" href="#nav-home">User Signup</a>
  </div>

  <div class="tab-content" id="nav-tabContent">

    <div class="tab-pane fade show active" id="nav-home">

      <div class="card card-body">

<form name="insert" method="post">

  <div id="success"><?php echo $error; ?></div>
  <script> $("#success").fadeTo(2000,500).slideUp(500); </script>

  <!-- NAME -->
  <div class="form-group row">
    <label class="col-md-3 col-form-label">Customer Name *</label>
    <div class="col-md-9"><input class="form-control" type="text" name="name" required></div>
  </div>

  <!-- EMAIL -->
  <div class="form-group row">
    <label class="col-md-3 col-form-label">Email Address *</label>
    <div class="col-md-9"><input class="form-control" type="email" name="email" required></div>
  </div>

  <!-- MOBILE -->
  <div class="form-group row">
    <label class="col-md-3 col-form-label">Mobile No *</label>
    <div class="col-md-9"><input class="form-control" type="number" name="mobile" pattern="[6789][0-9]{9}" required></div>
  </div>

  <!-- STATE -->
  <div class="form-group row">
    <label class="col-md-3 col-form-label">State *</label>
    <div class="col-md-9">
      <select class="form-control" name="state" onChange="getdistrict(this.value);" required>
        <option value="">Select State</option>
        <?php
          $query = mysqli_query($conn,"SELECT * FROM state");
          while($row=mysqli_fetch_array($query)) {
        ?>
        <option value="<?=$row['StCode']?>"><?=$row['StateName']?></option>
        <?php } ?>
      </select>
    </div>
  </div>

  <!-- CITY -->
  <div class="form-group row">
    <label class="col-md-3 col-form-label">City *</label>
    <div class="col-md-9">
      <select name="city" id="district-list" class="form-control">
        <option value="">Select City</option>
      </select>
    </div>
  </div>

  <!-- ADDRESS -->
  <div class="form-group row">
    <label class="col-md-3 col-form-label">Address *</label>
    <div class="col-md-9"><input class="form-control" type="text" name="address" required></div>
  </div>

  <!-- PINCODE -->
  <div class="form-group row">
    <label class="col-md-3 col-form-label">Pincode *</label>
    <div class="col-md-9"><input class="form-control" type="number" name="pincode" required></div>
  </div>

  <!-- PASSWORD -->
  <div class="form-group row">
    <label class="col-md-3 col-form-label">Password *</label>
    <div class="col-md-9">
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-lock"></i></span>
        <input name="password" type="password" class="form-control" id="password" required>
        <span class="input-group-text" onclick="password_show_hide();">
          <i class="fas fa-eye" id="show_eye"></i>
          <i class="fas fa-eye-slash d-none" id="hide_eye"></i>
        </span>
      </div>
    </div>
  </div>

  <!-- CONFIRM PASSWORD -->
  <div class="form-group row">
    <label class="col-md-3 col-form-label">Confirm Password *</label>
    <div class="col-md-9">
      <div class="input-group">
        <span class="input-group-text"><i class="fas fa-lock"></i></span>
        <input name="confirmpassword" type="password" class="form-control" id="cpassword" required>
        <span class="input-group-text" onclick="password_show_hide2();">
          <i class="fas fa-eye" id="show_eye2"></i>
          <i class="fas fa-eye-slash d-none" id="hide_eye2"></i>
        </span>
      </div>
    </div>
  </div>

  <!-- SUBMIT -->
  <div class="form-group row">
    <label class="col-md-3"></label>
    <div class="col-md-9">
      <button name="customerregister" class="btn btn-success btn-block">Submit</button>
    </div>
  </div>

</form>

      </div><!-- card -->
    </div><!-- tab -->
  </div><!-- tab-content -->
</div>
</section>

<!-- FOOTER -->
<footer class="footer text-center">
  <p>&copy; Copyright 2025 AGRICULTURE PORTAL, All Rights Reserved</p>
</footer>

<script>
function password_show_hide() {
  var x = document.getElementById("password");
  var show_eye=document.getElementById("show_eye");
  var hide_eye=document.getElementById("hide_eye");
  hide_eye.classList.remove("d-none");
  if(x.type === "password"){
      x.type="text"; show_eye.style.display="none"; hide_eye.style.display="block";
  }else{
      x.type="password"; show_eye.style.display="block"; hide_eye.style.display="none";
  }
}

function password_show_hide2() {
  var x=document.getElementById("cpassword");
  var show_eye=document.getElementById("show_eye2");
  var hide_eye=document.getElementById("hide_eye2");
  hide_eye.classList.remove("d-none");
  if(x.type==="password"){
      x.type="text"; show_eye.style.display="none"; hide_eye.style.display="block";
  }else{
      x.type="password"; show_eye.style.display="block"; hide_eye.style.display="none";
  }
}
</script>

</body>
</html>
