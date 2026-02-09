<?php
include('../sql.php');
include('fsession.php');


if (!isset($_SESSION['farmer_login_user'])) {
    header("location: ../index.php");
    exit;
}

$user_check = $_SESSION['farmer_login_user'];
$q = mysqli_query($conn, "SELECT farmer_id FROM farmerlogin WHERE email='$user_check'");
$row = mysqli_fetch_assoc($q);
$farmer_id = $row['farmer_id'];

if (!isset($_GET['id'])) {
    header("Location: fstock_crop.php");
    exit;
}

$id = (int)$_GET['id'];

// Fetch stock row only if it belongs to this farmer
$stock_q = mysqli_query($conn, "SELECT * FROM farmer_stock WHERE id='$id' AND farmer_id='$farmer_id'");
$stock   = mysqli_fetch_assoc($stock_q);

if (!$stock) {
    // either not found or not his record
    header("Location: fstock_crop.php");
    exit;
}

// Handle update submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $crop     = $_POST['crop'];
    $quantity = $_POST['quantity'];
    $price    = $_POST['price'];

    $update_sql = "UPDATE farmer_stock 
                   SET crop='$crop', quantity='$quantity', price='$price'
                   WHERE id='$id' AND farmer_id='$farmer_id'";

    mysqli_query($conn, $update_sql);

    header("Location: fstock_crop.php?updated=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<?php include('fheader.php'); ?>

<body style="background:#f0f5e1;padding:20px;">

<div class="container">
    <div class="card" style="max-width:600px;margin:0 auto;box-shadow:0 10px 25px rgba(0,0,0,0.1);">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">✏ Edit Crop Stock</h4>
        </div>
        <div class="card-body">
            <form method="POST">

                <div class="form-group">
                    <label>Crop</label>
                    <input type="text" name="crop" class="form-control" 
                           value="<?php echo htmlspecialchars($stock['crop']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Quantity (KG)</label>
                    <input type="number" name="quantity" class="form-control" min="1"
                           value="<?php echo $stock['quantity']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Price (₹)</label>
                    <input type="number" name="price" class="form-control" min="0"
                           value="<?php echo $stock['price']; ?>" required>
                </div>

                <button type="submit" class="btn btn-success btn-rounded">
                    <i class="fa fa-save"></i> Save Changes
                </button>
                <a href="fstock_crop.php" class="btn btn-secondary btn-rounded">
                    Cancel
                </a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
