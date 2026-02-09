<?php
include("csession.php");
include("../sql.php");

$email = $_SESSION['customer_login_user'];

$cid_query  = "SELECT cust_id FROM custlogin WHERE email='$email'";
$cid_result = mysqli_query($conn, $cid_query);
$cid_row    = mysqli_fetch_assoc($cid_result);

$cust_id = $cid_row['cust_id'];

$query = "SELECT * FROM orders 
          WHERE cust_id='$cust_id'
          ORDER BY order_date DESC";

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $i = 1;
    while ($row = mysqli_fetch_assoc($result)) {

        $status_db = strtolower(trim($row['status']));

        if ($status_db === 'accepted') {
            $status = "<span class='status completed'>ACCEPTED</span>";
        } elseif ($status_db === 'rejected') {
            $status = "<span class='status cancelled'>REJECTED</span>";
        } else {
            $status = "<span class='status pending'>PENDING</span>";
        }

        echo "<tr>
                <td>{$i}</td>
                <td>{$row['crop']}</td>
                <td>{$row['qty']}</td>
                <td>₹ {$row['price']}</td>
                <td>₹ {$row['total']}</td>
                <td>{$status}</td>
                <td>{$row['order_date']}</td>
              </tr>";
        $i++;
    }
} else {
    echo "<tr>
            <td colspan='7' class='text-center text-muted'>
                No orders found
            </td>
          </tr>";
}
?>
