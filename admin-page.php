<?php
session_start(); // Ensure session_start() is called at the top

$conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

// Handle logout logic at the start to prevent output issues
if (isset($_POST['logout'])) {
    header("Location: login.php");
    exit(); // Always exit after header redirection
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia&effect=neon|outline|emboss|shadow-multiple">
    <title>ADMIN PAGE</title>
    <style>
         body{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: white;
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
        button{
            margin-top:-4.10px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="content">
            <a href="admin-account.php?newUsername=<?php echo urlencode($newAdminName); ?>">
                <button class="admin-btn">
                    <img src="<?php echo $profile_picture; ?>" alt="">
                    <p class="admin-name"> <?php echo $newAdminName; ?> </p>
                </button>
            </a>
            <div class="btn">
                <a href="dashboard.php"><button class="dashboard"> <i class="fa-solid fa-house-chimney" style="color: #ffffff;"></i> <span> DASHBOARD </span> </button></a>
                <a href="add-product.php"> <button class="product"> <i class="fa-solid fa-box-open" style="color: #ffffff;"></i> <span> PRODUCT </span> </button> </a>
                <a href="category-management.php"> <button class="category"> <i class="fa-solid fa-list" style="color: #ffffff;"></i> <span> CATEGORY </span> </button> </a>
                <a href="product-inventory.php"> <button class="inventory"> <i class="fa-solid fa-clipboard-list" style="color: #ffffff;"></i> <span> INVENTORY </span></button> </a>
                <a href="orders.php"> <button class="orders"> <i class="fa-solid fa-cart-shopping" style="color: #ffffff;"></i> <span> ORDERS </span></button> </a>
                <a href="pos.php"> <button class="pos"> <i class="fa-solid fa-cash-register" style="color: #ffffff;"></i> <span> POS </span> </button> </a>
                <a href="queue.php"> <button class="pos"> <i class="fa-solid fa-cash-register" style="color: #ffffff;"></i> <span> QUEUE </span> </button> </a>
                <a href="unlock-user.php"><button> <i class="fa-solid fa-user-group" style="color: #ffffff;"></i> <span> CUSTOMER</span></button></a>
                <a href="customer-design-setting.php"> <button><i class="fa-solid fa-gears" style="color: #ffffff;"></i> <span> DESIGN SETTING </span></button></a>
                <form method="post">
                    <button type="submit" name="logout" class="logout">
                        <i class="fa-solid fa-right-from-bracket" style="color: #ffffff;"></i> <span> LOG OUT</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
