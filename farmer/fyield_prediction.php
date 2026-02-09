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

<!-- 🌾 MOVING FARMLAND BACKGROUND + GLASS UI -->
<style>
/* Animated farmland background */
body {
    margin: 0;
    padding: 0;
    background: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1920&q=80')
        repeat-x;
    background-size: cover;
    animation: farmlandMove 35s linear infinite;
    font-family: "Poppins", sans-serif;
    color: #1b1b1b !important; /* DARK TEXT */
    overflow-x: hidden;
}

@keyframes farmlandMove {
    0% { background-position: 0px 0px; }
    100% { background-position: -2500px 0px; }
}

/* Glass Cards */
.card {
    background: rgba(255, 255, 255, 0.55) !important; /* LIGHT glass for dark text */
    border-radius: 18px !important;
    border: 1px solid rgba(0,0,0,0.15) !important;
    backdrop-filter: blur(12px);
    box-shadow: 0 0 18px rgba(0,0,0,0.25);
}

/* Dark header text */
.display-4, h3, h4, h2 {
    color: #0f5400 !important; /* Deep green */
    text-shadow: 0 0 0 transparent;
    font-weight: 700;
}

/* Table UI */
table {
    background: rgba(255,255,255,0.75) !important; /* Light for contrast */
}

table th {
    color: #0f5400 !important;
    background: rgba(255,255,255,0.9);
    font-weight: 700;
}

table td {
    color: #1b1b1b !important;
    font-weight: 500;
}

/* Input fields */
.form-control {
    background: rgba(255,255,255,0.7) !important;
    border: 1px solid rgba(0,0,0,0.3) !important;
    color: #1b1b1b !important; /* DARK TEXT */
}

/* Dropdown arrow color fix */
.form-control option {
    color: #1b1b1b !important;
}

/* Green button — dark text */
.btn-success {
    background: linear-gradient(90deg, #6fff4b, #39d128);
    color: #002000 !important;
    border: none;
    font-weight: 700;
    box-shadow: 0 0 14px rgba(0,150,0,0.4);
}

.btn-success:hover {
    box-shadow: 0 0 20px rgba(0,180,0,0.55);
    transform: scale(1.03);
}

/* Navbar light-glass */
.navbar {
    background: rgba(255,255,255,0.55) !important;
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(0,0,0,0.2);
}

.navbar a {
    color: #163600 !important;
    font-weight: 600;
}

/* Result Box */
.result-box {
    padding: 12px;
    background: rgba(255,255,255,0.85);
    border-left: 6px solid #44bb22;
    font-size: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    color: #1b1b1b !important; /* strong dark text */
    font-weight: 600;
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

    <div class="card mb-3">
    <form role="form" action="#" method="post">
    <div class="card-header">
        <span class="display-4"> Yield Prediction </span>
    </div>

    <div class="card-body">

<table class="table table-striped table-hover table-bordered text-center">
<thead>
<tr class="font-weight-bold">
    <th>State</th>
    <th>District</th>
    <th>Season</th>
    <th>Crop</th>
    <th>Area</th>
    <th>Prediction</th>
</tr>
</thead>

<tbody>
<tr>

<td>
    <select name="state" class="form-control" required>
        <option value="Karnataka">Karnataka</option>
    </select>
</td>

<td>
    <select id="district" name="district" class="form-control" required>
        <option value="">Select a district</option>
        <option value="BAGALKOT">Bagalkot</option>
        <option value="BANGALORE_RURAL">Bangalore Rural</option>
        <option value="BELGAUM">Belgaum</option>
        <option value="BELLARY">Bellary</option>
        <option value="BENGALURU_URBAN">Bengaluru Urban</option>
        <option value="BIDAR">Bidar</option>
        <option value="BIJAPUR">Bijapur</option>
        <option value="CHAMARAJANAGAR">Chamarajanagar</option>
        <option value="CHIKBALLAPUR">Chikballapur</option>
        <option value="CHIKMAGALUR">Chikmagalur</option>
        <option value="CHITRADURGA">Chitradurga</option>
        <option value="DAKSHIN_KANNAD">Dakshin Kannad</option>
        <option value="DAVANGERE">Davangere</option>
        <option value="DHARWAD">Dharwad</option>
        <option value="GADAG">Gadag</option>
        <option value="GULBARGA">Gulbarga</option>
        <option value="HAVERI">Haveri</option>
        <option value="HASSAN">Hassan</option>
        <option value="KODAGU">Kodagu</option>
        <option value="KOLAR">Kolar</option>
        <option value="KOPPAL">Koppal</option>
        <option value="MANDYA">Mandya</option>
        <option value="MYSORE">Mysore</option>
        <option value="RAMANAGARA">Ramanagara</option>
        <option value="RAICHUR">Raichur</option>
        <option value="SHIMOGA">Shimoga</option>
        <option value="TUMKUR">Tumkur</option>
        <option value="UDUPI">Udupi</option>
        <option value="UTTAR_KANNAD">Uttar Kannad</option>
        <option value="YADGIR">Yadgir</option>
    </select>
</td>

<td>
    <select name="Season" class="form-control" id="season" required>
        <option value="">Select Season</option>
        <option value="Kharif">Kharif</option>
        <option value="Rabi">Rabi</option>
        <option value="Summer">Summer</option>
        <option value="WholeYear">Whole Year</option>
    </select>
</td>

<td>
    <select id="crop" class="form-control" name="crops" required>
        <option value="">Select crop</option>
    </select>
</td>

<script>
document.getElementById("season").addEventListener("change", function() {
    const d = document.getElementById('district').value;
    const s = document.getElementById('season').value;
    const cropDropdown = document.getElementById('crop');

    cropDropdown.innerHTML = '<option value="">Select crop</option>';

    if (d && s) {
        const options = cropOptions[d][s];
        for (const op of options) {
            let e = document.createElement('option');
            e.value = op;
            e.innerHTML = op;
            cropDropdown.appendChild(e);
        }
    }
});
</script>

<td>
    <input type="number" step="0.01" name="area" placeholder="Area in Hectares" required class="form-control">
</td>

<td>
    <button type="submit" name="Yield_Predict" class="btn btn-success">Predict</button>
</td>

</tr>
</tbody>
</table>
</div>
</form>
</div>

<!-- RESULT SECTION -->
<div class="card mb-3">
    <div class="card-header">
        <span class="display-4"> Result </span>
    </div>

<h4>
<?php 
if (isset($_POST['Yield_Predict'])) {

    $state    = trim($_POST['state']);
    $district = trim($_POST['district']);
    $season   = trim($_POST['Season']);
    $crops    = trim($_POST['crops']);
    $area     = trim($_POST['area']);

    $python  = "python";
    $script  = "E:/xampp/htdocs/agriculture-portal-main/farmer/ML/yield_prediction/yield_prediction.py";
    $command = "$python \"$script\" \"$state\" \"$district\" \"$season\" \"$crops\" \"$area\" 2>&1";
    $output  = trim(shell_exec($command));

    echo "<div class='result-box'>";
    echo "<b>$district — $season — $crops</b><br>";
    echo "Predicted Yield: <b>$output Quintal</b>";
    echo "</div>";

    echo "<h3>Interactive Graphs</h3>";

    echo "<div style='display:flex; gap:20px; width:100%; flex-wrap:wrap;'>";

    echo "<iframe src='ML/yield_prediction/plots/all_crops.html' width='48%' height='450' style='border:none;'></iframe>";
    echo "<iframe src='ML/yield_prediction/plots/all_crops_pie.html' width='48%' height='450' style='border:none;'></iframe>";
    echo "<iframe src='ML/yield_prediction/plots/bar_chart.html' width='48%' height='450' style='border:none; margin-top:20px;'></iframe>";
    echo "<iframe src='ML/yield_prediction/plots/selected_crop.html' width='48%' height='450' style='border:none; margin-top:20px;'></iframe>";

    echo "</div>";
}
?>
</h4>

</div>

</div>
</div>
</div>

</section>

<?php require("footer.php");?>

</body>
</html>
