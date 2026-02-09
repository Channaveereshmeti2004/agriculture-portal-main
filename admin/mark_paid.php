<?php
include('../sql.php');
include('asession.php');

$id = (int)$_GET['id'];

mysqli_query($conn, "UPDATE orders SET commission_status='Paid' WHERE order_id='$id'");

header("location: commission_dashboard.php");
exit;
?>
