<?php
include("../Assets/Connection/Connection.php");
session_start();

if (!isset($_GET['pid'])) {
    echo "Product Not Found";
    exit();
}

$pid = $_GET['pid'];

$selProduct = "SELECT * FROM tbl_product p 
                INNER JOIN tbl_brand b ON p.brand_id=b.brand_id 
                INNER JOIN tbl_category c ON c.category_id=p.category_id
                INNER JOIN tbl_shop sh ON p.shop_id=sh.shop_id
                INNER JOIN tbl_place pl ON sh.place_id=pl.place_id
                INNER JOIN tbl_district d ON pl.district_id=d.district_id
                WHERE p.product_id='" . $pid . "'";
$resProduct = $Con->query($selProduct);
if($resProduct->num_rows == 0){
    echo "Product Not Found";
    exit();
}
$dataProduct = $resProduct->fetch_assoc();

$selstock = "SELECT sum(stock_qty) as stock FROM tbl_stock WHERE product_id='" . $pid . "'";
$selcart = "SELECT sum(cart_qty) as cart_qty FROM tbl_cart WHERE product_id='" . $pid . "' AND cart_status > 0";
$stockRes = $Con->query($selstock)->fetch_assoc();
$cartRes = $Con->query($selcart)->fetch_assoc();

$totalStock = $stockRes['stock'] ?? 0;
$totalCart = $cartRes['cart_qty'] ?? 0;
$remaining = $totalStock - $totalCart;

// Average rating and count
$average_rating = 0;
$total_review = 0;
$rateQry = "SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE product_id = '" . $pid . "'";
$rateRow = $Con->query($rateQry)->fetch_assoc();
if($rateRow && $rateRow['count_rate']>0){
    $average_rating = $rateRow['avg_rate'];
    $total_review = $rateRow['count_rate'];
}

// Offer details
$offerQry = "SELECT offer_percentage FROM tbl_offer WHERE product_id='" . $pid . "' AND CURDATE() BETWEEN offer_fromdate AND offer_todate ORDER BY offer_id DESC LIMIT 1";
$offerRes = $Con->query($offerQry);
$offer = $offerRes && $offerRes->num_rows ? $offerRes->fetch_assoc() : null;
$hasOffer = (bool)$offer;
$discounted_price = $hasOffer ? ($dataProduct['product_price'] - ($dataProduct['product_price'] * $offer['offer_percentage'] / 100)) : $dataProduct['product_price'];


include('Head.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($dataProduct['product_name']); ?> - Product Details</title>
    <style>
        .product-view-section { padding: 40px 0; }
        .product-card { background: #fff; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden; }
        .product-gallery { padding: 20px; }
        .main-image-container { text-align: center; margin-bottom: 15px; }
        .main-image { max-width: 100%; height: auto; max-height: 450px; border-radius: 10px; }
        .thumbnail-slider .thumb-item { cursor: pointer; margin: 0 5px; }
        .thumbnail-slider .thumb-item img { width: 100%; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid transparent; transition: border-color 0.3s; }
        .thumbnail-slider .thumb-item:hover img, .thumbnail-slider .slick-current img { border-color: #ff6f61; }
        
        .product-details-content { padding: 30px; }
        .product-title { font-size: 32px; font-weight: 700; color: #333; margin-bottom: 15px; }
        .rating-summary { display: flex; align-items: center; margin-bottom: 20px; }
        .stars .fa { color: #ffc107; }
        .review-count { margin-left: 10px; color: #777; }

        .price-box { margin-bottom: 20px; }
        .current-price { font-size: 36px; font-weight: 700; color: #ff6f61; }
        .original-price { font-size: 20px; text-decoration: line-through; color: #999; margin-left: 10px; }
        .offer-badge { background: #ff6f61; color: #fff; padding: 5px 10px; border-radius: 5px; font-size: 14px; font-weight: 600; margin-left: 10px; }

        .product-description { color: #666; line-height: 1.7; margin-bottom: 25px; }
        
        .details-list { list-style: none; padding: 0; margin-bottom: 25px; }
        .details-list li { display: flex; margin-bottom: 12px; font-size: 16px; }
        .details-list li strong { color: #333; width: 120px; flex-shrink: 0; }
        .details-list li span { color: #666; }
        .stock-in { color: #28a745; font-weight: 600; }
        .stock-out { color: #dc3545; font-weight: 600; }

        .actions-box { display: flex; gap: 15px; margin-top: 20px; }
        .btn-action { flex-grow: 1; padding: 15px; font-size: 16px; font-weight: 600; border-radius: 8px; text-align: center; text-decoration: none; transition: all 0.3s; }
        .btn-add-to-cart { background: #ff6f61; color: #fff; border: 2px solid #ff6f61; }
        .btn-add-to-cart:hover { background: #e65a50; border-color: #e65a50; color:#fff; }
        .btn-disabled { background: #e9ecef; color: #6c757d; border-color: #ced4da; cursor: not-allowed; }

        .reviews-section { padding: 60px 0; }
        .reviews-container { max-width: 900px; margin: 0 auto; }
        .section-title { text-align: center; font-size: 28px; font-weight: 700; margin-bottom: 40px; }
        .review-card { background: #fff; border: 1px solid #eee; border-radius: 10px; padding: 25px; margin-bottom: 20px; }
        .review-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .review-user { font-weight: 600; color: #333; }
        .review-date { font-size: 14px; color: #888; }
        .review-body { color: #666; }
    </style>
</head>
<body>

<section class="product-view-section">
    <div class="container">
        <div class="product-card">
            <div class="row">
                <div class="col-lg-6">
                    <div class="product-gallery">
                        <div class="main-image-container">
                            <img src="../Assets/Files/Product/Photo/<?php echo rawurlencode($dataProduct['product_photo']); ?>" alt="Main Product Image" class="main-image" id="main_image">
                        </div>
                        <div class="thumbnail-slider">
                            <div class="thumb-item"><img src="../Assets/Files/Product/Photo/<?php echo rawurlencode($dataProduct['product_photo']); ?>" onclick="changeImage(this.src)"></div>
                            <?php
                            $selGallery = "SELECT * FROM tbl_gallery WHERE product_id='" . $pid . "'";
                            $resGallery = $Con->query($selGallery);
                            while ($dataGallery = $resGallery->fetch_assoc()) {
                            ?>
                            <div class="thumb-item"><img src="../Assets/Files/Product/Gallery/<?php echo rawurlencode($dataGallery['gallery_image']); ?>" onclick="changeImage(this.src)"></div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="product-details-content">
                        <h1 class="product-title"><?php echo htmlspecialchars($dataProduct['product_name']); ?></h1>
                        
                        <div class="rating-summary">
                            <span class="stars">
                                <?php
                                $full_stars = floor($average_rating);
                                for ($s = 1; $s <= 5; $s++) {
                                    echo '<i class="fa fa-star' . ($s <= $full_stars ? '' : '-o') . '"></i>';
                                }
                                ?>
                            </span>
                            <span class="review-count"><?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?></span>
                        </div>

                        <div class="price-box">
                            <span class="current-price">₹<?php echo number_format($discounted_price, 2); ?></span>
                            <?php if ($hasOffer): ?>
                            <span class="original-price">₹<?php echo number_format($dataProduct['product_price'], 2); ?></span>
                            <span class="offer-badge"><?php echo (int)$offer['offer_percentage']; ?>% OFF</span>
                            <?php endif; ?>
                        </div>

                        <p class="product-description"><?php echo nl2br(htmlspecialchars($dataProduct['product_description'])); ?></p>

                        <ul class="details-list">
                            <li><strong>Availability:</strong> <span class="<?php echo $remaining > 0 ? 'stock-in' : 'stock-out'; ?>"><?php echo $remaining > 0 ? 'In Stock (' . $remaining . ')' : 'Out of Stock'; ?></span></li>
                            <li><strong>Category:</strong> <span><?php echo htmlspecialchars($dataProduct['category_name']); ?></span></li>
                            <li><strong>Brand:</strong> <span><?php echo htmlspecialchars($dataProduct['brand_name']); ?></span></li>
                            <li><strong>Seller:</strong> <span><?php echo htmlspecialchars($dataProduct['shop_name']); ?></span></li>
                        </ul>

                        <div class="actions-box">
                            <a href="javascript:void(0)" onclick="AddtoCart(<?php echo $pid; ?>)" class="btn-action btn-add-to-cart <?php if($remaining <= 0) echo 'btn-disabled'; ?>">Add to Cart</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="reviews-section">
    <div class="reviews-container">
        <h2 class="section-title">Ratings & Reviews</h2>
        <?php
        $selRating = "SELECT * FROM tbl_rating r INNER JOIN tbl_user u ON r.user_id=u.user_id WHERE r.product_id='" . $pid . "' ORDER BY rating_datetime DESC";
        $resRating = $Con->query($selRating);
        if ($resRating->num_rows > 0) {
            while ($dataRating = $resRating->fetch_assoc()) {
        ?>
        <div class="review-card">
            <div class="review-header">
                <span class="review-user"><?php echo htmlspecialchars($dataRating['user_name']); ?></span>
                <span class="review-date"><?php echo date("M d, Y", strtotime($dataRating['rating_datetime'])); ?></span>
            </div>
            <div class="rating-summary">
                <span class="stars">
                    <?php for ($s = 1; $s <= 5; $s++) { echo '<i class="fa fa-star' . ($s <= $dataRating['rating_data'] ? '' : '-o') . '"></i>'; } ?>
                </span>
            </div>
            <p class="review-body"><?php echo nl2br(htmlspecialchars($dataRating['rating_content'])); ?></p>
        </div>
        <?php
            }
        } else {
            echo "<p style='text-align:center; color:#888;'>No reviews yet for this product.</p>";
        }
        ?>
    </div>
</section>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
    // Slick slider for thumbnails
    $(document).ready(function(){
        $('.thumbnail-slider').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            arrows: true,
            dots: false,
            focusOnSelect: true,
            responsive: [
                { breakpoint: 992, settings: { slidesToShow: 4 } },
                { breakpoint: 768, settings: { slidesToShow: 3 } },
                { breakpoint: 576, settings: { slidesToShow: 2 } }
            ]
        });
    });

    function changeImage(src) {
        document.getElementById('main_image').src = src;
    }

    function AddtoCart(pid) {
        if (<?php echo $remaining; ?> <= 0) {
            alert("This product is out of stock.");
            return;
        }
        $.ajax({
            url: "../Assets/AjaxPages/AjaxAddCart.php?pid=" + pid,
            success: function(result) {
                alert(result);
                // Optionally, update cart icon/count here
            }
        });
    }
</script>

<?php
include('Foot.php');
?>