<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $contact = $_POST['txt_contact'];
    $address = $_POST['txt_address'];
    $place = $_POST['sel_place'];
    $password = $_POST['txt_password'];
    $re_password = $_POST['txt_repass'];

    $logo = $_FILES["file_logo"]["name"];
    $path_logo = $_FILES["file_logo"]["tmp_name"];
    move_uploaded_file($path_logo, "../Assets/Files/Shop/Logo/" . $logo);

    $proof = $_FILES["file_proof"]["name"];
    $path_proof = $_FILES["file_proof"]["tmp_name"];
    move_uploaded_file($path_proof, "../Assets/Files/Shop/Proof/" . $proof);

    if ($password == $re_password) {
        $selQry = "SELECT * FROM tbl_shop WHERE shop_email = '" . $email . "'";
        $res = $Con->query($selQry);
        if ($res->num_rows > 0) {
?>
            <script>
                alert("This email address is already registered.");
            </script>
        <?php
        } else {
            $insQry = "INSERT INTO tbl_shop(shop_name, shop_email, shop_contact, shop_address, place_id, shop_password, shop_logo, shop_proof) 
                       VALUES ('" . $name . "','" . $email . "','" . $contact . "','" . $address . "','" . $place . "','" . $password . "','" . $logo . "','" . $proof . "')";
            if ($Con->query($insQry)) {
        ?>
                <script>
                    alert("Registration Successful. Please wait for admin verification.");
                    window.location = "Shop.php";
                </script>
            <?php
            }
        }
    } else {
        ?>
        <script>
            alert("Passwords do not match.");
        </script>
<?php
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Registration | Business Platform</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 650px;
            overflow: hidden;
        }

        .register-header {
            background: linear-gradient(to right, #2c3e50, #3498db);
            color: white;
            padding: 25px 20px;
            text-align: center;
        }

        .register-header h1 {
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .register-header p {
            opacity: 0.9;
            font-size: 15px;
        }

        .register-form {
            padding: 25px;
        }

        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -10px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
            flex: 1 0 100%;
            padding: 0 10px;
        }

        .form-group.half {
            flex: 1 0 calc(50% - 20px);
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
            outline: none;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            opacity: 0;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-custom {
            display: flex;
            align-items: center;
            padding: 14px 15px;
            border: 1px dashed #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
            transition: all 0.3s;
        }

        .file-input-wrapper:hover .file-input-custom {
            border-color: #3498db;
            background-color: #e8f4fd;
        }

        .file-input-icon {
            margin-right: 10px;
            color: #3498db;
        }

        .file-input-text {
            color: #666;
            font-size: 14px;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 40px;
            background: none;
            border: none;
            color: #777;
            cursor: pointer;
            font-size: 14px;
        }

        .password-toggle:hover {
            color: #333;
        }

        .password-strength {
            height: 4px;
            background-color: #eee;
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s, background-color 0.3s;
        }

        .btn-submit {
            background: linear-gradient(to right, #2c3e50, #3498db);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background: linear-gradient(to right, #1a2530, #2980b9);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-reset {
            background: #f5f5f5;
            color: #666;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            font-size: 16px;
            font-weight: 500;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-reset:hover {
            background: #e9e9e9;
        }

        .form-buttons {
            display: flex;
            gap: 15px;
        }

        .register-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 14px;
            color: #777;
        }

        .register-footer a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            display: none;
        }

        .alert-error {
            background-color: #ffeaea;
            color: #d63031;
            border: 1px solid #fab1a0;
        }

        .alert-success {
            background-color: #e8f8ef;
            color: #00b894;
            border: 1px solid #55efc4;
        }

        .info-box {
            background-color: #e8f4fd;
            border-left: 4px solid #3498db;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            font-size: 14px;
            color: #2c3e50;
        }

        @media (max-width: 600px) {
            .form-group.half {
                flex: 1 0 100%;
            }
            
            .form-buttons {
                flex-direction: column;
            }
            
            .register-container {
                border-radius: 8px;
            }
            
            .register-form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1>Shop Registration</h1>
            <p>Register your business to start selling</p>
        </div>
        
        <form class="register-form" action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
            <div class="info-box">
                <strong>Note:</strong> Your account will be verified by our admin team before activation. This process may take 1-2 business days.
            </div>
            
            <div class="alert alert-error" id="errorAlert"></div>
            
            <div class="form-row">
                <div class="form-group half">
                    <label for="txt_name">Shop Name</label>
                    <input type="text" class="form-control" id="txt_name" name="txt_name" placeholder="Enter your shop name" required>
                </div>
                
                <div class="form-group half">
                    <label for="txt_email">Business Email</label>
                    <input type="email" class="form-control" id="txt_email" name="txt_email" placeholder="Enter your business email" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group half">
                    <label for="txt_contact">Contact Number</label>
                    <input type="text" class="form-control" id="txt_contact" name="txt_contact" placeholder="Enter 10-digit phone number" pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number" required>
                </div>
                
                <div class="form-group half">
                    <label for="sel_district">District</label>
                    <select class="form-control" name="sel_district" id="sel_district" onchange="getPlace(this.value)" required>
                        <option value="">-- Select District --</option>
                        <?php
                        $selQryDist = "SELECT * FROM tbl_district";
                        $rowDist = $Con->query($selQryDist);
                        while ($dataDist = $rowDist->fetch_assoc()) {
                        ?>
                            <option value="<?php echo $dataDist['district_id'] ?>"><?php echo $dataDist['district_name'] ?></option>
                        <?php
                        }
                        ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="txt_address">Shop Address</label>
                <textarea class="form-control" id="txt_address" name="txt_address" placeholder="Enter complete shop address" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="sel_place">Location</label>
                <select class="form-control" name="sel_place" id="sel_place" required>
                    <option value="">-- Select Place --</option>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group half">
                    <label for="file_logo">Shop Logo</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="file_logo" id="file_logo" accept="image/*" required>
                        <div class="file-input-custom">
                            <div class="file-input-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="file-input-text" id="logo-name">Upload shop logo</div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group half">
                    <label for="file_proof">Business Proof</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="file_proof" id="file_proof" accept="image/*,.pdf" required>
                        <div class="file-input-custom">
                            <div class="file-input-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <polyline points="14,2 14,8 20,8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <line x1="16" y1="13" x2="8" y2="13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <line x1="16" y1="17" x2="8" y2="17" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <polyline points="10,9 9,9 8,9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="file-input-text" id="proof-name">Upload business proof</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group half">
                    <label for="txt_password">Password</label>
                    <input type="password" class="form-control" id="txt_password" name="txt_password" placeholder="Create a secure password" required>
                    <button type="button" class="password-toggle" id="togglePassword1">Show</button>
                    <div class="password-strength">
                        <div class="password-strength-bar" id="passwordStrength"></div>
                    </div>
                </div>
                
                <div class="form-group half">
                    <label for="txt_repass">Confirm Password</label>
                    <input type="password" class="form-control" id="txt_repass" name="txt_repass" placeholder="Confirm your password" required>
                    <button type="button" class="password-toggle" id="togglePassword2">Show</button>
                    <div id="passwordMatch" style="font-size: 12px; margin-top: 8px;"></div>
                </div>
            </div>
            
            <div class="form-buttons">
                <button type="submit" class="btn-submit" name="btn_submit" id="btn_submit">Register Shop</button>
                <button type="reset" class="btn-reset" name="btn_reset" id="btn_reset">Clear Form</button>
            </div>
            
            <div class="register-footer">
                <p>Already have a shop account? <a href="Login.php">Sign in here</a></p>
            </div>
        </form>
    </div>

    <script src="../Assets/JQ/jQuery.js"></script>
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword1').addEventListener('click', function() {
            const passwordInput = document.getElementById('txt_password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? 'Show' : 'Hide';
        });

        document.getElementById('togglePassword2').addEventListener('click', function() {
            const passwordInput = document.getElementById('txt_repass');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? 'Show' : 'Hide';
        });

        // File input display
        document.getElementById('file_logo').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Upload shop logo';
            document.getElementById('logo-name').textContent = fileName;
        });

        document.getElementById('file_proof').addEventListener('change', function(e) {
            const fileName = e.target.files[0] ? e.target.files[0].name : 'Upload business proof';
            document.getElementById('proof-name').textContent = fileName;
        });

        // Password strength indicator
        document.getElementById('txt_password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            if (/[^A-Za-z0-9]/.test(password)) strength += 25;
            
            strengthBar.style.width = strength + '%';
            
            if (strength < 50) {
                strengthBar.style.backgroundColor = '#e74c3c';
            } else if (strength < 75) {
                strengthBar.style.backgroundColor = '#f39c12';
            } else {
                strengthBar.style.backgroundColor = '#2ecc71';
            }
            
            checkPasswordMatch();
        });

        // Password match validation
        document.getElementById('txt_repass').addEventListener('input', checkPasswordMatch);
        
        function checkPasswordMatch() {
            const password = document.getElementById('txt_password').value;
            const confirmPassword = document.getElementById('txt_repass').value;
            const matchIndicator = document.getElementById('passwordMatch');
            
            if (confirmPassword === '') {
                matchIndicator.textContent = '';
                matchIndicator.style.color = '';
            } else if (password === confirmPassword) {
                matchIndicator.textContent = '✓ Passwords match';
                matchIndicator.style.color = '#2ecc71';
            } else {
                matchIndicator.textContent = '✗ Passwords do not match';
                matchIndicator.style.color = '#e74c3c';
            }
        }

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const name = document.getElementById('txt_name').value;
            const email = document.getElementById('txt_email').value;
            const contact = document.getElementById('txt_contact').value;
            const address = document.getElementById('txt_address').value;
            const district = document.getElementById('sel_district').value;
            const place = document.getElementById('sel_place').value;
            const logo = document.getElementById('file_logo').files.length;
            const proof = document.getElementById('file_proof').files.length;
            const password = document.getElementById('txt_password').value;
            const confirmPassword = document.getElementById('txt_repass').value;
            
            // Check if all fields are filled
            if (!name || !email || !contact || !address || !district || !place || !logo || !proof || !password || !confirmPassword) {
                e.preventDefault();
                showAlert('Please fill in all fields.', 'error');
                return;
            }
            
            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                showAlert('Please enter a valid email address.', 'error');
                return;
            }
            
            // Contact validation
            const contactRegex = /^[0-9]{10}$/;
            if (!contactRegex.test(contact)) {
                e.preventDefault();
                showAlert('Please enter a valid 10-digit contact number.', 'error');
                return;
            }
            
            // Password match validation
            if (password !== confirmPassword) {
                e.preventDefault();
                showAlert('Passwords do not match.', 'error');
                return;
            }
            
            // Password strength validation
            if (password.length < 8) {
                e.preventDefault();
                showAlert('Password must be at least 8 characters long.', 'error');
                return;
            }
            
            // File type validation for logo
            const logoFile = document.getElementById('file_logo').files[0];
            if (logoFile && !logoFile.type.startsWith('image/')) {
                e.preventDefault();
                showAlert('Shop logo must be an image file.', 'error');
                return;
            }
            
            // File type validation for proof
            const proofFile = document.getElementById('file_proof').files[0];
            if (proofFile && !proofFile.type.startsWith('image/') && proofFile.type !== 'application/pdf') {
                e.preventDefault();
                showAlert('Business proof must be an image or PDF file.', 'error');
                return;
            }
        });

        function showAlert(message, type) {
            const alertDiv = document.getElementById('errorAlert');
            alertDiv.textContent = message;
            alertDiv.className = 'alert alert-' + type;
            alertDiv.style.display = 'block';
            
            // Auto hide after 5 seconds
            setTimeout(() => {
                alertDiv.style.display = 'none';
            }, 5000);
            
            // Scroll to alert
            alertDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // Reset form behavior
        document.getElementById('btn_reset').addEventListener('click', function() {
            document.getElementById('logo-name').textContent = 'Upload shop logo';
            document.getElementById('proof-name').textContent = 'Upload business proof';
            document.getElementById('passwordStrength').style.width = '0';
            document.getElementById('passwordMatch').textContent = '';
        });
    </script>
    
    <script>
        function getPlace(did) {
            $.ajax({
                url: "../Assets/Ajaxpages/AjaxPlace.php?did=" + did,
                success: function(html) {
                    $("#sel_place").html(html);
                }
            });
        }
    </script>
</body>
</html>