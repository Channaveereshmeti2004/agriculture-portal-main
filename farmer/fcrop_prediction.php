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

<!-- 🌾 Crop Related Background + Glass UI Theme -->
<style>
body {
    margin: 0;
    padding: 0;
    background: url('https://images.unsplash.com/photo-1501854140801-50d01698950b?auto=format&fit=crop&w=1920&q=80')
        no-repeat center center fixed;
    background-size: cover;
    font-family: "Poppins", sans-serif;
    color: #1b1b1b !important;
    overflow-x: hidden;
}

/* Icons for table only */
.icon {
    width: 28px;
    height: 28px;
    margin-right: 6px;
    vertical-align: middle;
}

/* Glass Card Style */
.card {
    background: rgba(255,255,255,0.55) !important;
    border-radius: 18px !important;
    border: 1px solid rgba(0,0,0,0.2) !important;
    backdrop-filter: blur(12px);
    box-shadow: 0 0 18px rgba(0,0,0,0.25);
}

/* Table */
table {
    background: rgba(255,255,255,0.75) !important;
}

table th {
    background: rgba(255,255,255,0.9);
    color: #0f5400 !important;
    font-weight: 700;
}

table td {
    color: #1b1b1b !important;
    font-weight: 600;
}

/* Inputs */
.form-control {
    background: rgba(255,255,255,0.7) !important;
    color: #1b1b1b !important;
    border: 1px solid rgba(0,0,0,0.35) !important;
}

/* Buttons */
.btn-success {
    background: linear-gradient(90deg, #6fff4b, #39d128);
    color: #001f00 !important;
    border: none;
    font-weight: 700;
    box-shadow: 0 0 12px rgba(50,255,100,0.4);
}

.btn-success:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px rgba(50,255,100,0.6);
}

/* Result Box */
.result-box {
    padding: 12px;
    background: rgba(255,255,255,0.88);
    border-left: 6px solid #39d128;
    border-radius: 8px;
    font-size: 20px;
    font-weight: 600;
    color: #1b1b1b !important;
    margin-bottom: 20px;
    box-shadow: 0 0 10px rgba(80,255,80,0.3);
}
</style>


<?php include ('fnav.php'); ?>

<section class="section section-shaped section-lg">
<div class="container">

<div class="row">
    <div class="col-md-8 mx-auto text-center">
        <span class="badge badge-danger badge-pill mb-3">Prediction channa</span>
    </div>
</div>

<div class="row row-content">
<div class="col-md-12 mb-3">

<div class="card mb-3">
    <div class="card-header">
        <span class="display-4"> Crop Prediction </span>
    </div>

    <div class="card-body">
        <form method="post" action="#">

<table class="table table-striped table-hover table-bordered text-center">
<thead>
<tr>
    <th>
        <img src="https://cdn-icons-png.flaticon.com/512/535/535188.png" class="icon">
        State
    </th>

    <th>
        <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" class="icon">
        District
    </th>

    <th>
        <img src="https://cdn-icons-png.flaticon.com/512/2907/2907259.png" class="icon">
        Season
    </th>

    <th>
        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828817.png" class="icon">
        Predict
    </th>
</tr>
</thead>

<tbody>
<tr>

<td>
    <select onchange="print_city('state', this.selectedIndex);" id="sts" name="stt" class="form-control" required></select>
    <script> print_state("sts"); </script>
</td>

<td>
    <select id="state" name="district" class="form-control" required>
        <option value="">Select District</option>
    </select>
</td>

<td>
    <select name="Season" class="form-control" required>
        <option value="">Select Season ...</option>
        <option value="Kharif">Kharif</option>
        <option value="Whole Year">Whole Year</option>
        <option value="Autumn">Autumn</option>
        <option value="Rabi">Rabi</option>
        <option value="Summer">Summer</option>
        <option value="Winter">Winter</option>
    </select>
</td>

<td>
    <button type="submit" name="Crop_Predict" class="btn btn-success">Predict</button>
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
        <span class="display-4"> Result </span>
    </div>

<h4>
<?php
if (isset($_POST['Crop_Predict'])) {

    $state    = trim($_POST['stt']);
    $district = trim($_POST['district']);
    $season   = trim($_POST['Season']);

    echo "<div class='result-box'>";
    echo "Crops grown in <b>$district</b> during the <b>$season</b> season are:<br><br>";

    $JsonState    = json_encode($state);
    $JsonDistrict = json_encode($district);
    $JsonSeason   = json_encode($season);

    ob_start();
    $command = escapeshellcmd("python ML/crop_prediction/ZDecision_Tree_Model_Call.py $JsonState $JsonDistrict $JsonSeason");
    passthru($command);
    $output = ob_get_clean();

    $lines = explode("\n", $output);

    foreach ($lines as $crop) {
        $c = trim($crop);
        if ($c !== "") echo "$c<br>";
    }

    echo "</div>";
}
?>
</h4>

</div>

</div>
</div>
</section>

<?php require("footer.php"); ?>

</body>
</html>
