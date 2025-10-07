<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

if (isset($_POST["btn_add"])) {
    $photo = $_FILES["file_photo"]["name"];
    $path = $_FILES["file_photo"]["tmp_name"];
    move_uploaded_file($path, "../Assets/Files/Product/Gallery/" . $photo);

    $insQry = "INSERT INTO tbl_gallery(gallery_image, product_id) VALUES ('" . $photo . "','" . $_GET["pid"] . "')";
    if ($Con->query($insQry)) {
?>
        <script>
            alert('Image Added to Gallery');
            window.location = 'Gallery.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
    <?php
    }
}

if (isset($_GET["did"])) {
    $delQry = "DELETE FROM tbl_gallery WHERE gallery_id='" . $_GET["did"] . "'";
    if ($Con->query($delQry)) {
    ?>
        <script>
            alert('Image Removed from Gallery');
            window.location = 'Gallery.php?pid=<?php echo $_GET["pid"]; ?>';
        </script>
<?php
    }
}
?>

<div class="gallery-container">
    <div class="gallery-card">
        <h3 class="gallery-title">Manage Product Gallery</h3>
        <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data" class="gallery-form">
            <div class="form-group">
                <label for="file_photo">Upload Image</label>
                <input type="file" name="file_photo" id="file_photo" class="form-control-file" required />
            </div>
            <div class="form-actions">
                <input type="submit" name="btn_add" id="btn_add" value="Add Image" class="btn-submit" />
            </div>
        </form>
    </div>

    <div class="gallery-list-card">
        <h3 class="gallery-list-title">Product Images</h3>
        <table class="gallery-table">
            <thead>
                <tr>
                    <th>Sl no</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 0;
                $selQry = "SELECT * FROM tbl_gallery WHERE product_id='" . $_GET["pid"] . "'";
                $res = $Con->query($selQry);
                if ($res->num_rows > 0) {
                    while ($row = $res->fetch_assoc()) {
                        $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><img src="../Assets/Files/Product/Gallery/<?php echo $row["gallery_image"]; ?>" class="gallery-thumb" /></td>
                    <td><a href="Gallery.php?did=<?php echo $row["gallery_id"]; ?>&pid=<?php echo $_GET["pid"]; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this image?');">Delete</a></td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="3" class="no-data">No Images Found in Gallery</td>
                </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    .gallery-container {
        padding: 40px 20px;
        background-color: #f5f5f5;
    }
    .gallery-card, .gallery-list-card {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin: 0 auto 30px;
        max-width: 800px;
    }
    .gallery-title, .gallery-list-title {
        text-align: center;
        font-size: 22px;
        font-weight: 700;
        color: #111;
        margin-bottom: 25px;
    }
    .gallery-form .form-group {
        margin-bottom: 20px;
    }
    .gallery-form .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #555;
    }
    .gallery-form .form-control-file {
        display: block;
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    .gallery-form .form-actions {
        text-align: center;
        margin-top: 20px;
    }
    .gallery-form .btn-submit {
        background-color: #ff6f61;
        color: #fff;
        padding: 10px 25px;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .gallery-form .btn-submit:hover {
        background-color: #e65a50;
    }
    .gallery-table {
        width: 100%;
        border-collapse: collapse;
    }
    .gallery-table th, .gallery-table td {
        border: 1px solid #e9e9e9;
        padding: 12px 15px;
        text-align: center;
        vertical-align: middle;
    }
    .gallery-table thead {
        background-color: #f8f9fa;
    }
    .gallery-table th {
        font-weight: 600;
        color: #333;
    }
    .gallery-thumb {
        width: 100px;
        height: auto;
        border-radius: 4px;
    }
    .btn-delete {
        color: #fff;
        background-color: #dc3545;
        padding: 8px 15px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.3s;
    }
    .btn-delete:hover {
        background-color: #c82333;
        color: #fff;
    }
    .no-data {
        text-align: center;
        padding: 20px;
        color: #777;
    }
</style>

<?php
include("Foot.php");
?>
