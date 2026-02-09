<?php
include ('csession.php');
include ('../sql.php');

ini_set('memory_limit', '-1');

if(!isset($_SESSION['customer_login_user'])){
    header("location: ../index.php");
}

$query4 = "SELECT * from custlogin where email='$user_check'";
$ses_sq4 = mysqli_query($conn, $query4);
$row4 = mysqli_fetch_assoc($ses_sq4);

$para1 = $row4['cust_id'];
$para2 = $row4['cust_name'];
$para3 = $row4['password'];
$para5 = $row4['email'];
$para6 = $row4['phone_no'];
$para7 = $row4['state'];
$para8 = $row4['city'];
$para9 = $row4['address'];
$para10 = $row4['pincode'];

if(isset($_POST['custupdate'])) {
    $id = ($_POST['id']);
    $name = ($_POST['name']);
    $email = ($_POST['email']);
    $mobile = ($_POST['mobile']);
    $state = ($_POST['state']);
    $city = ($_POST['city']);
    $address = ($_POST['address']);
    $pincode = ($_POST['pincode']);
    $pass = ($_POST['pass']);

    $query5 = "SELECT StateName FROM state WHERE StCode ='$state'";
    $ses_sq5 = mysqli_query($conn, $query5);
    $row5 = mysqli_fetch_assoc($ses_sq5);
    $statename = $row5['StateName'];

    $updatequery1 = "UPDATE custlogin SET 
        cust_name='$name',
        email='$email',
        phone_no='$mobile',
        state='$statename',
        city='$city',
        address='$address',
        pincode='$pincode',
        password='$pass'
        WHERE cust_id='$id'";

    mysqli_query($conn, $updatequery1);
    header("location: cprofile.php");
}
?>

<!DOCTYPE html>
<html>
<?php include ('cheader.php'); ?>

<style>
body {
    min-height: 100vh;
    background:
        linear-gradient(135deg, rgba(0,0,0,0.90), rgba(0,100,0,0.65)),
        url('../images/trade-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: white;
    font-family: "Poppins", sans-serif;
}

.section-shaped {
    background: rgba(15,23,42,0.65);
    backdrop-filter: blur(7px);
    padding: 30px 0;
}

/* 3D Neon Card */
.card-3d {
    background: radial-gradient(circle at top, #111827, #020617);
    border-radius: 20px;
    border: 1px solid rgba(34,197,94,0.3);
    padding: 35px;
    box-shadow:
        0 25px 60px rgba(0,0,0,0.85),
        0 0 35px rgba(34,197,94,0.3);
    transition: .3s ease;
}
.card-3d:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow:
        0 35px 100px rgba(0,0,0,1),
        0 0 75px rgba(34,197,94,0.6);
}

/* Profile Image */
.profile-img {
    width: 180px;
    border-radius: 100%;
    box-shadow: 0 0 25px rgba(34,197,94,0.5);
}

/* Labels */
.profile-label {
    font-weight: 600;
    color: #22c55e;
}

/* Value */
.profile-value {
    color: #e0fbe4;
    font-size: 17px;
}

/* Edit Modal */
.modal-content {
    background: #0a0f1f;
    border-radius: 15px;
    border: 1px solid #22c55e;
    color: white;
}
.modal-header {
    border-bottom: 1px solid #22c55e;
}

/* Form */
.form-control {
    background: #0d1b2a;
    border: 1px solid #334155;
    color: white;
}
.form-control:focus {
    border-color: #22c55e;
    box-shadow: 0 0 10px #22c55e;
}

/* Buttons */
.btn-emerald {
    background: #22c55e;
    color: black;
    font-weight: bold;
}
.btn-emerald:hover {
    background: #16a34a;
}

</style>

<body>

<?php include ('cnav.php'); ?>

<section class="section section-shaped section-lg">

<div class="container">

    <!-- TITLE -->
    <div class="row mb-4">
        <div class="col-md-10 mx-auto text-center">
            <h2 class="display-4 text-success fw-bold">👤 Customer Profile</h2>
        </div>
    </div>

    <div class="row">

        <!-- PROFILE IMAGE -->
        <div class="col-md-4 mb-3">
            <div class="card-3d text-center">
                <img src="../assets/img/customers.png" class="profile-img mb-3">
                <h4 class="text-success">Welcome <?php echo $para2; ?></h4>
                <button class="btn btn-emerald mt-3" data-toggle="modal" data-target="#edit">
                    Edit Profile
                </button>
            </div>
        </div>

        <!-- PROFILE DETAILS -->
        <div class="col-md-8">
            <div class="card-3d">

                <?php
                function rowItem($label, $value) {
                    echo "
                    <div class='row mb-3'>
                        <div class='col-sm-3 profile-label'>$label</div>
                        <div class='col-sm-9 profile-value'>$value</div>
                    </div>
                    ";
                }

                rowItem("Customer ID", $para1);
                rowItem("Customer Name", $para2);
                rowItem("Email", $para5);
                rowItem("Mobile", $para6);
                rowItem("State", $para7);
                rowItem("City", $para8);
                rowItem("Address", $para9);
                rowItem("Pincode", $para10);
                rowItem("Password", "********");
                ?>

            </div>
        </div>

    </div>

</div>

</section>

<!-- EDIT PROFILE MODAL -->
<div id="edit" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h4>Edit Profile</h4>
                <button class="btn-close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">

                <form method="POST">

                    <div class="form-group row">
                        <label class="col-md-3 profile-label">Customer ID</label>
                        <div class="col-md-9">
                            <input name="id" class="form-control" value="<?php echo $para1 ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 profile-label">Name</label>
                        <div class="col-md-9">
                            <input name="name" class="form-control" value="<?php echo $para2 ?>">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 profile-label">Email</label>
                        <div class="col-md-9">
                            <input name="email" class="form-control" value="<?php echo $para5 ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 profile-label">Mobile</label>
                        <div class="col-md-9">
                            <input name="mobile" class="form-control" value="<?php echo $para6 ?>">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 profile-label">State</label>
                        <div class="col-md-9">
                            <select name="state" class="form-control" onChange="getdistrict(this.value);">
                                <option value=""><?php echo $para7 ?></option>
                                <?php 
                                $query = mysqli_query($conn,"SELECT * FROM state");
                                while($row = mysqli_fetch_array($query)) {
                                    echo "<option value='".$row['StCode']."'>".$row['StateName']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 profile-label">City</label>
                        <div class="col-md-9">
                            <select name="city" id="district-list" class="form-control">
                                <option value=""><?php echo $para8 ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 profile-label">Address</label>
                        <div class="col-md-9">
                            <input name="address" class="form-control" value="<?php echo $para9 ?>">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 profile-label">Pincode</label>
                        <div class="col-md-9">
                            <input name="pincode" class="form-control" value="<?php echo $para10 ?>">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 profile-label">Password</label>
                        <div class="col-md-9">
                            <input name="pass" type="password" class="form-control" value="<?php echo $para3 ?>">
                        </div>
                    </div>

                    <button name="custupdate" class="btn btn-emerald btn-block mt-3">
                        Save Changes
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

<?php require("footer.php"); ?>

<script>
function getdistrict(val) {
    $.ajax({
        type: "POST",
        url: "cget_district.php",
        data: 'state_id=' + val,
        success: function(data){
            $("#district-list").html(data);
        }
    });
}
</script>

</body>
</html>
