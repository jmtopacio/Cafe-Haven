<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

$userName = isset($_GET['user']) ? $_GET['user'] : '';

if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    $_SESSION = array();

    if (session_status() == PHP_SESSION_ACTIVE) {
        session_destroy();
    }

    header("Location: http://localhost/finalProject/no-account-landing-page.php");
    exit;
}

$productId = isset($_GET['id']) ? $_GET['id'] : 0;
$productName = isset($_GET['name']) ? $_GET['name'] : '';
$quantity = isset($_GET['quantity']) ? $_GET['quantity'] : 1;
$addOns = isset($_GET['addOns']) ? $_GET['addOns'] : '';

// Get user ID
$userQuery = "SELECT id FROM users WHERE name = ?";
$userStatement = mysqli_prepare($dbConnection, $userQuery);
mysqli_stmt_bind_param($userStatement, "s", $userName);
mysqli_stmt_execute($userStatement);
$userResult = mysqli_stmt_get_result($userStatement);

if (!$userResult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

$userRow = mysqli_fetch_assoc($userResult);
$user_id = isset($userRow['id']) ? $userRow['id'] : 0;

$productInfoQuery = "SELECT image, price FROM product WHERE id = ?";
$productInfoStatement = mysqli_prepare($dbConnection, $productInfoQuery);
mysqli_stmt_bind_param($productInfoStatement, "i", $productId);
mysqli_stmt_execute($productInfoStatement);
$productInfoResult = mysqli_stmt_get_result($productInfoStatement);

if (!$productInfoResult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

$productInfoRow = mysqli_fetch_assoc($productInfoResult);
$productImage = isset($productInfoRow['image']) ? $productInfoRow['image'] : '';
$price = isset($productInfoRow['price']) ? $productInfoRow['price'] : 0.0;


$cupSize = isset($_GET['cupSize']) ? $_GET['cupSize'] : ''; 

$addOns = isset($_GET['addOns']) ? explode(',', $_GET['addOns']) : [];
$addOnsString = '';

foreach ($addOns as $addOnName) {
    $addOnsString .= $addOnName . ','; 
}


$addOnsString = rtrim($addOnsString, ',');

$totalPrice = $price * $quantity;

$cartQuery = "SELECT * FROM cart WHERE user_id = ? AND product_id = ? AND cup_size = ? AND add_ons = ?";
$cartStatement = mysqli_prepare($dbConnection, $cartQuery);
mysqli_stmt_bind_param($cartStatement, "iiss", $user_id, $productId, $cupSize, $addOnsString);
mysqli_stmt_execute($cartStatement);
$cartResult = mysqli_stmt_get_result($cartStatement);

if (!$cartResult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

if (mysqli_num_rows($cartResult) > 0) {
    $cartRow = mysqli_fetch_assoc($cartResult);
    $currentQuantity = $cartRow['quantity'];
    $newQuantity = $currentQuantity + $quantity; 

    $updateQuery = "UPDATE cart SET quantity = ?, total_price = ? WHERE id = ?";
    $updateStatement = mysqli_prepare($dbConnection, $updateQuery);
    mysqli_stmt_bind_param($updateStatement, "idi", $newQuantity, $totalPrice, $cartRow['id']);
    $updateResult = mysqli_stmt_execute($updateStatement);

    if ($updateResult) {
        echo '<script>';
        echo 'alert("Quantity updated successfully!");';
        echo 'window.history.back();'; 
        echo '</script>';
    } else {
        die("Error in SQL query: " . mysqli_error($dbConnection));
    }
} else {
    mysqli_begin_transaction($dbConnection);

    $insertQuery = "INSERT INTO cart (user_id, product_id, product_name, quantity, product_image, price, cup_size, add_ons, total_price) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $insertStatement = mysqli_prepare($dbConnection, $insertQuery);
    mysqli_stmt_bind_param($insertStatement, "iissdssss", $user_id, $productId, $productName, $quantity, $productImage, $price, $cupSize, $addOnsString, $totalPrice);
    $insertResult = mysqli_stmt_execute($insertStatement);

    if ($insertResult) {
        mysqli_commit($dbConnection);
        echo '<script>';
        echo 'alert("Product added to the cart successfully!");';
        echo 'window.history.back();'; 
        echo '</script>';
    } else {
        mysqli_rollback($dbConnection);
        die("Error in SQL query: " . mysqli_error($dbConnection));
    }
}

mysqli_close($dbConnection);
?>