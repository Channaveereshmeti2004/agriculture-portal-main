<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Agriculture Portal – Farmer Login</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">

  <!-- Creative Tim UI -->
  <link rel="stylesheet" href="../assets/css/creativetim.min.css">
</head>

<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background-image: url('https://images.pexels.com/photos/708798/pexels-photo-708798.jpeg'); 
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
  position: relative;
}

body::before {
  content: "";
  position: fixed;
  inset: 0;
  /* background: hsla(117, 92%, 52%, 0.55); */
  z-index: -1;
}

.login-container {
  display: flex;
  justify-content: center;
  align-items: center;
  padding-top: 70px;
  padding-bottom: 70px;
}

.glass-card {
  width: 420px;
  padding: 35px;
  border-radius: 20px;
  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255,255,255,0.2);
  box-shadow: 0 0 25px rgba(0,0,0,0.6);
  color: white;
}

.glass-card h2 {
  text-align: center;
  font-weight: 700;
  margin-bottom: 25px;
  color: #00eaff;
}

.inputBox {
  position: relative;
  margin-bottom: 20px;
  color: rgba(255, 119, 0, 1);
}

.inputBox input {
  width: 100%;
  padding: 12px 45px 12px 15px;
  border-radius: 10px;
  border: none;
  font-size: 15px;
  background: rgba(255,255,255,0.2);
  color: #fff;
  outline: none;
}

.inputBox i {
  position: absolute;
  right: 15px;
  top: 14px;
  color: hsla(180, 1%, 35%, 1.00);
}

.login-btn {
  width: 100%;
  padding: 12px;
  background: #00ff88;
  border: none;
  border-radius: 10px;
  color: black;
  font-size: 17px;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s;
}

.login-btn:hover {
  background: #00ffaa;
  transform: scale(1.05);
}

.errorMsg {
  margin-top: 10px;
  text-align: center;
  color: #ff8080;
}

.forgot {
  margin-top: 15px;
  text-align: center;
}

.forgot a {
  color: #fff;
  text-decoration: none;
  opacity: 0.8;
}
</style>

<body>

<!-- ================= NAVBAR (SAME AS CUSTOMER) ================= -->
<nav class="navbar navbar-main navbar-expand-lg bg-default navbar-light position-sticky top-0 shadow py-0">
  <div class="container">
    <a href="../index.php" class="navbar-brand text-white">
      <img src="../assets/img/nav.png">
    </a>

    <button class="navbar-toggler bg-white" type="button" data-toggle="collapse" data-target="#navbar_global">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="navbar-collapse collapse bg-default" id="navbar_global">
      <ul class="navbar-nav ml-auto">

        <li class="nav-item">
          <a href="../contact.php" class="nav-link text-white">
            <i class="fas fa-address-card"></i> Contact
          </a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" data-toggle="dropdown">
            <i class="fas fa-user-plus"></i> Sign Up
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="fregister.php">Farmer</a>
            <a class="dropdown-item" href="../customer/cregister.php">Customer</a>
          </div>
        </li>

      </ul>
    </div>
  </div>
</nav>
<!-- ============================================================ -->


<div class="login-container">
  <div class="glass-card">

    <h2 style="color: #030303ff;">Farmer Login</h2>

    <!-- DIRECT LOGIN FORM -->
    <form method="POST" action="floginScript.php">

      <div class="inputBox">
        <input type="email" name="email" required placeholder="Enter Email">
        <i class="fas fa-envelope"></i>
      </div>

      <div class="inputBox">
        <input type="password" name="password" id="password" required placeholder="Enter Password">
        <i class="fas fa-eye" id="show_eye" onclick="password_show_hide()"></i>
        <i class="fas fa-eye-slash d-none" id="hide_eye" onclick="password_show_hide()"></i>
      </div>

      <button type="submit" class="login-btn">Login</button>

      <?php if (isset($_GET['error'])): ?>
        <div class="errorMsg">Invalid Email or Password</div>
      <?php endif; ?>

      <div class="forgot">
        <a href="forgot_password.php">Forgot Password?</a>
      </div>

    </form>

  </div>
</div>

<?php include("footer.php"); ?>

<script>
function password_show_hide() {
  let x = document.getElementById("password");
  let show_eye = document.getElementById("show_eye");
  let hide_eye = document.getElementById("hide_eye");
  hide_eye.classList.remove("d-none");

  if (x.type === "password") {
    x.type = "text";
    show_eye.style.display = "none";
    hide_eye.style.display = "block";
  } else {
    x.type = "password";
    show_eye.style.display = "block";
    hide_eye.style.display = "none";
  }
}
</script>

</body>
</html>
