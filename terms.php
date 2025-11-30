<?php


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms And Service</title>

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
            padding: 20px;
        }
        .form-container {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            max-width: 700px; 
            width: 90%; 
            text-align: center;
        }
        .form-container h2 {
            font-size: 1.5em;
            margin-bottom: 10px;
            font-family:verdana;
            text-transform:uppercase;
            color:black;
        }
        .form-container p {
            font-size: 0.9em;
            margin-bottom: 10px;
            line-height: 1.5;
        }
        .form-container .accept-button {
            margin-top: 20px;
            padding: 15px 100px;
            font-size: 1em;
            background-color: #ffac00;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-transform:uppercase;
            letter-spacing:2px;
            font-family:verdana;
        }
        .form-container .accept-button:hover {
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
            <h2>Terms and Conditions</h2>
            <p>Welcome to Cafe Haven. By using our website, you agree to these terms. You must be of legal age to use this site, which is intended for personal, non-commercial use only. Unauthorized use, modification, or distribution of content is not permitted.</p>
            <p>Creating an account requires accurate information. You are responsible for securing your account. Pricing is listed in and may include taxes and fees. Please review our refund policy before making purchases, as refunds are at our discretion.</p>
            <p>All content, trademarks, and intellectual property are owned by Me or its licensors. Your privacy is important to us; refer to our Privacy Policy for details on data collection and protection.</p>
            <p>We are not liable for any damages from using this website. You agree to hold Cafe Haven harmless from claims arising from your use. We may modify these Terms or suspend access at any time.</p>
            <p>If you have questions, contact us at 09505825256. Thank you for choosing Cafe Haven.</p>
            <button class="accept-button" onclick="window.location.href='register.php'">Accept</button>
        </div>
    </div> 
</body>
</html>