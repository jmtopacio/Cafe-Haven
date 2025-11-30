<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\Exception.php';
require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\PHPMailer.php';
require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\SMTP.php';

if (isset($_POST["next"])) {
    $email = $_POST["email"];
    $conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

    $sql = "SELECT first_name FROM users WHERE email = '" . $email . "'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 0) {
        echo "<script>alert('Email not found.'); window.history.back();</script>";
    } else {
        $row = mysqli_fetch_assoc($result);
        $fname = $row['first_name']; 

        $reset_token = bin2hex(random_bytes(16));
        $expiration_time = date("Y-m-d H:i:s", strtotime("+1 hour"));
        $verification_code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

        $update_sql = "UPDATE users SET reset_token = '$reset_token', reset_token_expiration = '$expiration_time', verification_code = '$verification_code' WHERE email = '$email'";
        mysqli_query($conn, $update_sql);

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
            $mail->addAddress($email, $fname); 
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset';
            $mail->Body = '<p>Hello ' . $fname . ',</p>' .
                '<p>To securely reset your password, please go to our website and enter the following code:</p>' .
                '<p><b style="font-size: 20px;">' . $verification_code . '</b></p>';
            $mail->send();
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: " . $mail->ErrorInfo;
        }

        header("Location:http://localhost/final/email-verification.php?email=" . $email . "&type=password");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> FORGOT PASSWORD </title>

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

        .form-container p {
            color: black;
            text-align: center;
            font-size: 20px;
            font-family: monospace;
        }

        .form-container input[type="email"] {
            width: 100%;
            height: 50px;
            margin-top: 15px;
            padding: 0 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 20px;
        }

        .form-container input[type="submit"] {
            background-color: #ffac00;
            color: black;
            font-size: 20px;
            font-family:verdana;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            border: none;
            margin-top: 20px;
            width: 100%;
            height: 50px;
            border-radius: 8px;
        }

        .form-container input[type="submit"]:hover {
            background-color: #f0a150;
        }

        .form-container .back-button {
            text-align: center;
            margin-top: 20px;
        }

        .form-container .back-button a {
            background-color: #ffac00;
            color: black;
            font-family:verdana;
            padding-top: 15px;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
            border-radius: 8px;
            display: inline-block;
            width: 100%;
            height: 50px;
            transition: background-color 0.3s;
        }

        .form-container .back-button a:hover {
            background-color: #f0a150;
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
            <h3>Forgot Password?</h3>
            <p>Enter your email address</p>
            <form method="POST">
                <input type="email" name="email" placeholder="Email" required />
                <input type="submit" name="next" value="SEND ">
            </form>
            <div class="back-button">
                <a href="login.php"> CANCEL </a>
            </div>
        </div>
    </div>
</body>
</html>