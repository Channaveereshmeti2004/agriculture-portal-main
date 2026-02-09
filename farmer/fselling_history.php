<?php
include ('fsession.php');
ini_set('memory_limit', '-1');

if(!isset($_SESSION['farmer_login_user'])){
    header("location: ../index.php");
}

$query4 = "SELECT * from farmerlogin where email='$user_check'";
$ses_sq4 = mysqli_query($conn, $query4);
$row4 = mysqli_fetch_assoc($ses_sq4);
$para1 = $row4['farmer_id'];
$para2 = $row4['farmer_name'];

// Fetch table rows
$sql = "SELECT farmer_crop, farmer_quantity, farmer_price, `date`
        FROM farmer_history
        WHERE farmer_id='".$para1."' ";
$result = mysqli_query($conn, $sql);

// Fetch chart data
$chart_sql = "SELECT farmer_crop, farmer_price FROM farmer_history WHERE farmer_id='".$para1."'";
$chart_res = mysqli_query($conn, $chart_sql);

$cropNames = [];
$cropAmounts = [];

while($r = mysqli_fetch_assoc($chart_res)) {
    $cropNames[] = ucfirst($r['farmer_crop']);
    $cropAmounts[] = $r['farmer_price'];
}
?>

<!DOCTYPE html>
<html>
<?php include ('fheader.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

/* ------------------------------ */
/* 🌤 LIGHT PAGE BACKGROUND       */
/* ------------------------------ */
/* 🌈 LIGHT GREEN + PINK GRADIENT BACKGROUND */
body {
    min-height: 100vh;
    background: linear-gradient(
        135deg, 
        #e8ffd5,   /* soft light green */
        #ffe0f4    /* soft light pink */
    );
    background-size: cover;
    color: #1f2937;
    font-family: "Poppins", sans-serif;
}

/* Slight glass effect for section */
.section-shaped {
    background: rgba(255,255,255,0.55);
    backdrop-filter: blur(8px);
    padding: 40px 0;
}


/* ------------------------------ */
/* 🌑 DARK MODE CARDS (TABLE + CHART) */
/* ------------------------------ */
.card-3d {
    background: radial-gradient(circle at top, #111827, #020617); /* dark slate */
    border-radius: 18px;
    border: 1px solid rgba(148,163,184,0.25);
    box-shadow:
        0 20px 50px rgba(0,0,0,0.7),
        0 0 30px rgba(34,197,94,0.25);
    padding: 30px;
    transition: 0.3s ease;
}

.card-3d:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 30px 70px rgba(0,0,0,0.9),
        0 0 60px rgba(34,197,94,0.45);
    border-color: rgba(34,197,94,0.5);
}


/* ------------------------------ */
/* 🟩 TABLE (dark mode)           */
/* ------------------------------ */

thead {
    background: rgba(34,197,94,0.45);   /* green highlight */
}

td, th {
    color: #fff !important;
    font-weight: 500;
}

table tbody tr {
    transition: 0.25s ease;
}

table tbody tr:hover {
    transform: scale(1.03);
    background-color: rgba(34,197,94,0.25) !important;
    box-shadow: 0 10px 30px rgba(34,197,94,0.4);
    cursor: pointer;
}

/* DataTables inputs (dark style) */
.dataTables_filter input,
.dataTables_length select {
    background: #020617;
    color: #ffffff;
    border: 1px solid #374151;
}


/* ------------------------------ */
/* 📊 CHART (dark mode)           */
/* ------------------------------ */
canvas {
    color: #fff !important;
}

.chartjs-render-monitor {
    color: #fff !important;
}

/* Legend labels in white */
.chartjs-size-monitor,
.chart-legend,
.chartjs-text {
    color: #fff !important;
}

</style>



<body id="top">

<?php include ('fnav.php'); ?>

<section class="section section-shaped section-lg">
<div class="container">

    <div class="row">
        <div class="col-md-8 mx-auto text-center">
            <span class="badge badge-danger badge-pill mb-3">Trade</span>
            <h2 class="display-4 text-warning fw-bold">💰 Selling History</h2>
        </div>
    </div>

    <!-- TABLE FIRST -->
    <div class="row mt-4">
        <div class="col-md-10 mx-auto">
            <div class="card-3d">

                <table class="table table-striped table-hover table-bordered text-center display" id="myTable">
                    <thead>
                        <tr>
                            <th>Crop</th>
                            <th>Quantity (KG)</th>
                            <th>Total Amount (₹)</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php  
                        while($row = $result->fetch_assoc()) {
                            $cropname = ucfirst($row["farmer_crop"]);
                            $cropquantity = $row["farmer_quantity"];
                            $cropprice = $row["farmer_price"];
                            $currentdate = $row['date'];

                            echo "<tr>";
                            echo "<td>$cropname</td>";
                            echo "<td>$cropquantity</td>";
                            echo "<td>$cropprice</td>";
                            echo "<td>$currentdate</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <!-- CHART BELOW TABLE -->
    <div class="row mt-5 mb-4">
        <div class="col-md-10 mx-auto">
            <div class="card-3d">
                <h4 class="text-center mb-4 text-yellow-300">📈 Income Chart</h4>
                <canvas id="sellingChart" height="150"></canvas>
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

// Chart.js Bar Chart
const ctx = document.getElementById('sellingChart').getContext('2d');

const sellingChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($cropNames); ?>,
        datasets: [{
            label: 'Amount Earned (₹)',
            data: <?php echo json_encode($cropAmounts); ?>,
            backgroundColor: 'rgba(234,179,8,0.6)',
            borderColor: 'rgba(234,179,8,1)',
            borderWidth: 2,
            hoverBackgroundColor: 'rgba(234,179,8,0.9)',
        }]
    },
    options: {
        responsive: true,
        scales: {
            x: { ticks: { color: "#fff" }},
            y: { ticks: { color: "#fff" }}
        },
        plugins: {
            legend: { labels: { color: "#fff" }}
        }
    }
});
</script>

</body>
</html>
