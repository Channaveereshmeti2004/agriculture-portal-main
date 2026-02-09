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

<!doctype html>
<html lang="en">
<?php require ('aheader.php'); ?>

<style>
body {
    min-height: 100vh;
    background:
        linear-gradient(135deg, rgba(0,0,0,0.90), rgba(0,100,0,0.60)),
        url('../images/trade-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: "Poppins", sans-serif;
    color: white;
}

.section-shaped {
    background: rgba(15,23,42,0.60);
    backdrop-filter: blur(6px);
    padding: 40px 0;
}

/* 3D Glass Card */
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

/* Table Styling */
table thead {
    background: rgba(34,197,94,0.4);
    color: #d1fae5;
}

/* Hover Effect */
table tbody tr {
    transition: 0.25s ease;
}
table tbody tr:hover {
    transform: scale(1.03);
    background-color: rgba(34,197,94,0.2) !important;
    box-shadow: 0 5px 25px rgba(34,197,94,0.3);
}

/* Datatable Search/Dropdown */
.dataTables_filter input,
.dataTables_length select {
    background: #020617;
    color: white;
    border: 1px solid #334155;
    padding: 5px;
}

/* Delete Button */
.btn-danger {
    background: #dc2626;
    border: none;
}
.btn-danger:hover {
    background: #b91c1c;
}
</style>

<body>

<?php require ('anav.php'); ?>

<section class="section section-shaped section-lg">
<div class="container-fluid">

    <!-- Title -->
    <div class="row mb-4">
        <div class="col-md-10 mx-auto text-center">
            <h2 class="display-4 text-success fw-bold">👨‍🌾 Farmers List</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 mx-auto">
            <div class="card-3d">

                <table class="table table-striped table-hover table-bordered text-center display" id="myTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Farmer Name</th>
                            <th>Gender</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>DOB</th>
                            <th>State</th>
                            <th>District</th>
                            <th>City</th>
                            <th>Delete</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                        $sql = "SELECT farmer_name, farmer_id, F_gender, email, phone_no, F_birthday, F_State, F_District, F_Location FROM farmerlogin";
                        $query = mysqli_query($conn,$sql);

                        while($res = mysqli_fetch_array($query)){	
                        ?>		  
                        <tr>
                            <td><?php echo $res['farmer_id']; ?></td>
                            <td><?php echo $res['farmer_name']; ?></td>
                            <td><?php echo $res['F_gender']; ?></td>
                            <td><?php echo $res['email']; ?></td>
                            <td><?php echo $res['phone_no']; ?></td>
                            <td><?php echo $res['F_birthday']; ?></td>
                            <td><?php echo $res['F_State']; ?></td>
                            <td><?php echo $res['F_District']; ?></td>
                            <td><?php echo $res['F_Location']; ?></td>

                            <td>
                                <a href="afdelete.php?id=<?php echo $res['farmer_id']; ?>" 
                                   class="btn btn-danger btn-sm text-white">Delete</a>
                            </td>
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
