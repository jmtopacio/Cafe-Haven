<?php
include("header.php");
// session_start();

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalproject");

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
if (isset($_POST['new_address'])) {
    $newAddress = mysqli_real_escape_string($dbConnection, $_POST['new_address']);

    $sql = "UPDATE users SET address2 = '$newAddress' WHERE name = '$userName'";
    if (mysqli_query($dbConnection, $sql)) {
        $_SESSION['address2'] = $newAddress;

    } else {
        echo "<script>alert('Error updating address. Please try again.');</script>";
    }
}

if (isset($_POST['delete_secondary_address'])) {
    $sql = "UPDATE users SET address2 = NULL WHERE name = '$userName'";
    if (mysqli_query($dbConnection, $sql)) {
        unset($_SESSION['address2']);
        echo "<script>alert('Secondary address deleted successfully.');</script>";
    } else {
        echo "<script>alert('Error deleting secondary address. Please try again.');</script>";
    }
}

$query = "SELECT image_path, address, first_name, middle_name, last_name, contact_number, verify, address2 FROM users WHERE name='$userName'";
$result = mysqli_query($dbConnection, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    
    $_SESSION['image_path'] = $row['image_path'];
    $_SESSION['address'] = $row['address'];
    $_SESSION['first_name'] = $row['first_name'];
    $_SESSION['middle_name'] = $row['middle_name'];
    $_SESSION['last_name'] = $row['last_name'];
    $_SESSION['contact_number'] = $row['contact_number'];
    $_SESSION['verify'] = $row['verify'];  
    $_SESSION['address2'] = $row['address2'];  
}

if (isset($_POST['verify_account'])) {
    require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\Exception.php';
    require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\PHPMailer.php';
    require 'C:\xampp\htdocs\final\PHPMailer\PHPMailer\src\SMTP.php';

    $mail = new PHPMailer(true);
    try {
        $mail->SMTPDebug = 0; 
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'cafehavennn@gmail.com';
        $mail->Password = 'hzmx sdci oero giai'; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->setFrom('cafehavennn@gmail.com', 'Cafe Haven');
        $mail->addAddress($_SESSION['email'], $_SESSION['first_name']);
        $mail->isHTML(true);

        $verification_code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);
        $mail->Subject = 'Email verification';
        $mail->Body = '<p> Hello ' . $_SESSION['first_name'] . ',</p>' . 
                      '<p> Thank you for joining our coffee shop community! Please enter this code on our website to confirm your registration. We are excited to have you with us and look forward! Your verification code is :<b style="font-size: 20px;">' . $verification_code . '</b></p>';

        $mail->send();

        $sql = "UPDATE users SET verification_code = '$verification_code' WHERE name = '$userName'";
        mysqli_query($dbConnection, $sql);

        echo "<script>alert('Verification code sent to your email!');</script>";

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: " . $e->getMessage();
    }
}

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
                    overflow-y:hidden;
                }
                .settings {
                    position: relative;
                    top: 90px;
                    left: 0;
                    width: 100%;
                    height: 87vh; 
                    background-color: #f5f5f5;
                    overflow: hidden; 
                }
                .settings h1{
                    padding-top:-45px;
                    margin-top: 20px;
                    margin-left: 280px;
                    letter-spacing: 5px;
                    font-size: 40px;
                    font-family:verdana;
                    letter-spacing:4px;
                }
                .profile-con{
                    position: absolute;
                    left: 4%;
                    top: 10%;
                    width: 31.5vw;
                    height: 58vh;
                    border-radius: 25px;
                    background-color: transparent;
                }
                .profile-image{
                    padding: 30px;
                    margin-left:10px;
                    object-fit: cover;
                    width: 25vw;
                    height: 48vh;
                    border-radius:250px;
                }
                .profile-txt{
                    position: relative;
                    top: -20px;
                    left: 60px;
                    font-family: verdana;
                    text-transform:uppercase;
                    letter-spacing: 5px;
                    font-size: 22px;
                }
                .profile-con input[type="file"] {
                    position: absolute;
                    top: 105%;
                    left: 90px;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 15px;
                }
                .save-btn {
                    position: absolute;
                    padding: 15px 120px;
                    font-family: verdana;
                    text-transform:uppercase;
                    letter-spacing:4px;
                    font-size: 20px;
                    border: none;
                    border-radius: 5px;
                    top: 87%;
                    left: 7.5%;
                    background-color: orange;
                    color: black;
                }
                .save-btn:hover {
                    background-color: #ffca00; 
                    color: black;
                }
                .forms-content label{
                    font-size: 20px;
                    margin-left: 32px;
                    font-family: Arial, Helvetica, sans-serif;
                    letter-spacing: 3px;
                    margin-left: 700px;
                }
                .forms-content input[type="text"],
                .forms-content input[type="tel"]{
                    margin: 0;
                    padding: 12px;
                    padding-left: 15px;
                    margin-top: 15px;
                    margin-left: 700px;
                    font-size: 22px;
                    width: 25vw;
                }
                .p1 {
                    position:relative;
                    text-transform:uppercase;
                    left:-220px;
                }
                .p2 {
                    position:relative;
                    left:-220px;
                }
                .p3 {
                    position:relative;
                    text-transform:uppercase;
                    top:-110px;
                    left:160px;
                }
                .p4 {
                    position:relative;
                    top:-110px;
                    left:160px;
                }
                .p5 {
                    position:relative;
                    text-transform:uppercase;
                    left:-220px;
                    top:-100px;
                }
                .p6 {
                    position:relative;
                    left:-220px;
                    top:-100px;
                }
                .p7 {
                    position:relative;
                    text-transform:uppercase;
                    left:160px;
                    top:-210px;
                }
                .p8 {
                    position:relative;
                    left:160px;
                    top:-210px;
                }
                .p9 {
                    position:relative;
                    text-transform:uppercase;
                    left:-220px;
                    top:-200px;
                }
                .p10 {
                    position:relative;
                    left:-220px;
                    top:-200px;
                }
                .p11 {
                    position:relative;
                    text-transform:uppercase;
                    left:160px;
                    top:-310px;
                }
                .p12 {
                    position:relative;
                    left:160px;
                    top:-310px;
                }
                .p13{
                    position:relative;
                    top:-295px;
                    left:-220px;
                    text-transform:uppercase;
                }
                .p14{
                    position:relative;
                    top:-15px;
                    left:0px;
                }
                #verified {
                    position:relative;
                    left:186px;
                    top:-418px;
                }
                #not-verified {
                    position:relative;
                    top:-668px;
                    left:480px;
                }
                .profile-status a {
                    position:relative;
                    top:-400px;
                    left:190px;
                    font-size:15px;
                    text-decoration:none;
                    color:black;
                    text-transform:uppercase;
                    letter-spacing:3px;
                    font-family:verdana;
                }
                .profile-status label {
                    position:relative;
                    top:-420px;
                    left:190px;
                    font-size:15px;
                    text-decoration:none;
                    color:black;
                    text-transform:uppercase;
                    letter-spacing:3px;
                    font-family:verdana;
                }
                .profile-status a:hover {
                    text-decoration:underline;
                }
                #secadd {
                    position:relative;
                    top:35px;
                    left:-355px;
                    background-color: orange;
                    color: black; 
                    border-radius:5px; 
                    border:none;
                    font-size: 16px; 
                    padding: 7px 20px;
                }
                #secadd:hover {
                    background-color: #ffca00; 
                    color: black;
                }

        </style>
    </head>

    <body>


        <script>
            function updateProfileImage(newImagePath) {
            document.getElementById('profileImage').src = newImagePath;
            }
        </script>




<div class="settings">
        <h1>CUSTOMER ACCOUNT SETTINGS</h1>
    <form action="update-profile.php" class="forms" method="post" enctype="multipart/form-data">
        <div class="profile-con">
            <div id="profilePicturePreviewContainer"></div>
            <img id="profileImage" class="profile-image" src="<?php echo isset($_SESSION['image_path']) ? $_SESSION['image_path'] . '?' . time() : ''; ?>" alt="Profile Picture">
            <input type="file" id="profile_picture" name="profile_picture" accept="image/* ">
        </div>

        <div class="forms-content">
        <label for="new_username" class = "p1">Username:</label> <br>
        <input type="text" id="new_username" class = "p2" name="new_username" value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>" required /> <br> <br>

        <label for="first_name" class = "p3">First Name:</label> <br>
        <input type="text" id="first_name" class = "p4" name="first_name" placeholder="Enter your first name" value="<?php echo isset($_SESSION['first_name']) ? htmlspecialchars($_SESSION['first_name']) : ''; ?>" required /> <br> <br>

        <label for="middle_name" class = "p5">Middle Name:</label> <br>
        <input type="text" id="middle_name" class = "p6" name="middle_name" placeholder="Enter your middle name" value="<?php echo isset($_SESSION['middle_name']) ? htmlspecialchars($_SESSION['middle_name']) : ''; ?>" /> <br> <br>

        <label for="last_name" class = "p7">Last Name:</label> <br>
        <input type="text" id="last_name" class = "p8" name="last_name" placeholder="Enter your last name" value="<?php echo isset($_SESSION['last_name']) ? htmlspecialchars($_SESSION['last_name']) : ''; ?>" required /> <br> <br>

        <label for="address" class = "p9">Address:</label> <br>
        <input type="text" id="address" class = "p10" name="address" placeholder="Enter your address" value="<?php echo isset($_SESSION['address']) ? htmlspecialchars($_SESSION['address']) : ''; ?>" required /> <br> <br>
        <label for="contact_number" class = "p11">Contact Number:</label><br>
        <input type="text" id="contact_number" class = "p12" name="contact_number" pattern="[0-9]{11}" value="<?php echo $_SESSION['contact_number']; ?>"><br>

        <label for="new_address" class="p13">Secondary Address:</label><br>
           <div style=" position: relative; top: -285px; left: -220px;">
        <input 
        type="text" 
        class="p14" 
        id="new_address" 
        name="new_address" 
        placeholder="Add a new address" 
        value="<?php echo isset($_SESSION['address2']) ? htmlspecialchars($_SESSION['address2']) : ''; ?>" 
        style="flex-grow: 1;">
        <button type="submit" name="delete_secondary_address" id = "secadd" title="Delete Secondary Address"> Delete </button> </div>

        <button type="submit" class="save-btn"> Save </button>

        
        </div>
    </form>



    <div class="profile-status">
    <?php if ($_SESSION['verify'] == 1): ?>
        <p style="color: green; font-weight: bold;"> <label> VERIFIED </label>
            <i id = "verified"class="fa fa-check-circle" style="color: blue; font-size: 24px;"></i> 
        </p>
    <?php else: ?>
        <a href="resend-verification.php?username=<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?> "> non-verify </a>
    <?php endif; ?>
</div>
    </div>



    <script>
        function validateForm() {
            var contactNumber = document.getElementById("contact_number").value;
            var pattern = /^[0-9]{11}$/;
            if (!pattern.test(contactNumber)) {
                alert("Please enter a valid 11-digit contact number.");
                return false;
            }
            return true;
        }
        function validateDeleteSecondaryAddress() {
        var secondaryAddress = document.getElementById("new_address").value.trim();
        if (secondaryAddress === "") {
            alert("Error: The secondary address field is empty. Please enter an address to delete.");
        } else {
            var form = document.querySelector('form');
            form.submit();
        }
    }


    </script>

</body>
</html>