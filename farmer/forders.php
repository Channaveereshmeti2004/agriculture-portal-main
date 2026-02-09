<?php
include('fsession.php');
include('../sql.php');

if (!isset($_SESSION['farmer_login_user'])) {
    header("location: ../index.php");
    exit;
}

// Logged-in farmer email
$farmer_email = $_SESSION['farmer_login_user'];

$q = mysqli_query($conn, "SELECT farmer_id, farmer_name FROM farmerlogin WHERE email='$farmer_email'");
$farmer = mysqli_fetch_assoc($q);

$farmer_id = $farmer['farmer_id'];
$farmer_name = $farmer['farmer_name'];

// Fetch all orders for this farmer
$sql = "SELECT o.*, c.cust_name 
        FROM orders o 
        JOIN custlogin c ON o.cust_id = c.cust_id
        WHERE o.farmer_id='$farmer_id'
        ORDER BY o.order_id DESC";

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<?php include('fheader.php'); ?>
<body>

<?php include('fnav.php'); ?>

<style>
body {
    min-height: 100vh;
    margin: 0;
    padding: 20px;
    font-family: "Poppins", sans-serif;
    background:
        radial-gradient(circle at top left, rgba(0,255,157,0.18), transparent 55%),
        radial-gradient(circle at bottom right, rgba(255,62,165,0.20), #030712 80%);
    color: #ffffff !important;
}

/* Page title */
.page-title {
    font-weight: 800;
    font-size: 28px;
    color: #ffffff;
    text-shadow: 0 0 12px rgba(0,255,157,0.8),
                 0 0 18px rgba(255,62,165,0.8);
}

/* Neon card container */
.card-box {
    background: rgba(30, 40, 70, 0.95) !important; 
    border-radius: 18px;
    border: 1px solid rgba(0,255,157,0.45);
    padding: 22px;
    margin-top: 20px;
    box-shadow:
        0 15px 35px rgba(0,0,0,0.7),
        0 0 22px rgba(0,255,157,0.35),
        0 0 30px rgba(255,62,165,0.3);
    color: #ffffff !important;
}

/* TABLE */
.table {
    width: 100%;
    color: #ffffff !important;
    font-size: 15px;
    border-collapse: collapse;
}

/* TABLE HEADER */
.table thead {
    background: linear-gradient(90deg,
                rgba(0,255,157,0.35),
                rgba(255,62,165,0.40));
}

.table thead th {
    border: none !important;
    color: #00ffea !important;
    font-weight: 700 !important;
    letter-spacing: 0.05em;
    padding: 12px;
    text-shadow: 0 0 6px #00ffe0;
}

/* ROWS */
.table tbody tr {
    background: rgba(60, 75, 110, 0.95) !important;
    transition: 0.25s;
}

.table tbody tr:hover {
    background: rgba(90, 110, 150, 1) !important;
    transform: translateY(-2px);
}

.table td, .table th {
    border: 1px solid rgba(180, 200, 220, 0.8) !important;
    padding: 10px 12px;
    color: #ffffff !important;
}

/* STATUS BADGES */
.badge-pending {
    background: rgba(255,193,7,0.55) !important;
    color: #3f2e00 !important;
    font-weight: 700 !important;
    padding: 6px 14px;
    border-radius: 999px;
    box-shadow: 0 0 12px rgba(255,193,7,0.85);
}

.badge-accepted {
    background: rgba(0,255,157,0.55) !important;
    color: #00331b !important;
    font-weight: 700 !important;
    padding: 6px 14px;
    border-radius: 999px;
    box-shadow: 0 0 12px rgba(0,255,157,0.85);
}

.badge-rejected {
    background: rgba(255,62,62,0.55) !important;
    color: #2b0000 !important;
    font-weight: 700 !important;
    padding: 6px 14px;
    border-radius: 999px;
    box-shadow: 0 0 12px rgba(255,62,62,0.85);
}

/* ACTION BUTTONS */
.btn-accept {
    background: linear-gradient(90deg, #00ff9d, #0ccf67);
    border: none;
    padding: 6px 14px;
    color: #032010;
    border-radius: 999px;
    font-weight: 700;
}

.btn-reject {
    background: linear-gradient(90deg, #ff3e5c, #ff784e);
    border: none;
    padding: 6px 14px;
    color: #2b0000;
    border-radius: 999px;
    font-weight: 700;
}

.btn-accept:hover,
.btn-reject:hover {
    transform: scale(1.07);
    box-shadow: 0 0 14px rgba(255,255,255,0.7);
}

</style>

<div class="container">

    <h2 class="page-title">📦 Farmer Orders</h2>
    <p>Welcome, <strong><?php echo htmlspecialchars($farmer_name); ?></strong></p>

    <div class="card-box">
        <h4 class="mb-3">All Orders</h4>

        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Crop</th>
                        <th>Qty</th>
                        <th>Total (₹)</th>

                        <!-- ⭐ NEW COLUMNS -->
                        <th>Platform Charge (₹)</th>
                        <th>You Receive (₹)</th>

                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($query)) {

                        // Status badge
                        $status = $row['status'];
                        if ($status == "Pending") {
                            $badge = "<span class='badge badge-pending'>Pending</span>";
                        } elseif ($status == "Accepted") {
                            $badge = "<span class='badge badge-accepted'>Accepted</span>";
                        } else {
                            $badge = "<span class='badge badge-rejected'>Rejected</span>";
                        }

                        echo "<tr>
                                <td>".$i++."</td>
                                <td>".$row['cust_name']."</td>
                                <td>".$row['crop']."</td>
                                <td>".$row['qty']."</td>
                                <td>₹".$row['total']."</td>

                                <!-- ⭐ NEW FIELDS -->
                                <td>₹".$row['commission_amount']."</td>
                                <td>₹".$row['farmer_payable']."</td>

                                <td>".$row['order_date']."</td>
                                <td>".$badge."</td>
                                <td>";

                        if ($status == "Pending") {
                            echo "
                                <a href='order_accept.php?id=".$row['order_id']."' class='btn btn-accept'>Accept</a>
                                <a href='order_reject.php?id=".$row['order_id']."' class='btn btn-reject ml-2'>Reject</a>
                            ";
                        } else {
                            echo "-";
                        }

                        echo "</td></tr>";
                    }

                    if ($i == 1) {
                        echo "<tr><td colspan='10' class='text-center text-muted'>No orders found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
</body>
</html>
