<?php
include('csession.php');
include('../sql.php');

if (!isset($_SESSION['customer_login_user'])) {
    header("location: ../index.php");
    exit;
}

$cust_email = $_SESSION['customer_login_user'];
$q = mysqli_query($conn, "SELECT cust_name FROM custlogin WHERE email='$cust_email'");
$cust = mysqli_fetch_assoc($q);
$custName = $cust ? $cust['cust_name'] : "Customer";

// Get farmers having stock
$sql = "
SELECT DISTINCT f.farmer_id, f.farmer_name, f.F_District, f.F_State
FROM farmerlogin f 
JOIN farmer_stock s ON f.farmer_id = s.farmer_id
WHERE s.quantity > 0
ORDER BY f.farmer_name ASC
";
$data = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>

<?php include('cheader.php'); ?>
<body>

<?php include('cnav.php'); ?>

<style>
body {
    background:
        radial-gradient(circle at top left, rgba(0,255,157,0.20), transparent 60%),
        radial-gradient(circle at bottom right, rgba(255,62,165,0.22), #030712 80%);
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    color: #f1f5f9;
    padding: 25px;
}

/* Page title */
.page-title {
    font-size: 34px;
    font-weight: 800;
    text-shadow: 0 0 12px #00ff9d, 0 0 20px #ff3ea5;
    margin-bottom: 5px;
}

/* ===== NEON FARMER CARD ===== */
.farmer-card {
    background: rgba(18, 24, 39, 0.90);
    border-radius: 20px;
    padding: 24px;
    width: 100%;
    max-width: 700px;           /* FIXED SIZE */
    margin: 20px auto;          /* CENTERED */
    border: 1px solid rgba(0,255,157,0.35);
    backdrop-filter: blur(14px);
    box-shadow:
        0 0 30px rgba(0,255,157,0.25),
        0 0 35px rgba(255,62,165,0.28),
        0 10px 30px rgba(0,0,0,0.75);
    transition: 0.25s ease-in-out;
}
.farmer-card:hover {
    transform: translateY(-5px);
    box-shadow:
        0 0 35px #00ff9d,
        0 0 40px #ff3ea5;
}

/* Title */
.farmer-title {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 8px;
    color: #ffffff;
    text-shadow: 0 0 10px #00ff9d;
}

/* Location */
.farmer-location {
    font-size: 15px;
    opacity: 0.85;
}

/* Buy Button */
.btn-buy {
    margin-top: 18px;
    padding: 10px 26px;
    border-radius: 999px;
    font-weight: 700;
    border: none;
    background: linear-gradient(90deg, #00ff9d, #ff3ea5);
    color: #111;
    box-shadow: 0 0 12px #00ff9d, 0 0 15px #ff3ea5;
}
.btn-buy:hover {
    transform: scale(1.07);
    box-shadow: 0 0 18px #00ff9d, 0 0 22px #ff3ea5;
}

/* Fix footer floating */
footer {
    margin-top: 40px;
    position: relative;
    z-index: 1;
}
</style>

<div class="container-fluid">

    <h2 class="page-title">🛒 Buy Crops</h2>
    <p>Welcome, <strong><?php echo htmlspecialchars($custName); ?></strong></p>

    <?php
    if (mysqli_num_rows($data) == 0) {
        echo "<p class='text-muted mt-4'>No farmers available right now.</p>";
    }
    ?>

    <?php while ($f = mysqli_fetch_assoc($data)) { ?>
        <div class="farmer-card">

            <div class="farmer-title">🌾 <?php echo htmlspecialchars($f['farmer_name']); ?></div>

            <div class="farmer-location">
                📍 <?php echo htmlspecialchars($f['F_District']); ?>,
                <?php echo htmlspecialchars($f['F_State']); ?>
            </div>

            <a href="cbuy_crops.php?farmer_id=<?php echo $f['farmer_id']; ?>"
               class="btn btn-buy">
               BUY FROM THIS FARMER
            </a>

        </div>
    <?php } ?>

</div>

<?php include('footer.php'); ?>

</body>
</html>
