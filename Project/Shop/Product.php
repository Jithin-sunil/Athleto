<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $description = $_POST['txt_description'];
    $price = $_POST['txt_price'];
    $category = $_POST['sel_category'];
    $brand = $_POST['sel_brand'];
    $shop_id = $_SESSION['sid'];
    $isCustomizable = isset($_POST['rad_customizable']) ? $_POST['rad_customizable'] : 0;
    $customOptions = $isCustomizable == 1 ? $_POST['txt_custom_options'] : '';

    $photo = $_FILES["file_photo"]["name"];
    $path = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path, "../Assets/Files/Product/Photo/" . $photo);

    $insQry = "INSERT INTO tbl_product(product_name, product_description, product_price, category_id, product_photo, shop_id, brand_id, product_iscustomizable, product_customizationoptions) 
               VALUES ('" . $name . "','" . $description . "','" . $price . "','" . $category . "','" . $photo . "','" . $shop_id . "','" . $brand . "', '" . $isCustomizable . "', '" . $customOptions . "')";

    if ($Con->query($insQry)) {
?>
        <script>
            alert("Product Added Successfully");
            window.location = "Product.php";
        </script>
    <?php
    }
}

if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_product WHERE product_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            alert("Product Deleted Successfully");
            window.location = "Product.php";
        </script>
<?php
    }
}
?>

<div class="product-page-container">
    <div class="product-add-card">
        <h3 class="product-add-title">Add New Product</h3>
        <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1" class="product-add-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="txt_name">Product Name</label>
                    <input type="text" name="txt_name" id="txt_name" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="txt_price">Price</label>
                    <input type="text" name="txt_price" id="txt_price" class="form-control" required pattern="[0-9]+(\.[0-9]{1,2})?" title="Enter a valid price" />
                </div>
            </div>
            <div class="form-group">
                <label for="txt_description">Description</label>
                <textarea name="txt_description" id="txt_description" class="form-control" cols="30" rows="4" required></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="sel_category">Category</label>
                    <select name="sel_category" id="sel_category" class="form-control" required>
                        <option value="">--Select Category--</option>
                        <?php
                        $selCatQry = "SELECT * FROM tbl_category";
                        $rowCat = $Con->query($selCatQry);
                        while ($dataCat = $rowCat->fetch_assoc()) {
                        ?>
                            <option value="<?php echo $dataCat['category_id'] ?>"><?php echo $dataCat['category_name'] ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="sel_brand">Brand</label>
                    <select name="sel_brand" id="sel_brand" class="form-control" required>
                        <option value="">--Select Brand--</option>
                        <?php
                        $selBrandQry = "SELECT * FROM tbl_brand";
                        $rowBrand = $Con->query($selBrandQry);
                        while ($dataBrand = $rowBrand->fetch_assoc()) {
                        ?>
                            <option value="<?php echo $dataBrand['brand_id'] ?>"><?php echo $dataBrand['brand_name'] ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="file_photo">Product Photo</label>
                <input type="file" name="file_photo" id="file_photo" class="form-control-file" required />
            </div>
            <div class="form-group">
                <label>Is this product customizable?</label>
                <div class="radio-group">
                    <input type="radio" name="rad_customizable" id="rad_yes" value="1" onclick="toggleCustomization(true)" /> <label for="rad_yes">Yes</label>
                    <input type="radio" name="rad_customizable" id="rad_no" value="0" onclick="toggleCustomization(false)" checked /> <label for="rad_no">No</label>
                </div>
            </div>
            <div class="form-group" id="custom_options_div" style="display: none;">
                <label for="txt_custom_options">Customizable Features (comma-separated)</label>
                <input type="text" name="txt_custom_options" id="txt_custom_options" class="form-control" placeholder="e.g., Name, Number, Color" />
            </div>
            <div class="form-actions">
                <input type="submit" name="btn_submit" id="btn_submit" value="Add Product" class="btn-submit" />
            </div>
        </form>
    </div>

    <div class="product-list-card">
        <h3 class="product-list-title">My Products</h3>
        <div class="table-responsive">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>SI.NO</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Photo</th>
                        <th>Customizable</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $selQry = "SELECT * FROM tbl_product p
                               INNER JOIN tbl_category c ON p.category_id=c.category_id 
                               INNER JOIN tbl_brand b ON p.brand_id=b.brand_id
                               WHERE p.shop_id='" . $_SESSION['sid'] . "'";
                    $i = 0;
                    $row = $Con->query($selQry);
                    if ($row->num_rows > 0) {
                        while ($data = $row->fetch_assoc()) {
                            $i++;
                    ?>
                    <tr>
                        <td><?php echo $i ?></td>
                        <td><?php echo $data['product_name'] ?></td>
                        <td><?php echo $data['product_price'] ?></td>
                        <td><?php echo $data['category_name'] ?></td>
                        <td><?php echo $data['brand_name'] ?></td>
                        <td><img src="../Assets/Files/Product/Photo/<?php echo $data['product_photo'] ?>" class="product-thumb" /></td>
                        <td><?php echo $data['product_iscustomizable'] == 1 ? 'Yes' : 'No'; ?></td>
                        <td>
                            <div class="action-links">
                                <a href="Stock.php?pid=<?php echo $data['product_id'] ?>" class="action-link link-stock">Manage Stock</a>
                                <a href="Gallery.php?pid=<?php echo $data['product_id'] ?>" class="action-link link-gallery">Manage Gallery</a>
                                <a href="Offer.php?pid=<?php echo $data['product_id'] ?>" class="action-link link-offer">Manage Offer</a>
                                <a href="Product.php?did=<?php echo $data['product_id'] ?>" class="action-link link-delete" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                    ?>
                    <tr>
                        <td colspan="8" class="no-data">No products found.</td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .product-page-container {
        padding: 40px 20px;
        background-color: #f5f5f5;
    }
    .product-add-card, .product-list-card {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin: 0 auto 30px;
        max-width: 900px;
    }
    .product-add-title, .product-list-title {
        text-align: center;
        font-size: 22px;
        font-weight: 700;
        color: #111;
        margin-bottom: 25px;
    }
    .product-add-form .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .product-add-form .form-group {
        margin-bottom: 20px;
    }
    .product-add-form .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #555;
    }
    .product-add-form .radio-group {
        display: flex;
        gap: 20px;
        align-items: center;
    }
    .product-add-form .radio-group label {
        margin-bottom: 0;
        font-weight: 500;
    }
    .product-add-form .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
    }
    .product-add-form .form-control-file {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        width: 100%;
    }
    .product-add-form .form-actions {
        text-align: center;
        margin-top: 10px;
    }
    .product-add-form .btn-submit {
        background-color: #ff6f61;
        color: #fff;
        padding: 12px 30px;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .product-add-form .btn-submit:hover {
        background-color: #e65a50;
    }
    .table-responsive {
        overflow-x: auto;
    }
    .product-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }
    .product-table th, .product-table td {
        border: 1px solid #e9e9e9;
        padding: 12px 15px;
        text-align: left;
        vertical-align: middle;
    }
    .product-table thead {
        background-color: #f8f9fa;
    }
    .product-table th {
        font-weight: 600;
        color: #333;
    }
    .product-thumb {
        width: 80px;
        height: auto;
        border-radius: 4px;
    }
    .action-links {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .action-link {
        padding: 5px 10px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 500;
        text-align: center;
        transition: all 0.3s;
        font-size: 13px;
    }
    .link-stock { background-color: #007bff; color: #fff; }
    .link-stock:hover { background-color: #0056b3; }
    .link-gallery { background-color: #28a745; color: #fff; }
    .link-gallery:hover { background-color: #1e7e34; }
    .link-offer { background-color: #ffc107; color: #212529; }
    .link-offer:hover { background-color: #d39e00; }
    .link-delete { background-color: #dc3545; color: #fff; }
    .link-delete:hover { background-color: #c82333; }
    .no-data {
        text-align: center;
        padding: 20px;
        color: #777;
    }
</style>

<?php
include("Foot.php");
?>
<script>
    function toggleCustomization(isCustom) {
        var customOptionsDiv = document.getElementById('custom_options_div');
        if (isCustom) {
            customOptionsDiv.style.display = 'block';
        } else {
            customOptionsDiv.style.display = 'none';
        }
    }
</script>
