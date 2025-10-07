<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $email = $_POST['txt_email'];
    $password = $_POST['txt_password'];

    $selectAdmin = "SELECT * FROM tbl_admin WHERE admin_email='" . $email . "' AND admin_password='" . $password . "'";
    $resAdmin = $Con->query($selectAdmin);

    $selectShop = "SELECT * FROM tbl_shop WHERE shop_email='" . $email . "' AND shop_password='" . $password . "'";
    $resShop = $Con->query($selectShop);

    $selectUser = "SELECT * FROM tbl_user WHERE user_email='" . $email . "' AND user_password='" . $password . "'";
    $resUser = $Con->query($selectUser);


    if ($dataAdmin = $resAdmin->fetch_assoc()) {
        $_SESSION['aid'] = $dataAdmin['admin_id'];
        header("location:../Admin/Homepage.php");
    } else if ($dataShop = $resShop->fetch_assoc()) {
        if ($dataShop['shop_status'] == 1) {
            $_SESSION['sid'] = $dataShop['shop_id'];
            header("location:../Shop/HomePage.php");
        } else if ($dataShop['shop_status'] == 2) {
?>
            <script>
                alert('Your account has been rejected.');
            </script>
<?php
        } else {
?>
            <script>
                alert('Your account is pending verification.');
            </script>
<?php
        }
    } else if ($dataUser = $resUser->fetch_assoc()) {
        $_SESSION['uid'] = $dataUser['user_id'];
        header("location:../User/HomePage.php");
    }  else {
?>
        <script>
            alert("Invalid Credentials");
            window.location = "Login.php";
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
    <title>Login | Your Platform</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(to right, #4a6ee0, #6c5ce7);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .login-header h1 {
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .login-header p {
            opacity: 0.9;
            font-size: 15px;
        }

        .login-form {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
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
            border-color: #6c5ce7;
            box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
            outline: none;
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

        .btn-login {
            background: linear-gradient(to right, #4a6ee0, #6c5ce7);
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

        .btn-login:hover {
            background: linear-gradient(to right, #3a5ed0, #5c4cd7);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 92, 231, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .login-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 14px;
            color: #777;
        }

        .login-footer a {
            color: #6c5ce7;
            text-decoration: none;
            font-weight: 500;
        }

        .login-footer a:hover {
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

        .alert-warning {
            background-color: #fff9e6;
            color: #f39c12;
            border: 1px solid #fdcb6e;
        }

        @media (max-width: 480px) {
            .login-container {
                border-radius: 8px;
            }
            
            .login-form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Welcome Back</h1>
            <p>Sign in to your account to continue</p>
        </div>
        
        <form class="login-form" method="post" action="">
            <div class="alert alert-error" id="errorAlert">
                Invalid email or password. Please try again.
            </div>
            
            <div class="form-group">
                <label for="txt_email">Email Address</label>
                <input type="email" class="form-control" id="txt_email" name="txt_email" placeholder="Enter your email" required>
            </div>
            
            <div class="form-group">
                <label for="txt_password">Password</label>
                <input type="password" class="form-control" id="txt_password" name="txt_password" placeholder="Enter your password" required>
                <button type="button" class="password-toggle" id="togglePassword">Show</button>
            </div>
            
            <button type="submit" class="btn-login" name="btn_submit" id="btn_submit">Sign In</button>
            
            
        </form>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('txt_password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.textContent = type === 'password' ? 'Show' : 'Hide';
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const email = document.getElementById('txt_email').value;
            const password = document.getElementById('txt_password').value;
            
            if (!email || !password) {
                e.preventDefault();
                showAlert('Please fill in all fields.', 'error');
                return;
            }
            
            // Basic email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                showAlert('Please enter a valid email address.', 'error');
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
        }

        // Check for URL parameters to show specific messages
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('error') === 'invalid') {
                showAlert('Invalid email or password. Please try again.', 'error');
            } else if (urlParams.get('status') === 'rejected') {
                showAlert('Your account has been rejected.', 'error');
            } else if (urlParams.get('status') === 'pending') {
                showAlert('Your account is pending verification.', 'warning');
            }
        };
    </script>
</body>
</html>