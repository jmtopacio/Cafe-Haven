<?php include('admin-page.php');?>

<?php
$existingFullname = "";
$existingUsername = "";
$existingAddress = "";
$existingPhonenumber = "";
$existingImage = "";  

$conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

if ($conn) {
    $selectInfoSql = "SELECT * FROM admin WHERE email = 'admin@gmail.com'";
    $result = mysqli_query($conn, $selectInfoSql);

    if ($result) {
        $row = mysqli_fetch_assoc($result);

        if ($row) {
            $existingFullname = $row['fullname'];
            $existingUsername = $row['username'];
            $existingAddress = $row['address'];
            $existingPhonenumber = $row['phone_number'];
            $existingImage = $row['image'];
        }

        mysqli_free_result($result);
    } else {
        echo "<script>alert('Error fetching admin information: " . mysqli_error($conn) . "');</script>";
    }

    mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACCOUNT SETTINGS</title>
    <style>

        body {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f5f5f5;
            overflow-x: hidden;
            overflow-y: hidden;
        }
        .account-form {
            position: absolute;
            top: 35px;
            left: 233px;
            padding: 10px;
            background-color: #eee;
            border-top-right-radius: 5px;
            border-bottom-right-radius: 5px;
            border-bottom-left-radius: 5px;
            width: 80vw;
            height: 88.9vh;
        }
        .account-form h1 {
            margin: 0;
            padding: 0;
            margin-top: 30px;
            margin-left: 30px;
            font-size: 30px;
            letter-spacing:3px;
            font-family:verdana;
        }
        .account-form p {
            margin: 0;
            padding: 0;
            margin-top: 10px;
            margin-left: 120px;
            font-family: Arial, Helvetica, sans-serif;
            color: orange;
            font-size: 20px;
        }

        .account-form input[type="text"],
        .account-form input[type="password"] {
            margin: 0;
            padding: 12px;
            padding-left: 15px;
            margin-top: 15px;
            margin-left: 30px;
            font-size: 22px;
            width: 38vw;
        }
        .account-form input[type="file"] {
            position: absolute;
            top: 70%;
            left: 67%;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
        }
        .imageProd {
            position: absolute;
            left: 59%;
            top: 2.6%;
            width: 28.5vw;
            height: 53vh;
            border-radius: 5px;
            background-color: transparent;
            border-radius:20px;
            
        }
        .imageProd img {
            padding-top:20px;
            padding-bottom:20px;
            padding-left:20px;
            padding-right:20px;
            object-fit: cover;
            width: 25.2vw;
            height: 46.5vh;
            border-radius: 210px;
            
        }
        .save {
            position: absolute;
            padding: 15px 140px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 20px;
            border: none;
            border-radius: 5px;
            top: 77%;
            left: 59%;
            background-color: #ffca00;
            color: black;
            letter-spacing:3px;
        }
        .save:hover {
            background-color: #f0a150;
        }
        .tab-container {
            display: flex;
            margin-top:0px;
            margin-bottom: 20px;
            margin-left: 230px;
            font-family: Arial, Helvetica, sans-serif;
        }
        .tab {
            padding: 10px 20px;
            margin-right: 0px;
            cursor: pointer;
        }
        .tab:hover {
            background-color: #eee;
        }

        .active-tab {
            background-color: #eee;
        }

        .tflabel{
            font-size: 18px;
            margin-left: 32px;
            font-family: Arial, Helvetica, sans-serif;
        }
        .profile{
            position: relative;
            top: 5px;
            left: 45px;
            font-size:25px;
            font-family: Arial, Helvetica, sans-serif;
            letter-spacing:5px;
        }
    </style>
</head>
<body>
    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    if (isset($_POST["changePassword"])) {
        $newPassword = $_POST["newPassword"];
        $confirmPassword = $_POST["confirmPassword"];

        if ($newPassword !== $confirmPassword) {
            echo "<script>alert('New password and confirm password do not match.');</script>";
        } else {

            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

            $updateSql = "UPDATE admin SET password = '$hashedPassword' WHERE email = 'admin@gmail.com'";
            mysqli_query($conn, $updateSql);

            echo "<script>alert('Default admin password changed successfully.');</script>";
        }
    }

    if (isset($_POST["changeInfo"])) {
        $full_name = $_POST["newFullname"];
        $username = $_POST["newUsername"];
        $address = $_POST["newAddress"];
        $phone_number = $_POST["newPhonenumber"];

        if (isset($_FILES["newImg"]) && $_FILES["newImg"]["error"] == 0) {
            $uploadDir = "img/"; 
        
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
        
            $uploadFile = $uploadDir . basename($_FILES["newImg"]["name"]);
        
            if (move_uploaded_file($_FILES["newImg"]["tmp_name"], $uploadFile)) {
                $profile_picture = $uploadFile;
            } else {
                echo "<script>alert('Failed to upload profile picture. Error: " . $_FILES["newImg"]["error"] . "');</script>";
            }
        }

        $conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
        $updateInfoSql = "UPDATE admin SET fullname = ?, username = ?, address = ?, phone_number = ?, image = ? WHERE email = 'admin@gmail.com'";

        $stmt = mysqli_prepare($conn, $updateInfoSql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssss", $full_name, $username, $address, $phone_number, $profile_picture);

            if (mysqli_stmt_execute($stmt)) {
                echo "<script>alert('Admin information updated successfully.'); document.location.href = 'admin-account.php';</script>";
            } else {
                echo "<script>alert('Error updating admin information: " . mysqli_error($conn) . "');</script>";
            }

            mysqli_stmt_close($stmt);
        } else {
            echo "<script>alert('Error preparing statement: " . mysqli_error($conn) . "');</script>";
        }

        mysqli_close($conn);
    }
    ?>
    <div class="tab-container">
        <div class="tab active-tab" onclick="showTab('account')">Account Settings</div>
        <div class="tab" onclick="showTab('password')">Password Settings</div>
    </div>

    <div id="account-tab">
        <div class="account-form">
            <h1>ADMIN ACCOUNT SETTINGS</h1>
            <br> <br>

            <form method="POST" enctype="multipart/form-data">
                <label class="tflabel"> FULL NAME</label> <br>
                <input type="text" id="newFullname" name="newFullname" placeholder="Full Name" value="<?= isset($existingFullname) ? htmlspecialchars($existingFullname) : ''; ?>" required /><br><br>
                
                <label class="tflabel"> USERNAME</label> <br>
                <input type="text" id="newUsername" name="newUsername" placeholder="Username" value="<?= isset($existingUsername) ? htmlspecialchars($existingUsername) : ''; ?>" required /><br><br>
                
                <label class="tflabel"> ADDRESS</label> <br>
                <input type="text" id="newAddress" name="newAddress" placeholder="Address" value="<?= isset($existingAddress) ? htmlspecialchars($existingAddress) : ''; ?>" required /><br><br>
                
                <label class="tflabel"> PHONE NUMBER</label> <br>
                <input type="text" id="newPhonenumber" name="newPhonenumber" placeholder="Phone Number" value="<?= isset($existingPhonenumber) ? htmlspecialchars($existingPhonenumber) : ''; ?>" required /><br><br>

                <div class="imageProd">
                    <img src="<?= htmlspecialchars($existingImage); ?>" id="imagePreview" alt="Image Preview">
                    <span class="profile"> PROFILE PICTURE </span>
                </div>

                <input type="file" id="newImg" name="newImg" onchange="previewImage(this);"><br><br>
                <input class="save" type="submit" name="changeInfo" value=" SAVE "><br><br>
            </form>
        </div>
    </div>    

    <div id="password-tab" style="display: none;">
        <?php include 'admin-password-settings.php'; ?>
    </div>

    <script>

        function showTab(tabName) {
            if (tabName === 'account') {
                document.getElementById('account-tab').style.display = 'block';
                document.getElementById('password-tab').style.display = 'none';
                document.querySelector('.tab.active-tab').classList.remove('active-tab');
                document.querySelectorAll('.tab')[0].classList.add('active-tab');
            } else if (tabName === 'password') {
                document.getElementById('password-tab').style.display = 'block';
                document.getElementById('account-tab').style.display = 'none';
                document.querySelector('.tab.active-tab').classList.remove('active-tab');
                document.querySelectorAll('.tab')[1].classList.add('active-tab');
                }
        }
        function previewImage(input) {
            var preview = document.getElementById('imagePreview');
            var file = input.files[0];
            var reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
            };

            if (file) {
                reader.readAsDataURL(file);
            } else {
                preview.src = "no-image.webp";
            }
        }

        document.querySelector("form").addEventListener("submit", function(event) {
    var phoneNumber = document.getElementById("newPhonenumber").value;

    if (phoneNumber.length !== 11 || !phoneNumber.startsWith("09")) {
        event.preventDefault(); 
        alert("Invalid number.");
    }
});
    </script>
</body>
</html>
