<?php
include('cloginScript.php');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Customer Login – Agriculture Portal</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">

  <!-- Creative Tim UI -->
  <link rel="stylesheet" href="../assets/css/creativetim.min.css">
</head>

<style>

/* ====== Background Image ====== */
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background-image: url('https://img.freepik.com/premium-vector/online-shopping-digital-technology-with-icon-blue-background-ecommerce-online-store-marketing_252172-219.jpg');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  background-attachment: fixed;
  min-height: 100vh;
  position: relative;
}

/* Overlay for readability */
body::before {
  content: "";
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.65);
  z-index: -1;
}

/* ====== Center Box ====== */
.login-container {
  display: flex;
  justify-content: center;
  align-items: center;
  padding-top: 70px;
  padding-bottom: 70px;
}

/* ===== Glass Card ===== */
.glass-card {
  width: 420px;
  padding: 35px;
  border-radius: 20px;
  background: rgba(255,255,255,0.08);
  backdrop-filter: blur(14px);
  border: 1px solid rgba(255,255,255,0.25);
  box-shadow: 0 0 25px rgba(0,0,0,0.65);
  color: white;
  animation: fadeUp 1s ease;
}

@keyframes fadeUp {
  0% { opacity: 0; transform: translateY(40px); }
  100% { opacity: 1; transform: translateY(0); }
}

/* ===== Title ===== */
.glass-card h2 {
  text-align: center;
  font-weight: 700;
  margin-bottom: 25px;
  color: #00eaff;
  text-shadow: 0 0 12px #00eaff;
}

/* ===== Input ===== */
.inputBox {
  margin-bottom: 22px;
  position: relative;
}

.inputBox input {
  width: 100%;
  padding: 12px 45px 12px 15px;
  border-radius: 10px;
  border: none;
  background: rgba(255,255,255,0.20);
  color: #fff;
  font-size: 15px;
  outline: none;
}

.inputBox i {
  position: absolute;
  right: 15px;
  top: 14px;
  color: #00eaff;
}

/* ===== Login Button ===== */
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
  margin-top: 10px;
  box-shadow: 0 0 15px #00ff88;
  transition: 0.25s;
}

.login-btn:hover {
  background: #00ffaa;
  transform: scale(1.05);
  box-shadow: 0 0 30px #00ff88;
}

/* ===== Forgot Password ===== */
.forgot {
  margin-top: 15px;
  text-align: center;
}

.forgot a {
  color: #fff;
  text-decoration: none;
  opacity: 0.8;
}

.forgot a:hover {
  opacity: 1;
}

/* ===== Error Message ===== */
.errorMsg {
  color: #ff6f6f;
  text-align: center;
  margin-top: 10px;
  font-weight: bold;
}
</style>

<body>

<!-- Navbar (kept same as yours) -->
<nav class="navbar navbar-main navbar-expand-lg bg-default navbar-light position-sticky top-0 shadow py-0">
  <div class="container">
    <a href="../index.php" class="navbar-brand text-white"><img src="../assets/img/nav.png"></a>

    <button class="navbar-toggler bg-white" type="button" data-toggle="collapse" data-target="#navbar_global">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="navbar-collapse collapse bg-default" id="navbar_global">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a href="../contact.php" class="nav-link text-white"><i class="fas fa-address-card"></i> Contact</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-white" data-toggle="dropdown"><i class="fas fa-user-plus"></i> Sign Up</a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="../farmer/fregister.php">Farmer</a>
            <a class="dropdown-item" href="cregister.php">Customer</a>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>



<!-- ================= Login Form ================= -->
<div class="login-container">
  <div class="glass-card">

    <h2>Customer Login</h2>

    <form method="POST" action="">

      <div class="inputBox">
        <input type="email" name="cust_email" required placeholder="Enter Email">
        <i class="fas fa-envelope"></i>
      </div>

      <div class="inputBox">
        <input type="password" name="cust_password" id="password" required placeholder="Enter Password">
        <i class="fas fa-eye" id="show_eye" onclick="password_show_hide()"></i>
        <i class="fas fa-eye-slash d-none" id="hide_eye" onclick="password_show_hide()"></i>
      </div>

      <button type="submit" class="login-btn" name="customerlogin">Login</button>

      <div class="errorMsg"><?php echo $error; ?></div>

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
