<?php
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


if (!isset($_SESSION['admin_authenticated'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_password'])) {
        $enteredPassword = $_POST['admin_password'];

        $query = "SELECT password FROM admin WHERE email = 'admin@gmail.com'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $storedPassword = $row['password'];

            if (password_verify($enteredPassword, $storedPassword)) {
                $_SESSION['admin_authenticated'] = true;
                ob_clean();
                header("Location: customer-design-setting.php");
                exit;
            } else {
                echo "<script> alert ('Invalid password, Please try again.'); </script>";
            }
        } else {
            echo "<script> alert ('Admin credentials not found.'); </script>";

        }
    }
}

$sqlCheck = "SELECT * FROM design_settings WHERE id = 1";
$resultCheck = $conn->query($sqlCheck);

if ($resultCheck->num_rows == 0) {
    $sqlInsert = "INSERT INTO design_settings (background_color, font_color, shop_name, logo_path)
    VALUES ('#ffffff', '#000000', 'My Shop', 'default_logo.png')";

    if ($conn->query($sqlInsert) === TRUE) {
        echo "Default record added successfully";
    } else {
        echo "Error adding default record: " . $conn->error;
    }
}

$sqlGetSettings = "SELECT * FROM design_settings WHERE id = 1";
$resultSettings = $conn->query($sqlGetSettings);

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

    if (isset($_POST["updateColors"])) {
        $bgColor = $_POST["background_color"];
        $fontColor = $_POST["font_color"];

        $sqlUpdateColors = "UPDATE design_settings SET
            background_color='$bgColor',
            font_color='$fontColor'
        WHERE id = 1";

        if ($conn->query($sqlUpdateColors) === TRUE) {
            echo "<script>alert('Updated Successfully');</scrip>";
        } else {
            echo "Error updating colors: " . $conn->error;
        }
    } elseif (isset($_POST["clearColors"])) {
        $bgColor = '#ffffff';
        $fontColor = '#000000';

        $sqlClearColors = "UPDATE design_settings SET
            background_color='$bgColor',
            font_color='$fontColor'
        WHERE id = 1";

        if ($conn->query($sqlClearColors) === TRUE) {
            echo "<script>alert('Updated Successfully');</script>";
        } else {
            echo "Error clearing colors: " . $conn->error;
        }
    } elseif (isset($_POST["updateShopDetails"])) {
        $shopName = $_POST["shop_name"];
        $logoPath = ''; 

        if ($_FILES["logo_path"]["size"] > 0) {
            $targetDirectory = "img/";
            $logoPath = $targetDirectory . basename($_FILES["logo_path"]["name"]);
            move_uploaded_file($_FILES["logo_path"]["tmp_name"], $logoPath);
        }

        $sqlUpdateShopDetails = "UPDATE design_settings SET
            shop_name='$shopName',
            logo_path='$logoPath'
        WHERE id = 1";

        if ($conn->query($sqlUpdateShopDetails) === TRUE) {
            echo "<script>alert('Updated Successfully');</script>";
        } else {
            echo "Error updating shop details: " . $conn->error;
        }
    }

function handleFileUpload($file, $column) {
    global $conn;

    if ($file["size"] > 0) {
        $targetDirectory = "img/";
        $filePath = $targetDirectory . basename($file["name"]);

        if (move_uploaded_file($file["tmp_name"], $filePath)) {
            $sqlUpdateFile = "UPDATE design_settings SET
                $column='$filePath'
            WHERE id = 1";

            if ($conn->query($sqlUpdateFile) === TRUE) {
            } else {
                echo "Error updating " . $column . ": " . $conn->error;
            }
        } else {
            echo "Error uploading file.";
        }
    }
}

if (isset($_GET["newUsername"])) {
    $newAdminName = $_GET["newUsername"];
} else {
    if (isset($_SESSION['adminUsername'])) {
        $newAdminName = $_SESSION['adminUsername'];
    } else {
        $result = mysqli_query($conn, "SELECT username FROM admin WHERE email = 'admin@gmail.com'");
        
        if ($result && $row = mysqli_fetch_assoc($result)) {
            $newAdminName = $row['username'];
        } else {
            $newAdminName = "ADMIN";
        }
    }
}

$result = mysqli_query($conn, "SELECT image FROM admin WHERE username = '$newAdminName'");
if ($result && $row = mysqli_fetch_assoc($result)) {
    $profile_picture = $row['image'];
} else {
    $profile_picture = "default_image.jpg"; 
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia&effect=neon|outline|emboss|shadow-multiple">
    <title>Customer Design Settings</title>
    
</head>
<body>

<style>
    	body {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: <?php echo $bgColor; ?>;
            color: <?php echo $fontColor; ?>;
            font-family: Arial, sans-serif;
            transition: background-color 0.5s ease;
            overflow-x: hidden;
            overflow-y: hidden;
        }
	.container {
            position:relative;
            top:-20px;
            left:-89.5px;
            width: 1047px;
            margin: 20px 320px;
        }
        .tab-container {
            display: flex;
            cursor: pointer;
            margin-bottom: 15px;
        }
        .tab {
            flex: 1;
            padding: 10px;
            text-align: center;
            background-color: #ddd;
            color: #333;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .tab:hover {
            background-color: #ccc;
        }
        .tab.active {
            background-color: #333;
            color: white;
        }
        .tab-content {
            display: none;
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            border-top: none;
            height:570px;
        }
        .tab-content.active {
            display: block;
        }
        .tab-content h2 {
            font-size: 24px;
            margin-top: 0;
            letter-spacing: 2px;
        }
        .tab-content label {
            font-size: 18px;
        }
        .tab-content button {
            padding: 10px 20px;
            margin-left:5px;
            background-color: black;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btnupdate {
            position:relative;
            width:120px;
            top:25px;
            left:-110px;
        }
        .tab-content h2 {
            padding-top:-30px;
            position:relative;
            font-size: 40px;
            font-family:verdana;
            text-transform:uppercase;
            letter-spacing: 5px;
            text-align:center;
        }
        #colorSettings .label2 {
            text-transform:uppercase;
            position:relative;
            left:430px;
            top:-110px;
            color:black;
            font-size:20px;
            font-family: verdana;
            letter-spacing:4px;
        }
        #colorSettings .input2 {
            position:relative;
            top:-40px;
            left:80px;
            width: 500px;
            height:50px;
        }
        #colorSettings .label1 {
            position:relative;
            left:380px;
            top:80px;
            color:black;
            font-size:20px;
            text-transform:uppercase;
            font-family: verdana;
            letter-spacing:4px;
        }
        #colorSettings .input1 {
            position:relative;
            top:145px;
            left:-35px;
            width: 500px;
            height:50px;
        }
        #colorSettings .btnsave {
            font-size:20px;
            letter-spacing:3px;
            background-color:orange;
            color:black;
            position:relative;
            left:260px;
            top:200px;
            width:510px;
            height:50px;
        }
        #colorSettings .btnupdate {
            font-size:20px;
            letter-spacing:3px;
            background-color:orange;
            color:black;
            position:relative;
            left:-260px;
            top:265px;
            width:510px;
            height:50px;
        }
        #colorSettings button:hover {
            background-color: #f0a150;
        }
        #colorSettings .label3 {
            position:relative;
            left:390px;
            top:20px;
            color:black;
            font-size:20px;
            text-transform:uppercase;
            font-family: verdana;
            letter-spacing:4px;
        }
        #colorSettings .txtpass1 {
            position:relative;
            top:80px;
            left:-10px;
            width: 500px;
            height:50px;
            border:1.5px solid black;
            border-radius:5px;
            padding-left:10px;
        }
        #logoShop img {
            position:relative;
            top:-50px;
            left:660px;
            width:350px;
            height:350px;
            box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
            border-radius:10px;
            background-color:#fff;
        }
        #logoShop .label1{
            position:relative;
            left:300px;
            top:30px;
            font-size:20px;
            text-transform:uppercase;
            font-family: verdana;
            letter-spacing:4px;
        }
        #logoShop .input1 {
            position:relative;
            top:90px;
            left:20px;
            width:250px;
            height:40px;
            font-size:20px;
            padding:8px;
            padding-left:130px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
        }
        #logoShop .label2 {
            position:relative;
            top:100px;
            left:330px;
            font-size:20px;
            text-transform:uppercase;
            font-family: verdana;
            letter-spacing:4px;
        }
        #logoShop #logo_path {
            position:relative;
            font-size:20px;
            top:150px;
            left:120px;
        }
        #logoShop .btnsave{
            position:relative;
            background-color:orange;
            font-size:20px;
            letter-spacing:4px;
            color:black;
            width:400px;
            height:50px;
            top:-120px;
            left:190px;
        }
        #logoShop button:hover {
            background-color: #f0a150;
        }
        #logoShop .label3 {
            position:relative;
            left:-150px;
            top:-230px;
            font-size:20px;
            text-transform:uppercase;
            letter-spacing:3px;
        }
        #logoShop .txtpass1 {
            position:relative;
            left:200px;
            top:-230px;
            width: 150px;
            padding:15px 230px 15px 10px;
            border:1.5px solid black;
            border-radius:5px;
        }
        #imageSlideshow input[type = "file"] {
            position:relative;
            left:300px;
            top:-5px;
            font-size:20px;
            padding-bottom:70px;
        }
        #imageSlideshow .input3 {
            position:relative;
            left:200px;
            font-size:20px;
        }
        #imageSlideshow img {
            position:relative;
            margin-bottom:10px;
            top:-590px;
            left:750px;
            max-width:270px;
            max-height:270px;
            border-radius:10px;
        }
        #imageSlideshow .label3 {
            position:relative;
            left:260px;
            top:-230px;
            font-size:20px;
            text-transform:uppercase;
            letter-spacing:3px;
        }
        #imageSlideshow #txtadmin {
            position:relative;
            left: -70px;
            top:-185px;
            width:400px;
            height:50px;
            border-radius:5px;
            padding-left:10px;
            border:1.5px solid black;
            font-family:verdana;
        }
        #imageSlideshow button {
            position:relative;
            background-color:orange;
            color:black;
            font-size:20px;
            letter-spacing:4px;
            font-family:verdana;
            width:415px;
            height:50px;
            left: 170px;
            top:40px;
        }
        #imageSlideshow .btnupdate {
            position:relative;
            background-color:orange;
            color:black;
            font-size:20px;
            letter-spacing:4px;
            font-family:verdana;
            width:415px;
            height:50px;
            left: 170px;
            top:-10px;
        }
        #imageSlideshow button:hover {
            background-color: #f0a150;
        }
        #label1 {
            position:relative;
            left:150px;
            top:-7px;
        }
        #label2 {
            position:relative;
            left:150px;
            top:-7px;
        }
        #label3 {
            position:relative;
            left:150px;
            top:-7px;
        }
        #cb1 {
            position:relative;
            top:-403px;
            left:125px;
        }
        #cb2 {
            position:relative;
            top:-306px;
            left:125px;
        }
        #cb3 {
            position:relative;
            top:-210px;
            left:125px;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        .sidebar{
            position: relative;
            top: 0px;
            left: 0px;
            position: fixed;
            width: 18vw;
            height:100vh;
            background-color: black;
        }
        .sidebar label {
            position: relative;
            left:-10px;
            letter-spacing:4px;
        }
        .admin-btn{
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 12px;
            height: 185px;
            width: 18vw;
            font-size: 20px;
            text-align: center;
            background-color: black;
            color: white;
            border: none;
            border-radius: 5px;
        }
        .logout{
            border-bottom-right-radius:  5px;
            border-bottom-left-radius: 5px;
        }
        .admin-btn img{
            position:relative;
            top:30px;
            left:-10px;
            height: 115px;
            width: 115px;
            object-fit: cover;
            border-radius: 70px;
        }
        .btn button, .logout{
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding-left: 15px;
            height: 8vh;
            width: 18vw;
            background-color:#191919;
            border: none;
            color: white; 
            font-size: 13px;     
        }
        a {
            text-decoration: none;
        }
        .btn button:hover{
            background-color:orange;
            transition: 0.3s;
        }

        i{
            padding:1rem;
        }
        .admin-name {
            position:relative;
            left:-10px;
            position: relative;
            font-family: impact;
            font-size: 30px;
            color: #fff; 
            letter-spacing: 5px;
            text-transform:uppercase; 
        }
        .admin-name:hover {
            color:orange;
        }


        .modal {
            position: fixed;
            top: 50%;
            left: 55%;
            transform: translate(-50%, -50%);
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 50px;
            height:110px;
            width: 400px;
            /* z-index: 600;
            display: none; */
            background-color:#FAF7F0;
            box-shadow: rgba(17, 17, 26, 0.1) 0px 4px 16px, rgba(17, 17, 26, 0.05) 0px 8px 32px;
        }

        .modal h2 {
            position:relative;
            top:-40px;
            left:40px;
            font-size:25px;
            margin-bottom: 20px; 
            font-family:verdana;
            text-transform:uppercase;
        }
        .modal input[type="password"] {
            position:relative;
            top:-40px;
            left:-15px;
            border-style:groove;
            border: 2px solid black;
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .modal button {
            position:relative;
            top:-35px;
            left:90px;
            padding: 10px 25px;
            background: orange;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .modal .btncancel {
            position:fixed;
            top:141.5px;
            left:250px;
            padding: 10px 27px;
            background: orange;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition:background 0.3s;

        }
        .modal button:hover {
            background-color: #ffca00;
        }

</style>

<div class="sidebar">
        <div class="content">
            <a href="admin-account.php?newUsername=<?php echo urlencode($newAdminName); ?>">
                <button class="admin-btn">
                    <img src="<?php echo $profile_picture; ?>" alt="">
                    <p class = "admin-name"> <?php echo $newAdminName; ?> </p>
                    <!-- <label> <?php echo $newAdminName; ?> </label> -->
                </button>
            </a>
            <div class="btn">
                <a href="dashboard.php"><button class="dashboard"> <i class="fa-solid fa-house-chimney" style="color: #ffffff;"></i> <span> DASHBOARD </span> </button></a>
                <a href="add-product.php"> <button class="product"> <i class="fa-solid fa-box-open" style="color: #ffffff;"></i> <span> PRODUCT </span> </button> </a>
                <a href="category-management.php"> <button class="category"> <i class="fa-solid fa-list" style="color: #ffffff;"></i> <span> CATEGORY </span> </button> </a>
                <a href="product-inventory.php"> <button class="inventory"> <i class="fa-solid fa-clipboard-list" style="color: #ffffff;"></i> <span> INVENTORY </span></button> </a>
                <a href=""> <button class="orders"> <i class="fa-solid fa-cart-shopping" style="color: #ffffff;"></i> <span> ORDERS </span></button> </a>
                <a href=""> <button class="reports"> <i class="fa-solid fa-chart-simple" style="color: #ffffff;"></i> <span> SALES </span> </button> </a>
                <a href="unlock-user.php"><button> <i class="fa-solid fa-user-group" style="color: #ffffff;"></i> <span> USERS </span></button></a>
                <a href="design-setting-admin-password.php"> <button><i class="fa-solid fa-gears" style="color: #ffffff;"></i> <span> DESIGN SETTING </span></button></a>
                <a href="login.php"><button class="logout"><i class="fa-solid fa-right-from-bracket" style="color: #ffffff;"></i> <span> LOG OUT</span></button></a>
            </div>
        </div>
    </div>




    <div class="container">
        <div class="tab-container">
            <div class="tab active" onclick="showTab('colorSettings')">Color Settings</div>
            <div class="tab" onclick="showTab('logoShop')">Logo & Shop Name</div>
            <div class="tab" onclick="showTab('imageSlideshow')">Image Slideshow</div>
        </div>

        <div id="colorSettings" class="tab-content active">
            <h2>Color Settings</h2>
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" id="colorForm">
                <label for="background_color" class = "label1">Background Color:</label>
                <input type="color" class = "input1" id="background_color" name="background_color" value="<?php echo $bgColor; ?>" required> <br><br>
                <label for="font_color" class = "label2">Font Color:</label>
                <input type="color" class = "input2" id="font_color" name="font_color" value="<?php echo $fontColor; ?>" required> <br><br>
                <button type="submit" class = "btnsave" name="updateColors">SAVE</button>
                <button type="button" class = "btnupdate" onclick="clearColors()">RESET</button>
                
            </form>
        </div>

        <div id="logoShop" class="tab-content">
            <h2>Logo & Shop Name</h2>
            <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" id="shopDetailsForm" enctype="multipart/form-data">
                <label for="shop_name" class = "label1">Shop Name:</label>
                <input type="text" class = "input1" id="shop_name" name="shop_name" value="<?php echo $shopName; ?>" required><br><br>
                <label for="logo_path" class = "label2">Logo:</label>
                <input type="file" name="logo_path" id="logo_path"><br><br>
                <img src="<?php echo $logoPath; ?>" alt="Logo" width="100px"> <br><br>
                <button type="submit" class = "btnsave" name="updateShopDetails">SAVE</button>
                
            </form>
        </div>
        </div>
    </div>

    <div class="overlay">
        <div class="modal">
            <h2>Admin Verification </h2>
            <?php if (!empty($error)) { echo "<div class='error'>$error</div>"; } ?>
            <form method="post">
                <input type="password" name="admin_password" placeholder="Enter Admin Password" required>
                <button type="submit">Confirm</button>
            </form>
            <a href = "dashboard.php"> <button type="submit" class = "btncancel"> Cancel </button> </a>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById(tabName).classList.add('active');
        }

        function clearColors() {
            document.getElementById("background_color").value = "#ffffff";
            document.getElementById("font_color").value = "#000000";
        }
    </script>

</body>
</html>



<script>
        function showTab(tabId) {
            document.querySelectorAll('.tab-content').forEach(tabContent => {
                tabContent.classList.remove('active');
            });
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById(tabId).classList.add('active');
            event.currentTarget.classList.add('active');
        }

        function clearColors() {
            document.getElementById('background_color').value = '#f5f5f5';
            document.getElementById('font_color').value = '#000000';
        }

    </script>