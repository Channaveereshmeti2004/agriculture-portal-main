<?php
session_start();
include('../sql.php');

if (!isset($_SESSION['admin_login_user'])) {
    header("location: alogin.php");
    exit;
}

/* ---------------- FILTERS ---------------- */
$filter_farmer   = isset($_GET['farmer_id']) ? (int)$_GET['farmer_id'] : 0;
$filter_customer = isset($_GET['cust_id'])   ? (int)$_GET['cust_id']   : 0;
$filter_from     = isset($_GET['from'])      ? trim($_GET['from'])     : '';
$filter_to       = isset($_GET['to'])        ? trim($_GET['to'])       : '';

$where = " WHERE 1=1 ";
if ($filter_farmer > 0)   $where .= " AND o.farmer_id = $filter_farmer ";
if ($filter_customer > 0) $where .= " AND o.cust_id = $filter_customer ";
if ($filter_from !== '')  $where .= " AND DATE(o.order_date) >= '" . mysqli_real_escape_string($conn, $filter_from) . "' ";
if ($filter_to !== '')    $where .= " AND DATE(o.order_date) <= '" . mysqli_real_escape_string($conn, $filter_to) . "' ";

/* DROPDOWNS */
$farmer_res   = mysqli_query($conn, "SELECT farmer_id, farmer_name FROM farmerlogin ORDER BY farmer_name");
$customer_res = mysqli_query($conn, "SELECT cust_id, cust_name FROM custlogin ORDER BY cust_name");

/* TABLE DATA */
$sql = "
    SELECT 
        o.order_id, o.total, o.commission_percent, o.commission_amount,
        o.farmer_payable, o.commission_status, o.order_date,
        f.farmer_name, c.cust_name
    FROM orders o
    JOIN farmerlogin f ON o.farmer_id = f.farmer_id
    JOIN custlogin c   ON o.cust_id   = c.cust_id
    $where
    ORDER BY o.order_id DESC
";
$query = mysqli_query($conn, $sql);

/* SUMMARY */
$sum = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        COALESCE(SUM(o.commission_amount),0) AS total_commission,
        COALESCE(SUM(CASE WHEN o.commission_status='Pending' THEN o.commission_amount END),0) AS pending_commission,
        COALESCE(SUM(CASE WHEN o.commission_status='Paid' THEN o.commission_amount END),0) AS paid_commission
    FROM orders o
    $where
"));

/* CHART DATA */
$chart_labels = [];
$chart_values = [];

$chart_sql = "
    SELECT 
        DATE_FORMAT(o.order_date,'%b %Y') AS label,
        DATE_FORMAT(o.order_date,'%Y-%m') AS ym,
        SUM(o.commission_amount) AS total_comm
    FROM orders o
    $where
    GROUP BY ym, label
    ORDER BY ym
";
$cres = mysqli_query($conn, $chart_sql);
while ($row = mysqli_fetch_assoc($cres)) {
    $chart_labels[] = $row['label'];
    $chart_values[] = (float)$row['total_comm'];
}
?>

<!DOCTYPE html>
<html>
<?php include('aheader.php'); ?>
<body>
<?php include('anav.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* -----------------------------------------------------
   GLOBAL : AGRICULTURE BACKGROUND + WHITE GLASS OVERLAY
------------------------------------------------------ */
body {
    background: url('../assets/img/farm-bg.jpg') no-repeat center center/cover;
    background-attachment: fixed;
    font-family: "Poppins", sans-serif;
    padding: 28px;
    color: #111827;
    position: relative;
}

/* Soft white overlay for readability */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(255, 255, 255, 0.65);
    backdrop-filter: blur(6px);
    z-index: -1;
}

/* -----------------------------------------------------
                TITLES + HEADERS
------------------------------------------------------ */
.page-title {
    text-align: center;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 24px;
    color: #0f172a;
}

/* -----------------------------------------------------
                SUMMARY CARDS (PASTEL)
------------------------------------------------------ */
.summary-card {
    border-radius: 18px;
    padding: 18px 22px;
    background: linear-gradient(135deg, #fafafa, #ffffff);
    border: 1px solid #e5e7eb;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
}

.summary-card.total {
    background: linear-gradient(135deg, rgba(239, 246, 255, 0.9), rgba(255, 240, 245, 0.9));
}

.summary-card.pending {
    background: linear-gradient(135deg, rgba(255, 250, 230, 0.9), rgba(255, 240, 240, 0.9));
}

.summary-card.paid {
    background: linear-gradient(135deg, rgba(240, 253, 250, 0.9), rgba(240, 246, 255, 0.9));
}

.summary-title {
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #6b7280;
}

.summary-value {
    margin-top: 6px;
    font-size: 22px;
    font-weight: 700;
    color: #0f172a;
}

/* -----------------------------------------------------
                FILTER BAR (WHITE GLASS)
------------------------------------------------------ */
.filter-box {
    background: rgba(255, 255, 255, 0.85);
    border-radius: 16px;
    padding: 14px 18px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    margin-bottom: 20px;
}

.filter-label {
    font-size: 13px;
    color: #6b7280;
    margin-bottom: 4px;
}

.filter-select,
.filter-input {
    border-radius: 999px;
    border: 1px solid #d1d5db;
    font-size: 13px;
    padding: 6px 12px;
    background: #ffffff;
}

.btn-filter {
    border-radius: 999px;
    border: none;
    font-size: 13px;
    padding: 8px 20px;
    font-weight: 600;
    background: linear-gradient(135deg, #60a5fa, #fda4af);
    color: #ffffff;
    box-shadow: 0 8px 18px rgba(0,0,0,0.08);
}

/* -----------------------------------------------------
                TABLE (WHITE GLASS PANEL)
------------------------------------------------------ */
.table-box {
    margin-top: 18px;
    background: rgba(255, 255, 255, 0.92);
    border-radius: 18px;
    padding: 20px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
}

.table thead {
    background: #f9fafb;
}
.table thead th {
    font-size: 13px;
    font-weight: 600;
    color: #374151;
}
.table tbody td {
    font-size: 13px;
    color: #1f2937;
}

/* Status badges */
.badge-paid {
    background: #22c55e;
    color: #ecfdf5;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
}
.badge-pending {
    background: #fbbf24;
    color: #78350f;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
}

/* Mark Paid button */
.mark-btn {
    border-radius: 999px;
    padding: 6px 16px;
    background: linear-gradient(135deg, #60a5fa, #fda4af);
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
}

/* -----------------------------------------------------
                CHART BOX
------------------------------------------------------ */
.chart-box {
    margin-top: 24px;
    background: rgba(255, 255, 255, 0.92);
    border-radius: 18px;
    padding: 20px;
    border: 1px solid #e5e7eb;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
}








/* ================================
   GLOBAL PAGE FADE-IN ANIMATION
================================ */
body {
    animation: pageFade 0.8s ease-in-out;
}

@keyframes pageFade {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ================================
   SUMMARY CARDS HOVER EFFECT
================================ */
.summary-card {
    transition: transform 0.3s ease, box-shadow 0.4s ease;
}

.summary-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.12);
}

/* ================================
   FILTER BOX SLIDE-IN ANIMATION
================================ */
.filter-box {
    opacity: 0;
    animation: slideIn 0.7s ease forwards;
    animation-delay: 0.2s;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(15px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ================================
   TABLE BOX FADE + FLOAT
================================ */
.table-box {
    opacity: 0;
    animation: fadeUp 0.9s ease forwards;
    animation-delay: 0.35s;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* ================================
   TABLE ROW HOVER ANIMATION
================================ */
.table tbody tr {
    transition: background 0.25s ease, transform 0.15s ease;
}

.table tbody tr:hover {
    background: rgba(240,246,255,0.7);
    transform: scale(1.01);
}

/* ================================
   CHART BOX – FADE UP
================================ */
.chart-box {
    opacity: 0;
    animation: fadeUp 1s ease forwards;
    animation-delay: 0.55s;
}

/* ================================
   BUTTON ANIMATIONS
================================ */

/* Mark / Filter / Action buttons */
.mark-btn, .btn-filter {
    position: relative;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.3s ease;
}

.mark-btn:hover, .btn-filter:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(250,182,200,0.4);
}

/* Ripple effect */
.mark-btn::after, .btn-filter::after {
    content: "";
    position: absolute;
    background: rgba(255,255,255,0.4);
    width: 0;
    height: 0;
    border-radius: 50%;
    opacity: 0;
    transition: all 0.5s ease;
    transform: translate(-50%, -50%);
}

.mark-btn:hover::after, .btn-filter:hover::after {
    width: 200%;
    height: 200%;
    opacity: 0.3;
}

/* ================================
   CARD FLOATING ANIMATION LOOP
   (Very subtle, premium effect)
================================ */
.float-card {
    animation: floatCard 5s ease-in-out infinite;
}

@keyframes floatCard {
    0%   { transform: translateY(0px); }
    50%  { transform: translateY(-4px); }
    100% { transform: translateY(0px); }
}

</style>

<div class="container">

    <!-- TITLE -->
    <h2 class="page-title">Commission Dashboard</h2>

    <!-- SUMMARY CARDS -->
    <div class="row mb-3">
        <div class="col-md-4 mb-3">
            <div class="summary-card total">
                <div class="summary-title">Total Commission</div>
                <div class="summary-value">₹<?= number_format($sum['total_commission'],2) ?></div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="summary-card pending">
                <div class="summary-title">Pending</div>
                <div class="summary-value">₹<?= number_format($sum['pending_commission'],2) ?></div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="summary-card paid">
                <div class="summary-title">Paid</div>
                <div class="summary-value">₹<?= number_format($sum['paid_commission'],2) ?></div>
            </div>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="filter-box">
        <form method="get" class="row align-items-end">

            <div class="col-md-3 mb-2">
                <div class="filter-label">Farmer</div>
                <select name="farmer_id" class="form-control filter-select">
                    <option value="0">All Farmers</option>
                    <?php while($f=mysqli_fetch_assoc($farmer_res)){ ?>
                        <option value="<?= $f['farmer_id'] ?>" <?= $filter_farmer==$f['farmer_id']?'selected':'' ?>>
                            <?= $f['farmer_name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <div class="filter-label">Customer</div>
                <select name="cust_id" class="form-control filter-select">
                    <option value="0">All Customers</option>
                    <?php while($c=mysqli_fetch_assoc($customer_res)){ ?>
                        <option value="<?= $c['cust_id'] ?>" <?= $filter_customer==$c['cust_id']?'selected':''?>>
                            <?= $c['cust_name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-2 mb-2">
                <div class="filter-label">From</div>
                <input type="date" name="from" class="form-control filter-input" value="<?= $filter_from ?>">
            </div>

            <div class="col-md-2 mb-2">
                <div class="filter-label">To</div>
                <input type="date" name="to" class="form-control filter-input" value="<?= $filter_to ?>">
            </div>

            <div class="col-md-2 mb-2 text-center">
                <button class="btn-filter mt-2">Apply</button>
            </div>
        </form>
    </div>

    <!-- TABLE -->
    <div class="table-box">
        <h5 class="mb-3 text-center">Commission by Order</h5>

        <div class="table-responsive">
            <table class="table table-hover text-center align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order</th>
                        <th>Farmer</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Rate %</th>
                        <th>Commission</th>
                        <th>Farmer Gets</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Mark</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $i=1;
                    if(mysqli_num_rows($query)==0){
                        echo "<tr><td colspan='11'>No orders found</td></tr>";
                    } else {
                        while($row=mysqli_fetch_assoc($query)){ ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $row['order_id'] ?></td>
                            <td><?= $row['farmer_name'] ?></td>
                            <td><?= $row['cust_name'] ?></td>
                            <td>₹<?= $row['total'] ?></td>
                            <td><?= $row['commission_percent'] ?>%</td>
                            <td>₹<?= $row['commission_amount'] ?></td>
                            <td>₹<?= $row['farmer_payable'] ?></td>
                            <td><?= $row['order_date'] ?></td>
                            <td>
                                <?php if($row['commission_status']=="Paid"){ ?>
                                    <span class="badge-paid">Paid</span>
                                <?php } else { ?>
                                    <span class="badge-pending">Pending</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if($row['commission_status']=="Pending"){ ?>
                                    <a href="mark_paid.php?id=<?= $row['order_id'] ?>" class="mark-btn">Mark</a>
                                <?php } else { echo "-"; } ?>
                            </td>
                        </tr>
                    <?php } } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- CHART -->
    <div class="chart-box">
        <h5 class="mb-3 text-center">Monthly Commission Overview</h5>
        <canvas id="commissionChart" height="90"></canvas>
    </div>

</div>

<script>
const labels = <?= json_encode($chart_labels) ?>;
const values = <?= json_encode($chart_values) ?>;

if (labels.length > 0) {
    const ctx = document.getElementById('commissionChart');

    const gradient = ctx.getContext('2d').createLinearGradient(0,0,0,200);
    gradient.addColorStop(0, 'rgba(96,165,250,0.55)');
    gradient.addColorStop(1, 'rgba(253,164,175,0.05)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [{
                label: 'Commission (₹)',
                data: values,
                fill: true,
                backgroundColor: gradient,
                borderColor: '#60a5fa',
                borderWidth: 2,
                tension: 0.35,
                pointBackgroundColor: '#fda4af',
                pointRadius: 4
            }]
        },
        options: {
            scales: {
                x: { ticks: { color: '#555' } },
                y: { ticks: { color: '#555' }, beginAtZero: true }
            }
        }
    });
}
</script>

<?php include('footer.php'); ?>
</body>
</html>
