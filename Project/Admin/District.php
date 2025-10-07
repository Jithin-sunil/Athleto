<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$districtName = "";
$districtId = "";

// ✅ Insert or Update
if (isset($_POST['btn_submit'])) {
    $distName = trim($_POST['txt_districname']);
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_district SET district_name='" . $distName . "' WHERE district_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
            echo "<script>alert('District Updated Successfully');window.location='District.php';</script>";
        }
    } else {
        // Optional: Prevent duplicate entries
        $chkQry = "SELECT * FROM tbl_district WHERE district_name='" . $distName . "'";
        $chkRes = $Con->query($chkQry);
        if ($chkRes->num_rows > 0) {
            echo "<script>alert('District already exists!');window.location='District.php';</script>";
        } else {
            $inQry = "INSERT INTO tbl_district(district_name) VALUES ('" . $distName . "')";
            if ($Con->query($inQry)) {
                echo "<script>alert('District Inserted Successfully');window.location='District.php';</script>";
            }
        }
    }
}

// ✅ Delete District
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_district WHERE district_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('District Deleted');window.location='District.php';</script>";
    }
}

// ✅ Edit District
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_district WHERE district_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $districtName = $data["district_name"];
    $districtId = $data["district_id"];
}
?>

<!-- 📦 District Form -->
<div class="container py-4">
  <div class="card shadow-sm p-4">
    <h4 class="mb-3"><i class="fas fa-map-marker-alt me-2"></i>Manage District</h4>
    <form method="post" action="">
      <div class="mb-3">
        <label for="txt_districname" class="form-label">District Name</label>
        <input type="hidden" name="txt_hidden" value="<?php echo $districtId; ?>" />
        <input 
          type="text" 
          name="txt_districname" 
          id="txt_districname" 
          class="form-control" 
          value="<?php echo $districtName; ?>" 
          required 
          placeholder="Enter District Name"
          pattern="^[A-Z][a-zA-Z\s]*$"
          title="Only alphabets and spaces allowed. First letter must be capital."
        />
      </div>
      <div class="text-center">
        <button type="submit" name="btn_submit" class="btn btn-success me-2">
          <i class="fas fa-check"></i> Submit
        </button>
        <button type="reset" class="btn btn-secondary">
          <i class="fas fa-undo"></i> Reset
        </button>
      </div>
    </form>
  </div>

  <!-- 📋 District List Table -->
  <div class="card shadow-sm p-4 mt-4">
    <h4 class="mb-3"><i class="fas fa-list me-2"></i>District List</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover text-center align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width: 80px;">SI No</th>
            <th>District Name</th>
            <th style="width: 150px;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 0;
          $selQry = "SELECT * FROM tbl_district ORDER BY district_name ASC";
          $row = $Con->query($selQry);
          if ($row->num_rows > 0) {
              while ($data = $row->fetch_assoc()) {
                  $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['district_name']; ?></td>
            <td>
              <a href="District.php?eid=<?php echo $data['district_id']; ?>" class="btn btn-primary btn-sm me-1">
                <i class="fas fa-edit"></i> Edit
              </a>
              <a href="District.php?did=<?php echo $data['district_id']; ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Are you sure you want to delete this district?');">
                <i class="fas fa-trash"></i> Delete
              </a>
            </td>
          </tr>
          <?php
              }
          } else {
          ?>
          <tr>
            <td colspan="3" class="text-muted">No districts found.</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include("Footer.php"); ?>
