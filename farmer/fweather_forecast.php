<?php echo "<h1 style='color:red;'>TEST OK</h1>"; ?>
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

<?php
$display_district_name ="";
$display_district="Select F_District from farmerlogin WHERE email='$user_check'";
$display_district_result=mysqli_query($conn,$display_district);
$display_district_name = mysqli_fetch_array($display_district_result);
$District_name_farmer=$display_district_name[0];

$url = 'static/citylist.json';
$data = file_get_contents($url);
$district= json_decode($data);

$district_weather_id=0;
foreach ($district as $district) {
    if ($district->name == trim($District_name_farmer)) {
        $district_weather_id=$district->id;
    }
}
if($district_weather_id<=0){
    $district_weather_id=1253952;
}

$cityId = strval($district_weather_id);

date_default_timezone_set("Asia/Kolkata");
$apiKey = "60c86759185285c61249ae19690ac928";

$googleApiUrl ="https://api.openweathermap.org/data/2.5/forecast?id=" . $cityId . "&lang=en&units=metric&APPID=" . $apiKey;
$ch = curl_init();
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_URL, $googleApiUrl);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
curl_setopt($ch, CURLOPT_VERBOSE, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response);
$forecast = $data->list;
?>

<!DOCTYPE html>
<html>
<?php include ('fheader.php'); ?>

<style>

/* ================= DARK GLOBAL BACKGROUND FIX ================= */
html, body {
    background: linear-gradient(135deg, #1a0033, #2a0066, #3a0099) !important;
    background-size: 300% 300% !important;
    animation: bgAnimation 20s ease infinite !important;
    color: white !important;
    min-height: 100vh !important;
}

@keyframes bgAnimation {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

/* Remove ARGON white backgrounds */
.bg-white,
.section-shaped,
.shape-style-1 span {
    background: transparent !important;
    display: none !important;
}

/* ================= GLASS CARD ================= */
.card {
    background: rgba(255, 255, 255, 0.10) !important;
    backdrop-filter: blur(12px);
    border-radius: 15px;
    border: 1px solid rgba(255,255,255,0.25) !important;
    box-shadow: 0 0 25px rgba(0,0,0,0.7);
    position: relative;
    overflow: hidden;
    animation: fadeIn 1s ease-in-out;
}

/* Glowing Border */
.card::before {
    content: "";
    position: absolute;
    inset: -3px;
    background: linear-gradient(120deg, #00eaff, #ff00f0, #00ff88);
    background-size: 300% 300%;
    z-index: -1;
    animation: borderGlow 6s infinite linear;
    filter: blur(15px);
    border-radius: 15px;
}

@keyframes borderGlow {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

/* ================= BADGE ================= */
.badge-danger {
    background: #ff006e !important;
    padding: 12px 22px;
    font-size: 18px;
    border-radius: 25px;
    animation: glowBadge 2s infinite alternate;
}

@keyframes glowBadge {
    0% {box-shadow: 0 0 10px #ff006e;}
    100% {box-shadow: 0 0 25px #ff3c9f;}
}

/* ================= TABLE DESIGN ================= */
table {
    background: rgba(255,255,255,0.05) !important;
    border-radius: 10px;
}

thead th {
    background: rgba(0,0,0,0.65) !important;
    color: #00eaff !important;
    text-shadow: 0 0 6px #00eaff;
}

tbody tr:hover {
    background: rgba(0,255,150,0.25) !important;
    transform: scale(1.01);
    transition: 0.3s;
}

/* Weather Icon Animation */
.weather-icon {
    filter: drop-shadow(0 0 10px #00eaff);
    animation: pulse 2s infinite ease-in-out;
}

@keyframes pulse {
    0% {transform: scale(1);}
    50% {transform: scale(1.12);}
    100% {transform: scale(1);}
}

/* Text colors */
td {
    color: #e8e8e8 !important;
}
</style>

<body id="top" style="background: transparent !important;">

<?php include ('fnav.php'); ?>

<section class="mt-4">
<div class="container">

    <div class="row">
        <div class="col-md-8 mx-auto text-center">
            <span class="badge badge-danger badge-pill mb-4">Weather Forecast</span>
        </div>
    </div>

    <div class="card text-white mb-5">
        <div class="card-header">
            <span id="openweathermap-widget-9"></span>
        </div>

<script>
window.myWidgetParam = window.myWidgetParam || [];
window.myWidgetParam.push({
    id: 9,
    cityid: '<?php echo $cityId ?>',
    appid: '870887df4d2b01335921fe396c69a360',
    units: 'metric',
    containerid: 'openweathermap-widget-9'
});
(function() {
    var script = document.createElement('script');
    script.async = true;
    script.charset = "utf-8";
    script.src = "//openweathermap.org/themes/openweathermap/assets/vendor/owm/js/weather-widget-generator.js";
    document.body.appendChild(script);
})();
</script>

        <div class="card-body">

<table class="table table-hover text-center" id="myTable">
    <thead>
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Temperature</th>
            <th>Description</th>
            <th>Humidity</th>
            <th>Wind</th>
        </tr>
    </thead>
    <tbody>

<?php foreach($forecast as $f){
    $date = substr($f->dt_txt, 0, 10);
    $time = substr($f->dt_txt, 11);
?>
<tr>
    <td><?php echo $date ?></td>
    <td><?php echo $time ?></td>
    <td>
        <img src="http://openweathermap.org/img/w/<?php echo $f->weather[0]->icon; ?>.png" class="weather-icon" />
        <?php echo $f->main->temp_max; ?>°C /
        <?php echo $f->main->temp_min; ?>°C
    </td>
    <td><?php echo $f->weather[0]->main .', '. $f->weather[0]->description ?></td>
    <td><?php echo $f->main->humidity ?>%</td>
    <td><?php echo $f->wind->speed ?> KM/H</td>
</tr>
<?php } ?>

    </tbody>
</table>

        </div>
    </div>

</div>
</section>

<?php require("footer.php"); ?>

<script>
$(document).ready(function () {
    $('#myTable').DataTable();
});
</script>

</body>
</html>
