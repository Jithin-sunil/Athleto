<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$adminId = "";
$adminName = "";
$adminEmail = "";
$adminPassword = "";

// Delete Admin
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_admin WHERE admin_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Admin Deleted Successfully');window.location='AdminRegistration.php';</script>";
        exit();
    }
}

// Edit Admin - Fetch data
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_admin WHERE admin_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    if ($data = $row->fetch_assoc()) {
        $adminId = $data['admin_id'];
        $adminName = $data['admin_name'];
        $adminEmail = $data['admin_email'];
        $adminPassword = $data['admin_password'];
    }
}

// Insert / Update
if (isset($_POST['btn_submit'])) {
    $adminName = $_POST['txt_name'];
    $adminEmail = $_POST['txt_email'];
    $adminPassword = $_POST['txt_password'];
    $hiddenId = $_POST['txt_hidden'];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_admin 
                   SET admin_name='" . $adminName . "', admin_email='" . $adminEmail . "', admin_password='" . $adminPassword . "' 
                   WHERE admin_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
            echo "<script>alert('Admin Updated Successfully');window.location='AdminRegistration.php';</script>";
        }
    } else {
        $inQry = "INSERT INTO tbl_admin(admin_name, admin_email, admin_password) 
                  VALUES ('" . $adminName . "','" . $adminEmail . "','" . $adminPassword . "')";
        if ($Con->query($inQry)) {
            echo "<script>alert('Admin Registered Successfully');window.location='AdminRegistration.php';</script>";
        }
    }
}
?>

<!-- Page Content Start -->
<div class="container py-5">

    <!-- Admin Registration Form -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Admin Registration</h4>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="txt_hidden" value="<?php echo $adminId; ?>" />
                
                <div class="mb-3">
                    <label for="txt_name" class="form-label">Admin Name</label>
                    <input type="text" class="form-control" name="txt_name" id="txt_name" 
                           value="<?php echo htmlspecialchars($adminName); ?>" required
                           placeholder="Enter admin name"
                           pattern="^[A-Z][a-zA-Z\s]*$"
                           title="Only alphabets allowed. First letter must be capital." />
                </div>

                <div class="mb-3">
                    <label for="txt_email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="txt_email" id="txt_email" 
                           value="<?php echo htmlspecialchars($adminEmail); ?>" required 
                           placeholder="Enter admin email" />
                </div>

                <div class="mb-3">
                    <label for="txt_password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="txt_password" id="txt_password" 
                           value="<?php echo htmlspecialchars($adminPassword); ?>" required 
                           placeholder="Enter password" />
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

    <!-- Registered Admin List -->
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0"><i class="fas fa-users me-2"></i>Registered Admins</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">SI.NO</th>
                            <th>Admin Name</th>
                            <th>Email</th>
                            <th style="width: 150px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $selQry = "SELECT * FROM tbl_admin ORDER BY admin_id DESC";
                        $i = 0;
                        $row = $Con->query($selQry);
                        if ($row->num_rows > 0) {
                            while ($data = $row->fetch_assoc()) {
                                $i++;
                        ?>
                                <tr>
                                    <td><?php echo $i; ?></td>
                                    <td><?php echo htmlspecialchars($data['admin_name']); ?></td>
                                    <td><?php echo htmlspecialchars($data['admin_email']); ?></td>
                                    <td>
                                        <a href="AdminRegistration.php?did=<?php echo $data['admin_id']; ?>" 
                                           class="btn btn-danger btn-sm me-1"
                                           onclick="return confirm('Are you sure you want to delete this admin?');">
                                           <i class="fas fa-trash"></i> Delete
                                        </a>
                                        <a href="AdminRegistration.php?eid=<?php echo $data['admin_id']; ?>" 
                                           class="btn btn-primary btn-sm">
                                           <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                        <?php
                            }
                        } else {
                            echo '<tr><td colspan="4" class="text-muted">No Admins Registered Yet</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Page Content End -->

<?php include("Footer.php"); ?>
