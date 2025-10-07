<?php
include("../Connection/Connection.php");
session_start();


$pid = $_POST['pid'];
$details = $Con->real_escape_string($_POST['details']);
$user_id = $_SESSION['uid'];
$status = 0;
$date = date('Y-m-d H:i:s'); // Assuming a suitable format for varchar(60)

$priceQry = "SELECT product_price FROM tbl_product WHERE product_id = '" . $Con->real_escape_string($pid) . "'";
$priceRes = $Con->query($priceQry);
if ($priceRes->num_rows > 0) {
    $amount = $priceRes->fetch_assoc()['product_price'];
} else {
    echo "Product not found.";
    exit;
}

$insQry = "INSERT INTO tbl_customization (customization_details, customization_date, customization_status, customization_amount, user_id, product_id) 
           VALUES ('$details', '$date', $status, $amount, $user_id, '" . $Con->real_escape_string($pid) . "')";

if ($Con->query($insQry)) {
    echo "Customization request sent successfully.";
} else {
    echo "Error sending request: " . $Con->error;
}
?>