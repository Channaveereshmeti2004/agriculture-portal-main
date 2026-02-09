<?php
session_start();
require('../sql.php');

$user = $_SESSION['admin_login_user'];

if(!isset($_SESSION['admin_login_user'])){
    header("location: ../index.php");
}

$query4 = "SELECT * from admin where admin_name ='$user'";
$ses_sq4 = mysqli_query($conn, $query4);
$row4 = mysqli_fetch_assoc($ses_sq4);

$para1 = $row4['admin_id'];
$para2 = $row4['admin_name'];
$para3 = $row4['admin_password'];
?>

<!DOCTYPE html>
<html>
<?php require ('aheader.php'); ?>

<style>
body {
    min-height: 100vh;
    background:
        linear-gradient(135deg, rgba(0,0,0,0.90), rgba(0,100,0,0.60)),
        url('../images/trade-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: white;
    font-family: "Poppins", sans-serif;
}

.section-shaped {
    background: rgba(15,23,42,0.65);
    backdrop-filter: blur(6px);
    padding: 40px 0;
}

/* 3D Glass Card */
.card-3d {
    background: radial-gradient(circle at top, #111827, #020617);
    border-radius: 20px;
    border: 1px solid rgba(34,197,94,0.5);
    padding: 30px;
    box-shadow:
        0 25px 60px rgba(0,0,0,0.85),
        0 0 40px rgba(34,197,94,0.3);
    transition: .3s ease;
}
.card-3d:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow:
        0 35px 90px rgba(0,0,0,1),
        0 0 75px rgba(34,197,94,0.6);
}

/* Admin Image */
.admin-img {
    width: 165px;
    border-radius: 100%;
    box-shadow: 0 0 25px rgba(34,197,94,0.5);
}

/* List Style */
.list-group-item {
    background-color: transparent !important;
    color: #d1fae5 !important;
    border-color: rgba(34,197,94,0.25);
    font-size: 16px;
}

/* Neon Highlight */
.text-emerald {
    color: #22c55e !important;
}

</style>

<body>

<?php require ('anav.php'); ?>

<section class="section section-shaped section-lg">

<div class="container">

    <!-- PAGE TITLE -->
    <div class="row mb-4">
        <div class="col-md-10 mx-auto text-center">
            <h2 class="display-4 text-success fw-bold">👑 Admin Profile</h2>
        </div>
    </div>

    <div class="row">

        <!-- ADMIN CARD -->
        <div class="col-md-4 mb-3">
            <div class="card-3d text-center">

                <img src="../assets/img/admin.png" alt="admin" class="admin-img">

                <h3 class="mt-3 text-emerald">Welcome <?php echo $para2; ?></h3>
                <p class="text-light">Admin ID: <?php echo $para1; ?></p>

            </div>
        </div>

        <!-- INFORMATION CARD -->
        <div class="col-md-8">
            <div class="card-3d">

                <h4 class="text-success mb-3">🔐 Admin Rights & Capabilities</h4>

             <ol class="list-group list-group-flush">

    <li class="list-group-item">
        Admin can view and manage all <strong>Farmers</strong> and <strong>Customers</strong>.
    </li>

    <li class="list-group-item">
        Admin can track and monitor all <strong>COD Orders</strong> placed between customers and farmers.
    </li>

    <li class="list-group-item">
        Admin can access the complete <strong>Commission Dashboard</strong> and view earnings.
    </li>

    <li class="list-group-item">
        Admin can mark commissions as <strong>Paid</strong> and manage transaction statuses.
    </li>

    <li class="list-group-item">
        Admin can view and filter orders by Farmer, Customer, and Dates.
    </li>

    <li class="list-group-item">
        Admin can monitor <strong>farmer stock updates</strong> and supply availability.
    </li>

    <li class="list-group-item">
        Admin can manage system-wide settings and control all backend operations.
    </li>

</ol>

            </div>
        </div>

    </div>

</div>

</section>

<?php require("footer.php"); ?>

</body>
</html>
