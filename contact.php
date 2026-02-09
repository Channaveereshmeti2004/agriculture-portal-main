<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="assets/img/logo.png" />
  <title>Contact Us - Agriculture Portal</title>

  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">
  <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/1.2.0/tailwind.min.css">
  <link rel="stylesheet" href="assets/css/creativetim.min.css" type="text/css">

  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: radial-gradient(circle at top left, #2b0066, #080014, #000);
      background-attachment: fixed;
      color: white;
      margin: 0;
    }
    body::before {
      content: "";
      position: fixed;
      inset: 0;
      background:
        radial-gradient(circle at 15% 20%, rgba(0, 255, 200, 0.12), transparent 60%),
        radial-gradient(circle at 85% 80%, rgba(255, 0, 150, 0.15), transparent 55%);
      z-index: -1;
    }
    #navbar-main {
      background: rgba(0, 0, 0, 0.65) !important;
      backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(0, 255, 200, 0.3);
      box-shadow: 0 0 30px rgba(0,0,0,0.8);
    }
    .nav-link { color: #fff !important; }
    .nav-link:hover { color: #00ffe0 !important; text-shadow: 0 0 10px #00ffe0; }
    .glass-card {
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(15px);
      border-radius: 22px;
      padding: 35px;
      border: 1px solid rgba(255,255,255,0.2);
      box-shadow: 0 0 35px rgba(0,0,0,0.8);
      animation: fadeIn 1.2s ease-in-out;
      position: relative;
      overflow: hidden;
    }
    input, textarea {
      background: rgba(255,255,255,0.15) !important;
      color: white !important;
      border: 1px solid rgba(255,255,255,0.35) !important;
    }
    input:focus, textarea:focus {
      border-color: #00ffcc !important;
      box-shadow: 0 0 12px #00ffcc;
    }
    .btn-neon {
      background: linear-gradient(135deg, #00ffc8, #ff00e6);
      border-radius: 14px;
      padding: 14px;
      width: 100%;
      font-weight: 600;
      color: black;
    }
    .contact-title {
      font-size: 40px;
      font-weight: 700;
      background: linear-gradient(135deg, #00ffe0, #ff00e6);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav id="navbar-main" class="navbar navbar-expand-lg navbar-dark shadow py-0">
  <div class="container">
    <a href="index.php" class="navbar-brand"><img src="assets/img/nav.png" /></a>
    <button class="navbar-toggler bg-white" type="button" data-toggle="collapse" data-target="#navbar_global">
      <span class="navbar-toggler-icon text-white"></span>
    </button>

    <div id="navbar_global" class="collapse navbar-collapse bg-default">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a href="contact.php" class="nav-link"><i class="fas fa-address-card"></i> Contact</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown"><i class="fas fa-user-plus"></i> Sign Up</a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="farmer/fregister.php">Farmer</a>
            <a class="dropdown-item" href="customer/cregister.php">Customer</a>
          </div>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown"><i class="fas fa-sign-in-alt"></i> Login</a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="farmer/flogin.php">Farmer</a>
            <a class="dropdown-item" href="customer/clogin.php">Customer</a>
            <a class="dropdown-item" href="admin/alogin.php">Admin</a>
          </div>
        </li>
      </ul>
    </div>

  </div>
</nav>

<!-- Contact Form -->
<section class="py-12">
  <div class="container">
    <div class="max-w-screen-xl mx-auto glass-card">

      <h2 class="contact-title mb-6">Let’s Talk About Everything!</h2>

      <form action="contact-script.php" method="POST" 
            class="grid gap-8 grid-cols-1 md:grid-cols-2">

        <div>
          <label>Full Name</label>
          <input name="user_name" class="w-full mt-2 p-3 rounded-lg" required>

          <label class="mt-5">Mobile Number</label>
          <input name="user_mobile" class="w-full mt-2 p-3 rounded-lg">

          <label class="mt-5">Email Id</label>
          <input name="user_email" class="w-full mt-2 p-3 rounded-lg">
        </div>

        <div>
          <label>Address</label>
          <input name="user_address" class="w-full mt-2 p-3 rounded-lg">

          <label class="mt-5">Message</label>
          <textarea name="user_message" rows="7" class="w-full mt-2 p-3 rounded-lg"></textarea>

          <button type="submit" name="submit" class="btn-neon mt-5">Send Message</button>
        </div>

      </form>
    </div>
  </div>
</section>

<?php require("footer.php"); ?>
</body>
</html>
