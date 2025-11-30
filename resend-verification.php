<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\Exception.php';
require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\PHPMailer.php';
require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\SMTP.php';

if (isset($_GET['username'])) {
    $username = $_GET['username'];

    $conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "SELECT email, first_name FROM users WHERE name = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $email = $row['email'];
        $fname = $row['first_name'];

        $verification_code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);


        $sql_update = "UPDATE users SET verification_code = '$verification_code' WHERE name = '$username'";
        mysqli_query($conn, $sql_update);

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
            $mail->Subject = 'Email Verification';
            $mail->Body = '<p>Hello ' . $fname . ',</p>' .
                          '<p>We have sent a new verification code. Please enter this code to verify your account:</p>' .
                          '<p><b style="font-size: 20px;">' . $verification_code . '</b></p>';

            $mail->send();
            echo "<script>alert('New verification code sent to your email.'); window.location.href = 'email-verification.php?email=$email';</script>";

        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: " . $e->getMessage();
        }
    } else {
        echo "<script>alert('Username not found. Please try again.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('No username provided.'); window.history.back();</script>";
}
?>
