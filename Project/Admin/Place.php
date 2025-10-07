<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

$placeId = "";
$placeName = "";
$districtId = "";

// ✅ Insert or Update
if (isset($_POST['btn_submit'])) {
    $district = $_POST["sel_district"];
    $placename = trim($_POST["txt_place"]);
    $hiddenId = $_POST["txt_hidden"];

    if ($hiddenId != "") {
        $updQry = "UPDATE tbl_place SET place_name='" . $placename . "', district_id='" . $district . "' WHERE place_id='" . $hiddenId . "'";
        if ($Con->query($updQry)) {
            echo "<script>alert('Place Updated Successfully');window.location='Place.php';</script>";
        }
    } else {
        // Prevent duplicates
        $chkQry = "SELECT * FROM tbl_place WHERE place_name='" . $placename . "' AND district_id='" . $district . "'";
        $chkRes = $Con->query($chkQry);
        if ($chkRes->num_rows > 0) {
            echo "<script>alert('Place already exists in this district!');window.location='Place.php';</script>";
        } else {
            $insQry = "INSERT INTO tbl_place(place_name, district_id) VALUES ('" . $placename . "','" . $district . "')";
            if ($Con->query($insQry)) {
                echo "<script>alert('Place Inserted Successfully');window.location='Place.php';</script>";
            }
        }
    }
}

// ✅ Delete
if (isset($_GET['did'])) {
    $delQry = "DELETE FROM tbl_place WHERE place_id='" . $_GET['did'] . "'";
    if ($Con->query($delQry)) {
        echo "<script>alert('Place Deleted');window.location='Place.php';</script>";
    }
}

// ✅ Edit
if (isset($_GET['eid'])) {
    $selQry = "SELECT * FROM tbl_place WHERE place_id='" . $_GET['eid'] . "'";
    $row = $Con->query($selQry);
    $data = $row->fetch_assoc();
    $placeId = $data['place_id'];
    $placeName = $data['place_name'];
    $districtId = $data['district_id'];
}
?>

<div class="container py-4">

  <!-- 📍 Place Form -->
  <div class="card shadow-sm p-4">
    <h4 class="mb-3"><i class="fas fa-map-pin me-2"></i>Manage Place</h4>
    <form method="post" action="">
      <div class="mb-3">
        <label for="sel_district" class="form-label">Select District</label>
        <select name="sel_district" id="sel_district" class="form-select" required>
          <option value="">-- Select District --</option>
          <?php
          $selQryDist = "SELECT * FROM tbl_district ORDER BY district_name ASC";
          $rowDist = $Con->query($selQryDist);
          while ($dataDist = $rowDist->fetch_assoc()) {
          ?>
            <option value="<?php echo $dataDist['district_id']; ?>" <?php if ($districtId == $dataDist['district_id']) echo "selected"; ?>>
              <?php echo $dataDist['district_name']; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="mb-3">
        <label for="txt_place" class="form-label">Place Name</label>
        <input type="hidden" name="txt_hidden" value="<?php echo $placeId; ?>">
        <input 
          type="text" 
          name="txt_place" 
          id="txt_place" 
          class="form-control" 
          value="<?php echo $placeName; ?>" 
          required 
          placeholder="Enter Place Name"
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

  <!-- 📋 Places Table -->
  <div class="card shadow-sm p-4 mt-4">
    <h4 class="mb-3"><i class="fas fa-list me-2"></i>Place List</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-light">
          <tr>
            <th style="width:80px;">SI No</th>
            <th>Place Name</th>
            <th>District</th>
            <th style="width:150px;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 0;
          $selQry = "SELECT * FROM tbl_place p INNER JOIN tbl_district d ON p.district_id = d.district_id ORDER BY d.district_name, p.place_name ASC";
          $row = $Con->query($selQry);
          if ($row->num_rows > 0) {
              while ($data = $row->fetch_assoc()) {
                  $i++;
          ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $data['place_name']; ?></td>
            <td><?php echo $data['district_name']; ?></td>
            <td>
              <a href="Place.php?eid=<?php echo $data['place_id']; ?>" class="btn btn-primary btn-sm me-1">
                <i class="fas fa-edit"></i> Edit
              </a>
              <a href="Place.php?did=<?php echo $data['place_id']; ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Are you sure you want to delete this place?');">
                <i class="fas fa-trash"></i> Delete
              </a>
            </td>
          </tr>
          <?php
              }
          } else {
          ?>
          <tr>
            <td colspan="4" class="text-muted">No places found.</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include("Footer.php"); ?>
