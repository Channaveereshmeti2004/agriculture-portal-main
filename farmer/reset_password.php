<?php
session_start();
require('../sql.php'); // DB connection

$msg = "";
if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    $query = "SELECT * FROM custlogin WHERE reset_token='$token' AND reset_expires > NOW()";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $new_pass = mysqli_real_escape_string($conn, $_POST['password']);
            $hash_pass = password_hash($new_pass, PASSWORD_BCRYPT);

            // Update password
            $update = "UPDATE custlogin SET password='$hash_pass', reset_token=NULL, reset_expires=NULL WHERE reset_token='$token'";
            mysqli_query($conn, $update);

            $msg = "<div class='alert alert-success'>Password updated successfully. <a href='clogin.php'>Login here</a>.</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger'>Invalid or expired token.</div>";
        $token = null;
    }
} else {
    $msg = "<div class='alert alert-danger'>No token provided.</div>";
}
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  <title>Reset Password</title>
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 shadow">
        <h4 class="text-center mb-4">Reset Password</h4>
        <?php echo $msg; ?>
        <?php if (!empty($token) && $result && mysqli_num_rows($result) === 1): ?>
          <form method="POST" action="">
            <div class="form-group">
              <label>New Password</label>
              <input type="password" name="password" class="form-control" required placeholder="Enter new password">
            </div>
            <button type="submit" class="btn btn-success btn-block">Reset Password</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
</body>
</html>
