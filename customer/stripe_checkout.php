<?php
require '../vendor/autoload.php';   // your stripe SDK path
include('../sql.php');
session_start();

if (!isset($_SESSION['customer_login_user'])) {
    header("location: ../index.php");
    exit;
}

\Stripe\Stripe::setApiKey("YOUR_SECRET_KEY_HERE"); // Replace with your real Stripe Secret Key

// ----------------------------
// Read incoming POST data
// ----------------------------
$farmer_id = (int)$_POST['farmer_id'];
$stock_id  = (int)$_POST['stock_id'];
$crop      = $_POST['crop'];
$price     = (int)$_POST['price']; // per KG
$qty       = (int)$_POST['qty'];

$total_amount = $price * $qty * 100; // Stripe expects amount in paise

// Pass order info to success URL
$success_url = "http://localhost/agriculture-portal-main/customer/payment_success.php?"
             . "farmer_id=$farmer_id&stock_id=$stock_id&crop=$crop&price=$price&qty=$qty";

$cancel_url  = "http://localhost/agriculture-portal-main/customer/cbuy_crops.php?farmer_id=$farmer_id";

// ----------------------------
// Create Stripe Checkout Session
// ----------------------------
$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'inr',
            'product_data' => [
                'name' => strtoupper($crop),
            ],
            'unit_amount' => $price * 100,  // ₹ → paise
        ],
        'quantity' => $qty,
    ]],
    'mode' => 'payment',
    'success_url' => $success_url,
    'cancel_url'  => $cancel_url
]);

header("Location: " . $session->url);
exit;
?>
