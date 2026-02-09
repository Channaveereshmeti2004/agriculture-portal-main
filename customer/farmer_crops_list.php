<?php
include('csession.php');
require_once("../sql.php");

if(!isset($_POST['farmer_id'])){
    header("Location: cbuy_crops.php");
    exit();
}

$farmer_id = $_POST['farmer_id'];

// fetch farmer name
$getFarmer = mysqli_query($conn, "SELECT farmer_name FROM farmerlogin WHERE farmer_id='$farmer_id'");
$farmer = mysqli_fetch_assoc($getFarmer)['farmer_name'];

// fetch crops of that farmer
$query = "
    SELECT *
    FROM farmer_crops_trade
    WHERE farmer_fkid = '$farmer_id'
    AND Crop_quantity > 0
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $farmer; ?> - Crops</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

<style>
body {
    background: #fffaf3;
}
.card {
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.08);
}
</style>

</head>
<body>

<div class="container mt-5">

<h3 class="text-center mb-4">Crops by <?php echo $farmer; ?></h3>

<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>Crop</th>
    <th>Quantity</th>
    <th>Price/kg</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['Trade_crop']; ?></td>
    <td><?php echo $row['Crop_quantity']; ?> kg</td>
    <td>₹ <?php echo $row['costperkg']; ?></td>
    <td>
        <form action="cbuy_redirect.php" method="POST">
            <input type="hidden" name="trade_id" value="<?php echo $row['trade_id']; ?>">
            <button class="btn btn-primary">Buy</button>
        </form>
    </td>
</tr>

<?php } ?>
</tbody>

</table>

<a href="cbuy_crops.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>
