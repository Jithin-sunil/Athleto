<?php
include("../Connection/Connection.php");
session_start();

$selQry = "SELECT *
           FROM tbl_product p 
           INNER JOIN tbl_brand b ON p.brand_id=b.brand_id 
           INNER JOIN tbl_category c ON c.category_id=p.category_id
           WHERE 1=1";

if (!empty($_GET['search'])) {
    $selQry .= " AND p.product_name LIKE '%" . $Con->real_escape_string($_GET['search']) . "%'";
}
if (!empty($_GET['category'])) {
    $selQry .= " AND c.category_id = '" . $Con->real_escape_string($_GET['category']) . "'";
}
if (!empty($_GET['brand'])) {
    $selQry .= " AND p.brand_id = '" . $Con->real_escape_string($_GET['brand']) . "'";
}

$selQry .= " ORDER BY p.product_name";

$ro = $Con->query($selQry);

if ($ro->num_rows > 0) {
?>
<div class="row">
    <?php
    while ($data = $ro->fetch_assoc()) {
        // Stock Calculation
        $stockQry = "SELECT COALESCE(SUM(stock_qty), 0) as stock FROM tbl_stock WHERE product_id='" . $data["product_id"] . "'";
        $cartQry = "SELECT COALESCE(SUM(cart_qty), 0) as cart_qty FROM tbl_cart WHERE product_id='" . $data["product_id"] . "' AND cart_status > 0";
        $stockRes = $Con->query($stockQry)->fetch_assoc();
        $cartRes = $Con->query($cartQry)->fetch_assoc();
        $remaining = $stockRes['stock'] - $cartRes['cart_qty'];

        // Offer Calculation
        $offerQry = "SELECT offer_percentage FROM tbl_offer WHERE product_id='" . $data["product_id"] . "' AND CURDATE() BETWEEN offer_fromdate AND offer_todate ORDER BY offer_id DESC LIMIT 1";
        $offerRes = $Con->query($offerQry);
        $offer = $offerRes->num_rows > 0 ? $offerRes->fetch_assoc() : null;
        $hasOffer = (bool)$offer;
        $discounted_price = $hasOffer ? ($data['product_price'] - ($data['product_price'] * $offer['offer_percentage'] / 100)) : $data['product_price'];

        // Rating Calculation
        $rateQry = "SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE product_id = '" . $data["product_id"] . "'";
        $rateRow = $Con->query($rateQry)->fetch_assoc();
        $average_rating = $rateRow['avg_rate'] ?? 0;
        $total_review = $rateRow['count_rate'] ?? 0;
    ?>
    <div class="col-lg-4 col-md-6 col-sm-6">
        <div class="product-card">
            <div class="product-image">
                <a href="ViewMore.php?pid=<?php echo $data['product_id'] ?>">
                    <img src="../Assets/Files/Product/Photo/<?php echo rawurlencode($data['product_photo']); ?>" alt="<?php echo htmlspecialchars($data['product_name']); ?>">
                </a>
                <?php if($hasOffer): ?>
                    <div class="offer-badge"><?php echo (int)$offer['offer_percentage']; ?>% OFF</div>
                <?php endif; ?>
            </div>
            <div class="product-content">
                <h3 class="product-title"><a href="ViewMore.php?pid=<?php echo $data['product_id'] ?>"><?php echo htmlspecialchars($data['product_name']); ?></a></h3>
                <div class="product-rating">
                    <?php for ($s = 1; $s <= 5; $s++) { echo '<i class="fa fa-star' . ($s <= floor($average_rating) ? '' : '-o') . '"></i>'; } ?>
                    <span>(<?php echo $total_review; ?>)</span>
                </div>
                <div class="product-price">
                    <span class="current-price">₹<?php echo number_format($discounted_price, 2); ?></span>
                    <?php if($hasOffer): ?>
                    <span class="original-price">₹<?php echo number_format($data['product_price'], 2); ?></span>
                    <?php endif; ?>
                </div>
                <button onclick="AddtoCart(<?php echo $data['product_id'] ?>)" class="btn-add-cart <?php if($remaining <= 0) echo 'disabled'; ?>" <?php if($remaining <= 0) echo 'disabled'; ?>>
                    <?php echo ($remaining > 0) ? 'Add to Cart' : 'Out of Stock'; ?>
                </button>
                <?php if ($data['product_iscustomizable'] == 1): ?>
                <div class="customization-section">
                    <p class="customization-options">Customization Options: <?php echo htmlspecialchars($data['product_customizationoptions']); ?></p>
                    <textarea id="details_<?php echo $data['product_id']; ?>" placeholder="Enter your customization details..." rows="3" style="display: none;"></textarea>
                    <button id="btn_<?php echo $data['product_id']; ?>" onclick="toggleDetails(<?php echo $data['product_id']; ?>)" class="btn-send-request">Send Request</button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php } ?>
</div>
<?php
} else {
    echo "<div class='row'><div class='col-lg-12'><div class='no-products-found'><h4 class='no-products-title'>No Products Found</h4><p>Try adjusting your search or filter criteria.</p></div></div></div>";
}
?>
<script>
function toggleDetails(pid) {
    var textarea = $("#details_" + pid);
    var btn = $("#btn_" + pid);
    if (textarea.is(':visible')) {
        // Submit the request
        var details = textarea.val();
        if (!details.trim()) {
            alert("Please enter your customization details.");
            return;
        }
        $.ajax({
            url: "../Assets/AjaxPages/AjaxSendCustomization.php",
            type: "POST",
            data: {
                pid: pid,
                details: details
            },
            success: function(result) {
                alert(result);
                if (result.includes("successfully")) {
                    textarea.val("");
                    textarea.hide();
                    btn.text("Send Request");
                }
            }
        });
    } else {
        // Show the textarea
        textarea.show();
        btn.text("Submit Request");
    }
}
</script>
<style>
    .product-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        margin-bottom: 30px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.12);
    }
    .product-image {
        position: relative;
        overflow: hidden;
    }
    .product-image a {
        display: block;
    }
    .product-image img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .product-card:hover .product-image img {
        transform: scale(1.05);
    }
    .offer-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: #ff6f61;
        color: #fff;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 600;
    }
    .product-content {
        padding: 20px;
        text-align: center;
    }
    .product-title {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
        height: 44px; /* Two lines of text */
        overflow: hidden;
    }
    .product-title a {
        color: #333;
        text-decoration: none;
        transition: color 0.3s;
    }
    .product-title a:hover {
        color: #ff6f61;
    }
    .product-rating {
        margin-bottom: 10px;
        color: #ffc107;
    }
    .product-rating span {
        color: #888;
        font-size: 13px;
        margin-left: 5px;
    }
    .product-price {
        margin-bottom: 15px;
    }
    .current-price {
        font-size: 20px;
        font-weight: 700;
        color: #333;
    }
    .original-price {
        font-size: 15px;
        color: #999;
        text-decoration: line-through;
        margin-left: 8px;
    }
    .btn-add-cart {
        width: 100%;
        padding: 12px;
        background: #ff6f61;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
        margin-bottom: 10px;
    }
    .btn-add-cart:hover {
        background: #e65a50;
    }
    .btn-add-cart.disabled {
        background: #ccc;
        cursor: not-allowed;
    }
    .customization-section {
        margin-top: 15px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }
    .customization-options {
        font-size: 14px;
        color: #666;
        margin-bottom: 10px;
        font-style: italic;
    }
    .customization-section textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        margin-bottom: 10px;
        resize: vertical;
        font-size: 14px;
    }
    .btn-send-request {
        width: 100%;
        padding: 12px;
        background: #007bff;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
    }
    .btn-send-request:hover {
        background: #0056b3;
    }
    .no-products-found {
        text-align: center;
        padding: 80px 20px;
        background: #fff;
        border-radius: 15px;
    }
    .no-products-title {
        font-weight: 600;
        color: #555;
    }
</style>