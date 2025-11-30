<?php 
ob_start();
include('header.php'); 
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

session_start();

if (isset($_SESSION['user_name'])) {
    $userName = $_SESSION['user_name'];
} else {
    header("Location: http://localhost/final/login.php");
    exit;
}

if (isset($_POST['checkout_items'])) {
    if (!empty($_POST['selected_items'])) {
        $_SESSION['selected_items'] = $_POST['selected_items'];
        header("Location: checkout.php?user=$userName");
        exit;
    }
}

if (isset($_POST['delete_items'])) {
    if (!empty($_POST['selected_items'])) {
        $selectedItems = explode("-", $_POST['selected_items']);
        $deletedCount = 0;

        foreach ($selectedItems as $selectedItem) {
            $selectedItem = intval($selectedItem);
            $deleteQuery = "DELETE FROM cart WHERE id = ?";
            $deleteStatement = mysqli_prepare($dbConnection, $deleteQuery);
            mysqli_stmt_bind_param($deleteStatement, "i", $selectedItem);
            $deleteResult = mysqli_stmt_execute($deleteStatement);

            if ($deleteResult) {
                $deletedCount++;
            }
        }

        if ($deletedCount > 1) {
            echo "<script> alert('Successfully Removed $deletedCount items from your cart.'); window.location.href = 'cart.php'; </script>";
        } else {
            echo "<script> alert ('Successfully Removed!'); window.location.href = 'cart.php'; </script>";
        }
        exit;
    } else {
        echo "<script> alert ('No items were selected to delete!'); window.location.href = 'cart.php'; </script>";
        exit;
    }
}

if (isset($_POST['update_quantity'])) {
    $cartItemId = $_POST['cart_item_id'];
    $newQuantity = $_POST['new_quantity'];

    $updateQuery = "UPDATE cart SET quantity = ? WHERE id = ?";
    $updateStatement = mysqli_prepare($dbConnection, $updateQuery);
    mysqli_stmt_bind_param($updateStatement, "ii", $newQuantity, $cartItemId);
    $updateResult = mysqli_stmt_execute($updateStatement);

    if ($updateResult) {
        echo "<script> alert('Quantity updated successfully!'); window.location.href = 'cart.php'; </script>";
    } else {
        echo "<script> alert('Failed to update quantity.'); window.location.href = 'cart.php'; </script>";
    }
    exit;
}

$userIdQuery = "SELECT id FROM users WHERE name = ?";
$userIdStmt = mysqli_prepare($dbConnection, $userIdQuery);
mysqli_stmt_bind_param($userIdStmt, "s", $userName);
mysqli_stmt_execute($userIdStmt);
$userIdResult = mysqli_stmt_get_result($userIdStmt);
$userRow = mysqli_fetch_assoc($userIdResult);
$user_id = $userRow['id'];

$cartItemsQuery = "SELECT 
    c.id, 
    c.product_name, 
    c.quantity, 
    c.price AS product_price, 
    p.image, 
    cs.size AS cup_size_name, 
    cs.price AS cup_size_price, 
    c.add_ons AS add_ons_name
FROM 
    cart c
JOIN 
    product p ON c.product_id = p.id
LEFT JOIN 
    cup_size cs ON c.cup_size = cs.id
WHERE 
    c.user_id = ?";

$cartItemsStatement = mysqli_prepare($dbConnection, $cartItemsQuery);
if (!$cartItemsStatement) {
    die("Cart query preparation failed: " . mysqli_error($dbConnection));
}

mysqli_stmt_bind_param($cartItemsStatement, "i", $user_id);
mysqli_stmt_execute($cartItemsStatement);
$cartItemsResult = mysqli_stmt_get_result($cartItemsStatement);

$totalQuantity = 0;
$totalPrice = 0;

function getAddOnPrice($addOnName, $dbConnection) {
    $query = "SELECT price FROM add_ons WHERE des = ?";
    $stmt = mysqli_prepare($dbConnection, $query);
    mysqli_stmt_bind_param($stmt, "s", $addOnName);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    return $row['price'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en"> 
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    cart.php

<style>
       body {
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
            font-family: Arial, sans-serif;
        }

        .cart-container {          
            padding: 20px;
        }

    .row-fields {
        margin-top: 20px;
        display: grid;
        grid-template-columns: 1fr 2fr 1fr 1fr 1fr 1fr 1fr;
        gap: 30px;
        color: black;
        padding: 10px;
        font-weight: bold;
        text-align: center; 
        }
        .row-fields p:nth-of-type(2), 
        .items p:first-of-type { 
            text-align: left; 
            margin-left: 50px; 
        }
        .row-fields p:nth-of-type(1){
            margin-left:-50px;
            
        }
        .items input.qtyy { 
            margin-left: -15px; 
        }
        .row-fields p:nth-of-type(3){
            margin-left:-55px;
        }

.items {

    display: grid;
    grid-template-columns: 1fr 2fr 1fr 1fr 1fr 1fr 1fr;
    gap: 10px;
    align-items: center;
    background: #fff;
    padding: 10px;
    margin: 10px 0;
    border-radius: 5px;
    border: 1px solid #ddd;
    text-align: center; 
}

        .items img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            margin-right: 10px;
        }

        .items input[type="checkbox"] {
            margin-right: 10px;
        }

        .items p {
            margin: 0;
        }
        .total-container {
            position: fixed;
            bottom: 0; 
            left: 0;
            width: 100%; 
            height:20px;
            padding: 15px;
            background-color: black; 
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100; 
        }

        .total-container span {
            font-size: 1.2rem;
        }

        .total-container button {
            position:relative;
            left:-30px;
            padding: 7px 22px;
            background-color: orange;
            color: black;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .total-container button:hover{
            background-color: #ffca00; 

        }
        .editqty:hover {
            background-color: #ffca00; 
            
        }

        .editqty {
    margin-left:30px;
    padding: 7px 20px; 
    background-color: orange;
    color: black;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    width: 80px; 
    font-size: 14px; 
}

        .qtyy {
            margin-left:25px;
            width: 80px;
            height:20px;
            border-radius:5px;
            border-style:groove;
            border:1.5px solid black;
        }
    </style>
</head>
<body>
    <div class="cart-container">
        <div class="row-fields">
            <p>Product</p>
            <p>Product Name</p>
            <p>Quantity</p>
            <p>Update</p>
            <p>Price</p>
            <p>Total</p>
            <p>Action</p>
        </div>
        
        <?php while ($cartItem = mysqli_fetch_assoc($cartItemsResult)):
            $quantity = $cartItem['quantity'];
            $price = $cartItem['product_price'];
            $cupSizePrice = isset($cartItem['cup_size_price']) ? $cartItem['cup_size_price'] : 0;
            $addOnsPrice = 0;

            if (!empty($cartItem['add_ons_name'])) {
                $addOns = explode(',', $cartItem['add_ons_name']);
                foreach ($addOns as $addOn) {
                    $addOnsPrice += getAddOnPrice($addOn, $dbConnection);
                }
            }
            $itemTotalPrice = $quantity * ($price + $cupSizePrice + $addOnsPrice);
            $totalQuantity += $quantity;
            $totalPrice += $itemTotalPrice;
            ?>

            <form method="post" action="cart.php">
                <div class="items">
                    <img src="img/<?php echo $cartItem['image']; ?>" alt="<?php echo $cartItem['product_name']; ?>">
                    <p><?php echo $cartItem['product_name']; ?></p>
                    <input type="hidden" name="cart_item_id" value="<?php echo $cartItem['id']; ?>">
                    <input type="number" class="qtyy" name="new_quantity" value="<?php echo $cartItem['quantity']; ?>" min="1">
                    <button type="submit" class="editqty" name="update_quantity"> Edit </button>
                    <p>₱ <?php echo $cartItem['product_price']; ?></p>
                    <p>₱ <?php echo $itemTotalPrice; ?></p>
                    <input type="checkbox" name="selected_items[]" value="<?php echo $cartItem['id']; ?>">
                </div>
            </form> 
        <?php endwhile; ?>
    </div>

    <div class="total-container">
        <span>Total Quantity: <?php echo $totalQuantity; ?></span>
        <span>Total Price: ₱ <?php echo number_format($totalPrice, 2); ?></span>
        <form method="post" style="display:inline;" id="cartForm" action="cart.php?user=<?php echo $userName; ?>">
            <input type="hidden" id="item-ids" name="selected_items">
            <button class="delete-button" type="submit" name="delete_items" onclick="setItems()"> Remove </button>
            <button type="submit" name="checkout_items" onclick="setItems()">Checkout</button>
        </form>
    </div>

    <script>
    function setItems() {
        const items = document.querySelectorAll('input[name="selected_items[]"]:checked');
        const ids = [];
        items.forEach(item => {
            ids.push(item.value);
        });
        document.getElementById('item-ids').value = ids.join('-');
    }
    </script>
</body>
</html>

<?php ob_end_flush(); ?>