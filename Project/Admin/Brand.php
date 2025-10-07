<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$brandName = "";
$brandId = "";

// Insert / Update
if (isset($_POST['btn_submit'])) {
    $brand = $_POST['txt_brand'];
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_brand SET brand_name='" . $brand . "' WHERE brand_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
            echo "<script>alert('Brand Updated Successfully');window.location='Brand.php';</script>";
        }
    } else {
        $inQry = "INSERT INTO tbl_brand(brand_name) VALUES ('" . $brand . "')";
        if ($Con->query($inQry)) {
            echo "<script>alert('Brand Inserted Successfully');window.location='Brand.php';</script>";
        }
    }
}

// Delete
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_brand WHERE brand_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Brand Deleted');window.location='Brand.php';</script>";
    }
}

// Edit - Fetch data
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_brand WHERE brand_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $brandName = $data['brand_name'];
    $brandId = $data['brand_id'];
}
?>

<!-- Page Content Start -->
<div class="container py-5">

    <!-- Brand Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0"><i class="fas fa-tags me-2"></i>Brand Management</h4>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="txt_hidden" value="<?php echo $brandId; ?>" />
                <div class="mb-3">
                    <label for="txt_brand" class="form-label">Brand Name</label>
                    <input type="text" class="form-control" name="txt_brand" id="txt_brand" value="<?php echo $brandName; ?>" 
                           required placeholder="Enter Brand Name"
                           pattern="^[A-Z][a-zA-Z\s]*$"
                           title="Only alphabets allowed. First letter must be capital." />
                </div>
                <div class="text-center">
                    <button type="submit" name="btn_submit" class="btn btn-success me-2">
                        <i class="fas fa-check"></i> Submit
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-refresh"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Brand List -->
    <div class="card shadow-sm">
        <div class="card-header  text-white">
            <h4 class="mb-0"><i class="fas fa-list me-2"></i>Brand List</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:80px;">SI NO</th>
                            <th>Brand Name</th>
                            <th style="width:150px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 0;
                        $selQry = "SELECT * FROM tbl_brand ORDER BY brand_name ASC";
                        $res = $Con->query($selQry);
                        if ($res->num_rows > 0) {
                            while ($data = $res->fetch_assoc()) {
                                $i++;
                        ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $data['brand_name']; ?></td>
                            <td>
                                <a href="Brand.php?did=<?php echo $data['brand_id']; ?>" 
                                   class="btn btn-danger btn-sm me-1"
                                   onclick="return confirm('Are you sure you want to delete this brand?');">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                                <a href="Brand.php?eid=<?php echo $data['brand_id']; ?>" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                        ?>
                        <tr>
                            <td colspan="3" class="text-muted">No Brands Found</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Page Content End -->

<?php include("Footer.php"); ?>
