<?php
include("../Assets/Connection/Connection.php");
include("Header.php");
?>

<!-- ✅ Page Content Start -->
<div class="container-fluid py-5">
  <div class="container">
    <div class="card shadow mb-4">
      <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="fas fa-users me-2"></i> Registered Users</h4>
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
                <th>Photo</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $selQry = "SELECT * FROM tbl_user u
                        INNER JOIN tbl_place p ON u.place_id=p.place_id 
                        INNER JOIN tbl_district d ON p.district_id = d.district_id
                        ORDER BY u.user_id DESC";
              $row = $Con->query($selQry);
              $i = 0;

              if ($row->num_rows > 0) {
                while ($data = $row->fetch_assoc()) {
                  $i++;
              ?>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['user_name']; ?></td>
                    <td><?php echo $data['user_email']; ?></td>
                    <td><?php echo $data['user_contact']; ?></td>
                    <td><?php echo $data['user_address']; ?></td>
                    <td><?php echo $data['district_name']; ?></td>
                    <td><?php echo $data['place_name']; ?></td>
                    <td>
                      <img src="../Assets/Files/User/Photo/<?php echo $data['user_photo']; ?>" 
                           class="img-thumbnail rounded-circle" width="80" height="80" />
                    </td>
                  </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='8' class='text-muted'>No Registered Users Found</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- ✅ Page Content End -->

<?php include("Footer.php"); ?>
