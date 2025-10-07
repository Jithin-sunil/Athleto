<?php
session_start();
include("../Assets/connection/connection.php");
include('Head.php');

$updateMessage = "";

if(isset($_POST["btn_submit"]))
{
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];

    $selQry = "SELECT * FROM tbl_user WHERE user_id='" . $_SESSION['uid'] . "'";
    $res = $Con->query($selQry);
    $data = $res->fetch_assoc();

    if($data['user_password'] == $currentPassword)
    {
        if($newPassword == $rePassword)
        {
            $upQry="UPDATE tbl_user SET user_password ='".$newPassword."' WHERE user_id='".$_SESSION['uid']."'";
            if($Con->query($upQry))
            {
                $updateMessage = "Password Updated Successfully!";
            }
        }
        else
        {
            $updateMessage = "The new passwords do not match.";
        }
    }
    else
    {
        $updateMessage = "The current password you entered is incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <style>
        .password-change-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 0;
            background-color: #f9f9f9;
        }
        .password-change-card {
            width: 100%;
            max-width: 500px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
        }
        .password-change-card h3 {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 30px;
            position: relative;
        }
        .password-change-card h3::after {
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
            text-align: left;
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
        .btn-submit {
            background: #ff6f61;
            color: #fff;
            border: none;
            padding: 15px 30px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            width: 100%;
            margin-top: 10px;
        }
        .btn-submit:hover {
            background: #e65a50;
            transform: translateY(-2px);
        }
        .update-message {
            margin-top: 20px;
            font-size: 16px;
            padding: 10px;
            border-radius: 8px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>

<div class="password-change-container">
    <div class="password-change-card">
        <h3>Change Your Password</h3>
        <form id="form1" name="form1" method="post" action="">
            <div class="form-group">
                <label for="txt_password">Current Password</label>
                <input type="password" name="txt_password" id="txt_password" class="form-control" required />
            </div>
            <div class="form-group">
                <label for="txt_newpassword">New Password</label>
                <input type="password" name="txt_newpassword" id="txt_newpassword" class="form-control" required />
            </div>
            <div class="form-group">
                <label for="txt_repassword">Confirm New Password</label>
                <input type="password" name="txt_repassword" id="txt_repassword" class="form-control" required />
            </div>
            <input type="submit" name="btn_submit" id="btn_submit" value="Update Password" class="btn-submit" />
        </form>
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
    </div>
</div>

</body>
</html>
<?php
include('Foot.php');
?>