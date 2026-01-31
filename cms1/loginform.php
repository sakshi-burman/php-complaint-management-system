<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="32x32" href="c.png">
  <link rel="shortcut icon" href="1.png" type="image/x-icon">
  <title>Complaint Management System | Admin Login Page👤</title>
  <link rel="stylesheet" href="2style.css">
</head>
<body>
    <div class="wrapper">
        <div class="form-wrapper login">
            <h2>Admin Login</h2>
            <form method="post">
                <div class="input-box">
                    <span class="icon"></span>
                    <input type="text" name="username"  required>
                    <label>Username</label>
                </div>
                <div class="input-box">
                    <span class="icon"></span>
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                <button type="submit" name="login" class="btn">Login</button>
                <div class="bottom-text">
                    <p>Don't have an account?<a href="#" class="register-link">Register</a></p>
                </div>
            </form>
        </div>
    </div>
<?php
session_start();
if(isset($_POST['login'])){
    if($_POST['username']=="sakshi" && $_POST['password']=="sksbrmn"){
        $_SESSION['admin'] = "yes";
	$_SESSION['username'] = $_POST['username'];
        header("Location: adminpanel1.php");
    } else {
        echo "Invalid Login!";
    }
}
?>
</body>
</html>