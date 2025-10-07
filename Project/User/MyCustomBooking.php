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
    <title>My Custom Bookings</title>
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
        .custom-details {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #555;
            white-space: pre-wrap;
        }
        .pending-approval {
            text-align: center;
            padding: 20px;
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            color: #856404;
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
        .btn-pay {
            background: #28a745;
        }
        .btn-pay:hover {
            background: #218838;
        }
        .rejected-status {
            text-align: center;
            padding: 20px;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            color: #721c24;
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
            <h2>My Custom Bookings</h2>
        </div>

        <?php
        $selCustoms = "SELECT * FROM tbl_customization WHERE user_id = '" . $_SESSION['uid'] . "' AND customization_status >= -1 ORDER BY customization_id DESC";
        $customResult = $Con->query($selCustoms);

        if ($customResult->num_rows > 0) {
            while ($customData = $customResult->fetch_assoc()) {
                $custom_status = $customData['customization_status'];
                // Fetch product details
                $prodQry = "SELECT * FROM tbl_product WHERE product_id = '" . $customData['product_id'] . "'";
                $prodRes = $Con->query($prodQry);
                $productData = $prodRes->fetch_assoc();
        ?>
        <div class="booking-card">
            <div class="booking-header">
                <div class="booking-header-info">
                    <span class="booking-id">Custom ID: #<?php echo $customData['customization_id']; ?></span>
                    <span class="booking-date">Requested on: <?php echo date("M d, Y", strtotime($customData['customization_date'])); ?></span>
                </div>
                <div class="booking-total">
                    <span class="total-label">Amount</span>
                    <span class="total-amount">₹<?php echo number_format($customData['customization_amount'], 2); ?></span>
                </div>
            </div>
            <div class="booking-body">
                <?php if ($custom_status == -1): ?>
                    <div class="rejected-status">
                        <strong>Request Rejected</strong>
                    </div>
                <?php elseif ($custom_status == 0): ?>
                    <div class="pending-approval">
                        <strong>Pending Approval</strong><br>
                        Waiting for shop to accept the request.
                    </div>
                <?php endif; ?>

                <div class="order-status-tracker">
                    <div class="status-step <?php if($custom_status >=1) echo 'completed'; ?>">
                        <div class="icon"><i class="fa fa-handshake-o"></i></div>
                        <div class="label">Accepted</div>
                    </div>
                    <div class="status-step <?php if($custom_status >=2) echo 'completed'; ?>">
                        <div class="icon"><i class="fa fa-credit-card"></i></div>
                        <div class="label">Paid</div>
                    </div>
                    <div class="status-step <?php if($custom_status >=3) echo 'completed'; ?>">
                        <div class="icon"><i class="fa fa-cogs"></i></div>
                        <div class="label">Processing</div>
                    </div>
                    <div class="status-step <?php if($custom_status >=4) echo 'completed'; ?>">
                        <div class="icon"><i class="fa fa-truck"></i></div>
                        <div class="label">Delivered</div>
                    </div>
                    <div class="status-step <?php if($custom_status >=5) echo 'completed'; ?>">
                        <div class="icon"><i class="fa fa-check-circle"></i></div>
                        <div class="label">Completed</div>
                    </div>
                </div>

                <div class="custom-details">
                    <strong>Customization Details:</strong><br>
                    <?php echo htmlspecialchars($customData['customization_details']); ?>
                </div>

                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="product-info">
                                    <img src="../Assets/Files/Product/Photo/<?php echo $productData['product_photo']; ?>" alt="<?php echo $productData['product_name']; ?>">
                                    <span><?php echo $productData['product_name']; ?></span>
                                </div>
                            </td>
                            <td class="price-details">
                                <span>₹<?php echo number_format($customData['customization_amount'], 2); ?></span>
                            </td>
                            <td>₹<?php echo number_format($customData['customization_amount'], 2); ?></td>
                            <td>
                                <?php if ($custom_status == 5): ?>
                                    <a href="Rating.php?pid=<?php echo $customData['product_id'] ?>" class="btn-action btn-secondary">Rate</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <?php if ($custom_status == 1): ?>
                <div style="text-align: right;">
                    <button onclick="window.location='CPayment.php?cid=<?php echo $customData['customization_id']?>'" class="btn-action btn-pay">Pay Now</button>
                </div>
                <?php endif; ?>
            </div>
            <!-- <div class="booking-footer">
                <a href="#" class="btn-action">View Details</a>
            </div> -->
        </div>
        <?php
            }
        } else {
        ?>
            <div class="no-bookings">
                <h3>You have no custom bookings yet.</h3>
                <p>Send a customization request to see it here.</p>
                <a href="ViewProducts.php" class="btn-action">View Products</a>
            </div>
        <?php
        }
        ?>
    </div>
</section>



</body>
</html>

<?php include('Foot.php'); ?>