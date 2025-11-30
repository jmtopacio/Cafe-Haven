<?php





?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Coffee District</title>
    <link rel="stylesheet" href="coffee.css" />
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Anton+SC&family=Barrio&family=Londrina+Sketch&family=Lugrasimo&display=swap');

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: <?php echo $current_body_color ?>;

            height: 5000px;

        }

        .container {
            width: 100%;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
        }

        button {
            background-color: <?php echo $current_button_color ?>;
        }

 


        .anton img {
            /* font-family: "Anton SC", sans-serif; */
            /* font-weight: 400; */
            /* font-size: 85pt; */
            color: #6f4e37;
            margin-left: -30px;
            width: 600px;
            position: relative;
            margin-top: -30px;
            padding: 0px;
            opacity: 0;
            animation: slideIn 1.5s forwards;
        }

        .desc {
            width: 580px;
            font-size: 20pt;
            position: relative;
            top: -30px;
            left: 70px;
            opacity: 0;
            animation: slideUp 1.5s forwards;
            animation-delay: 1s;
        }

        .beans {
            position: relative;
            top: -500px;
            left: 730px;
            width: 750px;
            opacity: 0;
            animation: slidefromright 1.5s forwards;
            animation-delay: 0.5s;
        }

        .order-button {

            background-color: <?php echo $current_button_color ?>;
            /* Coffee brown color */
            color: white;
            font-size: 18pt;
            padding: 15px 30px;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
            position: relative;
            top: -310px;
            /* Adjust as needed to position */
            left: -660px;

            transform: translateX(-50%);
            opacity: 0;
            animation: slideUp 1.5s forwards;
            animation-delay: 1.2s;
        }

        .order-button:hover {
            background-color: #4e3629;
            cursor: pointer;
        }


        .footer {
            background-color: #6f4e37;
            color: #f6efcf;
            padding: 20px 20px 10px 20px;

        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section {
            width: 22%;
            margin-bottom: 30px;
        }

        .footer-section h3 {
            font-size: 28px;
            margin-bottom: 15px;
            color: #f6efcf;
        }

        .footer-section p {
            font-size: 19px;
            line-height: 1;
        }

        .footer-section .follow-quote {
            font-style: italic;
            color: #f4e8c1;
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        .social-icon {
            font-size: 32px;
            color: #f4e8c1;
            /* Light cream color */
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .social-icon:hover {
            transform: scale(1.1);
            opacity: 0.8;
            color: #f4a261;
        }


        .newsletter input {
            padding: 12px;
            width: 90%;
            margin-bottom: 15px;
            font-size: 14pt;
            border: none;
            border-radius: 30px;
            background-color: #f4e8c1;
            color: #6f4e37;
        }

        .newsletter button {
            padding: 10px 25px;
            background-color: #fab175;
            border: none;
            font-size: 15pt;
            border-radius: 30px;
            color: #fff;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .newsletter button:hover {
            background-color: #e76f51;
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding: 20px;
            border-top: 1px solid #ffffff50;
            font-size: 14px;
            color: #f4e8c1;
        }


        .profile-image-container {
            text-align: center;
            margin-bottom: 5px;
        }

        /* color: #6f4e37; */

        #profileImage {
            border-radius: 20px;
            border: 4px solid #6f4e37;
            margin-top: -10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }

        #profileImage:hover {
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);

        }


        .sli {
            width: 1100px;
            height: 550px;
        }

        .w3-content {
            text-align: center;

        }

        button {
            background-color: <?php echo $current_button_color ?>;
        }
    </style>
</head>

<body>


        <div class="header">

            <pre class="anton">
            <img src="cafe/title.png" alt="">
        </pre>
            <div class="desc">
                <p>Discover crafted brews, cozy vibes, and a place to unwind. Here, every cup brings warmth and community. Come sip, relax, and enjoy your new favorite coffee spot.
                </p>
            </div>
            <img class="beans" src="cafe/brown1.png" alt="">
            <a href="order.html" class="order-button">Order Now</a>
        </div>



    






    </div>


</body>



</html>