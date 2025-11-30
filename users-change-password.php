<?php 
include("header.php");
include("change-password.php");

session_start();

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}
if (isset($_SESSION['user_name'])) {
    $userName = $_SESSION['user_name'];
} else {
    header("Location: http://localhost/final/login.php");
    exit;
}

if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    session_unset();
    session_destroy();
    header("Location: http://localhost/final/login.php");
    exit;
}

$query = "SELECT image_path, address, first_name, middle_name, last_name, contact_number FROM users WHERE name='$userName'";
$result = mysqli_query($dbConnection, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    
    $_SESSION['image_path'] = $row['image_path'];
    $_SESSION['address'] = $row['address'];
    $_SESSION['first_name'] = $row['first_name'];
    $_SESSION['middle_name'] = $row['middle_name'];
    $_SESSION['last_name'] = $row['last_name'];
    $_SESSION['contact_number'] = $row['contact_number'];
}

$sqlGetSettings = "SELECT * FROM design_settings WHERE id = 1"; 
$resultSettings = $dbConnection->query($sqlGetSettings);

if ($resultSettings->num_rows > 0) {
    while ($row = $resultSettings->fetch_assoc()) {
        $bgColor = $row["background_color"];
        $fontColor = $row["font_color"];
        $shopName = $row["shop_name"];
        $logoPath = $row["logo_path"];
    }
} else {
    echo "0 results";
}
?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SHOPBEE</title>
        <link rel="icon" type="image/png" href="bee.png" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

        <style>
                    body{
                    overflow-x: hidden;
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                    transition: background-color 0.5s ease;
                    background-color: <?php echo $bgColor; ?>;
                    color: <?php echo $fontColor; ?>;
                }
                .settings{
                    position: relative;
                    top: 5px;
                    left:0px;
                    width: 100vw;
                    height: 83vh;
                    text-align: center;
                    margin-left: auto;
                    margin-right: auto;
                    background-color: #f5f5f5;
                    padding: 1rem;
                }
                .settings h1 {
                    margin: 0;
                    padding: 0;
                    margin-top: 15px;
                    margin-left: 30px;
                    margin-bottom:30px;
                    letter-spacing: 5px;
                    font-size: 40px;
                    font-family:verdana;
                }
                .settings input[type="password"] {
                    margin: 0;
                    padding: 15px;
                    padding-left: 15px;
                    margin-top: 25px;
                    margin-left: 30px;
                    font-size: 22px;
                    width: 45vw;
                }
                .settings label {
                    font-size: 18px;
                    margin-left: 32px;
                    font-family: Verdana;
                    text-transform:uppercase;
                    letter-spacing: 3px;
                }
                .settings button {
                    position: absolute;
                    padding: 17px 170px;
                    font-family: Verdana;
                    text-transform:uppercase;
                    font-size: 20px;
                    border: none;
                    border-radius: 5px;
                    top: 84%;
                    left: 28%;
                    background-color: #ffca00;
                    letter-spacing:4px;
                    color: black;
                }
                .settings button:hover  {
                    background-color: #f0a150;
                    color: black;
                }
                <?php
                echo '<link rel="stylesheet" href="your-stylesheet.css?' . time() . '" />';
                ?>
        </style>
    </head>

    <body>


        <script>
            function updateProfileImage(newImagePath) {
            document.getElementById('profileImage').src = newImagePath;
            }
        </script>
    
    <div class="settings">
    <h1>PASSWORD SETTINGS</h1>
    <form method="post">
        <label for="current_password"> Current Password:</label> <br>
        <input type="password" id="current_password" name="current_password" placeholder="Enter your current password" required> <br> <br>

        <label for="password">New Password:</label> <br>
        <input type="password" id="password" name="password" placeholder="Enter your new password" value="" required /> <br> <br>

        <label for="confirm_password">Confirm New Password:</label> <br>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your new password" value="" required /> <br> <br>

        <button type="submit" name="change_password">Change Password</button>
        </form>
    </div>


</body>
</html>