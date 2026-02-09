<?php 
session_start();
ini_set('memory_limit', '-1');

$userlogin = $_SESSION['farmer_login_user'];
require('../sql.php'); // DB connection

if(isset($_POST['Crop_submit'])){
    $x = 0.0;
    $y = 0;

    $trade_crop = $_POST['crops'];
    $quantity   = $_POST['trade_farmer_cropquantity'];
    $costperkg  = $_POST['trade_farmer_cost'];

    // Get farmer_id
    $query1 = "SELECT farmer_id FROM farmerlogin WHERE email='".$userlogin."'";
    $run = mysqli_query($conn, $query1);
    $row = mysqli_fetch_array($run);
    $farmer_pid = $row[0];

    // Insert crop trade (msp = 0 initially)
    $query2 = "INSERT INTO farmer_crops_trade (`farmer_fkid`, `Trade_crop`, `Crop_quantity`, `costperkg`, `msp`) 
               VALUES ($farmer_pid, '$trade_crop', $quantity, $costperkg, 0)";
    $result = mysqli_query($conn, $query2);

    // Calculate avg + 50% margin for MSP
    $query = "SELECT costperkg FROM farmer_crops_trade WHERE Trade_crop='$trade_crop'";
    $result = mysqli_query($conn, $query);
    while($row = $result->fetch_assoc()) {
        $x += $row["costperkg"];
        $y++;
    }

    if($y > 0){
        $x = ceil($x/$y);
        $x = $x + ceil($x*0.5);

        // Update MSP
        $query3 = "UPDATE farmer_crops_trade SET msp='$x' WHERE Trade_crop='$trade_crop'";
        mysqli_query($conn, $query3);
    }

    // Update total production
    $query4 = "UPDATE production_approx SET quantity=quantity+'$quantity' WHERE crop='$trade_crop'";
    mysqli_query($conn, $query4);

    echo "<script type='text/javascript'>
            alert('Crop Details Added Successfully');
            window.location='ftradecrops.php';
          </script>";
}
?>
