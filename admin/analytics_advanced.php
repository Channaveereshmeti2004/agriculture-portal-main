<?php
session_start();
include('../sql.php');

if (!isset($_SESSION['admin_login_user'])) {
    header("location: alogin.php");
    exit;
}

/* ====================== ACCEPTED vs REJECTED ====================== */
$ord_sql = "
    SELECT
        SUM(CASE WHEN status='Accepted' THEN 1 ELSE 0 END) AS accepted_cnt,
        SUM(CASE WHEN status='Rejected' THEN 1 ELSE 0 END) AS rejected_cnt
    FROM orders
";
$ord_row = mysqli_fetch_assoc(mysqli_query($conn, $ord_sql));
$accepted_cnt = (int)($ord_row['accepted_cnt'] ?? 0);
$rejected_cnt = (int)($ord_row['rejected_cnt'] ?? 0);

/* ====================== COMMISSION STATUS ====================== */
$comm_sql = "
    SELECT
        COALESCE(SUM(CASE WHEN commission_status='Pending' THEN commission_amount END),0) AS pending_amt,
        COALESCE(SUM(CASE WHEN commission_status='Paid' THEN commission_amount END),0) AS paid_amt,
        COALESCE(SUM(commission_amount),0) AS total_amt
    FROM orders
";
$comm_row = mysqli_fetch_assoc(mysqli_query($conn, $comm_sql));
$pending_amt = (float)$comm_row['pending_amt'];
$paid_amt    = (float)$comm_row['paid_amt'];
$total_comm  = (float)$comm_row['total_amt'];

/* ====================== ORDERS PER FARMER ====================== */
$farmer_labels = [];
$farmer_orders = [];

$farmer_sql = "
    SELECT f.farmer_name, COUNT(*) AS order_cnt
    FROM orders o
    JOIN farmerlogin f ON o.farmer_id = f.farmer_id
    GROUP BY o.farmer_id, f.farmer_name
    ORDER BY order_cnt DESC
";
$farmer_res = mysqli_query($conn, $farmer_sql);

while ($row = mysqli_fetch_assoc($farmer_res)) {
    $farmer_labels[] = $row['farmer_name'];
    $farmer_orders[] = (int)$row['order_cnt'];
}
?>

<!DOCTYPE html>
<html>
<?php include('aheader.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    min-height: 100vh;
    padding: 22px;
    background:
        radial-gradient(circle at top left, rgba(56,189,248,0.20), transparent 55%),
        radial-gradient(circle at bottom right, rgba(244,63,94,0.25), #020617 90%);
    font-family: "Poppins", sans-serif;
    color: #e5e7eb;
}

/* ---------------------------------------------------------- */
/*                 PAGE TITLE                                 */
/* ---------------------------------------------------------- */

.page-title {
    text-align: center;
    font-size: 30px;
    font-weight: 800;
    color: #fff;
    text-shadow:
        0 0 14px rgba(56,189,248,1),
        0 0 18px rgba(244,63,94,0.9);
    margin-bottom: 20px;
}

/* ---------------------------------------------------------- */
/*                 SUMMARY CARDS                              */
/* ---------------------------------------------------------- */

.neon-card {
    border-radius: 16px;
    padding: 14px 18px;
    background: radial-gradient(circle at top, #020617, #030712 70%);
    border: 1px solid rgba(56,189,248,0.5);
    box-shadow:
        0 20px 40px rgba(0,0,0,0.85),
        0 0 20px rgba(56,189,248,0.35),
        0 0 24px rgba(244,63,94,0.35);
}

.neon-label {
    font-size: 12px;
    letter-spacing: 0.08em;
    color: #94a3b8;
    text-transform: uppercase;
}

.neon-value {
    font-size: 22px;
    font-weight: 800;
    margin-top: 5px;
    color: #fff;
}

/* ---------------------------------------------------------- */
/*                 MINI CHART CARDS                           */
/* ---------------------------------------------------------- */

.chart-mini {
    background: radial-gradient(circle at top, #020617, #030712 70%);
    border-radius: 14px;
    border: 1px solid rgba(56,189,248,0.45);
    padding: 10px 12px;
    height: 180px;
    overflow: hidden;
    box-shadow:
        0 12px 25px rgba(0,0,0,0.9),
        0 0 16px rgba(56,189,248,0.30),
        0 0 20px rgba(244,63,94,0.30);
}

.chart-mini h5 {
    text-align: center;
    font-size: 13px;
    color: #e5e7eb;
    padding: 0;
    margin: 0 0 8px 0;
}

.chart-mini canvas {
    height: 120px !important;
    max-height: 120px !important;
}

/* Reduce spacing */
.mb-3 {
    margin-bottom: 12px !important;
}

.fade-in {
    animation: fadeIn 0.7s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

<body>
<?php include('anav.php'); ?>

<div class="container-fluid">

    <h2 class="page-title">⚙ Advanced Analytics</h2>

    <!-- SUMMARY CARDS -->
    <div class="row fade-in mb-2">
        <div class="col-md-3 mb-2">
            <div class="neon-card">
                <div class="neon-label">Accepted Orders</div>
                <div class="neon-value"><?= $accepted_cnt; ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-2">
            <div class="neon-card">
                <div class="neon-label">Rejected Orders</div>
                <div class="neon-value"><?= $rejected_cnt; ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-2">
            <div class="neon-card">
                <div class="neon-label">Pending Commission</div>
                <div class="neon-value">₹<?= number_format($pending_amt,2); ?></div>
            </div>
        </div>
        <div class="col-md-3 mb-2">
            <div class="neon-card">
                <div class="neon-label">Paid Commission</div>
                <div class="neon-value">₹<?= number_format($paid_amt,2); ?></div>
            </div>
        </div>
    </div>

    <!-- MINI CHARTS ROW 1 -->
    <div class="row fade-in">

        <!-- Pie -->
        <div class="col-md-4 mb-2">
            <div class="chart-mini">
                <h5>Accepted vs Rejected</h5>
                <canvas id="ordersStatusChart"></canvas>
            </div>
        </div>

        <!-- Donut -->
        <div class="col-md-4 mb-2">
            <div class="chart-mini">
                <h5>Commission Status</h5>
                <canvas id="commissionStatusChart"></canvas>
            </div>
        </div>

        <!-- Orders per Farmer -->
        <div class="col-md-4 mb-2">
            <div class="chart-mini">
                <h5>Orders Per Farmer</h5>
                <canvas id="ordersPerFarmerChart"></canvas>
            </div>
        </div>

    </div>

</div>

<script>
/* ========== PHP to JS ========== */
const acceptedCount = <?= json_encode($accepted_cnt); ?>;
const rejectedCount = <?= json_encode($rejected_cnt); ?>;

const pendingAmount = <?= json_encode($pending_amt); ?>;
const paidAmount    = <?= json_encode($paid_amt); ?>;

const farmerLabels = <?= json_encode($farmer_labels); ?>;
const farmerOrders = <?= json_encode($farmer_orders); ?>;

/* ========== PIE: Accepted vs Rejected ========== */
new Chart(document.getElementById('ordersStatusChart'), {
    type: 'pie',
    data: {
        labels: ['Accepted', 'Rejected'],
        datasets: [{
            data: [acceptedCount, rejectedCount],
            backgroundColor: [
                'rgba(34,197,94,0.85)',
                'rgba(248,113,113,0.85)'
            ],
            borderColor: [
                'rgba(22,163,74,1)',
                'rgba(185,28,28,1)'
            ],
            borderWidth: 2
        }]
    },
    options: { plugins: { legend: { labels: { color: '#fff' }}}}
});

/* ========== DONUT: Commission ========== */
new Chart(document.getElementById('commissionStatusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Pending (₹)', 'Paid (₹)'],
        datasets: [{
            data: [pendingAmount, paidAmount],
            backgroundColor: [
                'rgba(250,204,21,0.85)',
                'rgba(52,211,153,0.85)'
            ],
            borderWidth: 2,
            borderColor: [
                'rgba(202,138,4,1)',
                'rgba(22,163,74,1)'
            ],
            hoverOffset: 6
        }]
    },
    options: {
        cutout: '55%',
        plugins: { legend: { labels: { color: '#fff' }}}
    }
});

/* ========== BAR: Orders Per Farmer ========== */
new Chart(document.getElementById('ordersPerFarmerChart'), {
    type: 'bar',
    data: {
        labels: farmerLabels,
        datasets: [{
            data: farmerOrders,
            backgroundColor: 'rgba(59,130,246,0.85)',
            borderColor: 'rgba(37,99,235,1)',
            borderWidth: 2
        }]
    },
    options: {
        indexAxis: 'y',
        plugins: { legend: { display: false }},
        scales: {
            x: { ticks: { color: '#fff' }, grid: { color: '#334155' }},
            y: { ticks: { color: '#fff' }}
        }
    }
});
</script>

<?php include('footer.php'); ?>
</body>
</html>
