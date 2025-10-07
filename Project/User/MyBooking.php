<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <style>
        .bookings-section {
            padding: 60px 0;
            background-color: #f9f9f9;
        }
        .bookings-container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 15px;
        }
        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .section-header h2 {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            position: relative;
            padding-bottom: 15px;
        }
        .section-header h2::after {
            content: '';
            width: 60px;
            height: 4px;
            background: #ff6f61;
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }
        .booking-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            overflow: hidden;
        }
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            background-color: #fafafa;
            border-bottom: 1px solid #eee;
        }
        .booking-header-info span {
            display: block;
            color: #555;
        }
        .booking-id {
            font-weight: 600;
            font-size: 18px;
            color: #333;
        }
        .booking-date {
            font-size: 14px;
        }
        .booking-total {
            text-align: right;
        }
        .total-label {
            font-size: 14px;
            color: #555;
        }
        .total-amount {
            font-size: 20px;
            font-weight: 700;
            color: #ff6f61;
        }
        .booking-body {
            padding: 25px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table th, .items-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .items-table th {
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }
        .items-table td {
            color: #666;
            vertical-align: middle;
        }
        .product-info {
            display: flex;
            align-items: center;
        }
        .product-info img {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            margin-right: 15px;
        }
        .price-details .original-price {
            text-decoration: line-through;
            color: #999;
            font-size: 13px;
        }
        .price-details .offer-price {
            font-weight: 600;
            color: #28a745;
        }
        .order-status-tracker {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            padding: 0 10px;
        }
        .status-step {
            text-align: center;
            position: relative;
            flex: 1;
        }
        .status-step .icon {
            width: 40px;
            height: 40px;
            background: #e0e0e0;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
            transition: background 0.3s;
        }
        .status-step .label {
            margin-top: 8px;
            font-size: 12px;
            color: #888;
        }
        .status-step.completed .icon {
            background: #ff6f61;
        }
        .status-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 20px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #e0e0e0;
            transform: translateX(15px);
            z-index: -1;
        }
        .status-step.completed:not(:last-child)::after {
            background: #ff6f61;
        }
        .booking-footer {
            padding: 15px 25px;
            background: #fafafa;
            text-align: right;
        }
        .btn-action {
            background: #ff6f61;
            color: #fff;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
            margin-left: 10px;
        }
        .btn-action:hover {
            background: #e65a50;
            color:#fff;
        }
        .btn-secondary {
            background: #eee;
            color: #555;
        }
        .btn-secondary:hover {
            background: #ddd;
            color: #333;
        }
        .no-bookings {
            text-align: center;
            padding: 50px;
            background: #fff;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<section class="bookings-section">
    <div class="bookings-container">
        <div class="section-header">
            <h2>My Bookings</h2>
        </div>

        <?php
        $selBookings = "SELECT * FROM tbl_booking WHERE user_id = '" . $_SESSION['uid'] . "' AND booking_status > 0 ORDER BY booking_id DESC";
        $bookingResult = $Con->query($selBookings);

        if ($bookingResult->num_rows > 0) {
            while ($bookingData = $bookingResult->fetch_assoc()) {
                $booking_status = $bookingData['booking_status'];
        ?>
        <div class="booking-card">
            <div class="booking-header">
                <div class="booking-header-info">
                    <span class="booking-id">Booking ID: #<?php echo $bookingData['booking_id']; ?></span>
                    <span class="booking-date">Placed on: <?php echo date("M d, Y", strtotime($bookingData['booking_date'])); ?></span>
                </div>
                <div class="booking-total">
                    <span class="total-label">Grand Total</span>
                    <span class="total-amount">₹<?php echo number_format($bookingData['booking_amount'], 2); ?></span>
                </div>
            </div>
            <div class="booking-body">
                <div class="order-status-tracker">
                    <div class="status-step <?php if($booking_status >= 2) echo 'completed'; ?>">
                        <div class="icon"><i class="fa fa-check"></i></div>
                        <div class="label">Paid</div>
                    </div>
                    <div class="status-step <?php if($booking_status >= 3) echo 'completed'; ?>">
                        <div class="icon"><i class="fa fa-box"></i></div>
                        <div class="label">Packed</div>
                    </div>
                    <div class="status-step <?php if($booking_status >= 4) echo 'completed'; ?>">
                        <div class="icon"><i class="fa fa-truck"></i></div>
                        <div class="label">Shipped</div>
                    </div>
                    <div class="status-step <?php if($booking_status >= 6) echo 'completed'; ?>">
                        <div class="icon"><i class="fa fa-home"></i></div>
                        <div class="label">Delivered</div>
                    </div>
                </div>

                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $selCartItems = "SELECT * FROM tbl_cart c 
                                    INNER JOIN tbl_product p ON p.product_id = c.product_id 
                                    WHERE c.booking_id = '" . $bookingData['booking_id'] . "'";
                    $cartResult = $Con->query($selCartItems);
                    while ($cartData = $cartResult->fetch_assoc()) {
                        $offerQry = "SELECT offer_percentage FROM tbl_offer WHERE product_id='" . $cartData['product_id'] . "' AND CURDATE() BETWEEN offer_fromdate AND offer_todate ORDER BY offer_id DESC LIMIT 1";
                        $offerRes = $Con->query($offerQry);
                        $offer = $offerRes->num_rows > 0 ? $offerRes->fetch_assoc() : null;
                        $hasOffer = (bool)$offer;
                        $unitPrice = $hasOffer ? ($cartData['product_price'] - ($cartData['product_price'] * $offer['offer_percentage'] / 100)) : $cartData['product_price'];
                        $itemTotal = $unitPrice * $cartData['cart_qty'];
                    ?>
                        <tr>
                            <td>
                                <div class="product-info">
                                    <img src="../Assets/Files/Product/Photo/<?php echo $cartData['product_photo']; ?>" alt="<?php echo $cartData['product_name']; ?>">
                                    <span><?php echo $cartData['product_name']; ?></span>
                                </div>
                            </td>
                            <td class="price-details">
                                <?php if($hasOffer): ?>
                                <span class="original-price">₹<?php echo $cartData['product_price']; ?></span><br>
                                <span class="offer-price">₹<?php echo number_format($unitPrice, 2); ?></span>
                                <?php else: ?>
                                <span>₹<?php echo $cartData['product_price']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $cartData['cart_qty']; ?></td>
                            <td>₹<?php echo number_format($itemTotal, 2); ?></td>
                            <td>
                                <?php if ($booking_status == 6): ?>
                                    <a href="Rating.php?pid=<?php echo $cartData['product_id'] ?>" class="btn-action btn-secondary">Rate</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="booking-footer">
                <a href="Invoice.php?bid=<?php echo $bookingData['booking_id']?>" class="btn-action">View Invoice</a>
            </div>
        </div>
        <?php
            }
        } else {
        ?>
            <div class="no-bookings">
                <h3>You have no bookings yet.</h3>
                <p>Start shopping to see your orders here.</p>
                <a href="ViewProducts.php" class="btn-action">Go Shopping</a>
            </div>
        <?php
        }
        ?>
    </div>
</section>

</body>
</html>

<?php include('Foot.php'); ?>