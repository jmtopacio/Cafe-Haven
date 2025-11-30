<?php


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy</title>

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
            font-family: verdana;
            text-transform: uppercase;
            color: black;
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
            <h2>Privacy Policy</h2>
            <p>Welcome to Cafe Haven! Your privacy is important to us. This Privacy Policy explains how we collect, use, and protect your personal information when you visit our website.</p>
            <p>By using our website, you agree to the collection and use of your information in accordance with this policy. We may collect personal information such as your name, email address, phone number, and payment details when you register or make purchases.</p>
            <p>We use this information to process orders, improve our services, and communicate with you. We may also send promotional emails about new products or offers, but you can opt out at any time.</p>
            <p>We take reasonable precautions to protect your information from unauthorized access, alteration, or disclosure. However, please be aware that no method of data transmission over the internet is completely secure.</p>
            <p>We do not sell or rent your personal information to third parties. We may share your information with trusted service providers who assist us in operating our website and providing services to you, but they are obligated not to disclose or use it for any other purpose.</p>
            <p>If you have any questions or concerns about your privacy or the data we collect, feel free to contact us at 09505825256.</p>
            <p>Thank you for trusting Cafe Haven with your personal information.</p>
            <button class="accept-button" onclick="window.location.href='register.php'">Accept</button>
        </div>
    </div> 
</body>
</html>