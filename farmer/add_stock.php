<?php
include('../sql.php');
include('fsession.php');

if(!isset($_SESSION['farmer_login_user'])){
    header("location: ../index.php");
    exit;
}

// Farmer ID from login
$user_check = $_SESSION['farmer_login_user'];
$q = mysqli_query($conn, "SELECT farmer_id FROM farmerlogin WHERE email='$user_check'");
$row = mysqli_fetch_assoc($q);
$farmer_id = $row['farmer_id'];

$crop = $_POST['crop'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];

$sql = "INSERT INTO farmer_stock (farmer_id, crop, quantity, price)
        VALUES ('$farmer_id', '$crop', '$quantity', '$price')";

mysqli_query($conn, $sql);

header("Location: fstock_crop.php?success=1");
exit;
?>
