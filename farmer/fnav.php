    
    
 <?php
include('../sql.php');

// Get farmer ID using farmer email from session
$farmer_email = $_SESSION['farmer_login_user'];

$q = mysqli_query($conn,
    "SELECT farmer_id FROM farmerlogin WHERE email='$farmer_email'"
);

$data = mysqli_fetch_assoc($q);
$farmer_id = $data['farmer_id'];

// Count pending orders for this farmer
$notify_sql = "SELECT COUNT(*) AS new_orders
               FROM orders
               WHERE farmer_id = '$farmer_id'
               AND status = 'Pending'";

$notify_q = mysqli_query($conn, $notify_sql);
$notify = mysqli_fetch_assoc($notify_q)['new_orders'];
?>


<nav
      id="navbar-main"
      class="navbar navbar-main navbar-expand-lg bg-default navbar-light position-sticky top-0 shadow py-0"
>
    <div class="container-fluid">

        <ul class="navbar-nav navbar-nav-hover align-items-lg-center">
            <li class="nav-item dropdown">
                <a href="../index.php" class="navbar-brand mr-lg-5 text-white">
                    <img src="../assets/img/nav.png" />
                </a>
            </li>
        </ul>

        <button class="navbar-toggler bg-white" type="button"
                data-toggle="collapse" data-target="#navbar_global"
                aria-controls="navbar_global" aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon text-white"></span>
        </button>

        <div class="navbar-collapse collapse bg-default" id="navbar_global">

            <div class="navbar-collapse-header">
                <div class="row">
                    <div class="col-10 collapse-brand">
                        <a href="../index.html"><img src="../assets/img/nav.png" /></a>
                    </div>
                    <div class="col-2 collapse-close bg-danger">
                        <button type="button" class="navbar-toggler"
                                data-toggle="collapse" data-target="#navbar_global">
                            <span></span><span></span>
                        </button>
                    </div>
                </div>
            </div>

            <ul class="navbar-nav align-items-lg-center ml-auto topnav" id="nav">


                <!-- Prediction -->
                <li class="nav-item" id="prediction">
                    <div class="dropdown show">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="dropdownMenuLink" data-toggle="dropdown">
                            <span class="text-white nav-link-inner--text">
                                <i class="text-white fas fa-magic"></i> Prediction
                            </span>
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="fcrop_prediction.php">Crop Prediction​</a>
                            <a class="dropdown-item" href="fyield_prediction.php">Yield Prediction​</a>
                            <a class="dropdown-item" href="frainfall_prediction.php">Rainfall Prediction​</a>
                        </div>
                    </div>
                </li>


<li class="nav-item">
    <a class="nav-link text-white" href="http://localhost/ML/dashboard/index.php">
        <span class="text-white nav-link-inner--text">
            <i class="fas fa-database text-white"></i> Real Data Prediction
        </span>
    </a>
</li>

 <!-- 🔔 NOTIFICATION ITEM (outside trade li, correct position) -->
                <li class="nav-item">
                    <a href="forders.php" class="nav-link">
                        <span class="text-white">
                            <i class="fas fa-bell"></i> Orders
                            <?php if ($notify > 0) { ?>
                                <span class="badge badge-danger"
                                      style="font-size: 10px; padding: 3px 7px; border-radius: 50%;">
                                    <?php echo $notify; ?>
                                </span>
                            <?php } ?>
                        </span>
                    </a>
                </li>
                <!-- Trade -->
                <li class="nav-item" id="trade">
                    <div class="dropdown show">
                        <a class="nav-link dropdown-toggle text-white" href="#" data-toggle="dropdown">
                            <span class="text-white nav-link-inner--text">
                                <i class="text-white fas fa-shopping-cart"></i> Trade
                            </span>
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="fstock_crop.php">Crop Stocks​</a>
                            <a class="dropdown-item" href="fselling_history.php">Selling History​</a>
                        </div>
                    </div>
                </li>

                <!-- Tools -->
                <li class="nav-item" id="tools">
                    <div class="dropdown show">
                        <a class="nav-link dropdown-toggle text-white" href="#" data-toggle="dropdown">
                            <span class="text-white nav-link-inner--text">
                                <i class="text-white fas fa-gear"></i> Tools
                            </span>
                        </a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="fchatgpt.php"><i class="text-dark fad fa-robot"></i> Chat Bot​</a>
                            <a class="dropdown-item" href="fweather_prediction.php"><i class="text-dark fas fa-cloud"></i> Weather Forecast​</a>
                            <a class="dropdown-item" href="fnewsfeed.php"><i class="text-dark fas fa-newspaper"></i> News Feed​</a>
                        </div>
                    </div>
                </li>

                <!-- Profile -->
                <li class="nav-item" id="profile">
                    <a href="fprofile.php" class="nav-link">
                        <span class="text-white nav-link-inner--text font-weight-bold">
                            <i class="text-white fas fa-user"></i>
                            <?php echo isset($para2) ? $para2 : "Guest"; ?>
                        </span>
                    </a>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <a href="flogout.php" class="nav-link">
                        <span class="text-white nav-link-inner--text font-weight-bold">
                            <i class="text-danger fas fa-power-off"></i> Logout
                        </span>
                    </a>
                </li>

            </ul>

            
        </div>
    </div>
</nav>

	

<style>
/* ===== DARK NEON NAVBAR ===== */
#navbar-main {
    background: rgba(0, 0, 0, 0.65) !important;
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(0,255,180,0.3);
    box-shadow: 0 0 20px rgba(0,255,180,0.15);
}

/* Hover glow */
.nav-link {
    transition: 0.3s;
}

.nav-link:hover {
    color: #00ffcc !important;
    text-shadow: 0 0 10px #00ffcc;
    transform: scale(1.05);
}

/* Dropdown menu glass effect */
.dropdown-menu {
    background: rgba(0,0,0,0.7) !important;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(0,255,180,0.25);
}

.dropdown-item {
    color: white !important;
    transition: 0.3s;
}

.dropdown-item:hover {
    background: rgba(0,255,180,0.3) !important;
    color: black !important;
}

/* Active tab underline */
.navbar-nav .nav-link {
    position: relative;
}

.navbar-nav .nav-link.activaa::after {
    content: "";
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 100%;
    height: 3px;
    background: #ff006e;
    box-shadow: 0 0 10px #ff006e;
}


</style>	


<style>
#chatFloatingBtn {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 65px;
    height: 65px;
    background: linear-gradient(135deg, #fda4af, #93c5fd);
    border-radius: 50%;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 32px;
    cursor: pointer;
    z-index: 9999;
    transition: 0.25s ease;
    color: white;
}

#chatFloatingBtn:hover {
    transform: scale(1.15) rotate(8deg);
    box-shadow: 0 16px 35px rgba(255,160,180,0.45);
}
</style>

<!-- Floating Chatbot Button -->
<div id="chatFloatingBtn" onclick="openChatbot()">💬</div>

<script>
function openChatbot() {
    window.location.href = "fchatgpt.php";  
}
</script>
<!-- ======================== -->
<!-- FLOATING CHATBOT BUTTON -->
<!-- ======================== -->

<style>
/* Floating button */
#chatFloatingBtn {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 65px;
    height: 65px;
    background: linear-gradient(135deg, #fda4af, #93c5fd);
    border-radius: 50%;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 32px;
    cursor: pointer;
    z-index: 9999;
    transition: 0.25s ease;
    color: white;
    user-select: none;
}

#chatFloatingBtn:hover {
    transform: scale(1.15) rotate(8deg);
    box-shadow: 0 16px 35px rgba(253,164,175,0.45);
}


/* ======================== */
/* SLIDING CHAT PANEL */
/* ======================== */

#chatSlidePanel {
    position: fixed;
    top: 0;
    right: -420px; /* Start hidden */
    width: 420px;
    height: 100vh;
    background: #ffffff;
    border-left: 3px solid #fda4af;
    box-shadow: -5px 0 25px rgba(0,0,0,0.25);
    z-index: 99999;
    transition: 0.5s ease;
    overflow: hidden;
}

/* When opened */
#chatSlidePanel.open {
    right: 0;
}

/* Close button */
#closeChatPanel {
    position: absolute;
    top: 12px;
    right: 15px;
    font-size: 24px;
    cursor: pointer;
    font-weight: bold;
    color: #555;
}

#closeChatPanel:hover {
    color: #ff3b6b;
}
</style>


<!-- Floating Chat Trigger Button -->
<div id="chatFloatingBtn" onclick="openChatbot()">💬</div>


<!-- Sliding Chat Panel -->
<div id="chatSlidePanel">
    <div id="closeChatPanel">✖</div>

    <!-- Chatbot displayed inside iframe -->
    <iframe 
        src="fchatgpt.php" 
        style="width:100%; height:100%; border:none;">
    </iframe>
</div>


<!-- ======================== -->
<!-- JAVASCRIPT LOGIC -->
<!-- ======================== -->
<script>
function openChatbot() {
    document.getElementById("chatSlidePanel").classList.add("open");
}

document.getElementById("closeChatPanel").onclick = function() {
    document.getElementById("chatSlidePanel").classList.remove("open");
}
</script>

	
  <script>
$("#nav li a").each(function() {   
    if (this.href == window.location.href) {
        $(this).addClass("activaa");
    }
});
  </script>