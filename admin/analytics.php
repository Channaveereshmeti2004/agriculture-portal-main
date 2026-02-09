<?php
session_start();
include('../sql.php');

if (!isset($_SESSION['admin_login_user'])) {
    header("location: alogin.php");
    exit;
}

// --------- YEAR FILTER (optional) ----------
$year = isset($_GET['year']) ? (int)$_GET['year'] : null;

// Get available years from orders
$years_res = mysqli_query($conn, "SELECT DISTINCT YEAR(order_date) AS y FROM orders ORDER BY y DESC");
$years = [];
while ($r = mysqli_fetch_assoc($years_res)) {
    $years[] = (int)$r['y'];
}
if ($year === null) {
    $year = !empty($years) ? $years[0] : date('Y');
}

// ------------- SUMMARY CARDS --------------
$summary_sql = "
    SELECT
        COUNT(*) AS total_orders,
        COALESCE(SUM(commission_amount),0) AS total_commission
    FROM orders
";
$sum = mysqli_fetch_assoc(mysqli_query($conn, $summary_sql));

$total_orders     = (int)$sum['total_orders'];
$total_commission = (float)$sum['total_commission'];

$farmer_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM farmerlogin"))['c'] ?? 0;
$customer_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM custlogin"))['c'] ?? 0;

// --------- MONTHLY ORDERS (for selected year) ----------
$mo_labels = [];
$mo_values = [];

$mo_sql = "
    SELECT 
        DATE_FORMAT(order_date,'%b') AS month_label,
        MONTH(order_date) AS m,
        COUNT(*) AS total_orders
    FROM orders
    WHERE YEAR(order_date) = $year
    GROUP BY m, month_label
    ORDER BY m
";
$mo_res = mysqli_query($conn, $mo_sql);
while ($row = mysqli_fetch_assoc($mo_res)) {
    $mo_labels[] = $row['month_label'];
    $mo_values[] = (int)$row['total_orders'];
}

// --------- MONTHLY COMMISSION -------------
$mc_labels = [];
$mc_values = [];

$mc_sql = "
    SELECT 
        DATE_FORMAT(order_date,'%b') AS month_label,
        MONTH(order_date) AS m,
        COALESCE(SUM(commission_amount),0) AS total_comm
    FROM orders
    WHERE YEAR(order_date) = $year
    GROUP BY m, month_label
    ORDER BY m
";
$mc_res = mysqli_query($conn, $mc_sql);
while ($row = mysqli_fetch_assoc($mc_res)) {
    $mc_labels[] = $row['month_label'];
    $mc_values[] = (float)$row['total_comm'];
}

// --------- TOP 5 CROPS (by quantity) -------------
$crop_labels = [];
$crop_values = [];

$crop_sql = "
    SELECT crop, SUM(qty) AS total_qty
    FROM orders
    GROUP BY crop
    ORDER BY total_qty DESC
    LIMIT 5
";
$crop_res = mysqli_query($conn, $crop_sql);
while ($row = mysqli_fetch_assoc($crop_res)) {
    $crop_labels[] = $row['crop'];
    $crop_values[] = (int)$row['total_qty'];
}

// --------- TOP 5 FARMERS (by revenue) -------------
$farmer_labels = [];
$farmer_values = [];

$farmer_sql = "
    SELECT f.farmer_name, SUM(o.total) AS revenue
    FROM orders o
    JOIN farmerlogin f ON o.farmer_id = f.farmer_id
    GROUP BY o.farmer_id, f.farmer_name
    ORDER BY revenue DESC
    LIMIT 5
";
$farmer_res = mysqli_query($conn, $farmer_sql);
while ($row = mysqli_fetch_assoc($farmer_res)) {
    $farmer_labels[] = $row['farmer_name'];
    $farmer_values[] = (float)$row['revenue'];
}
?>

<!DOCTYPE html>
<html>
<?php include('aheader.php'); ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* Cyber Neon Background */
body {
    min-height: 100vh;
    background:
        radial-gradient(circle at top left, rgba(56,189,248,0.2), transparent 55%),
        radial-gradient(circle at bottom right, rgba(244,63,94,0.22), #020617 80%);
    color: #e5e7eb;
    font-family: "Poppins", sans-serif;
    padding: 24px;
}

/* Page title */
.page-title {
    text-align: center;
    font-size: 30px;
    font-weight: 800;
    letter-spacing: 0.05em;
    margin-bottom: 24px;
    color: #f9fafb;
    text-shadow:
        0 0 14px rgba(59,130,246,0.9),
        0 0 18px rgba(244,63,94,0.9);
}

/* Neon cards */
.neon-card {
    border-radius: 18px;
    padding: 18px 20px;
    background: radial-gradient(circle at top, #020617, #020617 55%, #0f172a 100%);
    border: 1px solid rgba(96,165,250,0.55);
    box-shadow:
        0 18px 45px rgba(0,0,0,0.95),
        0 0 24px rgba(59,130,246,0.45),
        0 0 30px rgba(244,63,94,0.45);
    position: relative;
    overflow: hidden;
}

/* Neon floating border effect */
.neon-card::before {
    content: "";
    position: absolute;
    inset: -1px;
    border-radius: 20px;
    border: 1px solid transparent;
    background: linear-gradient(135deg, rgba(56,189,248,0.5), rgba(244,63,94,0.6));
    opacity: 0.25;
    filter: blur(12px);
    z-index: -1;
}

.neon-label {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.09em;
    color: #9ca3af;
}

.neon-value {
    font-size: 24px;
    font-weight: 800;
    margin-top: 6px;
}

/* Filters */
.filter-box {
    margin-bottom: 16px;
    display: flex;
    justify-content: flex-end;
}
.year-select {
    background: rgba(15,23,42,0.9);
    color: #e5e7eb;
    border-radius: 999px;
    border: 1px solid rgba(148,163,184,0.7);
    padding: 6px 14px;
    font-size: 14px;
}

/* Chart cards */
.chart-card {
    margin-top: 20px;
}

/* Canvas styling */
.chart-wrapper {
    background: radial-gradient(circle at top, #020617, #020617 55%, #020617 100%);
    border-radius: 18px;
    border: 1px solid rgba(31,41,55,0.9);
    padding: 14px 10px 6px;
    box-shadow:
        0 12px 30px rgba(0,0,0,0.9),
        0 0 18px rgba(56,189,248,0.35),
        0 0 22px rgba(244,63,94,0.35);
}

/* Fade animation */
.fade-in {
    animation: fadeIn 0.7s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Table-ish legends maybe later */
</style>

<body>
<?php include('anav.php'); ?>

<div class="container-fluid">

    <h2 class="page-title">⚡ Analytics Dashboard</h2>

    <!-- Year Filter -->
    <div class="filter-box">
        <form method="get">
            <select name="year" class="year-select" onchange="this.form.submit()">
                <?php foreach ($years as $y): ?>
                    <option value="<?= $y; ?>" <?= $y == $year ? 'selected' : ''; ?>>
                        <?= $y; ?> (Data)
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="row fade-in">
        <div class="col-md-3 mb-3">
            <div class="neon-card">
                <div class="neon-label">Total Orders</div>
                <div class="neon-value"><?= $total_orders; ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="neon-card">
                <div class="neon-label">Total Commission Earned</div>
                <div class="neon-value">₹<?= number_format($total_commission, 2); ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="neon-card">
                <div class="neon-label">Total Farmers</div>
                <div class="neon-value"><?= $farmer_count; ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="neon-card">
                <div class="neon-label">Total Customers</div>
                <div class="neon-value"><?= $customer_count; ?></div>
            </div>
        </div>
    </div>

    <!-- ROW 1: Monthly Orders + Monthly Commission -->
    <div class="row chart-card fade-in">
        <div class="col-md-6 mb-3">
            <div class="chart-wrapper">
                <h5 class="text-center mb-2">📦 Orders Per Month (<?= $year; ?>)</h5>
                <canvas id="ordersChart" height="140"></canvas>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="chart-wrapper">
                <h5 class="text-center mb-2">💰 Commission Per Month (₹) (<?= $year; ?>)</h5>
                <canvas id="commissionChart" height="140"></canvas>
            </div>
        </div>
    </div>

    <!-- ROW 2: Top Crops + Top Farmers -->
    <div class="row chart-card fade-in">
        <div class="col-md-6 mb-3">
            <div class="chart-wrapper">
                <h5 class="text-center mb-2">🌾 Top 5 Crops by Quantity</h5>
                <canvas id="cropsChart" height="140"></canvas>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="chart-wrapper">
                <h5 class="text-center mb-2">👨‍🌾 Top 5 Farmers by Revenue</h5>
                <canvas id="farmersChart" height="140"></canvas>
            </div>
        </div>
    </div>

</div>

<script>
const ordersLabels = <?= json_encode($mo_labels); ?>;
const ordersData   = <?= json_encode($mo_values); ?>;

const commLabels   = <?= json_encode($mc_labels); ?>;
const commData     = <?= json_encode($mc_values); ?>;

const cropLabels   = <?= json_encode($crop_labels); ?>;
const cropData     = <?= json_encode($crop_values); ?>;

const farmerLabels = <?= json_encode($farmer_labels); ?>;
const farmerData   = <?= json_encode($farmer_values); ?>;

function createNeonGradient(ctx, color1, color2) {
    const g = ctx.createLinearGradient(0, 0, 0, 200);
    g.addColorStop(0, color1);
    g.addColorStop(1, 'rgba(0,0,0,0.2)');
    return g;
}

// Orders per Month
if (ordersLabels.length > 0) {
    const ctxO = document.getElementById('ordersChart').getContext('2d');
    new Chart(ctxO, {
        type: 'line',
        data: {
            labels: ordersLabels,
            datasets: [{
                label: 'Orders',
                data: ordersData,
                fill: true,
                backgroundColor: createNeonGradient(ctxO, 'rgba(59,130,246,0.6)', 'rgba(15,23,42,0.1)'),
                borderColor: 'rgba(59,130,246,1)',
                borderWidth: 2,
                tension: 0.35,
                pointRadius: 4,
                pointBackgroundColor: '#38bdf8'
            }]
        },
        options: {
            plugins: { legend: { labels: { color: '#e5e7eb' } } },
            scales: {
                x: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(30,64,175,0.4)' } },
                y: { beginAtZero: true, ticks: { color: '#9ca3af' }, grid: { color: 'rgba(30,64,175,0.4)' } }
            }
        }
    });
}

// Commission per Month
if (commLabels.length > 0) {
    const ctxC = document.getElementById('commissionChart').getContext('2d');
    new Chart(ctxC, {
        type: 'line',
        data: {
            labels: commLabels,
            datasets: [{
                label: 'Commission (₹)',
                data: commData,
                fill: true,
                backgroundColor: createNeonGradient(ctxC, 'rgba(244,63,94,0.6)', 'rgba(15,23,42,0.1)'),
                borderColor: 'rgba(244,63,94,1)',
                borderWidth: 2,
                tension: 0.35,
                pointRadius: 4,
                pointBackgroundColor: '#fb7185'
            }]
        },
        options: {
            plugins: { legend: { labels: { color: '#e5e7eb' } } },
            scales: {
                x: { ticks: { color: '#9ca3af' }, grid: { color: 'rgba(127,29,29,0.4)' } },
                y: { beginAtZero: true, ticks: { color: '#9ca3af' }, grid: { color: 'rgba(127,29,29,0.4)' } }
            }
        }
    });
}

// Top Crops
if (cropLabels.length > 0) {
    const ctxCrop = document.getElementById('cropsChart').getContext('2d');
    new Chart(ctxCrop, {
        type: 'bar',
        data: {
            labels: cropLabels,
            datasets: [{
                label: 'Quantity (KG)',
                data: cropData,
                backgroundColor: [
                    'rgba(56,189,248,0.8)',
                    'rgba(129,140,248,0.8)',
                    'rgba(244,63,94,0.8)',
                    'rgba(52,211,153,0.8)',
                    'rgba(234,179,8,0.8)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            plugins: { legend: { labels: { color: '#e5e7eb' } } },
            scales: {
                x: { ticks: { color: '#e5e7eb' }, grid: { display: false } },
                y: { beginAtZero: true, ticks: { color: '#e5e7eb' }, grid: { color: 'rgba(51,65,85,0.7)' } }
            }
        }
    });
}

// Top Farmers
if (farmerLabels.length > 0) {
    const ctxF = document.getElementById('farmersChart').getContext('2d');
    new Chart(ctxF, {
        type: 'bar',
        data: {
            labels: farmerLabels,
            datasets: [{
                label: 'Revenue (₹)',
                data: farmerData,
                backgroundColor: 'rgba(52,211,153,0.8)',
                borderWidth: 1
            }]
        },
        options: {
            plugins: { legend: { labels: { color: '#e5e7eb' } } },
            scales: {
                x: { ticks: { color: '#e5e7eb' }, grid: { display: false } },
                y: { beginAtZero: true, ticks: { color: '#e5e7eb' }, grid: { color: 'rgba(22,163,74,0.65)' } }
            }
        }
    });
}
</script>

<?php include('footer.php'); ?>
</body>
</html>
