<?php
include('../sql.php');

$order_id = (int)$_GET['id'];

// Step 1 — Get Order Total + Farmer ID
$q = mysqli_query($conn,
    "SELECT total, farmer_id 
     FROM orders 
     WHERE order_id='$order_id'"
);

$data = mysqli_fetch_assoc($q);

if (!$data) {
    header("location: forders.php?error=order_not_found");
    exit;
}

$total     = $data['total'];
$farmer_id = $data['farmer_id'];

// Step 2 — Get farmer-specific commission %
$fq = mysqli_query($conn,
    "SELECT commission_percent 
     FROM farmerlogin 
     WHERE farmer_id='$farmer_id'"
);

$farmer  = mysqli_fetch_assoc($fq);
$percent = $farmer ? (int)$farmer['commission_percent'] : 5;

// Step 3 — Commission Calculation
$commission     = ($total * $percent) / 100;
$farmer_payable = $total - $commission;

// Step 4 — Update CENTRAL orders table
mysqli_query($conn,
    "UPDATE orders SET 
        commission_percent = '$percent',
        commission_amount  = '$commission',
        farmer_payable     = '$farmer_payable',
        commission_status  = 'Pending',
        status             = 'ACCEPTED'
     WHERE order_id='$order_id'"
);

// Redirect
header("location: forders.php?accepted=1");
exit;
?>
