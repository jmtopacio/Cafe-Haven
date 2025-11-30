<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\Exception.php';
require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\PHPMailer.php';
require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\SMTP.php';


if (isset($_SESSION['user_name'])) {
    header("Location: http://localhost/final/customer-dashboard.php?user=" . $_SESSION['user_name']);
}



if (isset($_POST["login"])) {

    $identifier = $_POST["identifier"];
    $password = $_POST["password"];
    $default_admin_email = "admin@gmail.com";
    $default_admin_password = "admin";

    $conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

    if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
        $stmt_admin = mysqli_prepare($conn, "SELECT * FROM admin WHERE email = ?");
        mysqli_stmt_bind_param($stmt_admin, "s", $identifier);
        mysqli_stmt_execute($stmt_admin);
        $result_admin = mysqli_stmt_get_result($stmt_admin);

        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $identifier);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    } else {
        $stmt_admin = mysqli_prepare($conn, "SELECT * FROM admin WHERE username = ?");
        mysqli_stmt_bind_param($stmt_admin, "s", $identifier);
        mysqli_stmt_execute($stmt_admin);
        $result_admin = mysqli_stmt_get_result($stmt_admin);

        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE name = ?");
        mysqli_stmt_bind_param($stmt, "s", $identifier);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }

    if (mysqli_num_rows($result_admin) > 0) {
        $admin = mysqli_fetch_object($result_admin);
        if (!password_verify($password, $admin->password)) {
            echo "<script>alert('Password is not correct for admin.'); window.history.back();</script>";
            exit;
        }
        $_SESSION['user_type'] = 'admin';
        $_SESSION['user_email'] = $admin->email;
        $_SESSION['admin_username'] = $admin->username;
        $_SESSION['admin_fullname'] = $admin->fullname;

        header("Location: http://localhost/final/dashboard.php");
        exit;

    } else if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_object($result);

        if ($user->blocked == 1) {
            echo "<script>alert('Your account is blocked. Contact the admin for assistance.'); window.history.back();</script>";
            exit;
        }

        if (!password_verify($password, $user->password)) {
            recordLoginAttempt($conn, $identifier);

            $loginAttempts = getLoginAttempts($conn, $identifier);
            $maxAttempts = 3;

            if ($loginAttempts >= $maxAttempts) {
                $blockAndUnverifySql = "UPDATE users SET blocked = 1, verify = 0 WHERE email = '$identifier' OR name = '$identifier'";
                mysqli_query($conn, $blockAndUnverifySql);
                echo "<script>alert('Your account is now blocked and unverified due to multiple failed login attempts. Contact the admin for assistance.'); window.history.back();</script>";
                exit;
            }

            echo "<script>alert('Password is not correct.'); window.history.back();</script>";
            exit;
        }

        $resetAttemptsSql = "UPDATE users SET attempts = 0 WHERE email = '$identifier' OR name = '$identifier'";
        mysqli_query($conn, $resetAttemptsSql);

        $_SESSION['user_type'] = 'customer';
        $_SESSION['user_name'] = $user->name;
        $_SESSION['user_email'] = $user->email;

        header("Location: http://localhost/final/customer-dashboard.php");
        exit;
    } else {
        echo "<script>alert('Email or Username not found.'); window.history.back();</script>";
        exit;
    }
}

function recordLoginAttempt($conn, $identifier){
    $sql = "SELECT * FROM users WHERE email = '$identifier' OR name = '$identifier'";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        echo "<script>alert('SQL error: " . mysqli_error($conn) . "');</script>";  
    }
    if (mysqli_num_rows($result) == 0) {
        $insertSql = "INSERT INTO users (email, attempts) VALUES ('$identifier', 1)";
        mysqli_query($conn, $insertSql);
    } else {
        $updateSql = "UPDATE users SET attempts = attempts + 1 WHERE email = '$identifier' OR name = '$identifier'";
        mysqli_query($conn, $updateSql);
    }
}

function getLoginAttempts($conn, $identifier){
    $sql = "SELECT attempts FROM users WHERE email = '$identifier' OR name = '$identifier'";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        echo "<script>alert('SQL error: " . mysqli_error($conn) . "');</script>"; 
    }
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['attempts'];
    } else {
        return 0; 
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            overflow: hidden;
        }
        .container img {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 100vw;
            object-fit: cover;
            z-index: -2;
            opacity: 80%;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 100vw;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }

        .form-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }

        .form-container {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            max-width: 400px; 
            width: 80%; 
        }

        .form-container h3 {
            text-align: center;
            font-size: 50px;
            font-family: verdana;
            color: black;
            margin-bottom: 20px;
        }

        .form-container input {
            width: 100%;
            height: 50px;
            margin-top: 15px;
            padding: 0 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 20px;
        }

        .form-container input[type="submit"] {
            background-color: orange;
            color: black;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            border: none;
            margin-top: 20px;
        }

        .form-container input[type="submit"]:hover {
            background-color: #f0a150;
        }

        .form-container .forget {
            text-align: center;
            margin-top: 20px;
            margin-left: 5px;
            font-size: 18px;
            font-family: verdana;
        }

        .form-container .forget a {
            color: black;
            text-decoration: none;
        }

        .form-container .forget a:hover {
            color: #f0a150;
        }

        .form-container .signup {
            text-align: center;
            margin-top: 20px;
            font-size: 20px;
        }

        .form-container .signup a {
            color: #ffac00;
            text-decoration: none;
            font-weight: bold;
        }

        .form-container .signup a:hover {
            color: #f0a150;
        }
    </style>
</head>

<body>
    <div class="container">
    <img src="Images/h1.png" alt="">
        <div class="overlay"></div>
    </div> 

    <div class="form-wrapper">
        <div class="form-container">
            <h3>LOGIN</h3>
            <form method="POST">
                <input type="text" name="identifier" placeholder="Email or Username" required />
                <input type="password" name="password" placeholder="Password" required />
                <p class="forget"><a href="forgotpassword.php">Forgot Password?</a></p>
                <input type="submit" name="login" value="LOG IN">
                <p class="signup">Don't have an account? <a href="register.php">SIGN UP</a></p>
            </form>
        </div>
    </div> 
</body>
</html>
