<?php
include('csession.php');
include('../sql.php');

if (!isset($_SESSION['customer_login_user'])) {
    header("location: ../index.php");
    exit;
}

// Read GET values passed from Stripe
$farmer_id = (int)$_GET['farmer_id'];
$stock_id  = (int)$_GET['stock_id'];
$crop      = $_GET['crop'];
$price     = (int)$_GET['price'];
$qty       = (int)$_GET['qty'];

// Get customer ID
$email = $_SESSION['customer_login_user'];
$q = mysqli_query($conn, "SELECT cust_id FROM custlogin WHERE email='$email'");
$c = mysqli_fetch_assoc($q);
$customer_id = (int)$c['cust_id'];

// Re-check stock
$st = mysqli_query($conn,
    "SELECT quantity FROM farmer_stock WHERE id='$stock_id' AND farmer_id='$farmer_id'"
);
$s  = mysqli_fetch_assoc($st);

if (!$s || $s['quantity'] < $qty) {
    header("location: cbuy_farmers.php?error=stock");
    exit;
}

$new_qty = $s['quantity'] - $qty;
$total   = $price * $qty;

// UPDATE STOCK + CREATE ORDER
mysqli_begin_transaction($conn);

try {

    // 1) Reduce stock
    mysqli_query($conn,
        "UPDATE farmer_stock SET quantity=$new_qty WHERE id='$stock_id'"
    );

    // 2) Add order
    mysqli_query($conn,
        "INSERT INTO customer_orders
        (farmer_id, customer_id, crop, quantity, price, total, order_date)
        VALUES
        ('$farmer_id', '$customer_id', '$crop', '$qty', '$price', '$total', NOW())"
    );

    // 3) Add history
    mysqli_query($conn,
        "INSERT INTO farmer_history (farmer_id, farmer_crop, farmer_quantity, farmer_price, date)
        VALUES ('$farmer_id', '$crop', '$qty', '$price', NOW())"
    );

    mysqli_commit($conn);

    header("location: cbuy_farmers.php?success=1");
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    header("location: cbuy_farmers.php?error=order");
    exit;
}
?>
