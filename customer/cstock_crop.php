<?php
include ('csession.php');
include ('../sql.php');

ini_set('memory_limit', '-1');

if(!isset($_SESSION['customer_login_user'])){
    header("location: ../index.php");
}

$query4 = "SELECT * from custlogin where email='$user_check'";
$ses_sq4 = mysqli_query($conn, $query4);
$row4 = mysqli_fetch_assoc($ses_sq4);
$para1 = $row4['cust_id'];
$para2 = $row4['cust_name'];

// Fetch data for graph
$chart_sql = "SELECT crop, quantity FROM production_approx WHERE quantity > 0";
$chart_query = mysqli_query($conn, $chart_sql);

$cropNames = [];
$cropQty = [];

while ($row = mysqli_fetch_assoc($chart_query)) {
    $cropNames[] = $row['crop'];
    $cropQty[]  = $row['quantity'];
}
?>

<!DOCTYPE html>
<html>
<?php include ('cheader.php'); ?>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    min-height: 100vh;
    background:
        linear-gradient(135deg, rgba(0,0,0,0.85), rgba(0,100,0,0.65)),
        url('../images/trade-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: white;
    font-family: "Poppins", sans-serif;
}

.section-shaped {
    background: rgba(15,23,42,0.70);
    backdrop-filter: blur(6px);
    padding: 40px 0;
}

/* 3D Card */
.card-3d {
    background: radial-gradient(circle at top, #111827, #020617);
    border-radius: 18px;
    border: 1px solid rgba(148,163,184,0.3);
    box-shadow:
        0 25px 60px rgba(0,0,0,0.8);
    padding: 30px;
    transition: 0.3s ease;
}
.card-3d:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 35px 90px rgba(0,0,0,0.95),
        0 0 70px rgba(34,197,94,0.45);
}

/* Table Hover */
table tbody tr {
    transition: 0.25s ease;
}
table tbody tr:hover {
    transform: scale(1.03);
    background-color: rgba(34,197,94,0.2) !important;
    box-shadow: 0 8px 25px rgba(34,197,94,0.25);
    cursor: pointer;
}

table thead {
    background: rgba(34,197,94,0.4);
}

.dataTables_filter input,
.dataTables_length select {
    background: #020617;
    color: #ffffff;
    border: 1px solid #374151;
}
</style>

<body id="top">

<?php include ('cnav.php'); ?>

<section class="section section-shaped section-lg">

<div class="container">

    <!-- Page Title -->
    <div class="row mb-4">
        <div class="col-md-10 mx-auto text-center">
            <h2 class="display-4 text-success fw-bold">🌿 Crop Availability</h2>
        </div>
    </div>

    <!-- CROPS TABLE -->
    <div class="row">
        <div class="col-md-10 mx-auto">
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

    <!-- STOCK GRAPH -->
    <div class="row mt-5 mb-5">
        <div class="col-md-10 mx-auto">
            <div class="card-3d">
                <h4 class="text-center mb-4 text-success">📊 Crop Stock Graph</h4>
                <canvas id="stockGraph" height="120"></canvas>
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

// Stock Graph (Bar Chart)
const ctx = document.getElementById("stockGraph").getContext("2d");

new Chart(ctx, {
    type: "bar",
    data: {
        labels: <?php echo json_encode($cropNames); ?>,
        datasets: [{
            label: "Quantity (KG)",
            data: <?php echo json_encode($cropQty); ?>,
            backgroundColor: "rgba(34,197,94,0.6)",
            borderColor: "rgba(34,197,94,1)",
            borderWidth: 2,
            hoverBackgroundColor: "rgba(34,197,94,0.9)"
        }]
    },
    options: {
        responsive: true,
        scales: {
            x: { ticks: { color: "#fff" }},
            y: { ticks: { color: "#fff" }}
        },
        plugins: {
            legend: { labels: { color: "#fff" } }
        }
    }
});
</script>

</body>
</html>
