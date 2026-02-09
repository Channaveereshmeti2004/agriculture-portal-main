<?php
include ('fsession.php');
ini_set('memory_limit', '-1');

if(!isset($_SESSION['farmer_login_user'])){
    header("location: ../index.php");
}

$query4 = "SELECT * from farmerlogin where email='$user_check'";
$ses_sq4 = mysqli_query($conn, $query4);
$row4 = mysqli_fetch_assoc($ses_sq4);
$para1 = $row4['farmer_id'];
$para2 = $row4['farmer_name'];
?>

<!DOCTYPE html>
<html>
<?php include ('fheader.php'); ?>

<body id="top">

<!-- 🌾 Animated Crop Background -->
<style>
body {
    margin: 0;
    padding: 0;
    background: url('https://images.unsplash.com/photo-1501594907352-04cda38ebc29?auto=format&fit=crop&w=1920&q=80') repeat-x;
    background-size: cover;
    animation: moveBG 35s linear infinite;
    font-family: "Poppins", sans-serif;
    color: #111 !important;
    overflow-x: hidden;
}

@keyframes moveBG {
    0% { background-position: 0 0; }
    100% { background-position: -2500px 0; }
}

/* Glass UI */
.card {
    background: rgba(255,255,255,0.55) !important;
    border-radius: 18px !important;
    border: 1px solid rgba(0,0,0,0.2) !important;
    backdrop-filter: blur(12px);
    box-shadow: 0 0 18px rgba(0,0,0,0.25);
}

table {
    background: rgba(255,255,255,0.75) !important;
}

table th {
    background: rgba(255,255,255,0.9);
    color: #004488 !important;
    font-weight: 700;
}

table td {
    color: #111 !important;
    font-weight: 600;
}

.form-control {
    background: rgba(255,255,255,0.7) !important;
    color: #111 !important;
    border: 1px solid rgba(0,0,0,0.35) !important;
}

.btn-success {
    background: linear-gradient(90deg, #4be0ff, #008cff);
    color: white !important;
    font-weight: 700;
    border: none;
    box-shadow: 0 0 12px rgba(0,150,255,0.4);
}

.btn-success:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px rgba(0,150,255,0.6);
}

.result-box {
    padding: 12px;
    background: rgba(255,255,255,0.88);
    border-left: 6px solid #008cff;
    border-radius: 8px;
    font-size: 20px;
    font-weight: 600;
    color: #111 !important;
    margin-bottom: 20px;
    box-shadow: 0 0 10px rgba(0,150,255,0.3);
}

.text-blue {
    color: #004c99 !important;
}
</style>

<?php include ('fnav.php'); ?>

<section class="section section-shaped section-lg">
<div class="container">

<div class="row">
    <div class="col-md-8 mx-auto text-center">
        <span class="badge badge-danger badge-pill mb-3">Prediction</span>
    </div>
</div>

<div class="row row-content">
<div class="col-md-12 mb-3">

<!-- FORM CARD -->
<div class="card mb-3">
    <div class="card-header">
        <span class="text-blue display-4"> Rainfall Prediction </span>
    </div>

    <div class="card-body text-dark">
        <form method="post" action="#">

<table class="table table-striped table-hover table-bordered text-center">
<thead>
<tr class="font-weight-bold">
    <th>Region</th>
    <th>Month</th>
    <th>Predict</th>
</tr>
</thead>

<tbody>
<tr>

<td>
    <select id="region-select" name="region" class="form-control" required>
        <option value="">Select Region</option>
    </select>
    <script> print_region("region-select"); </script>
</td>

<td>
    <select id="month-select" name="month" class="form-control" required>
        <option value="">Select Month</option>
    </select>
    <script> print_months("month-select"); </script>
</td>

<td>
    <button type="submit" name="Rainfall_Predict" class="btn btn-success btn-submit">Predict</button>
</td>

</tr>
</tbody>
</table>

</form>
</div>
</div>


<!-- RESULT -->
<div class="card mb-3">
    <div class="card-header">
        <span class="text-blue display-4"> Result </span>
    </div>

<h4>
<?php
if(isset($_POST['Rainfall_Predict'])){

    $region = trim($_POST['region']);
    $month  = trim($_POST['month']);

    echo "<div class='result-box'>";
    echo "Predicted rainfall for <b>$region</b> in the month of <b>$month</b> is:<br><br>";

    $Jregion = json_encode($region);
    $Jmonth  = json_encode($month);

    ob_start();
    passthru("python ML/rainfall_prediction/rainfall_prediction.py $Jregion $Jmonth");
    $output = trim(ob_get_clean());

    echo "$output mm";
    echo "</div>";
}
?>
</h4>

</div>

</div>
</section>

<?php require("footer.php"); ?>


<!-- 💧 WATER DROPLET EFFECT -->
<div class="droplet-container" id="droplet-container"></div>

<style>
.droplet-container {
    position: fixed;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
    z-index: 900;
}

/* Droplet shape */
.droplet {
    position: absolute;
    width: 6px;
    height: 15px;
    background: rgba(255,255,255,0.65);
    border-radius: 50%;
    filter: blur(0.5px);
    animation: fall linear infinite;
    opacity: 0.85;
}

/* Falling animation */
@keyframes fall {
    0% { transform: translateY(-20px) scaleX(1); opacity: 0.9; }
    100% { transform: translateY(110vh) scaleX(0.8); opacity: 0.3; }
}
</style>

<script>
/* Generate 70 random droplets */
const container = document.getElementById("droplet-container");
const dropletCount = 70;

for (let i = 0; i < dropletCount; i++) {
    const drop = document.createElement("div");
    drop.classList.add("droplet");

    drop.style.left = Math.random() * 100 + "vw";

    const size = Math.random() * 4 + 4;
    drop.style.width = size + "px";
    drop.style.height = (size * 2.2) + "px";

    drop.style.animationDuration = (Math.random() * 2 + 1.8) + "s";
    drop.style.animationDelay = Math.random() * 2 + "s";

    drop.style.transform = `rotate(${Math.random() * 10 - 5}deg)`;

    container.appendChild(drop);
}
</script>

</body>
</html>
