<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

if (isset($_GET['booking_id']) && isset($_GET['status'])) {
    $bid = $_GET['booking_id'];
    $newStatus = $_GET['status'];

    $updateQry = "UPDATE tbl_booking SET booking_status = '" . $newStatus . "' WHERE booking_id = '" . $bid . "'";
    
    if ($Con->query($updateQry)) {
        echo "<script>window.location='ViewBooking.php'</script>";
    }
}
?>

<div class="bookings-container">
    <h3 class="bookings-main-title">Received Orders</h3>
    <?php
    $selBookings = "SELECT *  FROM tbl_booking b 
                    INNER JOIN tbl_cart c ON c.booking_id = b.booking_id
                    INNER JOIN tbl_product p ON p.product_id = c.product_id
                    INNER JOIN tbl_user u ON u.user_id = b.user_id
                    WHERE p.shop_id = '" . $_SESSION['sid'] . "' 
                    GROUP BY b.booking_id
                    ORDER BY b.booking_id DESC";
    
    $bookingResult = $Con->query($selBookings);

    if ($bookingResult->num_rows > 0) {
        while ($bookingData = $bookingResult->fetch_assoc()) {
    ?>
        <div class="booking-card">
            <div class="booking-header">
                <h4>Booking ID: #<?php echo $bookingData['booking_id']; ?></h4>
                <div class="customer-info">
                    <p><b>Customer:</b> <?php echo $bookingData['user_name']; ?></p>
                    <p><b>Email:</b> <?php echo $bookingData['user_email']; ?></p>
                    <p><b>Date:</b> <?php echo date("d-m-Y", strtotime($bookingData['booking_date'])); ?></p>
                </div>
            </div>
            <table class="booking-items-table">
                <thead>
                    <tr>
                        <th>SlNo</th>
                        <th>Product</th>
                        <th>Photo</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Item Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selCartItems = "SELECT * FROM tbl_cart c 
                                    INNER JOIN tbl_product p ON p.product_id = c.product_id 
                                    WHERE c.booking_id = '" . $bookingData['booking_id'] . "' AND p.shop_id = '" . $_SESSION['sid'] . "'";
                    
                    $cartResult = $Con->query($selCartItems);
                    $i = 0;
                    $shopTotal = 0;
                    while ($cartData = $cartResult->fetch_assoc()) {
                        $i++;
                        $offerQry = "SELECT offer_percentage FROM tbl_offer WHERE product_id='" . $cartData['product_id'] . "' AND CURDATE() BETWEEN offer_fromdate AND offer_todate ORDER BY offer_id DESC LIMIT 1";
                        $offerRes = $Con->query($offerQry);
                        $offer = $offerRes && $offerRes->num_rows ? $offerRes->fetch_assoc() : null;
                        $hasOffer = $offer ? true : false;
                        $unitPrice = $hasOffer ? ( $cartData['product_price'] - ( $cartData['product_price'] * $offer['offer_percentage'] / 100 ) ) : $cartData['product_price'];
                        $itemTotal = $unitPrice * $cartData['cart_qty'];
                        $shopTotal += $itemTotal;
                    ?>
                    <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $cartData['product_name']; ?></td>
                        <td><img src="../Assets/Files/Product/photo/<?php echo $cartData['product_photo']; ?>" class="product-thumb" /></td>
                        <td>
                            <?php if($hasOffer){ ?>
                            <span class="original-price"><?php echo $cartData['product_price']; ?> ₹</span><br>
                            <b class="offer-price"><?php echo number_format($unitPrice,2); ?> ₹</b> <span class="offer-badge"><?php echo $offer['offer_percentage']; ?>% OFF</span>
                            <?php } else { ?>
                            <b><?php echo $cartData['product_price']; ?> ₹</b>
                            <?php } ?>
                        </td>
                        <td><?php echo $cartData['cart_qty']; ?></td>
                        <td><?php echo number_format($itemTotal, 2); ?> ₹</td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="subtotal-label"><strong>Your Subtotal:</strong></td>
                        <td class="subtotal-amount"><strong><?php echo round($shopTotal, 2); ?> ₹</strong></td>
                    </tr>
                </tfoot>
            </table>
            <div class="booking-footer">
                <strong>Order Status:</strong>
                <div class="status-section">
                    <?php
                    $status = $bookingData['booking_status'];
                    $statusText = "";
                    $actionButton = "";

                    if ($status == 1) {
                        $statusText = "Payment Pending";
                    } else if ($status == 2) {
                        $statusText = "Payment Completed";
                        $actionButton = '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=3" class="status-action-btn pack-btn">Pack Order</a>';
                    } else if ($status == 3) {
                        $statusText = "Order Packed";
                        $actionButton = '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=4" class="status-action-btn ship-btn">Ship Order</a>';
                    } else if ($status == 4) {
                        $statusText = "Order Shipped";
                        $actionButton = '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=5" class="status-action-btn delivery-btn">Out for Delivery</a>';
                    } else if ($status == 5) {
                        $statusText = "Out for Delivery";
                        $actionButton = '<a href="ViewBooking.php?booking_id=' . $bookingData['booking_id'] . '&status=6" class="status-action-btn delivered-btn">Mark as Delivered</a>';
                    } else if ($status == 6) {
                        $statusText = "Delivered";
                    } else {
                        $statusText = "Unknown Status";
                    }
                    echo '<span class="status-text status-' . $status . '">' . $statusText . '</span>';
                    echo $actionButton;
                    ?>
                </div>
            </div>
        </div>
    <?php
        }
    } else {
    ?>
        <div class="no-bookings-card">
            <p>No orders received yet.</p>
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
    }
    .status-text {
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 4px;
        color: #fff;
    }
    .status-1 { background-color: #ffc107; color: #212529; } /* Payment Pending */
    .status-2 { background-color: #17a2b8; } /* Payment Completed */
    .status-3 { background-color: #007bff; } /* Order Packed */
    .status-4 { background-color: #fd7e14; } /* Order Shipped */
    .status-5 { background-color: #6f42c1; } /* Out for Delivery */
    .status-6 { background-color: #28a745; } /* Delivered */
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
    .pack-btn { background-color: #007bff; }
    .ship-btn { background-color: #fd7e14; }
    .delivery-btn { background-color: #6f42c1; }
    .delivered-btn { background-color: #28a745; }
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
