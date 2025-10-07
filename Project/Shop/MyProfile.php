<?php
include("../Assets/connection/connection.php");
session_start();
include("Head.php");

$selQry = "SELECT * FROM tbl_shop s 
           INNER JOIN tbl_place p ON s.place_id=p.place_id 
           INNER JOIN tbl_district d ON p.district_id=d.district_id 
           WHERE shop_id='" . $_SESSION["sid"] . "'";

$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">
                <img src="../Assets/Files/Shop/Logo/<?php echo $data['shop_logo'] ?>" alt="Shop Logo">
            </div>
            <h3 class="profile-name"><?php echo $data["shop_name"] ?></h3>
        </div>
        <div class="profile-body">
            <div class="profile-info-group">
                <label>Email</label>
                <p><?php echo $data["shop_email"] ?></p>
            </div>
            <div class="profile-info-group">
                <label>Contact</label>
                <p><?php echo $data["shop_contact"] ?></p>
            </div>
            <div class="profile-info-group">
                <label>Address</label>
                <p><?php echo $data["shop_address"] ?></p>
            </div>
            <div class="profile-info-group">
                <label>District</label>
                <p><?php echo $data["district_name"] ?></p>
            </div>
            <div class="profile-info-group">
                <label>Place</label>
                <p><?php echo $data["place_name"] ?></p>
            </div>
        </div>
        <div class="profile-footer">
            <a href="EditProfile.php" class="btn-edit">Edit Profile</a>
            <a href="ChangePassword.php" class="btn-change-password">Change Password</a>
        </div>
    </div>
</div>

<style>
    .profile-container {
        padding: 40px 20px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        background-color: #f5f5f5;
    }
    .profile-card {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 700px;
    }
    .profile-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .profile-avatar {
        margin-bottom: 15px;
    }
    .profile-avatar img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ff6f61;
    }
    .profile-name {
        font-size: 26px;
        font-weight: 700;
        color: #111;
    }
    .profile-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .profile-info-group {
        background: #fafafa;
        padding: 15px;
        border-radius: 5px;
        border-left: 3px solid #ff6f61;
    }
    .profile-info-group label {
        display: block;
        font-weight: 600;
        color: #555;
        font-size: 14px;
        margin-bottom: 5px;
    }
    .profile-info-group p {
        margin: 0;
        color: #333;
        font-size: 16px;
    }
    .profile-footer {
        text-align: center;
        margin-top: 30px;
        display: flex;
        justify-content: center;
        gap: 15px;
    }
    .btn-edit, .btn-change-password {
        padding: 10px 25px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s;
    }
    .btn-edit {
        background-color: #ff6f61;
        color: #fff;
    }
    .btn-edit:hover {
        background-color: #e65a50;
    }
    .btn-change-password {
        background-color: #f0f0f0;
        color: #333;
        border: 1px solid #ddd;
    }
    .btn-change-password:hover {
        background-color: #e0e0e0;
    }
</style>

<?php
include("Foot.php");
?>
