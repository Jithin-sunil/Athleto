<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

if (isset($_GET['custom_id']) && isset($_GET['status'])) {
    $cid = $_GET['custom_id'];
    $newStatus = $_GET['status'];

    $updateQry = "UPDATE tbl_customization SET customization_status = '" . $newStatus . "' WHERE customization_id = '" . $cid . "'";
    
    if ($Con->query($updateQry)) {
        echo "<script>window.location='ViewCustomBooking.php'</script>";
    }
}
?>

<div class="bookings-container">
    <h3 class="bookings-main-title">Received Custom Requests</h3>
    <?php
    $selCustoms = "SELECT * FROM tbl_customization c 
                   INNER JOIN tbl_product p ON p.product_id = c.product_id
                   INNER JOIN tbl_user u ON u.user_id = c.user_id
                   WHERE p.shop_id = '" . $_SESSION['sid'] . "' 
                   ORDER BY c.customization_id DESC";
    
    $customResult = $Con->query($selCustoms);

    if ($customResult->num_rows > 0) {
        while ($customData = $customResult->fetch_assoc()) {
            $cid = $customData['customization_id'];
            $status = $customData['customization_status'];
            $statusText = "";
            $actionButton = "";
            if ($status == 0) {
                $statusText = "Pending";
                $actionButton = '<a href="ViewCustomBooking.php?custom_id=' . $cid . '&status=1" class="status-action-btn accept-btn">Accept</a> <a href="ViewCustomBooking.php?custom_id=' . $cid . '&status=-1" class="status-action-btn reject-btn">Reject</a>';
            } else if ($status == 1) {
                $statusText = "Accepted - Awaiting Payment";
                $actionButton = '<span class="status-action-btn" style="background: #6c757d; cursor: not-allowed;">Waiting for Payment</span>';
            } else if ($status == 2) {
                $statusText = "Payment Received";
                $actionButton = '<a href="ViewCustomBooking.php?custom_id=' . $cid . '&status=3" class="status-action-btn process-btn">Start Processing</a>';
            } else if ($status == 3) {
                $statusText = "Processing";
                $actionButton = '<a href="ViewCustomBooking.php?custom_id=' . $cid . '&status=4" class="status-action-btn deliver-btn">Mark as Delivered</a>';
            } else if ($status == 4) {
                $statusText = "Delivered";
                $actionButton = '<a href="ViewCustomBooking.php?custom_id=' . $cid . '&status=5" class="status-action-btn complete-btn">Complete Request</a>';
            } else if ($status == 5) {
                $statusText = "Completed";
                $actionButton = "";
            } else if ($status == -1) {
                $statusText = "Rejected";
                $actionButton = "";
            } else {
                $statusText = "Unknown Status";
                $actionButton = "";
            }
    ?>
        <div class="booking-card">
            <div class="booking-header">
                <h4>Custom ID: #<?php echo $customData['customization_id']; ?></h4>
                <div class="customer-info">
                    <p><b>Customer:</b> <?php echo $customData['user_name']; ?></p>
                    <p><b>Email:</b> <?php echo $customData['user_email']; ?></p>
                    <p><b>Date:</b> <?php echo date("d-m-Y", strtotime($customData['customization_date'])); ?></p>
                </div>
            </div>
            <div class="custom-details-section">
                <h5>Customization Details:</h5>
                <p><?php echo htmlspecialchars($customData['customization_details']); ?></p>
            </div>
            <table class="booking-items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Photo</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $offerQry = "SELECT offer_percentage FROM tbl_offer WHERE product_id='" . $customData['product_id'] . "' AND CURDATE() BETWEEN offer_fromdate AND offer_todate ORDER BY offer_id DESC LIMIT 1";
                    $offerRes = $Con->query($offerQry);
                    $offer = $offerRes && $offerRes->num_rows ? $offerRes->fetch_assoc() : null;
                    $hasOffer = $offer ? true : false;
                    $unitPrice = $hasOffer ? ( $customData['product_price'] - ( $customData['product_price'] * $offer['offer_percentage'] / 100 ) ) : $customData['product_price'];
                    ?>
                    <tr>
                        <td><?php echo $customData['product_name']; ?></td>
                        <td><img src="../Assets/Files/Product/photo/<?php echo $customData['product_photo']; ?>" class="product-thumb" /></td>
                        <td>
                            <?php if($hasOffer){ ?>
                            <span class="original-price"><?php echo $customData['product_price']; ?> ₹</span><br>
                            <b class="offer-price"><?php echo number_format($unitPrice,2); ?> ₹</b> <span class="offer-badge"><?php echo $offer['offer_percentage']; ?>% OFF</span>
                            <?php } else { ?>
                            <b><?php echo $customData['product_price']; ?> ₹</b>
                            <?php } ?>
                        </td>
                        <td><?php echo number_format($customData['customization_amount'], 2); ?> ₹</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="subtotal-label"><strong>Your Total:</strong></td>
                        <td class="subtotal-amount"><strong><?php echo number_format($customData['customization_amount'], 2); ?> ₹</strong></td>
                    </tr>
                </tfoot>
            </table>
            <div class="booking-footer">
                <strong>Request Status:</strong>
                <div class="status-section">
                    <span class="status-text status-<?php echo $status; ?>"><?php echo $statusText; ?></span>
                    <?php echo $actionButton; ?>
                </div>
            </div>
        </div>
    <?php
        }
    } else {
    ?>
        <div class="no-bookings-card">
            <p>No custom requests received yet.</p>
        </div>
    <?php
    }
    ?>
</div>

<style>
    .bookings-container {
        padding: 40px 20px;
        background-color: #f5f5f5;
    }
    .bookings-main-title {
        text-align: center;
        font-size: 24px;
        font-weight: 700;
        color: #111;
        margin-bottom: 30px;
    }
    .booking-card {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin: 0 auto 30px;
        max-width: 1000px;
        overflow: hidden;
    }
    .booking-header {
        background-color: #f8f9fa;
        padding: 20px;
        border-bottom: 1px solid #e9e9e9;
    }
    .booking-header h4 {
        margin: 0 0 15px 0;
        font-size: 20px;
        font-weight: 700;
    }
    .customer-info p {
        margin: 0;
        color: #555;
        line-height: 1.6;
    }
    .custom-details-section {
        padding: 20px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9e9e9;
    }
    .custom-details-section h5 {
        margin: 0 0 10px 0;
        color: #333;
    }
    .custom-details-section p {
        margin: 0;
        color: #555;
        white-space: pre-wrap;
    }
    .booking-items-table {
        width: 100%;
        border-collapse: collapse;
    }
    .booking-items-table th, .booking-items-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #e9e9e9;
    }
    .booking-items-table thead {
        background-color: #f1f1f1;
    }
    .booking-items-table th {
        font-weight: 600;
        color: #333;
    }
    .product-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 4px;
    }
    .original-price {
        text-decoration: line-through;
        color: #888;
    }
    .offer-price {
        color: #28a745;
    }
    .offer-badge {
        background-color: #dc3545;
        color: #fff;
        padding: 3px 6px;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 500;
    }
    .booking-items-table tfoot {
        background-color: #f8f9fa;
    }
    .subtotal-label {
        text-align: right;
        font-weight: 700;
    }
    .subtotal-amount {
        font-weight: 700;
        font-size: 18px;
    }
    .booking-footer {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .status-section {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    .status-text {
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 4px;
        color: #fff;
    }
    .status--1 { background-color: #dc3545; } /* Rejected */
    .status-0 { background-color: #ffc107; color: #212529; } /* Pending */
    .status-1 { background-color: #17a2b8; } /* Accepted Awaiting Payment */
    .status-2 { background-color: #007bff; } /* Payment Received */
    .status-3 { background-color: #fd7e14; } /* Processing */
    .status-4 { background-color: #6f42c1; } /* Delivered */
    .status-5 { background-color: #28a745; } /* Completed */
    .status-action-btn {
        padding: 8px 15px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 500;
        color: #fff;
        transition: opacity 0.3s;
    }
    .status-action-btn:hover {
        opacity: 0.8;
    }
    .accept-btn { background-color: #28a745; }
    .reject-btn { background-color: #dc3545; }
    .process-btn { background-color: #007bff; }
    .deliver-btn { background-color: #fd7e14; }
    .complete-btn { background-color: #28a745; }
    .no-bookings-card {
        background: #fff;
        padding: 40px;
        text-align: center;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        max-width: 1000px;
        margin: 0 auto;
    }
    .no-bookings-card p {
        font-size: 18px;
        color: #555;
        margin: 0;
    }
</style>

<?php
include("Foot.php");
?>