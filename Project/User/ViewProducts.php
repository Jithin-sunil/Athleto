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
    <title>View Products</title>
    <style>
        .shop-page-section {
            padding: 60px 0;
            background-color: #f9f9f9;
        }
        .filter-sidebar {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.07);
            position: sticky;
            top: 20px;
        }
        .filter-widget {
            margin-bottom: 30px;
        }
        .filter-widget:last-child {
            margin-bottom: 0;
        }
        .filter-widget h4 {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        .filter-widget h4::after {
            content: '';
            width: 40px;
            height: 3px;
            background: #ff6f61;
            position: absolute;
            bottom: 0;
            left: 0;
        }
        .filter-widget input[type="text"],
        .filter-widget select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        .filter-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            align-items: center;
        }
        .filter-group .form-control {
            width: 100%;
        }
        .filter-group h4 {
            margin-bottom: 10px;
        }
        .filter-widget input[type="text"]:focus,
        .filter-widget select:focus {
            border-color: #ff6f61;
            box-shadow: 0 0 8px rgba(255, 111, 97, 0.2);
            outline: none;
        }
        .product-grid-container {
            position: relative;
            min-height: 400px; /* To prevent layout collapse while loading */
        }
        .product-grid-loader {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.85);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10;
            border-radius: 15px;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s, visibility 0.3s;
        }
        .product-grid-loader.active {
            opacity: 1;
            visibility: visible;
        }
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #ff6f61;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<section class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__text">
                    <h4>Shop</h4>
                    <div class="breadcrumb__links">
                        <a href="./HomePage.php">Home</a>
                        <span>Products</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="shop-page-section spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <div class="filter-widget">
                        <h4>Search</h4>
                        <input type="text" name="txt_search" id="txt_search" placeholder="Product name..." onkeyup="debouncedAjaxSearch()">
                    </div>
                    <div class="filter-widget">
                        <div class="filter-group">
                            <div>
                                <h4>Category</h4>
                                <select name="sel_category" id="sel_category" class="form-control" onchange="ajaxSearch()">
                                    <option value="">All</option>
                                    <?php
                                    $catQry = "SELECT * FROM tbl_category ORDER BY category_name";
                                    $catRes = $Con->query($catQry);
                                    while ($catData = $catRes->fetch_assoc()) {
                                        echo "<option value='" . $catData['category_id'] . "'>" . htmlspecialchars($catData['category_name']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div>
                                <h4>Brand</h4>
                                <select name="sel_brand" id="sel_brand" class="form-control" onchange="ajaxSearch()">
                                    <option value="">All</option>
                                    <?php
                                    $brandQry = "SELECT * FROM tbl_brand ORDER BY brand_name";
                                    $brandRes = $Con->query($brandQry);
                                    while ($brandData = $brandRes->fetch_assoc()) {
                                        echo "<option value='" . $brandData['brand_id'] . "'>" . htmlspecialchars($brandData['brand_name']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="product-grid-container">
                    <div class="product-grid-loader" id="product_loader">
                        <div class="spinner"></div>
                    </div>
                    <div id="product_list">
                        <!-- Products will be loaded here by AJAX -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
    function AddtoCart(pid) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxAddCart.php?pid=" + pid,
            success: function(result) {
                alert(result);
                // You can add a more sophisticated notification here
            }
        });
    }

    function SendRequest(pid) {
        var details = $("#details_" + pid).val();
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
                    $("#details_" + pid).val("");
                }
            }
        });
    }

    function debounce(func, delay) {
        let timeout;
        return function(...args) {
            const context = this;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), delay);
        };
    }

    function ajaxSearch() {
        $('#product_loader').addClass('active');
        var search = $("#txt_search").val();
        var category = $("#sel_category").val();
        var brand = $("#sel_brand").val();
        
        $.ajax({
            url: "../Assets/AjaxPages/AjaxSearchProduct.php",
            data: {
                search: search,
                category: category,
                brand: brand
            },
            success: function(response) {
                $("#product_list").html(response);
            },
            complete: function() {
                setTimeout(function() {
                    $('#product_loader').removeClass('active');
                }, 200);
            }
        });
    }

    const debouncedAjaxSearch = debounce(ajaxSearch, 300);

    $(document).ready(function() {
        ajaxSearch();
    });
</script>

</body>
</html>

<?php
include('Foot.php');
?>