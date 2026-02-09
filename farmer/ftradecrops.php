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

<style>
/* ---- GLOBAL DARK + GRADIENT + IMAGE BACKGROUND ---- */
body {
    min-height: 100vh;
    background:
        linear-gradient(135deg, rgba(0,0,0,0.90), rgba(0,128,0,0.70)),
        url('images/trade-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #e5e7eb; /* light gray text */
    font-family: "Poppins", "Segoe UI", sans-serif;
}

/* Slight transparent overlay for the main section */
.section-shaped {
    background: rgba(15,23,42,0.75); /* dark slate with transparency */
    backdrop-filter: blur(6px);
    padding-top: 40px;
    padding-bottom: 40px;
}

/* Title styling */
.page-title {
    text-shadow: 0 12px 30px rgba(0,0,0,0.9);
}

/* ---- 3D CARD STYLES ---- */
.card-3d-wrapper {
    perspective: 1200px;
}

.card-3d {
    background: radial-gradient(circle at top, #111827, #020617);
    border-radius: 22px !important;
    border: 1px solid rgba(148, 163, 184, 0.4); /* slate border */
    box-shadow:
        0 25px 60px rgba(0,0,0,0.75),
        0 0 40px rgba(34,197,94,0.25); /* soft green glow */
    transform-style: preserve-3d;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    position: relative;
    overflow: hidden;
}

/* Animated gradient outline inside card */
.card-3d::before {
    content: "";
    position: absolute;
    inset: -2px;
    background: conic-gradient(
        from 180deg,
        rgba(34,197,94,0.9),
        rgba(52,211,153,0.7),
        rgba(56,189,248,0.7),
        rgba(129,140,248,0.7),
        rgba(34,197,94,0.9)
    );
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: -1;
}

/* Inner content layer to sit above outline */
.card-3d > .card-body {
    position: relative;
    z-index: 2;
}

/* Glow & 3D effect on hover */
.card-3d-hovered {
    box-shadow:
        0 35px 80px rgba(0,0,0,0.9),
        0 0 70px rgba(34,197,94,0.5);
    border-color: rgba(52,211,153,0.9);
}

.card-3d-hovered::before {
    opacity: 1;
    animation: spinBorder 8s linear infinite;
}

/* Spinning gradient animation */
@keyframes spinBorder {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Labels & Inputs */
label {
    color: #cbd5f5;
}

.form-control,
.form-control-lg,
select.form-control-lg {
    background-color: #020617;
    border: 1px solid #374151;
    color: #e5e7eb;
}

.form-control:focus,
.form-control-lg:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 0.2rem rgba(34,197,94,0.25);
    background-color: #020617;
    color: #e5e7eb;
}

/* Placeholder color */
.form-control::placeholder {
    color: #6b7280;
}

/* Buttons */
.btn-success {
    background: linear-gradient(135deg, #16a34a, #22c55e);
    border: none;
    box-shadow: 0 10px 25px rgba(34,197,94,0.5);
}

.btn-success:hover {
    background: linear-gradient(135deg, #22c55e, #4ade80);
    transform: translateY(-1px);
    box-shadow: 0 15px 35px rgba(34,197,94,0.7);
}

/* Alerts */
.alert-info {
    background: radial-gradient(circle at top, #0ea5e9, #0369a1);
    border: none;
    color: #e5f2ff;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.8);
}

.alert-success {
    background: radial-gradient(circle at top, #16a34a, #166534);
    border: none;
    color: #ecfdf5;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.8);
}

/* Badge style (if used) */
.badge-custom {
    background: rgba(22,163,74,0.85);
    color: #ecfdf5;
    border-radius: 999px;
    padding: 0.4rem 1rem;
}

</style>

<body id="top">

<?php include ('fnav.php'); ?>

<section class="section section-shaped section-lg">

<div class="container">

    <!-- Title -->
    <div class="row mt-4">
        <div class="col-md-10 mx-auto text-center">
            <h2 class="display-4 font-weight-bold text-emerald-400 page-title">
                🌾 Update Crop Stock
            </h2>
            <p class="text-muted">
                Manage your crop availability with real-time market context
            </p>
        </div>
    </div>

    <!-- 3D Card -->
    <div class="row mt-4">
        <div class="col-md-10 mx-auto card-3d-wrapper">

            <div class="card card-3d shadow-lg border-0">
                <div class="card-body p-5">

                    <!-- Market price alert -->
                    <div class="alert alert-info text-center" id="popup" style="display:none;">
                        <h5>
                            Current Market Avg Price for <b><span id="crop"></span></b> :
                            <span id="price" class="font-weight-bold"></span> ₹/kg
                        </h5>
                    </div>

                    <!-- Success alert -->
                    <div class="alert alert-success text-center" id="details" style="display:none;">
                        <h5>✔ Crop Details Added Successfully</h5>
                    </div>

                    <form action="ftradecropsScript.php" method="POST">

                        <div class="row">

                            <!-- Crop Name -->
                            <div class="col-md-4 mb-4">
                                <label class="font-weight-bold">Select Crop</label>
                                <select id="crops" name="crops" class="form-control form-control-lg" required>
                                    <option value="">Choose Crop</option>
                                    <option value="arhar">Arhar</option>
                                    <option value="bajra">Bajra</option>
                                    <option value="barley">Barley</option>
                                    <option value="cotton">Cotton</option>
                                    <option value="gram">Gram</option>
                                    <option value="jowar">Jowar</option>
                                    <option value="jute">Jute</option>
                                    <option value="lentil">Lentil</option>
                                    <option value="maize">Maize</option>
                                    <option value="moong">Moong</option>
                                    <option value="ragi">Ragi</option>
                                    <option value="rice">Rice</option>
                                    <option value="soyabean">Soyabean</option>
                                    <option value="urad">Urad</option>
                                    <option value="wheat">Wheat</option>
                                </select>
                            </div>

                            <!-- Quantity -->
                            <div class="col-md-4 mb-4">
                                <label class="font-weight-bold">Quantity (in KG)</label>
                                <input type="number"
                                       name="trade_farmer_cropquantity"
                                       class="form-control form-control-lg"
                                       placeholder="e.g. 500"
                                       min="1"
                                       required>
                            </div>

                            <!-- Farmer Cost -->
                            <div class="col-md-4 mb-4">
                                <label class="font-weight-bold">Cost per KG (₹)</label>
                                <input type="number"
                                       name="trade_farmer_cost"
                                       id="trade_farmer_cost"
                                       class="form-control form-control-lg"
                                       placeholder="e.g. 25"
                                       min="1"
                                       required>
                            </div>

                        </div>

                        <!-- Submit -->
                        <div class="text-center mt-4">
                            <button type="submit"
                                    name="Crop_submit"
                                    class="btn btn-success btn-lg px-5"
                                    style="border-radius:30px;">
                                Submit Details
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
</section>

<?php require("footer.php");?>

<script>
// Show market price popup when crop selected
document.getElementById("crops").addEventListener("change", function() {
    var crops = jQuery('#crops').val();
    document.getElementById("crop").innerHTML = crops;

    jQuery.ajax({
        url:'fcheck_price.php',
        type:'post',
        data:'crops='+crops,
        success:function(response){
            $('#price').text(response);
            $("#popup").fadeIn(300);
        }
    });
});

// 3D hover animation for the main card
(function() {
    const wrapper = document.querySelector('.card-3d-wrapper');
    const card = document.querySelector('.card-3d');
    if (!wrapper || !card) return;

    wrapper.addEventListener('mousemove', function(e) {
        const rect = wrapper.getBoundingClientRect();
        const x = e.clientX - rect.left;   // x position within wrapper
        const y = e.clientY - rect.top;    // y position within wrapper

        const rotateY = ((x / rect.width) - 0.5) * 18;  // -9deg to 9deg
        const rotateX = ((y / rect.height) - 0.5) * -18; // -9deg to 9deg

        card.style.transform = `rotateY(${rotateY}deg) rotateX(${rotateX}deg) translateZ(20px)`;
        card.classList.add('card-3d-hovered');
    });

    wrapper.addEventListener('mouseleave', function() {
        card.style.transform = 'rotateY(0deg) rotateX(0deg) translateZ(0px)';
        card.classList.remove('card-3d-hovered');
    });
})();
</script>

</body>
</html>
