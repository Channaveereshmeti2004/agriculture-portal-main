<?php

include('csession.php'); // keep your original include
require_once("../sql.php");

if (!isset($_SESSION['customer_login_user'])) {
    header("Location: ../index.php");
    exit();
}

if (!isset($_POST['trade_id'])) {
    // If someone opens this page accidentally
    header("Location: cbuy_crops.php");
    exit();
}

$customer_email = $_SESSION['customer_login_user'];
$trade_id = (int)$_POST['trade_id'];

// Fetch this specific trade row with farmer info
$query = "
    SELECT 
        t.trade_id,
        t.Trade_crop,
        t.Crop_quantity,
        t.costperkg,
        f.farmer_name
    FROM farmer_crops_trade t
    JOIN farmerlogin f ON f.farmer_id = t.farmer_fkid
    WHERE t.trade_id = $trade_id
    LIMIT 1
";

$result = mysqli_query($conn, $query);
if (!$result || mysqli_num_rows($result) === 0) {
    die("Invalid trade record selected.");
}

$trade = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirm Purchase - Agriculture Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f5f9ff;
            font-family: 'Poppins', Arial, sans-serif;
        }
        .page-wrapper {
            padding-top: 40px;
            padding-bottom: 40px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .summary-label {
            font-weight: 500;
            color: #555;
        }
        .summary-value {
            font-weight: 600;
            color: #111;
        }
        .total-box {
            font-size: 1.1rem;
            font-weight: 600;
            padding: 10px 15px;
            border-radius: 10px;
            background-color: #e8f7ec;
            display: inline-block;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
</head>
<body>

<div class="container page-wrapper">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Confirm Your Purchase</h4>
                </div>

                <div class="card-body">
                    <p class="mb-4 text-muted">
                        You are buying from <strong><?php echo htmlspecialchars($trade['farmer_name']); ?></strong>.
                    </p>

                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="summary-label">Crop</div>
                            <div class="summary-value">
                                <?php echo htmlspecialchars($trade['Trade_crop']); ?>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="summary-label">Available</div>
                            <div class="summary-value">
                                <?php echo (int)$trade['Crop_quantity']; ?> kg
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="summary-label">Price / kg</div>
                            <div class="summary-value">
                                ₹ <?php echo number_format((float)$trade['costperkg'], 2); ?>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Purchase form – here you can link it to your existing order/cart logic -->
                    <form action="payment.php" method="POST" id="buyForm">
                        <!-- keep same names you already use in payment.php, adjust if needed -->
                        <input type="hidden" name="trade_id" value="<?php echo (int)$trade['trade_id']; ?>">
                        <input type="hidden" name="crop_name" value="<?php echo htmlspecialchars($trade['Trade_crop']); ?>">
                        <input type="hidden" name="farmer_name" value="<?php echo htmlspecialchars($trade['farmer_name']); ?>">
                        <input type="hidden" name="price_per_kg" id="price_per_kg" value="<?php echo (float)$trade['costperkg']; ?>">
                        <input type="hidden" name="total_amount" id="total_amount" value="0">

                        <div class="form-group row align-items-center">
                            <label class="col-sm-4 col-form-label">Enter Quantity (kg)</label>
                            <div class="col-sm-4">
                                <input type="number" name="quantity" id="quantity" class="form-control" min="1" max="<?php echo (int)$trade['Crop_quantity']; ?>" required>
                            </div>
                            <div class="col-sm-4">
                                <span class="total-box">
                                    Total: ₹ <span id="total_display">0</span>
                                </span>
                            </div>
                        </div>

                        <div class="alert alert-danger d-none" id="errorBox"></div>

                        <div class="text-right">
                            <a href="cbuy_crops.php" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-success">
                                Proceed to Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div> <!-- card -->

        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    function updateTotal() {
        var qty = parseFloat($('#quantity').val());
        var price_per_kg = parseFloat($('#price_per_kg').val());
        if (isNaN(qty) || qty <= 0) {
            $('#total_display').text('0');
            $('#total_amount').val('0');
            return;
        }

        // Optional: check from server the latest available quantity & price
        var tradeId = <?php echo (int)$trade['trade_id']; ?>;

        $.post('ccheck_quantity.php', { trade_id: tradeId }, function (data) {
            var available = parseFloat(data);
            if (qty > available) {
                $('#errorBox').removeClass('d-none').text('Requested quantity exceeds available stock (' + available + ' kg).');
                $('#total_display').text('0');
                $('#total_amount').val('0');
            } else {
                $('#errorBox').addClass('d-none');

                // Get price (in case it was updated on server)
                $.post('ccheck_price.php', { trade_id: tradeId }, function (p) {
                    var price = parseFloat(p);
                    if (!isNaN(price)) {
                        var total = qty * price;
                        $('#total_display').text(total.toFixed(2));
                        $('#total_amount').val(total.toFixed(2));
                    }
                });
            }
        });
    }

    $('#quantity').on('input change', updateTotal);

    $('#buyForm').on('submit', function (e) {
        var total = parseFloat($('#total_amount').val());
        if (isNaN(total) || total <= 0) {
            e.preventDefault();
            $('#errorBox').removeClass('d-none').text('Please enter a valid quantity before proceeding.');
        }
    });
});
</script>

</body>
</html>
