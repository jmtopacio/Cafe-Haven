<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <title>ORDERS</title>
    <style>
         *{
            scroll-behavior: smooth;
        }
        body{
            background-color: <?php echo $bgColor; ?>;
            color: <?php echo $fontColor; ?>;
        }

            table {
                font-family: "poppins",sans-serif;
                width: 1320px;
                border-collapse: collapse;
                margin-top: 7rem;
                text-align:center;
                margin-left: auto;
                margin-right: auto;
            }

            th, td {
                padding: 12px;
                border: 1px solid #000;
            }

            th {
                background-color: #000;
                color: #fff;
            }

            td {
                background-color: #ffffff;
                color: #333;
            }

            tr:first-child {
                font-weight: bold;
            }
    </style>
</head>
<body>

    <h1>Purchase History</h1>
    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    $selectedItems = $_SESSION['selected_items'];
    $ids = explode("-", $selectedItems);
    $ids = array_filter($ids, 'is_numeric');
    $ids = array_map('intval', $ids);
    $selectQuery = "SELECT * FROM cart WHERE id IN (" . implode(',', $ids) . ")";
    $selectResult = mysqli_query($conn, $selectQuery);

    if (!$selectResult) {
        die("Error in SQL query: " . mysqli_error($conn));
    }

    $totalAmount = 0;

    $insertOrderQuery = "INSERT INTO orders (user_id, product_id, product_name, price, image, quantity, total_amount, order_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    $insertOrderStatement = mysqli_prepare($conn, $insertOrderQuery);

 
    echo "<table border='1' cellpadding=10 cellspacing=0>";
    echo "<tr><th>Product</th><th>Image</th><th>Variant</th><th>Quantity</th><th>Unit Price</th><th>Total Amount</th><th>Order Date</th></tr>";

    $updateQuantityQuery = "UPDATE product AS p
        JOIN product_variant AS pv ON p.id = pv.product_id
        SET p.qty = p.qty - pv.qty
        WHERE pv.id = ?";
    $updateQuantityStatement = mysqli_prepare($conn, $updateQuantityQuery);
    $deleteCartItemsQuery = "DELETE FROM cart WHERE id = ?";
    $deleteCartItemStatement = mysqli_prepare($conn, $deleteCartItemsQuery);

    while ($item = mysqli_fetch_assoc($selectResult)) {
        echo "<tr>";
        echo "<td>" . $item['product_name'] . "</td>";
        echo "<td><img src='img/" . $item['product_image'] . "' height='150px' width='150px'></td>";
        echo "<td>" . $item['quantity'] . "</td>";
        echo "<td>₱" . $item['price'] . "</td>";
        $itemTotal = $item['price'] * $item['quantity'];
        $totalAmount += $itemTotal;

        echo "<td>₱" . $itemTotal . "</td>";
        echo "<td>" . date("Y-m-d H:i:s") . "</td>";
        echo "</tr>";
        
        mysqli_stmt_bind_param($insertOrderStatement,
            "iisdsdid",
            $item['user_id'],
            $item['product_id'],
            $item['product_name'],
            $item['price'],
            $item['product_image'],
            $item['quantity'],
            $itemTotal);  
        mysqli_stmt_execute($insertOrderStatement);

        mysqli_stmt_bind_param($deleteCartItemStatement, "i", $item['id']);
        mysqli_stmt_execute($deleteCartItemStatement);
    }

    mysqli_stmt_close($updateQuantityStatement);
    mysqli_stmt_close($deleteCartItemStatement);
    echo "</table>";

    mysqli_stmt_close($insertOrderStatement);
    mysqli_close($conn); // Close the database connection
    ?>

</body>
</html>