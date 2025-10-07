<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

if (isset($_POST["btn_submit"])) {
    $name = $_POST["txt_name"];
    $email = $_POST["txt_email"];
    $contact = $_POST["txt_contact"];
    $address = $_POST["txt_address"];

    $upQry = "UPDATE tbl_shop SET shop_name='" . $name . "', shop_email='" . $email . "', shop_contact='" . $contact . "', shop_address='" . $address . "' 
              WHERE shop_id='" . $_SESSION['sid'] . "'";

    if ($Con->query($upQry)) {
?>
        <script>
            alert("Profile Updated Successfully");
            window.location = "MyProfile.php";
        </script>
<?php
    }
}

$selQry = "SELECT * FROM tbl_shop WHERE shop_id='" . $_SESSION["sid"] . "'";
$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<div class="profile-edit-container">
    <div class="profile-edit-card">
        <h3 class="profile-edit-title">Edit Your Profile</h3>
        <form id="form1" name="form1" method="post" action="" class="profile-edit-form">
            <div class="form-group">
                <label for="txt_name">Name</label>
                <input type="text" name="txt_name" id="txt_name" class="form-control" value="<?php echo $data['shop_name'] ?>" required />
            </div>
            <div class="form-group">
                <label for="txt_email">Email</label>
                <input type="email" name="txt_email" id="txt_email" class="form-control" value="<?php echo $data['shop_email'] ?>" required />
            </div>
            <div class="form-group">
                <label for="txt_contact">Contact</label>
                <input type="text" name="txt_contact" id="txt_contact" class="form-control" value="<?php echo $data['shop_contact'] ?>" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" />
            </div>
            <div class="form-group">
                <label for="txt_address">Address</label>
                <textarea name="txt_address" id="txt_address" class="form-control" cols="30" rows="4" required><?php echo $data['shop_address'] ?></textarea>
            </div>
            <div class="form-actions">
                <input type="submit" name="btn_submit" id="btn_submit" value="Update Profile" class="btn-submit" />
                <input name="btn_reset" type="reset" id="btn_reset" value="Reset" class="btn-reset" />
            </div>
        </form>
    </div>
</div>
<style>
    .profile-edit-container {
        padding: 40px 0;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #f5f5f5;
    }
    .profile-edit-card {
        background: #fff;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 600px;
    }
    .profile-edit-title {
        text-align: center;
        font-size: 24px;
        font-weight: 700;
        color: #111;
        margin-bottom: 30px;
    }
    .profile-edit-form .form-group {
        margin-bottom: 20px;
    }
    .profile-edit-form .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #555;
    }
    .profile-edit-form .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
    }
    .profile-edit-form .form-actions {
        text-align: center;
        margin-top: 30px;
        display: flex;
        gap: 15px;
        justify-content: center;
    }
    .profile-edit-form .btn-submit,
    .profile-edit-form .btn-reset {
        padding: 12px 30px;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
    }
    .profile-edit-form .btn-submit {
        background-color: #ff6f61;
        color: #fff;
    }
    .profile-edit-form .btn-submit:hover {
        background-color: #e65a50;
    }
    .profile-edit-form .btn-reset {
        background-color: #f0f0f0;
        color: #333;
        border: 1px solid #ddd;
    }
    .profile-edit-form .btn-reset:hover {
        background-color: #e0e0e0;
    }
</style>
<?php
include("Foot.php");
?>