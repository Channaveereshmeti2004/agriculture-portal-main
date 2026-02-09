<?php
include('fsession.php');
include('../sql.php');

ini_set('memory_limit', '-1');

if (!isset($_SESSION['farmer_login_user'])) {
    header("location: ../index.php");
    exit;
}

// Fetch logged farmer details
$user_check = $_SESSION['farmer_login_user'];
$q = mysqli_query($conn, "SELECT * FROM farmerlogin WHERE email='$user_check'");
$farmer = mysqli_fetch_assoc($q);

$farmer_id   = $farmer['farmer_id'];
$farmer_name = $farmer['farmer_name'];
?>

<!DOCTYPE html>
<html>

<?php include('fheader.php'); ?>  <!-- HEAD Section -->

<body>

<?php include('fnav.php'); ?>     <!-- NAVBAR Section -->

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>


/* FIX: Guarantee table row text is visible */
.table tbody tr {
    background: rgba(20, 30, 50, 0.95) !important;
    color: #ffffff !important;
}

/* FIX: Ensure td text is always visible */
.table td {
    color: #ffffff !important;
    font-weight: 600;
}

/* FIX: Lighten even rows */
.table tbody tr:nth-child(even) {
    background: rgba(30, 40, 60, 0.95) !important;
}

/* FIX: Strong border so row is visible */
.table td, .table th {
    border-color: rgba(255,255,255,0.18) !important;
}

 /* ===================== *
 *   GLOBAL VISIBILITY FIX
 * ===================== */

/* Make ALL text clearly visible */
*, h1, h2, h3, h4, h5, h6,
p, span, td, th, label, strong {
    color: #ffffff !important;
}

/* Center the chart card + reduce width */
.chart-container {
    max-width: 650px;
    margin: 0 auto;
}

/* Shrink canvas height */
#stockChart {
    max-height: 280px !important;
}

/* ==== PAGE BACKGROUND (soft green + pink) ==== */
body {
    min-height: 100vh;
    margin: 0;
    padding: 20px;
    background:
        radial-gradient(circle at top left, rgba(0, 255, 157, 0.18), transparent 55%),
        radial-gradient(circle at bottom right, rgba(255, 62, 165, 0.20), #030712 80%);
    color: #ffffff;
    font-family: "Open Sans", sans-serif;
}

.container-fluid {
    margin-top: 20px;
}

/* ==== TITLES ==== */
.page-title {
    font-weight: 800;
    margin-bottom: 5px;
    color: #bafff4 !important;
    text-shadow: 0 0 10px rgba(0,255,157,0.7), 0 0 18px rgba(255,62,165,0.6);
}

.page-title + p {
    color: #e5e7eb !important;
}

/* ==== GLASS CARD WRAPPER ==== */
.card-box {
    background: radial-gradient(circle at top left, rgba(0,255,157,0.12), rgba(15,23,42,0.96));
    border-radius: 18px;
    border: 1px solid rgba(148, 163, 184, 0.35);
    box-shadow:
        0 18px 45px rgba(0,0,0,0.7),
        0 0 22px rgba(0,255,157,0.18),
        0 0 26px rgba(255,62,165,0.18);
    padding: 20px 22px;
    margin-bottom: 24px;
    backdrop-filter: blur(14px);
}

.card-box h4 {
    font-weight: 700;
    color: #ffffff !important;
}

/* ==== FORM STYLING ==== */
.form-inline .form-group {
    margin-right: 16px;
    margin-bottom: 10px;
}

.form-control {
    background: rgba(15,23,42,0.9);
    border-radius: 999px;
    border: 1px solid rgba(180,180,180,0.6);
    color: #ffffff !important;
    padding-inline: 16px;
    transition: 0.2s ease;
    min-width: 150px;
}

.form-control::placeholder {
    color: #d1d5db !important;
}

.form-control:focus {
    outline: none;
    border-color: #00ff9d;
    box-shadow:
        0 0 0 1px rgba(0,255,157,0.7),
        0 0 18px rgba(255,62,165,0.4);
}

label {
    font-size: 0.95rem;
    font-weight: 700;
    color: #ffffff !important;
}

/* ==== BUTTONS ==== */
.btn-rounded {
    border-radius: 999px;
}

.btn-success {
    background: linear-gradient(90deg, #00ff9d, #ff3ea5);
    border: none;
    font-weight: 700;
    color: #111 !important;
    box-shadow:
        0 10px 20px rgba(0,0,0,0.45),
        0 0 16px rgba(0,255,157,0.7),
        0 0 20px rgba(255,62,165,0.6);
}

.btn-success:hover {
    transform: translateY(-1px) scale(1.03);
}

.btn-warning {
    background: linear-gradient(90deg, #fbbf24, #f97316);
    border: none;
    color: #111 !important;
    font-weight: 700;
}

.btn-danger {
    background: linear-gradient(90deg, #fb7185, #f97316);
    color: #fff !important;
    border: none;
    font-weight: 700;
}

.btn-warning:hover,
.btn-danger:hover {
    transform: translateY(-1px) scale(1.03);
    box-shadow: 0 8px 18px rgba(0,0,0,0.6);
}

/* ==== TABLE STYLING ==== */
.table {
    color: #ffffff !important;
    margin-bottom: 0;
}

.table thead {
    background: linear-gradient(90deg, #00ff9d55, #ff3ea555) !important;
}

.table thead th {
    border: none;
    font-size: 0.9rem;
    font-weight: 800 !important;
    color: #ffffff !important;
}

.table tbody tr {
    background: rgba(15,23,42,0.92);
}

.table tbody tr:nth-child(even) {
    background: rgba(15,23,42,0.85);
}

.table tbody tr:hover {
    background: rgba(40,50,70,0.95);
}

.table td, .table th {
    border-color: rgba(100,110,130,0.6);
    color: #ffffff !important;
    font-weight: 600;
}

/* No stock row */
.text-muted {
    color: #cbd5e1 !important;
}

/* ==== ALERTS ==== */
.alert-success {
    background: rgba(22,163,74,0.28);
    color: #dcfce7 !important;
}

.alert-info {
    background: rgba(56,189,248,0.25);
    color: #dbeafe !important;
}

.alert-danger {
    background: rgba(248,113,113,0.25);
    color: #fee2e2 !important;
}

/* ==== CHART TEXT ==== */
#stockChart, .chartjs-render-monitor, .chartjs-chart {
    color: #ffffff !important;
}

</style>

<div class="container-fluid">

    <h2 class="page-title">🌾 Crop Availability</h2>
    <p>Farmer: <strong><?php echo htmlspecialchars($farmer_name); ?></strong></p>

    <!-- Alerts -->
    <?php if (isset($_GET['success']) && $_GET['success'] == 1) { ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✔ Stock added successfully!
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php } ?>

    <?php if (isset($_GET['updated']) && $_GET['updated'] == 1) { ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            ✔ Stock updated successfully!
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php } ?>

    <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 1) { ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            ✔ Stock deleted successfully!
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php } ?>

    <!-- Add Stock Form -->
    <div class="card-box">
        <h4 class="mb-3">➕ Add Crop Stock</h4>

        <form class="form-inline" action="add_stock.php" method="POST">
            <div class="form-group">
                <label for="crop" class="mr-2">Crop</label>
                <input type="text" class="form-control" id="crop" name="crop" required>
            </div>

            <div class="form-group">
                <label for="quantity" class="mr-2">Quantity (KG)</label>
                <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
            </div>

            <div class="form-group">
                <label for="price" class="mr-2">Price (₹)</label>
                <input type="number" class="form-control" id="price" name="price" min="0" required>
            </div>

            <button type="submit" class="btn btn-success btn-rounded">
                <i class="fa fa-plus"></i> Add Stock
            </button>
        </form>
    </div>

    <!-- Chart Section -->
    <div class="card-box chart-container">
    <h4 class="mb-3 text-center">📊 Your Crop Stock Chart</h4>
    <canvas id="stockChart"></canvas>
</div>


    <!-- Crop Stock Table -->
    <div class="card-box">
        <h4 class="mb-3">📜 Your Crop Stock</h4>

        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Crop Name</th>
                        <th>Quantity (KG)</th>
                        <th>Price (₹)</th>
                        <th>Added On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $stock_sql   = "SELECT * FROM farmer_stock WHERE farmer_id='$farmer_id' ORDER BY added_on DESC";
                $stock_query = mysqli_query($conn, $stock_sql);

                $chart_labels = [];
                $chart_qty    = [];
                $count        = 1;

                while ($row = mysqli_fetch_assoc($stock_query)) {
                    $chart_labels[] = $row['crop'];
                    $chart_qty[]    = (int)$row['quantity'];

                    echo "<tr>
                            <td>".$count++."</td>
                            <td>".htmlspecialchars($row['crop'])."</td>
                            <td>".$row['quantity']."</td>
                            <td>".$row['price']."</td>
                            <td>".$row['added_on']."</td>
                            <td>
                                <a href=\"edit_stock.php?id=".$row['id']."\" class=\"btn btn-sm btn-warning btn-rounded\">
                                    <i class=\"fa fa-edit\"></i> Edit
                                </a>
                                <a href=\"delete_stock.php?id=".$row['id']."\" 
                                   class=\"btn btn-sm btn-danger btn-rounded\" 
                                   onclick=\"return confirmDelete();\">
                                    <i class=\"fa fa-trash\"></i> Delete
                                </a>
                            </td>
                          </tr>";
                }

                if ($count == 1) {
                    echo "<tr><td colspan='6' class='text-center text-muted'>No stock added yet.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</div> <!-- /container-fluid -->


<!-- Neon Chart + Confirm Script -->
<script>
function confirmDelete() {
    return confirm("Are you sure you want to delete this stock item?");
}

const ctx = document.getElementById('stockChart').getContext('2d');
const labels = <?php echo json_encode($chart_labels); ?>;
const dataQty = <?php echo json_encode($chart_qty); ?>;

if (labels.length > 0) {
    // Alternate neon green & neon pink for each bar
    const bgColors = labels.map((_, i) =>
        i % 2 === 0
            ? 'rgba(0, 255, 157, 0.45)'   // neon green
            : 'rgba(255, 62, 165, 0.45)'   // neon pink
    );

    const borderColors = labels.map((_, i) =>
        i % 2 === 0
            ? 'rgba(0, 255, 157, 1)'
            : 'rgba(255, 62, 165, 1)'
    );

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Quantity (KG)',
                data: dataQty,
                backgroundColor: bgColors,
                borderColor: borderColors,
                borderWidth: 2,
                borderRadius: 6,
                hoverBorderWidth: 3,
                hoverBorderColor: '#ffffff'
            }]
        },
        options: {
            plugins: {
                legend: {
                    labels: {
                        color: '#e5e7eb'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(148,163,184,0.35)'
                    },
                    ticks: {
                        color: '#e5e7eb'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#e5e7eb'
                    }
                }
            }
        }
    });
}
</script>

</body>
</html>
