<?php
require_once("../sql.php");

if (!isset($_POST['trade_id'])) {
    echo "0";
    exit();
}

$trade_id = (int)$_POST['trade_id'];

$query = "SELECT costperkg FROM farmer_crops_trade WHERE trade_id = $trade_id LIMIT 1";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);
    echo (float)$row['costperkg'];
} else {
    echo "0";
}
?>
