<?php
session_start();
$error = isset($_GET['error']) ? $_GET['error'] : '';
?> 

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Agriculture Portal - Admin Login</title>

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>

    /* ---------- PAGE BACKGROUND WITH IMAGE + DARK OVERLAY ---------- */
    body {
      font-family: 'Poppins', sans-serif;
      background: url("https://images.unsplash.com/photo-1550439062-609e1531270e")
                  no-repeat center center/cover;
      position: relative;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      color: #e6edf3;
      overflow: hidden;
    }

    /* Dark overlay */
    body::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(13, 17, 23, 0.85);   /* GitHub dark overlay */
      backdrop-filter: blur(3px);
    }

    /* Keep card above overlay */
    .login-card {
      position: relative;
      z-index: 10;
    }

    /* ---------- LOGIN CARD ---------- */
    .login-card {
      background: rgba(22, 27, 34, 0.85);
      backdrop-filter: blur(8px);
      border-radius: 18px;
      padding: 40px;
      width: 100%;
      max-width: 460px;
      border: 1px solid #21262d;
      box-shadow: 0 0 25px rgba(65, 255, 139, 0.15);
      animation: fadeIn 0.7s ease;
    }

    .login-header {
      font-size: 28px;
      font-weight: 600;
      text-align: center;
      color: #41ff8b;
      margin-bottom: 10px;
      text-shadow: 0 0 6px rgba(65, 255, 139, 0.4);
    }

    .badge-info {
      background: #41ff8b !important;
      color: #0d1117 !important;
      padding: 8px 14px;
      border-radius: 25px;
      font-size: 14px;
      box-shadow: 0 0 8px rgba(65, 255, 139, 0.5);
    }

    label {
      color: #c9d1d9;
      font-weight: 500;
    }

    /* ---------- INPUT BOX ---------- */
    input.form-control {
      background: #0d1117;
      border: 1px solid #30363d;
      color: #e6edf3;
      border-radius: 10px;
      transition: 0.25s ease;
    }

    input.form-control:focus {
      border-color: #41ff8b;
      box-shadow: 0 0 8px rgba(65, 255, 139, 0.4);
    }

    /* ---------- FUTURISTIC LOGIN BUTTON ---------- */
    .btn-login {
      background: linear-gradient(135deg, #41ff8b, #20d46d);
      color: #0d1117 !important;
      font-weight: 700;
      border: none;
      padding: 12px 30px;
      font-size: 16px;
      border-radius: 50px;
      box-shadow: 0 0 12px rgba(65, 255, 139, 0.6);
      transition: 0.3s ease;
      letter-spacing: 0.5px;
    }

    .btn-login:hover {
      transform: translateY(-3px) scale(1.03);
      box-shadow: 0 0 18px rgba(65, 255, 139, 0.9);
    }

    /* ---------- ANIMATION ---------- */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }

  </style>
</head>

<body>

<div class="login-card">

  <h3 class="login-header">Admin Login</h3>

  <div class="text-center mb-4">
    <span class="badge badge-info">Secure Access</span>
  </div>

  <form method="post" action="aloginScript.php">

    <div class="form-group">
      <label>Username</label>
      <input type="text" class="form-control" name="username" placeholder="Enter Username" required>
    </div>

    <div class="form-group">
      <label>Password</label>
      <input type="password" class="form-control" name="password" placeholder="Enter Password" required>
    </div>

    <input type="hidden" name="usertype" value="admin">

    <div class="text-center mt-4">
      <button type="submit" class="btn-login" name="login">LOGIN</button>
    </div>

    <div class="text-center mt-3">
      <span class="text-warning"><?php echo $error; ?></span>
    </div>

  </form>

</div>

</body>
</html>
