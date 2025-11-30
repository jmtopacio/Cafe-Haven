<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
$servername = "localhost:3306";
$username = "root";
$password = "";
$dbname = "finalproject";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sqlGetSettings = "SELECT * FROM design_settings WHERE id = 1"; 
$resultSettings = $conn->query($sqlGetSettings);

$images = [];

if ($resultSettings->num_rows > 0) {
    while ($row = $resultSettings->fetch_assoc()) {
        $bgColor = $row["background_color"];
        $fontColor = $row["font_color"];
        $shopName = $row["shop_name"];
        $logoPath = $row["logo_path"];
    }
} else {
    echo "No settings found in the database.";
}

$query = "SELECT image FROM slider";
$result = mysqli_query($conn, $query);

$images = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $images[] = $row['image'];
    }
} else {
    echo "Error fetching images: " . mysqli_error($conn);
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title> CAFE HAVEN </title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
        
        <style>
            body{
                overflow-x: hidden;
                margin: 0;
                padding: 0;
                box-sizing: content-box;
                transition: background-color 0.5s ease;
                background-color: <?php echo $bgColor; ?>;
                color: <?php echo $fontColor; ?>;
            }
            .header {
                background-color:black;
                position: fixed;
                top: 0px;
                left: 0px;
                width: 1450px;
                height: 80px;
            }
            .logo {
                width: 70px;
                margin-top: 5px;
                margin-left:105px;
                transition: all 0.5s ease;
            }
            .cart-button {
                position: absolute;
                top: 30px;
                left: 94%;
                display: flex;
                gap: 0.7rem;
                font-size: 20px;
                height: 40px;
                width: 50px;
                color: white;
                background-color: black;
                border-radius: 2px;
                border: none;
            }

            .cart-button:hover {
                color: #ffce00;
            }
            .shop {
                position: absolute;
                margin-top: 15px;
                left: 200px;
                font-size: 40px;
                letter-spacing:4px;
                font-family:impact;
                text-transform:uppercase;
                color: orange;
                transition: all 0.5s ease;
            }
            .nav-right{
                position: absolute;
                top: 9px;
                left: 1060px;
            }

            .dropdown {
                display: inline-block;
            }
            .dropbtn {
                position:relative;
                left:10px;
                top:20px;
                background-color: transparent;
                color: white;
                font-size: 16px;
                font-family:verdana;
                letter-spacing:1px;
                border: none;
                cursor: pointer;
            }
            .dropdown-content {
                display: none;
                position: absolute;
                background-color: #f9f9f9;
                min-width: 160px;
                box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
                z-index: 1;
            }
            .dropdown-content a {
                padding:15px;
                color: black;
                text-decoration: none;
                display: block;
                font-family: Arial, Helvetica, sans-serif;
            }
            .dropdown-content a:hover {
                background-color: #ffac00;
            }

            .dropdown:hover .dropdown-content {
                display: block;
            }

            .dropdown:hover .dropbtn {
                color: #ffce00;
            }
            .drp {
                padding:10px;
            }

            .mySlides {
                display: none;
            }
            .container-imageSlider img {
                vertical-align: middle;
                height: 585px;
                width: 1280px;
                transition: all 0.5s ease;
                object-fit: cover;
            }
            .container-imageSlider {
                position: relative;
                top: 60px;
                left: 0px;
                height: 585px;
                width: 1280px;
            }
            .sample {
                text-align:center;
                position:relative;
                top:75px;
                font-size:30px;
            }
            .active {
                background-color: #717171;
            }
            .fade {
                animation-name: fade;
                animation-duration: 1.5s;
            }
            @keyframes fade {
                from {
                    opacity: 0.4;
                }
                to {
                    opacity: 1;
                }
            }

            @media only screen and (max-width: 300px) {
                .text {
                    font-size: 11px;
                }
            }
            nav .k {
                position: relative;
                top:30px;
                left: 460px;
                margin: 25px;
                text-decoration: none;
                letter-spacing: 3px;
                font-family: Verdana;
                color: aliceblue;
            }
            nav .k:hover {
                color: #ffac00;
            }
            #lagin {
                position:relative;
                left:520px;
            }

        </style>
    </head>
    <body>
        
        <div class="header"> </div>
        <a href="customer-dashboard.php?user=<?php echo $userName;?>">
            <div class="header">
                <img class="logo" src="img/<?php echo basename($logoPath); ?>" alt="Logo">
                <label class="shop"><?php echo $shopName; ?></label>
            </div>
        </a>
        
        <nav>
            <a href="no-acc-landing-page.php" class="k">HOME</a>
            <a href="no-acc-menu.php" class="k">MENU</a>
            <a href="no-acc-about-us.php" class="k">ABOUT US</a>
            <a href="no-acc-contact.php" class="k">CONTACTS</a>

            <a href="login.php" class="k" id = 'lagin'> LOG IN </a> 

        </nav> 

        <div class="container-imageSlider">
            <?php foreach ($images as $image): ?>
                <img class="mySlides fade" src="img/<?php echo basename($image); ?>" alt="Image">
            <?php endforeach; ?>
        </div>

        <script>
            var slideIndex = 0;
            showSlides();

            function showSlides() {
                var slides = document.getElementsByClassName("mySlides");
                for (var i = 0; i < slides.length; i++) {
                    slides[i].style.display = "none";
                }
                slideIndex++;
                if (slideIndex > slides.length) {
                    slideIndex = 1;
                }
                slides[slideIndex - 1].style.display = "block";
                setTimeout(showSlides, 2000);
            }
        </script>
    </body>
</html>
