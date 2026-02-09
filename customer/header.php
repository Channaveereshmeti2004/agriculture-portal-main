<?php
// base path for customer module
$BASE_URL = dirname($_SERVER['PHP_SELF']);

// show customer name
if (isset($login_session)) {
    $customerName = $login_session;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(90deg, #2e7d32, #66bb6a);">
    <a class="navbar-brand font-weight-bold text-white" href="<?php echo $BASE_URL; ?>/index.php">
        🌾 Agriculture Portal
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#custNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="custNav">
        <ul class="navbar-nav mr-auto">

            <!-- <li class="nav-item">
                <a class="nav-link text-white" href="<?php echo $BASE_URL; ?>/index.php">
                    <i class="fas fa-home"></i> Home
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="<?php echo $BASE_URL; ?>/buy_crops.php">
                    <i class="fas fa-seedling"></i> Buy Crops
                </a>
            </li> -->

            <li class="nav-item">
                <a class="nav-link text-white font-weight-bold" href="<?php echo $BASE_URL; ?>/my_orders.php">
                    <i class="fas fa-shopping-basket"></i> My Orders
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white" href="<?php echo $BASE_URL; ?>/cprofile.php">
                    <i class="fas fa-user"></i> Profile
                </a>
            </li>

        </ul>

        <span class="navbar-text text-white mr-3">
            👤 <?php echo isset($customerName) ? $customerName : 'Customer'; ?>
        </span>

        <a href="<?php echo $BASE_URL; ?>/clogout.php" class="btn btn-sm btn-warning font-weight-bold">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</nav>
