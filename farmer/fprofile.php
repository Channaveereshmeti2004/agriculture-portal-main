<?php
include('fsession.php');     // session check + $user_check
require('../sql.php');       // DB connection
ini_set('memory_limit', '-1');

// Make sure session exists
if (!isset($_SESSION['farmer_login_user'])) {
    header("Location: ../index.php");
    exit();
}

// Fetch farmer details
$query4 = "SELECT * FROM farmerlogin WHERE email='$user_check' LIMIT 1";
$ses_sq4 = mysqli_query($conn, $query4);

if ($ses_sq4 && mysqli_num_rows($ses_sq4) == 1) {
    $row4 = mysqli_fetch_assoc($ses_sq4);

    $para1 = $row4['farmer_id'];
    $para2 = $row4['farmer_name'];
    $para3 = $row4['password'];
    $para5 = $row4['email'];
    $para6 = $row4['phone_no'];
    $para7 = $row4['F_gender'];
    $para8 = $row4['F_birthday'];
    $para9 = $row4['F_State'];
    $para10 = $row4['F_District'];
    $para11 = $row4['F_Location'];
} else {
    // Safety logout if farmer not found
    session_destroy();
    header("Location: ../index.php");
    exit();
}

// UPDATE PROFILE
if (isset($_POST['farmerupdate'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $state = $_POST['state'];
    $district = $_POST['district'];
    $city = $_POST['city'];
    $pass = $_POST['pass'];

    // Convert state code to name
    $query5 = "SELECT StateName FROM state WHERE StCode='$state'";
    $ses_sq5 = mysqli_query($conn, $query5);
    $row5 = mysqli_fetch_assoc($ses_sq5);
    $statename = $row5['StateName'];

    $updatequery1 = "UPDATE farmerlogin SET 
        farmer_name='$name',
        email='$email',
        phone_no='$mobile',
        F_gender='$gender',
        F_birthday='$dob',
        F_State='$statename',
        F_District='$district',
        F_Location='$city',
        password='$pass'
        WHERE farmer_id='$id'";

    mysqli_query($conn, $updatequery1);

    header("Location: fprofile.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<?php include ('fheader.php'); ?>

<style>
/* DARK BACKGROUND */
body {
    min-height: 100vh;
    background:
        linear-gradient(135deg, rgba(0,0,0,0.90), rgba(0,80,0,0.55)),
        url('https://cdn.pixabay.com/photo/2022/05/05/23/12/agriculture-7177221_640.jpg')
        no-repeat center center fixed;
    background-size: cover;
    color: white;
    font-family: "Poppins", sans-serif;
}

/* GLASS BLUR CONTENT WRAPPER */
.section-shaped {
    background: rgba(15,23,42,0.65);
    backdrop-filter: blur(7px);
    padding: 40px 0;
}

/* 3D CARD */
.card-3d {
    background: radial-gradient(circle at top, #111827, #020617);
    border-radius: 18px;
    border: 1px solid rgba(34,197,94,0.35);
    padding: 30px;
    box-shadow: 0 25px 65px rgba(0,0,0,0.8), 0 0 40px rgba(34,197,94,0.35);
    transition: 0.3s ease;
}
.card-3d:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: 0 35px 95px rgba(0,0,0,1), 0 0 80px rgba(34,197,94,0.6);
}

.profile-img {
    width: 210px;
    border-radius: 100%;
    box-shadow: 0 0 30px rgba(34,197,94,0.7);
}

.info-label {
    font-weight: 600;
    color: #22c55e;
}
.info-value {
    color: #d1fae5;
    font-size: 17px;
}

/* FORM CONTROL */
.form-control {
    background: #0d1b2a;
    border: 1px solid #334155;
    color: white;
}
.form-control:focus {
    border-color: #22c55e;
    box-shadow: 0 0 12px #22c55e;
}

/* MODAL */
.modal-content {
    background: #0a101f;
    border: 1px solid #22c55e;
    color: white;
    border-radius: 16px;
}
</style>

<body>

<?php include ('fnav.php'); ?>

<section class="section section-shaped section-lg">
<div class="container">

    <div class="row mb-4">
        <div class="col-md-10 mx-auto text-center">
            <h2 class="display-4 text-success fw-bold">👨‍🌾 Farmer Profile</h2>
        </div>
    </div>

    <div class="row">

        <!-- LEFT CARD -->
        <div class="col-md-4 mb-3">
            <div class="card-3d text-center">

                <img src="../assets/img/agri.png" class="profile-img mb-3">

                <h3 class="text-success">Welcome <?php echo $para2; ?></h3>

                <button data-toggle="modal" data-target="#edit" class="btn btn-danger mt-3 px-4">
                    Edit Profile
                </button>

            </div>
        </div>

        <!-- RIGHT DETAILS CARD -->
        <div class="col-md-8">
            <div class="card-3d">

                <?php
                function info($label, $value){
                    echo "
                    <div class='row mb-2'>
                        <div class='col-sm-3 info-label'>$label</div>
                        <div class='col-sm-9 info-value'>$value</div>
                    </div>";
                }

                info("Farmer ID", $para1);
                info("Farmer Name", $para2);
                info("Email", $para5);
                info("Mobile No", $para6);
                info("Gender", $para7);
                info("DOB", $para8);
                info("State", $para9);
                info("District", $para10);
                info("City", $para11);
                info("Password", "********");
                ?>

            </div>
        </div>
    </div>
</div>
</section>

<!-- EDIT MODAL -->
<div id="edit" class="modal fade">
<div class="modal-dialog modal-lg">
<div class="modal-content">

    <div class="modal-header border-success">
        <h4 class="modal-title text-success">Edit Farmer Profile</h4>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
    </div>

    <div class="modal-body">
        <form method="POST">

            <!-- ID -->
            <div class="form-group row">
                <label class="col-md-3 info-label">Farmer ID</label>
                <div class="col-md-9">
                    <input class="form-control" name="id" value="<?php echo $para1 ?>" readonly>
                </div>
            </div>

            <!-- NAME -->
            <div class="form-group row">
                <label class="col-md-3 info-label">Farmer Name</label>
                <div class="col-md-9">
                    <input class="form-control" name="name" value="<?php echo $para2 ?>">
                </div>
            </div>

            <!-- EMAIL -->
            <div class="form-group row">
                <label class="col-md-3 info-label">Email</label>
                <div class="col-md-9">
                    <input class="form-control" name="email" value="<?php echo $para5 ?>" readonly>
                </div>
            </div>

            <!-- MOBILE -->
            <div class="form-group row">
                <label class="col-md-3 info-label">Mobile</label>
                <div class="col-md-9">
                    <input class="form-control" name="mobile" value="<?php echo $para6 ?>">
                </div>
            </div>

            <!-- PASSWORD -->
            <div class="form-group row">
                <label class="col-md-3 info-label">Password</label>
                <div class="col-md-9">
                    <input class="form-control" name="pass" type="password" value="<?php echo $para3 ?>">
                </div>
            </div>

            <button name="farmerupdate" class="btn btn-success btn-block mt-3">Save Changes</button>

        </form>
    </div>

</div>
</div>
</div>

<?php include('footer.php'); ?>
</body>

<script>
function getdistrict(val) {
    $.ajax({
        type: "POST",
        url: "fget_district.php",
        data: 'state_id=' + val,
        success: function(data){
            $("#district-list").html(data);
        }
    });
}
</script>

</html>
