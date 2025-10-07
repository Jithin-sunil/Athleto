<?php
include("../Assets/connection/connection.php");
session_start();
include('Head.php');

$selQry = "SELECT * FROM tbl_user u 
           INNER JOIN tbl_place p ON u.place_id=p.place_id 
           INNER JOIN tbl_district d ON p.district_id=d.district_id 
           WHERE user_id='" . $_SESSION["uid"] . "'";

$row = $Con->query($selQry);
$data = $row->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <style>
        .profile-section {
            padding: 60px 0;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
        }
        .profile-card {
            width: 100%;
            max-width: 600px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
            text-align: center;
        }
        .profile-picture-container {
            position: relative;
            margin-bottom: 20px;
        }
        .profile-picture {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .profile-name {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        .profile-email {
            font-size: 16px;
            color: #777;
            margin-bottom: 25px;
        }
        .profile-details {
            width: 100%;
            text-align: left;
            margin-bottom: 30px;
        }
        .detail-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 16px;
        }
        .detail-item i {
            font-size: 18px;
            color: #ff6f61;
            width: 30px;
            text-align: center;
            margin-right: 15px;
        }
        .detail-item span {
            color: #555;
        }
        .profile-actions {
            display: flex;
            gap: 15px;
            width: 100%;
        }
        .btn-action {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-edit {
            background-color: #ff6f61;
            color: #fff;
        }
        .btn-edit:hover {
            background-color: #e65a50;
            transform: translateY(-2px);
            color:#fff;
        }
        .btn-password {
            background-color: #f0f2f5;
            color: #555;
            border: 1px solid #ddd;
        }
        .btn-password:hover {
            background-color: #e2e6ea;
        }
    </style>
</head>
<body>

<section class="profile-section">
    <div class="profile-card">
        <div class="profile-picture-container">
            <img src="../Assets/Files/User/Photo/<?php echo $data['user_photo'] ?>" alt="Profile Picture" class="profile-picture">
        </div>
        <h2 class="profile-name"><?php echo $data["user_name"] ?></h2>
        <p class="profile-email"><?php echo $data["user_email"] ?></p>

        <div class="profile-details">
            <div class="detail-item">
                <i class="fa fa-phone"></i>
                <span><?php echo $data["user_contact"] ?></span>
            </div>
            <div class="detail-item">
                <i class="fa fa-map-marker"></i>
                <span><?php echo $data["user_address"] ?></span>
            </div>
            <div class="detail-item">
                <i class="fa fa-location-arrow"></i>
                <span><?php echo $data["place_name"] ?>, <?php echo $data["district_name"] ?></span>
            </div>
        </div>

        <div class="profile-actions">
            <a href="EditProfile.php" class="btn-action btn-edit">Edit Profile</a>
            <a href="ChangePassword.php" class="btn-action btn-password">Change Password</a>
        </div>
    </div>
</section>

</body>
</html>

<?php include('Foot.php'); ?>
