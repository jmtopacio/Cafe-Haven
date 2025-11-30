<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\Exception.php';
require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\PHPMailer.php';
require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\SMTP.php';

function isEmailUnique($conn, $email) {
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    return (mysqli_num_rows($result) == 0);
}

function isUsernameUnique($conn, $username) {
    $sql = "SELECT * FROM users WHERE name = '$username'";
    $result = mysqli_query($conn, $sql);
    return (mysqli_num_rows($result) == 0);
}

if (isset($_POST["register"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $cpassword = $_POST["confirm_password"];
    $address = $_POST['address'];
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];

    $image = isset($_POST['image_path']) ? $_POST['image_path'] : ''; 
    
    $conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

    if (!isEmailUnique($conn, $email)) {
        echo "<script>alert('Email already exists. Please choose a different email.'); window.history.back();</script>";
    } elseif (!isUsernameUnique($conn, $name)) {
        echo "<script>alert('Username already exists. Please choose a different username.'); window.history.back();</script>";
    } else {


        $mail = new PHPMailer(true);

        try {
            $mail->SMTPDebug = 0; 
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'cafehavennn@gmail.com';
            $mail->Password = 'hzmx sdci oero giai'; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->setFrom('cafehavennn@gmail.com', 'Cafe Haven');
            $mail->addAddress($email, $name);
            $mail->isHTML(true);
            $verification_code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);
            $mail->Subject = 'Email verification';
            $mail->Body = '<p> Hello ' . $fname . ',</p>' . '<p> Thank you for joining our coffee shop community! Please enter this code on our website to confirm your registration. We are excited to have you with us and look forward! Your verification code is :<b style="font-size: 20px;">' . $verification_code . '</b></p>';
            $mail->send();
            $encrypted_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (name, email, password, verification_code, email_verified_at, attempts, contact_number, address, first_name, last_name, image_path) VALUES ('$name', '$email', '$encrypted_password', '$verification_code', NULL, 0, '$phone_number', '$address', '$fname', '$lname', '$image')";

            mysqli_query($conn, $sql);
            header("Location:http://localhost/final/email-verification.php?email=" . $email);
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER</title>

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
            min-height: 100vh;
            color: #333;
        }

        .form-container {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            max-width: 450px;
            width: 80%;
        }

        .form-container h3 {
            text-align: center;
            font-size: 50px;
            font-family: verdana;
            color: black;
            margin-bottom: 15px;
        }

        .form-container input {
            width: 100%;
            height: 40px;
            margin-top: 10px;
            padding: 0 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 18px;
        }

        .form-container input[type="submit"] {
            background-color: #ffac00;
            color: black;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            border: none;
            margin-top: 5px;
        }

        .form-container input[type="submit"]:hover {
            background-color: #f0a150;
        }

        .form-container .checkbox-container {
            display: flex;
            align-items: center;
            margin-top: 0px;
            font-size: 15px;
            font-family: verdana;
        }

        .form-container .checkbox-container input[type="checkbox"] {
            position:relative;
            top:-5px;
            left:5px;
            margin-right: 10px;
            width: auto;
        }

        .form-container .login {
            text-align: center;
            margin-top: 15px;
            font-size: 20px;
        }

        .form-container .login a {
            color: black;
            text-decoration: none;
            font-weight: bold;
        }

        .form-container .login a:hover {
            color: #f0a150;
        }
        .mema {
            text-decoration:none;
            color:black;
        }
        .mema:hover{
            text-decoration:underline;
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
            <h3>SIGN UP</h3>
            <form method="POST" onsubmit="return validateForm();">
                <input type="text" id="first_name" name="first_name" placeholder="First Name" required />
                <input type="text" id="last_name" name="last_name" placeholder="Last Name" required />
                <input type="email" name="email" placeholder="Email" required />
                <input type="text" name="name" placeholder="Username" required />
                <input type="text" id="address" name="address" placeholder="Address" required />
                <input type="password" name="password" id="password" placeholder="Password" required />
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required />
                <div class="checkbox-container"> 
                    <input type="checkbox" name="word" id="word" required />
                    <label for="word">agree to the <a href="terms.php" class = "mema" ><strong>Terms of Service</strong></a> & <a href="privacy.php" class = "mema" > <strong>Privacy Policy </a> </strong></label>
                </div>
                <input type="submit" name="register" value="REGISTER">
                <p class="login">Have an account? <a href="login.php">Login</a></p>
            </form>
        </div>
    </div> 
    <script>
         function validateForm() {
            var password = document.getElementById('password').value;
            var confirmPassword = document.getElementById('confirm_password').value;

            if (password !== confirmPassword) {
                alert('Password and Confirm Password do not match.');
                return false; 
            }

            return true; 
        }
    </script>
</body>
</html>
