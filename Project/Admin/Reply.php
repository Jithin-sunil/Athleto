<?php
include("../Assets/Connection/Connection.php");
include("Header.php");


$complaintId = $_GET['cid'] ?? '';

if (isset($_POST['btn_submit'])) {
    $reply = trim($_POST['txt_reply']);

    $upQry = "UPDATE tbl_complaint 
              SET complaint_reply = '" . $reply . "', complaint_status = 1 
              WHERE complaint_id = '" . $complaintId . "'";

    if ($Con->query($upQry)) {
        echo "<script>
                alert('Reply Sent Successfully');
                window.location = 'ViewComplaint.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Failed to send reply.');</script>";
    }
}

$selComp = "SELECT * FROM tbl_complaint WHERE complaint_id = '" . $complaintId . "'";
$resComp = $Con->query($selComp);
$dataComp = $resComp->fetch_assoc();
?>

<!-- 📦 Reply Complaint Form -->
<div class="container py-4">
  <div class="card shadow-sm p-4">
    <h4 class="mb-3"><i class="fas fa-reply me-2"></i>Reply to Complaint</h4>
    <form method="post" action="">
      <div class="mb-3">
        <label class="form-label"><i class="fas fa-user-edit me-1"></i> Complaint Content</label>
        <textarea class="form-control" rows="4" readonly><?php echo $dataComp['complaint_content']; ?></textarea>
      </div>

      <div class="mb-3">
        <label for="txt_reply" class="form-label"><i class="fas fa-comment-dots me-1"></i> Your Reply</label>
        <textarea 
          name="txt_reply" 
          id="txt_reply" 
          class="form-control" 
          rows="5" 
          placeholder="Type your reply here..." 
          required></textarea>
      </div>

      <div class="text-center">
        <button type="submit" name="btn_submit" class="btn btn-success me-2">
          <i class="fas fa-paper-plane"></i> Send Reply
        </button>
        <a href="ViewComplaint.php" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i> Back
        </a>
      </div>
    </form>
  </div>
</div>

<?php include("Footer.php"); ?>
