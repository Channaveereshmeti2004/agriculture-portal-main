<?php
include('csession.php');
include('../sql.php');

if (!isset($_SESSION['customer_login_user'])) {
    header("location: ../index.php");
    exit;
}

if (!isset($_GET['farmer_id'])) {
    header("location: cbuy_farmers.php");
    exit;
}

$farmer_id = (int)$_GET['farmer_id'];

// Farmer details
$fq = mysqli_query($conn, "SELECT farmer_name, F_District, F_State FROM farmerlogin WHERE farmer_id='$farmer_id'");
$farmer = mysqli_fetch_assoc($fq);

$farmer_name = $farmer['farmer_name'] ?? 'Farmer';
$farmer_loc  = ($farmer['F_District'] ?? '') . ', ' . ($farmer['F_State'] ?? '');

// Stock data
$stock_sql   = "SELECT * FROM farmer_stock WHERE farmer_id='$farmer_id' AND quantity > 0 ORDER BY crop ASC";
$stock_query = mysqli_query($conn, $stock_sql);

$chart_labels = [];
$chart_qty    = [];
?>

<!DOCTYPE html>
<html>
<?php include('cheader.php'); ?>
<body>
<?php include('cnav.php'); ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* ==== PAGE BACKGROUND ==== */
body {
    min-height: 100vh;
    margin: 0;
    padding: 24px;
    font-family: "Poppins", sans-serif;
    color: #e5f3ff;
    background:
        radial-gradient(circle at top left, rgba(56,189,248,0.22), transparent 55%),
        radial-gradient(circle at bottom right, rgba(34,197,94,0.24), #020617 80%);
}

/* Container space below navbar */
.container-fluid {
    margin-top: 10px;
}

/* BACK BUTTON */
.back-btn {
    border-radius: 999px;
    padding: 6px 16px;
    border: none;
    font-weight: 600;
    background: linear-gradient(90deg, #38bdf8, #22c55e);
    color: #02131f;
    box-shadow: 0 0 14px rgba(56,189,248,0.7);
}
.back-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 0 20px rgba(34,197,94,0.9);
}

/* ===== HEADER CARD ===== */
.header-card {
    background: radial-gradient(circle at top left, rgba(56,189,248,0.28), rgba(15,23,42,0.96));
    border-radius: 20px;
    border: 1px solid rgba(56,189,248,0.45);
    box-shadow:
        0 18px 45px rgba(0,0,0,0.75),
        0 0 26px rgba(56,189,248,0.25),
        0 0 30px rgba(34,197,94,0.25);
    padding: 18px 22px;
    max-width: 900px;
    margin: 16px auto 24px;
    backdrop-filter: blur(16px);
}

.header-title {
    font-size: 26px;
    font-weight: 800;
    text-shadow: 0 0 10px rgba(56,189,248,0.9);
}

.header-sub {
    font-size: 14px;
    color: #cbd5f5;
}

/* ==== CHART CARD ==== */
.chart-box {
    background: rgba(15,23,42,0.94);
    border-radius: 20px;
    border: 1px solid rgba(34,197,94,0.45);
    box-shadow:
        0 18px 40px rgba(0,0,0,0.75),
        0 0 25px rgba(34,197,94,0.25),
        0 0 28px rgba(56,189,248,0.25);
    padding: 20px;
    max-width: 900px;
    margin: 0 auto 24px;
}

/* Shrink and center chart */
.chart-wrapper {
    max-width: 600px;
    margin: 0 auto;
}
#stockChart {
    max-height: 260px !important;
}

/* ==== TABLE CARD ==== */
.table-box {
    background: rgba(15,23,42,0.96);
    border-radius: 20px;
    border: 1px solid rgba(56,189,248,0.45);
    box-shadow:
        0 18px 45px rgba(0,0,0,0.85),
        0 0 26px rgba(56,189,248,0.25),
        0 0 30px rgba(34,197,94,0.25);
    padding: 20px 24px;
    max-width: 1100px;
    margin: 0 auto 30px;
}

/* Table */
.table {
    color: #e5f3ff;
    margin-bottom: 0;
}
.table thead {
    background: linear-gradient(90deg, rgba(56,189,248,0.3), rgba(34,197,94,0.3));
}
.table thead th {
    border-top: none;
    border-bottom: none;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}
.table tbody tr {
    background: rgba(15,23,42,0.95);
    transition: 0.18s;
}
.table tbody tr:nth-child(even){
    background: rgba(15,23,42,0.9);
}
.table tbody tr:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.8);
}

/* Borders */
.table td, .table th {
    border-color: rgba(51,65,85,0.85);
}

/* Form controls */
.form-control.cod-input {
    background: rgba(15,23,42,0.9);
    border-radius: 999px;
    border: 1px solid rgba(148,163,184,0.7);
    color: #e5f3ff;
    max-width: 90px;
    text-align: center;
    padding-inline: 10px;
    font-size: 0.85rem;
}
.form-control.cod-input:focus {
    outline: none;
    border-color: #22c55e;
    box-shadow:
        0 0 0 1px rgba(34,197,94,0.7),
        0 0 16px rgba(56,189,248,0.5);
}

/* BUY button */
.btn-cod {
    border-radius: 999px;
    border: none;
    font-size: 0.8rem;
    padding: 6px 18px;
    margin-left: 8px;
    font-weight: 700;
    background: linear-gradient(90deg, #22c55e, #38bdf8);
    color: #02131f;
    box-shadow:
        0 0 12px rgba(34,197,94,0.9),
        0 0 16px rgba(56,189,248,0.9);
}
.btn-cod:hover {
    transform: translateY(-1px) scale(1.03);
    box-shadow:
        0 0 18px rgba(34,197,94,1),
        0 0 22px rgba(56,189,248,1);
}

/* Footer spacing */
footer {
    margin-top: 25px;
}
</style>

<div class="container-fluid">

    <a href="cbuy_farmers.php" class="back-btn">
        ← Back to Farmers
    </a>

    <!-- HEADER -->
    <div class="header-card">
        <div class="header-title">
            Buy Crops from: <?php echo htmlspecialchars($farmer_name); ?>
        </div>
        <div class="header-sub mt-1">
            📍 <?php echo htmlspecialchars($farmer_loc); ?> &nbsp; | &nbsp;
            Payment Mode: <strong>Cash on Delivery (COD)</strong>
        </div>
    </div>

    <!-- CHART -->
    <div class="chart-box">
        <h5 class="text-center mb-3">📊 Crop Availability (KG)</h5>
        <div class="chart-wrapper">
            <canvas id="stockChart"></canvas>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-box">
        <h5 class="mb-3">🌱 Available Crops</h5>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Crop</th>
                        <th>Available (KG)</th>
                        <th>Price (₹/KG)</th>
                        <th>Place COD Order</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 1;
                if (mysqli_num_rows($stock_query) == 0) {
                    echo "<tr><td colspan='5' class='text-center text-muted'>No stock available for this farmer.</td></tr>";
                } else {
                    while ($row = mysqli_fetch_assoc($stock_query)) {

                        $chart_labels[] = $row['crop'];
                        $chart_qty[]    = (int)$row['quantity'];

                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($row['crop']); ?></td>
                            <td><?php echo (int)$row['quantity']; ?></td>
                            <td><?php echo (int)$row['price']; ?></td>
                            <td>
                                <form method="POST" action="cplace_order.php" class="form-inline">
                                    <input type="hidden" name="farmer_id" value="<?php echo $farmer_id; ?>">
                                    <input type="hidden" name="stock_id"  value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="crop"      value="<?php echo htmlspecialchars($row['crop']); ?>">
                                    <input type="hidden" name="price"     value="<?php echo (int)$row['price']; ?>">
                                    <input type="hidden" name="payment_mode" value="COD">

                                    <input type="number"
                                           name="qty"
                                           min="1"
                                           max="<?php echo (int)$row['quantity']; ?>"
                                           placeholder="KG"
                                           class="form-control cod-input"
                                           required>

                                    <button type="submit" class="btn btn-cod">
                                        PLACE COD ORDER
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include('footer.php'); ?>

<!-- NEON CHART CONFIG -->
<script>
const labels = <?php echo json_encode($chart_labels); ?>;
const dataQty = <?php echo json_encode($chart_qty); ?>;

if (labels.length > 0) {
    const ctx = document.getElementById('stockChart').getContext('2d');

    // Alternate neon blue & neon green
    const bgColors = labels.map((_, i) =>
        i % 2 === 0
            ? 'rgba(56,189,248,0.45)'  // blue
            : 'rgba(34,197,94,0.45)'   // green
    );

    const borderColors = labels.map((_, i) =>
        i % 2 === 0
            ? 'rgba(56,189,248,1)'
            : 'rgba(34,197,94,1)'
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
                    labels: { color: '#e5f3ff' }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(148,163,184,0.4)' },
                    ticks: { color: '#e5f3ff' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#e5f3ff' }
                }
            }
        }
    });
}
</script>

</body>
</html>
