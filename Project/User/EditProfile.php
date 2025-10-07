<?php
include("../Assets/Connection/Connection.php");
session_start();
include('Head.php');

$updateMessage = "";

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];

    $upQry = "UPDATE tbl_user SET user_name='" . $name . "', user_email='" . $email . "', user_contact='" . $contact . "', user_address='" . $address . "' 
              WHERE user_id='" . $_SESSION['uid'] . "'";

    if ($Con->query($upQry)) {
        $updateMessage = "Profile Updated Successfully!";
    } else {
        $updateMessage = "Failed to update profile.";
    }
}

$selQry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION["uid"] . "'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <style>
        .edit-profile-section {
            padding: 60px 0;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .edit-profile-card {
            width: 100%;
            max-width: 700px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
        }
        .card-header {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
        }
        .card-header::after {
            content: '';
            width: 50px;
            height: 3px;
            background: #ff6f61;
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #ff6f61;
            box-shadow: 0 0 8px rgba(255, 111, 97, 0.2);
            outline: none;
        }
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        .btn-container {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .btn {
            flex: 1;
            border: none;
            padding: 15px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-submit {
            background: #ff6f61;
            color: #fff;
        }
        .btn-submit:hover {
            background: #e65a50;
            transform: translateY(-2px);
        }
        .btn-reset {
            background: #f0f0f0;
            color: #555;
            border: 1px solid #ddd;
        }
        .btn-reset:hover {
            background: #e0e0e0;
        }
        .update-message {
            text-align: center;
            margin-top: 20px;
            font-size: 16px;
            padding: 10px;
            border-radius: 8px;
        }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<section class="edit-profile-section">
    <div class="edit-profile-card">
        <h3 class="card-header">Edit Your Profile</h3>
        
        <?php if (!empty($updateMessage)): ?>
            <div class="update-message <?php echo (strpos($updateMessage, 'Successfully') !== false) ? 'success' : 'error'; ?>">
                <?php echo $updateMessage; ?>
            </div>
            <?php if (strpos($updateMessage, 'Successfully') !== false): ?>
                <script>
                    setTimeout(function() {
                        window.location = "MyProfile.php";
                    }, 2000);
                </script>
            <?php endif; ?>
        <?php endif; ?>

        <form id="form1" name="form1" method="post" action="">
            <div class="form-group">
                <label for="txt_name">Full Name</label>
                <input type="text" name="txt_name" id="txt_name" class="form-control" value="<?php echo $data['user_name'] ?>" required />
            </div>
            <div class="form-group">
                <label for="txt_email">Email Address</label>
                <input type="email" name="txt_email" id="txt_email" class="form-control" value="<?php echo $data['user_email'] ?>" required />
            </div>
            <div class="form-group">
                <label for="txt_contact">Contact Number</label>
                <input type="text" name="txt_contact" id="txt_contact" class="form-control" value="<?php echo $data['user_contact'] ?>" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" />
            </div>
            <div class="form-group">
                <label for="txt_address">Address</label>
                <textarea name="txt_address" id="txt_address" class="form-control" required><?php echo $data['user_address'] ?></textarea>
            </div>
            <div class="btn-container">
                <button type="reset" name="btn_reset" id="btn_reset" class="btn btn-reset">Reset</button>
                <button type="submit" name="btn_submit" id="btn_submit" class="btn btn-submit">Update Profile</button>
            </div>
        </form>
    </div>
</section>

</body>
</html>

<?php include('Foot.php'); ?>
