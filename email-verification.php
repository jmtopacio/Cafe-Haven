<?php
session_start();  

if (isset($_POST["verify_email"])) {
    $email = $_POST["email"];
    $verification_code = $_POST["verification_code"];
    
    $conn = mysqli_connect("localhost:3306", "root", "", "finalProject");
    
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    $sql = "SELECT * FROM users WHERE email = '$email' AND verification_code = '$verification_code'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        if (isset($_GET['type'])) {
            $sql_update = "UPDATE users SET reset_token = '', reset_token_expiration = '' WHERE email = '$email' AND verification_code = '$verification_code'";
        } else {
            $sql_update = "UPDATE users SET email_verified_at = NOW(), verify = 1 WHERE email = '$email' AND verification_code = '$verification_code'";
        }
        
        $result_update = mysqli_query($conn, $sql_update);
        
        if ($result_update && mysqli_affected_rows($conn) > 0) {
            $_SESSION['user_id'] = $row['id']; 
            $_SESSION['user_name'] = $row['name'];  

            if (isset($_GET['type'])) {
                header("Location: http://localhost/final/updatepassword.php?email=$email");
                exit(); 
            } else {
                echo "<script>alert('Successfully Logged in! You account is verified'); document.location.href ='customer-dashboard.php';</script>";
                exit(); 
            } 
        } else {
            echo "<script>alert('Database error. Please try again later.'); window.history.back();</script>";
            exit(); 
        }
    } else {
        echo "<script>alert('Incorrect verification code. Please try again.'); window.history.back();</script>";
        exit();
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VERIFY CODE</title>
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
        }

        .form-container {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 80%;
            text-align: center;
        }

        .form-container h3 {
            font-size: 45px;
            letter-spacing:2px;
            font-family: Verdana;
            color: black;
            margin-bottom: 20px;
        }

        .form-container p {
            font-size: 20px;
            font-family: Monospace, sans-serif;
            color: black;
        }

        .form-container input[type="text"] {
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
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
            border: none;
            margin-top: 20px;
            width: 100%;
            height: 50px;
            border-radius: 8px;
            letter-spacing:2px;
        }

        .form-container input[type="submit"]:hover {
            background-color: #f0a150;
        }

        .form-container .back-button {
            margin-top: 20px;
        }

        .form-container .back-button a {
            background-color: #ffac00;
            color: black;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
            padding-top: 15px;
            width: 100%;
            height: 50px;
            border-radius: 8px;
            display: inline-block;
            transition: background-color 0.3s;
            letter-spacing:2px;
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
            <h3>WELCOME!</h3>
            <p>We sent a verification 6 digit code to your email account.</p>
            <form method="POST">
                <input type="hidden" name="email" value="<?php echo $_GET['email']; ?>" required>
                <input type="text" name="verification_code" placeholder="Enter verification code" required />
                <input type="submit" name="verify_email" value="VERIFY"> 
            </form>
            <div class="back-button">
                <a href="login.php"> BACK </a>
            </div>
        </div>
    </div>
</body>
</html>

