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
    background: rgba(15,23,42,0.60);
    backdrop-filter: blur(6px);
    padding: 40px 0;
}

/* Glass 3D Card */
.card-3d {
    background: radial-gradient(circle at top, #111827, #020617);
    border-radius: 20px;
    border: 1px solid rgba(34,197,94,0.4);
    padding: 30px;
    box-shadow:
        0 20px 60px rgba(0,0,0,0.85),
        0 0 40px rgba(34,197,94,0.25);
    transition: .3s ease;
}
.card-3d:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 30px 80px rgba(0,0,0,1),
        0 0 70px rgba(34,197,94,0.5);
}

/* Table Header */
table thead {
    background: rgba(34,197,94,0.4);
    color: #d1fae5;
}

/* Hover Effects */
table tbody tr {
    transition: 0.25s ease;
}
table tbody tr:hover {
    transform: scale(1.03);
    background-color: rgba(34,197,94,0.2) !important;
    box-shadow: 
        0 8px 15px rgba(34,197,94,0.35);
}

/* Datatable input fields */
.dataTables_filter input,
.dataTables_length select {
    background: #020617;
    color: #fff;
    border: 1px solid #334155;
    padding: 5px;
}
</style>

<body>

<?php require ('anav.php'); ?>

<section class="section section-shaped section-lg">

<div class="container">

    <!-- HEADER -->
    <div class="row mb-4">
        <div class="col-md-10 mx-auto text-center">
            <h2 class="display-4 text-success fw-bold">🌿 Produced Crops</h2>
        </div>
    </div>

    <!-- 3D TABLE -->
    <div class="row">
        <div class="col-md-12 mx-auto">
            <div class="card-3d">

                <table class="table table-striped table-hover table-bordered text-center display" id="myTable">

                    <thead>
                        <tr>
                            <th>Crop Name</th>
                            <th>Quantity (KG)</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                        $sql = "SELECT crop, quantity FROM production_approx WHERE quantity > 0";
                        $query = mysqli_query($conn, $sql);

                        while($res = mysqli_fetch_array($query)){	
                        ?>		  
                        <tr>
                            <td><?php echo $res['crop']; ?></td>
                            <td><?php echo $res['quantity']; ?></td>
                        </tr>

                        <?php } ?>
                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

</section>

<?php require("footer.php"); ?>

<script>
$(document).ready(function () {
    $('#myTable').DataTable();
});
</script>

</body>
</html>
