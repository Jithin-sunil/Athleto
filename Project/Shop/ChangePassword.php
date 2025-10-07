<?php
session_start();
include("../Assets/Connection/Connection.php");
include("Head.php");

if (isset($_POST["btn_submit"])) {
    $currentPassword = $_POST["txt_password"];
    $newPassword = $_POST["txt_newpassword"];
    $rePassword = $_POST["txt_repassword"];

    $selQry = "SELECT * FROM tbl_shop WHERE shop_id='" . $_SESSION['sid'] . "'";
    $res = $Con->query($selQry);
    $data = $res->fetch_assoc();

    if ($data['shop_password'] == $currentPassword) {
        if ($newPassword == $rePassword) {
            $upQry = "UPDATE tbl_shop SET shop_password='" . $newPassword . "' WHERE shop_id='" . $_SESSION['sid'] . "'";
            if ($Con->query($upQry)) {
?>
                <script>
                    alert("Password Updated Successfully");
                    window.location = "MyProfile.php";
                </script>
            <?php
            }
        } else {
            ?>
            <script>
                alert("The new passwords do not match.");
            </script>
        <?php
        }
    } else {
        ?>
        <script>
            alert("The current password you entered is incorrect.");
        </script>
<?php
    }
}
?>
<div class="password-change-container">
    <div class="password-change-card">
        <h3 class="password-change-title">Change Your Password</h3>
        <form id="form1" name="form1" method="post" action="" class="password-change-form">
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
            <div class="form-actions">
                <input type="submit" name="btn_submit" id="btn_submit" value="Update Password" class="btn-submit" />
            </div>
        </form>
    </div>
</div>
<style>
    .password-change-container {
        padding: 40px 0;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #f5f5f5;
    }
    .password-change-card {
        background: #fff;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 500px;
    }
    .password-change-title {
        text-align: center;
        font-size: 24px;
        font-weight: 700;
        color: #111;
        margin-bottom: 30px;
    }
    .password-change-form .form-group {
        margin-bottom: 20px;
    }
    .password-change-form .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #555;
    }
    .password-change-form .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
    }
    .password-change-form .form-actions {
        text-align: center;
        margin-top: 30px;
    }
    .password-change-form .btn-submit {
        background-color: #ff6f61;
        color: #fff;
        padding: 12px 30px;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .password-change-form .btn-submit:hover {
        background-color: #e65a50;
    }
</style>
<?php
include("Foot.php");
?>