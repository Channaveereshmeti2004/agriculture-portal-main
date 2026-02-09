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

// Delete only if this stock belongs to this farmer
$delete_sql = "DELETE FROM farmer_stock WHERE id='$id' AND farmer_id='$farmer_id'";
mysqli_query($conn, $delete_sql);

header("Location: fstock_crop.php?deleted=1");
exit;
?>
