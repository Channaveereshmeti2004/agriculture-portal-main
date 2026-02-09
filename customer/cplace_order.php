<?php
include('csession.php');
include('../sql.php');

if (!isset($_SESSION['customer_login_user'])) {
    header("location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("location: cbuy_farmers.php");
    exit;
}

/* --------------------------------------
   GET CUSTOMER DETAILS
-------------------------------------- */
$email = $_SESSION['customer_login_user'];

$cq = mysqli_query($conn,
    "SELECT cust_id, cust_name 
     FROM custlogin 
     WHERE email='" . mysqli_real_escape_string($conn, $email) . "'"
);

$customer = mysqli_fetch_assoc($cq);

if (!$customer) {
    header("location: cbuy_farmers.php?error=customer");
    exit;
}

$customer_id   = (int)$customer['cust_id'];
$customer_name = $customer['cust_name'];

/* --------------------------------------
   GET POSTED ORDER DATA
-------------------------------------- */
$farmer_id = (int)$_POST['farmer_id'];
$stock_id  = (int)$_POST['stock_id'];
$crop      = mysqli_real_escape_string($conn, $_POST['crop']);
$price     = (int)$_POST['price'];
$qty       = (int)$_POST['qty'];

if ($qty <= 0) {
    header("location: cbuy_crops.php?farmer_id=$farmer_id&error=qty");
    exit;
}

/* --------------------------------------
   CHECK STOCK
-------------------------------------- */
$stock_q = mysqli_query($conn,
    "SELECT quantity 
     FROM farmer_stock
     WHERE id='$stock_id' 
     AND farmer_id='$farmer_id' 
     AND crop='$crop'"
);

$stock = mysqli_fetch_assoc($stock_q);

if (!$stock || $stock['quantity'] < $qty) {
    header("location: cbuy_farmers.php?error=stock");
    exit;
}

$new_qty = $stock['quantity'] - $qty;
$total   = $qty * $price;

/* --------------------------------------
   CALCULATE COMMISSION
-------------------------------------- */

// Get farmer-specific commission %
$fc = mysqli_query($conn, 
    "SELECT commission_percent 
     FROM farmerlogin 
     WHERE farmer_id='$farmer_id'"
);

$fdata = mysqli_fetch_assoc($fc);

$percent = $fdata ? (int)$fdata['commission_percent'] : 5;

// Commission math
$commission      = ($total * $percent) / 100;
$farmer_payable  = $total - $commission;

/* --------------------------------------
   START TRANSACTION
-------------------------------------- */
mysqli_begin_transaction($conn);

try {

    // 1) Update STOCK
    mysqli_query($conn,
        "UPDATE farmer_stock 
         SET quantity='$new_qty'
         WHERE id='$stock_id'"
    );

    // 2) Insert into ORDERS table with commission fields
    mysqli_query($conn,
        "INSERT INTO orders 
         (farmer_id, cust_id, crop, qty, price, total,
          commission_percent, commission_amount, farmer_payable, commission_status,
          status, order_date)
         VALUES
         ('$farmer_id', '$customer_id', '$crop', '$qty', '$price', '$total',
          '$percent', '$commission', '$farmer_payable', 'Pending',
          'Pending', NOW())"
    );

    mysqli_commit($conn);

    // Redirect success
    header("location: corder_success.php?crop=$crop&qty=$qty&price=$price");
    exit;

} catch (Exception $e) {

    mysqli_rollback($conn);
    header("location: cbuy_farmers.php?error=order");
    exit;
}
?>
