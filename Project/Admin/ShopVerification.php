<?php
include("../Assets/Connection/Connection.php");
session_start();

// ✅ Accept Shop
if (isset($_GET['aid'])) {
    $shop_id = $_GET['aid'];
    $upQry = "UPDATE tbl_shop SET shop_status=1 WHERE shop_id='" . $shop_id . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Shop Verified Successfully");
            window.location = "ShopVerification.php";
        </script>
        <?php
    }
}

// ❌ Reject Shop
if (isset($_GET['rid'])) {
    $shop_id = $_GET['rid'];
    $upQry = "UPDATE tbl_shop SET shop_status=2 WHERE shop_id='" . $shop_id . "'";
    if ($Con->query($upQry)) {
        ?>
        <script>
            alert("Shop Rejected Successfully");
            window.location = "ShopVerification.php";
        </script>
        <?php
    }
}

include('Header.php');
?>

<!-- ✅ Page Content -->
<div class="container-fluid py-5">
    <div class="container">

        <!-- 🟡 Pending Shops -->
        <div class="card shadow mb-4">
            <div class="card-header bg-warning text-white">
                <h4 class="mb-0"><i class="fas fa-clock me-2"></i> Pending Shop Verifications</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>SI.NO</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>District</th>
                                <th>Place</th>
                                <th>Logo</th>
                                <th>Proof</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $selQry = "SELECT * FROM tbl_shop s 
                                       INNER JOIN tbl_place p ON s.place_id=p.place_id 
                                       INNER JOIN tbl_district d ON p.district_id=d.district_id 
                                       WHERE s.shop_status=0 ORDER BY s.shop_id DESC";
                            $result = $Con->query($selQry);
                            $i = 0;

                            if ($result->num_rows > 0) {
                                while ($data = $result->fetch_assoc()) {
                                    $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $data['shop_name']; ?></td>
                                        <td><?php echo $data['shop_email']; ?></td>
                                        <td><?php echo $data['shop_contact']; ?></td>
                                        <td><?php echo $data['shop_address']; ?></td>
                                        <td><?php echo $data['district_name']; ?></td>
                                        <td><?php echo $data['place_name']; ?></td>
                                        <td><img src="../Assets/Files/Shop/Logo/<?php echo $data['shop_logo']; ?>" class="img-thumbnail" width="70"></td>
                                        <td><img src="../Assets/Files/Shop/Proof/<?php echo $data['shop_proof']; ?>" class="img-thumbnail" width="70"></td>
                                        <td>
                                            <a href="ShopVerification.php?aid=<?php echo $data['shop_id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Are you sure you want to accept this shop?');">
                                                <i class="fas fa-check"></i> Accept
                                            </a>
                                            <a href="ShopVerification.php?rid=<?php echo $data['shop_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to reject this shop?');">
                                                <i class="fas fa-times"></i> Reject
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='10' class='text-muted'>No Pending Shops Found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ✅ Accepted Shops -->
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-check-circle me-2"></i> Accepted Shops</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>SI.NO</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>District</th>
                                <th>Place</th>
                                <th>Logo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $selQryAccepted = "SELECT * FROM tbl_shop s 
                                               INNER JOIN tbl_place p ON s.place_id=p.place_id 
                                               INNER JOIN tbl_district d ON p.district_id=d.district_id 
                                               WHERE s.shop_status=1 ORDER BY s.shop_id DESC";
                            $resultAccepted = $Con->query($selQryAccepted);
                            $j = 0;

                            if ($resultAccepted->num_rows > 0) {
                                while ($dataAccepted = $resultAccepted->fetch_assoc()) {
                                    $j++;
                                    ?>
                                    <tr>
                                        <td><?php echo $j; ?></td>
                                        <td><?php echo $dataAccepted['shop_name']; ?></td>
                                        <td><?php echo $dataAccepted['shop_email']; ?></td>
                                        <td><?php echo $dataAccepted['shop_contact']; ?></td>
                                        <td><?php echo $dataAccepted['shop_address']; ?></td>
                                        <td><?php echo $dataAccepted['district_name']; ?></td>
                                        <td><?php echo $dataAccepted['place_name']; ?></td>
                                        <td><img src="../Assets/Files/Shop/Logo/<?php echo $dataAccepted['shop_logo']; ?>" class="img-thumbnail" width="70"></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-muted'>No Accepted Shops Found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ❌ Rejected Shops -->
        <div class="card shadow mb-5">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0"><i class="fas fa-times-circle me-2"></i> Rejected Shops</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>SI.NO</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>District</th>
                                <th>Place</th>
                                <th>Logo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $selQryRejected = "SELECT * FROM tbl_shop s 
                                               INNER JOIN tbl_place p ON s.place_id=p.place_id 
                                               INNER JOIN tbl_district d ON p.district_id=d.district_id 
                                               WHERE s.shop_status=2 ORDER BY s.shop_id DESC";
                            $resultRejected = $Con->query($selQryRejected);
                            $k = 0;

                            if ($resultRejected->num_rows > 0) {
                                while ($dataRejected = $resultRejected->fetch_assoc()) {
                                    $k++;
                                    ?>
                                    <tr>
                                        <td><?php echo $k; ?></td>
                                        <td><?php echo $dataRejected['shop_name']; ?></td>
                                        <td><?php echo $dataRejected['shop_email']; ?></td>
                                        <td><?php echo $dataRejected['shop_contact']; ?></td>
                                        <td><?php echo $dataRejected['shop_address']; ?></td>
                                        <td><?php echo $dataRejected['district_name']; ?></td>
                                        <td><?php echo $dataRejected['place_name']; ?></td>
                                        <td><img src="../Assets/Files/Shop/Logo/<?php echo $dataRejected['shop_logo']; ?>" class="img-thumbnail" width="70"></td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-muted'>No Rejected Shops Found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include('Footer.php'); ?>
