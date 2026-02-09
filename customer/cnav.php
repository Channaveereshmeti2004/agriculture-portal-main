<?php
// =========================
// FIX: Ensure session works
// =========================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once('../sql.php');  // DB connection

// =========================
// FIX: Ensure $para2 exists
// =========================
if (!isset($para2)) {
    if (isset($_SESSION['customer_login_user'])) {

        $user_check = $_SESSION['customer_login_user'];

        $q = mysqli_query($conn, "SELECT cust_name FROM custlogin WHERE email='$user_check'");

        if ($q && mysqli_num_rows($q) > 0) {
            $row   = mysqli_fetch_assoc($q);
            $para2 = $row['cust_name'];
        } else {
            $para2 = "Customer";
        }

    } else {
        $para2 = "Customer";
    }
}
?>

<nav
  id="navbar-main"
  class="navbar navbar-main navbar-expand-lg bg-default navbar-light position-sticky top-0 shadow py-0"
>
  <div class="container-fluid">

    <!-- Logo -->
    <ul class="navbar-nav navbar-nav-hover align-items-lg-center">
      <li class="nav-item dropdown">
        <a href="../index.php" class="navbar-brand mr-lg-5 text-white">
          <img src="../assets/img/nav.png" />
        </a>
      </li>
    </ul>

    <!-- Mobile Button -->
    <button
      class="navbar-toggler bg-white"
      type="button"
      data-toggle="collapse"
      data-target="#navbar_global"
    >
      <span class="navbar-toggler-icon text-white"></span>
    </button>

    <div class="navbar-collapse collapse bg-default" id="navbar_global">

      <!-- Mobile Header -->
      <div class="navbar-collapse-header">
        <div class="row">
          <div class="col-10 collapse-brand">
            <a href="../index.html">
              <img src="../assets/img/nav.png" />
            </a>
          </div>
          <div class="col-2 collapse-close bg-danger">
            <button class="navbar-toggler" data-toggle="collapse" data-target="#navbar_global">
              <span></span><span></span>
            </button>
          </div>
        </div>
      </div>

      <!-- MENU ITEMS -->
      <ul class="navbar-nav align-items-lg-center ml-auto topnav" id="nav">

        <!-- BUY CROPS -->
        <li class="nav-item">
          <a href="cbuy_farmers.php" class="nav-link">
            <span class="text-white nav-link-inner--text font-weight-bold">
              <i class="text-white fas fa-shopping-cart"></i> Buy Crops
            </span>
          </a>
        </li>


<li class="nav-item">
    <a href="my_orders.php" class="nav-link">
        <span class="text-white nav-link-inner--text font-weight-bold">
            <i class="text-white fas fa-shopping-bag"></i> My Orders
        </span>
    </a>
</li>





        <!-- CROP STOCKS -->
        <!-- <li class="nav-item">
          <a href="cstock_crop.php" class="nav-link">
            <span class="text-white nav-link-inner--text font-weight-bold">
              <i class="text-white fad fa-store-alt"></i> Crop Stocks
            </span>
          </a>
        </li> -->

        <!-- PROFILE -->
        <li class="nav-item">
          <a href="cprofile.php" class="nav-link">
            <span class="text-white nav-link-inner--text font-weight-bold">
              <i class="text-white fas fa-user"></i>
              <?php echo htmlspecialchars($para2); ?>
            </span>
          </a>
        </li>

        <!-- LOGOUT -->
        <li class="nav-item">
          <a href="clogout.php" class="nav-link">
            <span class="text-white nav-link-inner--text font-weight-bold">
              <i class="text-danger fas fa-power-off"></i> Logout
            </span>
          </a>
        </li>

      </ul>

      
    </div>
  </div>
</nav>

<style>
.topnav a {
  border-bottom: 3px solid transparent;
  transition: 0.25s;
}

.topnav a:hover {
  border-bottom: 3px solid #ff3ea5; /* neon pink */
}

.topnav a.activa {
  border-bottom: 3px solid #00ff9d; /* neon green active */
}
</style>

<script>
  // ACTIVE PAGE HIGHLIGHT SCRIPT
  document.querySelectorAll(".topnav a").forEach(link => {
    if (link.href === window.location.href) {
      link.classList.add("activa");
    }
  });
</script>
