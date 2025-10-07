<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');

$message = "";

if (isset($_GET['del_id'])) {
    $complaintId = $_GET['del_id'];
    $delQry = "DELETE FROM tbl_complaint WHERE complaint_id = '" . $complaintId . "' AND user_id = '" . $_SESSION['uid'] . "'";
    if ($Con->query($delQry)) {
        header("Location: Complaint.php");
        exit();
    }
}

if (isset($_POST['btn_submit'])) {
    $title = $_POST['txt_title'];
    $content = $_POST['txt_content'];
    $userId = $_SESSION['uid'];

    $insQry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, user_id, complaint_date) 
               VALUES ('" . $title . "', '" . $content . "', '" . $userId . "', curdate())";
               
    if ($Con->query($insQry)) {
        $message = "Complaint Submitted Successfully!";
    } else {
        $message = "Failed to Submit Complaint.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Complaints</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
        }
        .complaint-section {
            padding: 50px 0;
            min-height: 100vh;
        }
        .complaint-page-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 40px;
        }
        @media (max-width: 992px) {
            .complaint-page-container {
                grid-template-columns: 1fr;
            }
        }
        .card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.07);
            padding: 35px;
        }
        .card-header {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            text-align: center;
            position: relative;
            padding-bottom: 10px;
        }
        .card-header::after {
            content: '';
            width: 60px;
            height: 3px;
            background: #ff6f61;
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-control:focus {
            border-color: #ff6f61;
            box-shadow: 0 0 0 3px rgba(255, 111, 97, 0.2);
            outline: none;
        }
        textarea.form-control {
            resize: vertical;
            min-height: 140px;
        }
        .btn-submit {
            background: #ff6f61;
            color: #fff;
            border: none;
            padding: 14px 25px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
            display: block;
            width: 100%;
        }
        .btn-submit:hover {
            background: #e65a50;
            transform: translateY(-2px);
        }
        .complaint-item {
            background: #fff;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            position: relative;
            transition: box-shadow 0.3s;
        }
        .complaint-item:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .complaint-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        .complaint-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-right: 20px;
        }
        .complaint-meta {
            text-align: right;
        }
        .complaint-date {
            font-size: 14px;
            color: #888;
            margin-bottom: 5px;
        }
        .complaint-content {
            color: #555;
            line-height: 1.7;
            margin-bottom: 20px;
        }
        .complaint-reply-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            border-left: 4px solid #1890ff;
        }
        .reply-header {
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
        }
        .complaint-reply {
            color: #666;
            line-height: 1.6;
        }
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending {
            background-color: #fff0e6;
            color: #ff6f61;
        }
        .status-replied {
            background-color: #e6f7ff;
            color: #1890ff;
        }
        .btn-delete {
            position: absolute;
            top: 20px;
            right: 20px;
            color: #adb5bd;
            background: transparent;
            border: none;
            font-size: 16px;
            cursor: pointer;
            transition: color 0.3s;
        }
        .btn-delete:hover {
            color: #ff4d4f;
        }
        .message {
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<section class="complaint-section">
    <div class="complaint-page-container">

        <!-- Complaint Form -->
        <div class="card">
            <h3 class="card-header">File a New Complaint</h3>
            <?php if (!empty($message)): ?>
                <div class="message <?php echo (strpos($message, 'Successfully') !== false) ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <form id="form1" name="form1" method="post" action="">
                <div class="form-group">
                    <input type="text" name="txt_title" id="txt_title" class="form-control" placeholder="Complaint Title" required />
                </div>
                <div class="form-group">
                    <textarea name="txt_content" id="txt_content" class="form-control" placeholder="Describe your issue in detail..." required></textarea>
                </div>
                <button type="submit" name="btn_submit" id="btn_submit" class="btn-submit">Submit Complaint</button>
            </form>
        </div>

        <!-- Complaint List -->
        <div class="card">
            <h3 class="card-header">My Complaint History</h3>
            <?php
            $selQry = "SELECT * FROM tbl_complaint WHERE user_id = '" . $_SESSION['uid'] . "' ORDER BY complaint_date DESC";
            $result = $Con->query($selQry);
            if ($result->num_rows > 0) {
                while ($data = $result->fetch_assoc()) {
            ?>
            <div class="complaint-item"> 
                &nbsp;
                &nbsp;
                &nbsp;
                <a href="Complaint.php?del_id=<?php echo $data['complaint_id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this complaint?');">
                    <i class="fas fa-trash-alt"></i>
                </a>
                <div class="complaint-header">
                    <span class="complaint-title"><?php echo htmlspecialchars($data['complaint_title']); ?></span>
                    <div class="complaint-meta">
                        <div class="complaint-date"><?php echo date("M d, Y", strtotime($data['complaint_date'])) ?></div>
                        <?php if ($data['complaint_status'] == 0): ?>
                            <span class="status-badge status-pending">Pending</span>
                        <?php else: ?>
                            <span class="status-badge status-replied">Replied</span>
                        <?php endif; ?>
                    </div>
                </div>
                <p class="complaint-content"><?php echo nl2br(htmlspecialchars($data['complaint_content'])); ?></p>

                <div class="complaint-reply-section">
                    <div class="reply-header">
                        <?php if ($data['complaint_status'] == 1): ?>
                            Admin's Reply:
                        <?php else: ?>
                            Awaiting Response...
                        <?php endif; ?>
                    </div>
                    <p class="complaint-reply">
                        <?php echo ($data['complaint_status'] == 1) ? nl2br(htmlspecialchars($data['complaint_reply'])) : 'Your complaint is under review.'; ?>
                    </p>
                </div>
            </div>
            <?php 
                }
            } else {
                echo "<p style='text-align:center; color:#888; padding: 20px 0;'>You have no submitted complaints.</p>";
            }
            ?>
        </div>
    </div>
</section>

</body>
</html>

<?php include('Foot.php'); ?>
