<?php
include('../sql.php');

$order_id = (int)$_GET['id'];

// Update CENTRAL orders table
mysqli_query(
    $conn,
    "UPDATE orders 
     SET status='REJECTED' 
     WHERE order_id='$order_id'"
);

header("location: forders.php?rejected=1");
exit;
?>
