<?php
include('csession.php');

if (!isset($_GET['crop']) || !isset($_GET['qty']) || !isset($_GET['price'])) {
    header("location: cbuy_farmers.php");
    exit;
}

$crop  = htmlspecialchars($_GET['crop']);
$qty   = (int)$_GET['qty'];
$price = (int)$_GET['price'];

$total = $qty * $price;
?>

<!DOCTYPE html>
<html lang="en">
<?php include('cheader.php'); ?>
<body>
<?php include('cnav.php'); ?>

<style>
body {
    background: radial-gradient(circle at top left, rgba(56,189,248,0.22), transparent 55%),
                radial-gradient(circle at bottom right, rgba(34,197,94,0.24), #020617 80%);
    font-family: "Poppins", sans-serif;
    color: #e8f7ff;
    min-height: 100vh;
    padding-top: 30px;
}

/* NEON SUCCESS BOX */
.success-box {
    max-width: 600px;
    margin: auto;
    text-align: center;
    padding: 35px;
    border-radius: 22px;

    background: rgba(15,23,42,0.95);
    border: 1px solid rgba(56,189,248,0.45);
    backdrop-filter: blur(10px);

    box-shadow:
        0 18px 45px rgba(0,0,0,0.9),
        0 0 25px rgba(56,189,248,0.35),
        0 0 30px rgba(34,197,94,0.35);
}

.success-icon {
    font-size: 70px;
    color: #22c55e;
    text-shadow: 0 0 15px #22c55e, 0 0 25px #38bdf8;
    margin-bottom: 15px;
}

h2 {
    font-weight: 800;
    text-shadow: 0 0 12px rgba(56,189,248,0.9);
}

p {
    font-size: 15px;
    color: #dbeafe;
}

/* Button */
.btn-home {
    margin-top: 20px;
    padding: 10px 25px;
    border-radius: 999px;
    border: none;
    font-weight: 700;
    font-size: 15px;

    background: linear-gradient(90deg, #22c55e, #38bdf8);
    color: #04121b;

    box-shadow:
        0 0 14px rgba(34,197,94,1),
        0 0 18px rgba(56,189,248,1);
}

.btn-home:hover {
    transform: scale(1.05);
    box-shadow:
        0 0 22px rgba(34,197,94,1),
        0 0 25px rgba(56,189,248,1);
}
</style>


<div class="container">
    <div class="success-box">

        <div class="success-icon">✔</div>

        <h2>Order Placed Successfully!</h2>
        <p>Your Cash on Delivery request has been submitted.</p>

        <hr style="border-color: rgba(56,189,248,0.3);">

        <p><strong>Crop:</strong> <?php echo $crop; ?></p>
        <p><strong>Quantity:</strong> <?php echo $qty; ?> KG</p>
        <p><strong>Total Price:</strong> ₹<?php echo $total; ?></p>

        <a href="cbuy_farmers.php" class="btn btn-home">Back to Farmers</a>
    </div>
</div>

<?php include('footer.php'); ?>

</body>
</html>
