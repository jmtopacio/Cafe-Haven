<?php
ob_start();
include('header.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

session_start();

if (isset($_SESSION['user_name'])) {
    $userName = $_SESSION['user_name'];

    $userQuery = "SELECT first_name, middle_name, last_name, address, contact_number FROM users WHERE name = ?";
    $userStatement = mysqli_prepare($dbConnection, $userQuery);
    mysqli_stmt_bind_param($userStatement, "s", $userName);
    mysqli_stmt_execute($userStatement);
    $userResult = mysqli_stmt_get_result($userStatement);
    $userDetails = mysqli_fetch_assoc($userResult);

    $fullName = $userDetails['first_name'] . " " . $userDetails['middle_name'] . " " . $userDetails['last_name'];
    $address = $userDetails['address'];
    $contactNumber = $userDetails['contact_number'];
} else {
    header("Location: login.php");
    exit;
}

if (!empty($_SESSION["selected_items"])) {
    $selectedItems = $_SESSION['selected_items'];
    $ids = explode("-", $selectedItems);
    $ids = array_filter($ids, 'strlen');

    $selectQuery = "SELECT * FROM cart WHERE id IN (" . implode(',', $ids) . ")";
    $selectResult = mysqli_query($dbConnection, $selectQuery);

    if (!$selectResult) {
        die("Error in SQL query: " . mysqli_error($dbConnection));
    }
} else {
    echo "Session data not found.";
    exit;
}

$userQuery = "SELECT id FROM users WHERE name = ?";
$userStatement = mysqli_prepare($dbConnection, $userQuery);
mysqli_stmt_bind_param($userStatement, "s", $userName);
mysqli_stmt_execute($userStatement);
$userResult = mysqli_stmt_get_result($userStatement);
$userData = mysqli_fetch_assoc($userResult);
$userId = $userData['id'];



function getAddOnDescriptions($addOns, $dbConnection) {
    if (empty($addOns)) {
        return [[], []];
    }

    $addOnDescriptions = [];
    $addOnPrices = [];
    $addOnArray = explode(",", $addOns);

    foreach ($addOnArray as $addOn) {
        $addOnQuery = "SELECT des, price FROM add_ons WHERE des = ?";
        $addOnStatement = mysqli_prepare($dbConnection, $addOnQuery);
        mysqli_stmt_bind_param($addOnStatement, "s", $addOn);
        mysqli_stmt_execute($addOnStatement);
        $addOnResult = mysqli_stmt_get_result($addOnStatement);

        if ($addOnData = mysqli_fetch_assoc($addOnResult)) {
            $addOnDescriptions[] = $addOnData['des'];
            $addOnPrices[] = (float)$addOnData['price'];
        }
    }

    return [$addOnDescriptions, $addOnPrices];
}

function getCupSizePrice($cupSizeId, $dbConnection) {
    $cupSizeQuery = "SELECT price FROM cup_size WHERE id = ?";
    $cupSizeStatement = mysqli_prepare($dbConnection, $cupSizeQuery);
    mysqli_stmt_bind_param($cupSizeStatement, "i", $cupSizeId);
    mysqli_stmt_execute($cupSizeStatement);
    $cupSizeResult = mysqli_stmt_get_result($cupSizeStatement);
    $cupSizeData = mysqli_fetch_assoc($cupSizeResult);
    return $cupSizeData['price'] ?? 0;
}

function getCupSizeName($cupSizeId, $dbConnection) {
    $cupSizeQuery = "SELECT size FROM cup_size WHERE id = ?";
    $cupSizeStatement = mysqli_prepare($dbConnection, $cupSizeQuery);
    mysqli_stmt_bind_param($cupSizeStatement, "i", $cupSizeId);
    mysqli_stmt_execute($cupSizeStatement);
    $cupSizeResult = mysqli_stmt_get_result($cupSizeStatement);
    $cupSizeData = mysqli_fetch_assoc($cupSizeResult);
    return $cupSizeData['size'] ?? 'Unknown';
}

if (isset($_POST['confirm_checkout'])) {
    $error = '';
    $totalPrice = 0;
    $date = date('Y-m-d H:i:s');
    $status = 'Pending';
    $paymentMethod = $_POST['paymentMethod'];

    if (empty($_FILES['uploadImage']['name'])) {
        echo "<script>alert('Please upload a payment proof before confirming checkout.'); window.history.back();</script>";
        exit;
    }

    if (!empty($error)) {
        echo "<p style='color: red; font-weight: bold;'>$error</p>";
    } else {
        if (!empty($_FILES['uploadImage']['name'])) {
            $uploadDir = "uploads/";
            $filePath = $uploadDir . basename($_FILES['uploadImage']['name']);
            move_uploaded_file($_FILES['uploadImage']['tmp_name'], $filePath);
        } else {
            $filePath = "default-payment.jpg";
        }

        $transactionId = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

        foreach ($ids as $cartItemId) {
            $cartQuery = "SELECT * FROM cart WHERE id = ?";
            $cartStatement = mysqli_prepare($dbConnection, $cartQuery);
            mysqli_stmt_bind_param($cartStatement, "i", $cartItemId);
            mysqli_stmt_execute($cartStatement);
            $cartResult = mysqli_stmt_get_result($cartStatement);
            $cartItem = mysqli_fetch_assoc($cartResult);

            $productId = $cartItem['product_id'];
            $productName = $cartItem['product_name'];
            $quantity = $cartItem['quantity'];
            list($addOnsDescriptions, $addOnsPrices) = getAddOnDescriptions($cartItem['add_ons'], $dbConnection);
            $cupSizeId = $cartItem['cup_size'];
            $cupSize = getCupSizeName($cupSizeId, $dbConnection);
            $itemPrice = $cartItem['price'];
            $image = $cartItem['image'] ?? 'gcash.jpg';

            $cupSizePrice = getCupSizePrice($cupSizeId, $dbConnection);
            $addOnsTotalPrice = array_sum($addOnsPrices);
            $itemTotal = ($itemPrice + $cupSizePrice + $addOnsTotalPrice) * $quantity;
            $totalPrice += $itemTotal;

            $addOnsDescriptionsString = implode(", ", $addOnsDescriptions);

            $insertOrderQuery = "INSERT INTO orders (transaction_id, user_id, full_name, product_id, product_name, quantity, price, cup_size, add_ons, address, contact_number, image, order_date, total_amount, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $insertOrderStatement = mysqli_prepare($dbConnection, $insertOrderQuery);
            mysqli_stmt_bind_param($insertOrderStatement, "sisissdsssissdss", $transactionId, $userId, $fullName, $productId, $productName, $quantity, $itemPrice, $cupSize, $addOnsDescriptionsString, $address, $contactNumber, $image, $date, $itemTotal, $paymentMethod, $status);
            $insertResult = mysqli_stmt_execute($insertOrderStatement);
            

            if (!$insertResult) {
                echo "<script>alert('Checkout failed. Please try again.'); window.location.href='checkout.php';</script>";
                exit;
            }
        }

        $deleteCartQuery = "DELETE FROM cart WHERE id IN (" . implode(',', $ids) . ")";
        mysqli_query($dbConnection, $deleteCartQuery);

        unset($_SESSION['selected_items']);
        echo "<script>alert('Checkout successful!'); window.location.href='cart.php';</script>";
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }

        .checkout-container {
            position: relative;
            top: 40px;
            width: 95%;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            
        }

        table {
            width: 100%;
            margin-top:
            border-collapse: collapse;
            margin-bottom:20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: black;
            color: white;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .total-container {
            text-align: left;
            margin-top: -5px;
        }

        .total-container span {
            font-weight: bold;
        }

        button[type="button"] {
            background-color: orange;
            color: black;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        #button1:hover{
            background-color: #ffca00;
        }

        #paymentMethod {
            position:relative;
            border-radius:5px;
            border:1.5px solid black;
            top:-19px;
            left:196px;
            padding:2px;
        }
        #uploadImage {
            position:relative;
            left:195px;
            top:-20px;
            border-radius:5px;
            border: 1.5px solid black;
            width: 190px;
        }
        .checkout {
            position:relative;
            top:-22px;
            left:195px;
            border-radius:5px;
            background-color:orange;
            color:black;
            padding:5px 30px;
            border:none;

        }
</style>
</head>
<body>
<div class="checkout-container">
    <form method="post" enctype="multipart/form-data">
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Cup Size</th>
                    <th>Add Ons</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $totalAmount = 0;
                while ($cartItem = mysqli_fetch_assoc($selectResult)) {
                    $cupSize = getCupSizeName($cartItem['cup_size'], $dbConnection);
                    list($addOnsDescriptions, $addOnsPrices) = getAddOnDescriptions($cartItem['add_ons'], $dbConnection);
                    
                    $cupSizePrice = getCupSizePrice($cartItem['cup_size'], $dbConnection);
                    $addOnsTotalPrice = array_sum($addOnsPrices); 
                    $itemTotal = ($cartItem['price'] + $cupSizePrice + $addOnsTotalPrice) * $cartItem['quantity'];
                    $totalAmount += $itemTotal;
                
                    echo "
                    <tr>
                        <td>{$cartItem['product_name']}</td>
                        <td>{$cartItem['quantity']}</td>
                        <td>$cupSize</td>
                        <td>" . (!empty($addOnsDescriptions) ? implode(", ", $addOnsDescriptions) : "N/A") . "</td>
                        <td>₱ " . number_format($cartItem['price'], 2) . "</td>
                        <td>₱ " . number_format($itemTotal, 2) . "</td>
                    </tr>
                    ";
                }                
                ?>
            </tbody>

        </table>
        <div>
            <p><strong>Select Payment Method:</strong></p>
            <select id="paymentMethod" name="paymentMethod" required>
                <option value="gcash">GCash</option>
                <option value="paymaya">Paymaya</option>
            </select>
        </div>
        <div>
            <p><strong>Upload Payment Here:</strong></p>
            <input type="file" id="uploadImage" name="uploadImage" accept="image/*">
        </div>
        <div>
            <p><strong>Total Amount:</strong> ₱ <?php echo number_format($totalAmount, 2); ?></p>
        </div>
        <button type="submit" id = 'button1'class = "checkout" name="confirm_checkout">Checkout</button>
    </form>
</div>
</body>
</html>

<?php
mysqli_close($dbConnection);
?>
