<?php
include('admin-page.php');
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
            echo "<script>alert('Updated Successfully');</script>";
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

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                padding-top:10px;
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
                top:-70px;
                color:black;
                font-size:20px;
                font-family: verdana;
                letter-spacing:4px;
            }
            #colorSettings .input2 {
                position:relative;
                top:-10px;
                left:80px;
                width: 500px;
                height:50px;
            }
            #colorSettings .label1 {
                position:relative;
                left:380px;
                top:120px;
                color:black;
                font-size:20px;
                text-transform:uppercase;
                font-family: verdana;
                letter-spacing:4px;
            }
            #colorSettings .input1 {
                position:relative;
                top:180px;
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
                top:120px;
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
                top:185px;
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
                top:-100px;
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
                top:-210px;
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
                margin-bottom:5px;
                top:-545px;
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
                top:-70px;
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
                top:-115px;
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
            #newimg {
                width: 300px;
            }
            .report-btn {
            position: relative;
            top: -10px;
            left: 0%;
            padding: 20px 20px 20px 20px;
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
            color: black;
            border: none;
            border-radius: 5px;
            margin-bottom:-30px;
        }
        .report-btn:hover{
            color: black;
            background-color: #ffca00;
        }
</style>



    <div class="container">
        <div class="tab-container">
            <div class="tab active" onclick="showTab('colorSettings')">Color Settings</div>
            <div class="tab" onclick="showTab('logoShop')">Logo & Shop Name</div>
            <a href="image-slider.php"><div class="tab" id = "newimg" onclick="showTab('imageSlideshow')">Image Slideshow</div></a>
        </div>


        <button class="report-btn" onclick="generateReport()"> Generate Report</button>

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

        function generateReport() {
            window.location.href = 'design-setting-report.php';
        }

    </script>