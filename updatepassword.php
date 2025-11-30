<?php

    $email = $_GET['email'];
    
    if (isset($_POST['updatepass']))
    {
    $newpassword = md5($_POST['newpassword']);
    $confirmpassword = md5($_POST['confirmpassword']);
    $conn = mysqli_connect("localhost:3306", "root", "", "finalProject");
    $sql ="SELECT password FROM users WHERE email='.$email'";
    $result = mysqli_query($conn, $sql);
    if($newpassword==$confirmpassword){
    $querychange = "UPDATE users SET password='" .password_hash($_POST['newpassword'], PASSWORD_DEFAULT)."' WHERE email='" .$email."'";
    $change_result = mysqli_query($conn, $querychange);
    echo "<script>alert('Your password has been changed'); window.location.href = 'login.php';</script>";
    }
    else{
    echo "<script>alert('New password doesn\'t match!');</script>";
    }  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPDATE PASSWORD</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            overflow: hidden;
            background-color: black;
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
            font-size: 50px;
            font-family: Verdana, sans-serif;
            color: black;
            margin-bottom: 20px;
        }

        .form-container p {
            font-size: 20px;
            font-family: Monospace, sans-serif;
            color: black;
        }

        .form-container input[type="password"], .form-container input[type="text"] {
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
            font-family: Verdana, sans-serif;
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
            margin-top: 20px;
        }

        .form-container .back-button a {
            background-color: #ffac00;
            color: black;
            font-family: Verdana, sans-serif;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
            padding-top: 15px;
            width: 100%;
            height: 50px;
            border-radius: 8px;
            display: inline-block;
            transition: background-color 0.3s;
        }

        .form-container .back-button a:hover {
            background-color: #f0a150;
        }
    </style>
</head>
<body>

    <div class="container">
        <img src="Images/h1.png" alt="Background Image">
        <div class="overlay"></div>
    </div>

    <div class="form-wrapper">
        <div class="form-container">
            <h3>Set New Password</h3>
            <p>Please enter your new password.</p>
            <form method="POST">
                <input type="password" name="newpassword" placeholder="New Password" required />
                <input type="password" name="confirmpassword" placeholder="Confirm Password" required />
                <input type="submit" name="updatepass" value="UPDATE">
            </form>
            <div class="back-button">
                <a href="login.php">BACK</a>
            </div>
        </div>
    </div>

</body>
</html>