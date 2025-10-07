<?php
include("../Assets/Connection/Connection.php");
include("Header.php");

?>

<!-- ✅ Page Content Start -->
<div class="container-fluid py-5">
  <div class="container">

    <!-- 🟡 Pending Complaints -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-warning text-white">
        <h4 class="mb-0"><i class="fas fa-exclamation-circle me-2"></i> Pending Complaints</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover text-center align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width:80px;">SI.NO</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Title</th>
                <th>Content</th>
                <th style="width:120px;">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $selqry = "SELECT * 
                        FROM tbl_complaint c 
                        INNER JOIN tbl_user u ON c.user_id = u.user_id 
                        WHERE c.complaint_status = 0
                        ORDER BY c.complaint_date DESC";
              $result = $Con->query($selqry);
              if ($result->num_rows > 0) {
                while ($data = $result->fetch_assoc()) {
                  $i++;
              ?>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['user_name']; ?></td>
                    <td><?php echo $data['user_email']; ?></td>
                    <td><?php echo $data['user_contact']; ?></td>
                    <td><?php echo $data['complaint_title']; ?></td>
                    <td><?php echo $data['complaint_content']; ?></td>
                    <td>
                      <a href="Reply.php?cid=<?php echo $data['complaint_id']; ?>" 
                         class="btn btn-primary btn-sm">
                        <i class="fas fa-reply me-1"></i> Reply
                      </a>
                    </td>
                  </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='7' class='text-muted'>No Pending Complaints Found</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ✅ Replied Complaints -->
    <div class="card shadow-sm">
      <div class="card-header bg-success text-white">
        <h4 class="mb-0"><i class="fas fa-check-circle me-2"></i> Replied Complaints</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-hover text-center align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width:80px;">SI.NO</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Title</th>
                <th>Content</th>
                <th>Reply</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 0;
              $selqry = "SELECT * 
                        FROM tbl_complaint c 
                        INNER JOIN tbl_user u ON c.user_id = u.user_id 
                        WHERE c.complaint_status = 1
                        ORDER BY c.complaint_date DESC";
              $result = $Con->query($selqry);
              if ($result->num_rows > 0) {
                while ($data = $result->fetch_assoc()) {
                  $i++;
              ?>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $data['user_name']; ?></td>
                    <td><?php echo $data['user_email']; ?></td>
                    <td><?php echo $data['user_contact']; ?></td>
                    <td><?php echo $data['complaint_title']; ?></td>
                    <td><?php echo $data['complaint_content']; ?></td>
                    <td class="text-success fw-bold"><?php echo $data['complaint_reply']; ?></td>
                  </tr>
              <?php
                }
              } else {
                echo "<tr><td colspan='7' class='text-muted'>No Replied Complaints Found</td></tr>";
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
