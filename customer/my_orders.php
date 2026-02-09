<?php
include("csession.php");
include("../sql.php");

$email = $_SESSION['customer_login_user'];

$cid_query  = "SELECT cust_id FROM custlogin WHERE email='$email'";
$cid_result = mysqli_query($conn, $cid_query);
$cid_row    = mysqli_fetch_assoc($cid_result);

$cust_id = $cid_row['cust_id'];
?>

<!DOCTYPE html>
<html lang="en">
<?php include("cheader.php"); ?>

<head>
<?php /* === YOUR CSS STARTS HERE === */ ?>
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

/* ==== TABLE CARD ==== */
.table-box {
    background: rgba(15,23,42,0.96);
    border-radius: 20px;
    border: 1px solid rgba(56,189,248,0.45);
    box-shadow:
        0 18px 45px rgba(0,0,0,0.85),
        0 0 26px rgba(56,189,248,0.25),
        0 0 30px rgba(34,197,94,0.25);
    padding: 22px 24px;
    max-width: 1100px;
    margin: 40px auto 30px;
}

/* ===== TABLE ===== */
.table {
    color: #f8fafc; /* brighter text */
    margin-bottom: 0;
}

.table thead {
    background: linear-gradient(90deg, rgba(56,189,248,0.35), rgba(34,197,94,0.35));
}

.table thead th {
    font-size: 0.8rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    border: none;
}

.table tbody tr {
    background: rgba(2,6,23,0.85);
    transition: 0.2s ease;
}

.table tbody tr:nth-child(even) {
    background: rgba(2,6,23,0.75);
}

.table tbody tr:hover {
    background: rgba(56,189,248,0.18);
    box-shadow: inset 0 0 0 1px rgba(56,189,248,0.6);
}

.table td {
    vertical-align: middle;
    border-color: rgba(51,65,85,0.8);
}

/* STATUS BADGES */
.status {
    padding: 4px 14px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
}

.status.pending {
    background: #facc15;
    color: #020617;
}

.status.completed {
    background: #22c55e;
    color: #020617;
}

.status.cancelled {
    background: #ef4444;
    color: #fff;
}
</style>
<?php /* === YOUR CSS ENDS HERE === */ ?>
</head>

<body>

<?php include("header.php"); ?>

<div class="table-box">
    <h3 class="text-center mb-4" style="font-weight:800; color:#38bdf8;">
        🛒 My Orders
    </h3>

    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Crop</th>
                    <th>Quantity</th>
                    <th>Price (₹)</th>
                    <th>Total (₹)</th>
                    <th>Status</th>
                    <th>Order Date</th>
                </tr>
            </thead>

            <!-- AUTO REFRESH BODY -->
            <tbody id="ordersBody"></tbody>
        </table>
    </div>
</div>

<?php include("footer.php"); ?>

<script>
function refreshOrders() {
    fetch("fetch_orders.php")
        .then(res => res.text())
        .then(html => {
            document.getElementById("ordersBody").innerHTML = html;
        })
        .catch(err => console.error(err));
}

refreshOrders();
setInterval(refreshOrders, 10000);
</script>

</body>
</html>
