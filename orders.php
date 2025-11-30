<?php 
include('admin-page.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History</title>
    <style>
        * {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f5f5f5;
            overflow-x: hidden;
            transition: background-color 0.5s ease;
            font-family: Arial, sans-serif;
        }

        th {
            background-color: black;
            color: white;
        }

        .all {
            margin-top: 10px;
            margin-left: 18%;
            margin-bottom: 20px;
            padding: 20px;
            background-color: #f5f5f5;
            width: 78vw;
            height: max-content;
        }

        .text1 {
            margin-top: 15px;
            margin-left: 20%;
            font-size: 30px;
            color: black;
            letter-spacing: 5px;
            font-family: verdana;
        }

        form {
            margin-bottom: 10px;
        }

        .text5 {
            letter-spacing: 2px;
            font-size: 20px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .search-bar {
            padding: 3px 0 3px 7px;
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
            width: 35vw;
        }

        .search-button {
            padding: 5px 20px 5px 20px;
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
            color: black;
            background-color: orange;
            border: none;
            border-radius: 5px;
        }
        .search-button:hover{
            background-color: #ffca00;

        }

        .report-btn {
            position:relative;
            margin-left: 145px;
            margin-top: 38px;
            padding: 5px 20px;
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
            color: black;
            background-color: orange;
            border: none;
            border-radius: 5px;
        }

        .report-btn:hover {
            background-color: #ffca00;
        }

        table {
            text-align: center;
        }

        .date-report {
            position: absolute;
            top: 18px;
            left: 59%;
        }

        .accept-btn {
            margin-left:810px;
            padding: 7px 25px;
            border-radius: 5px;
            border: none;
            background-color: black; 
        } 

        .rejbtn {
            margin-left:8px;
            margin-top: 10px;
            padding: 7px 25px;
            border-radius: 5px;
            border: none;
            background-color: orange;
        } 

        .view-btn {
            padding: 5px 15px;
            border-radius: 5px;
            border: none;
            background-color: orange;
        }
        .accept-btn, .rejbtn, .view-btn:hover{
            background-color: #ffca00;
        }
        #imageModal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.8); 
        justify-content: center;
        align-items: center;
    }

    #imageModal .close {
        position: absolute;
        top: 20px;
        right: 30px;
        color: white;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        z-index: 1001;
    }

    #imageModal .close:hover,
    #imageModal .close:focus {
        color: #ccc;
        text-decoration: none;
        cursor: pointer;
        color:red;
    }

    #imageModal img {
        position:relative;
        top:70px;
        left:20px;
        display: block;
        margin: auto;
        max-width: 25%;
        max-height: 75%;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
    }

    #orderModal {
        display: none;
        position: absolute;
        z-index: 1000;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        width: 100%;
        height: 105%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.8);
        display: flex;
        justify-content: center;
        align-items: center;
    }
    #orderModal h3 {
        margin-top: 0;
        font-size: 28px;
        font-family: 'Poppins', sans-serif;
        text-transform: uppercase;
        color: #333;
    }
    #orderModal strong {
        color:black;
        font-size:17px;
        font-family:verdana;
    }
    #orderModal p {
        color:black;
        font-size:17px;
        
    }

    #orderModal .close {
        position: absolute;
        top: 0px;
        right: 10px;
        color:black;
        font-size: 35px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    #orderModal .close:hover,
    #orderModal .close:focus {
        color: red;
        text-decoration: none;
    }

    #orderModal .modal-content {
        background-color: #f9f9f9;
        padding: 30px;
        border: none;
        width: 25%;
        color: #333;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        position: relative;
        height: 60%;
        margin-left:450px;
        margin-top:100px;
    }

    #orderModal .modal-content h3 {
        text-align: center;
        margin-bottom: 20px;
        font-family: verdana;
        color: black;
    }
    #button1, #button2 {
        background-color:orange;
    }
    #button1:hover{
        background-color: #ffca00;
    }
    #button2:hover{
        background-color: #ffca00;
    }
    #date {
        padding:10px;
        width:100px;
    }
    #form1 #search-btn{
        position:relative;
        top:49px;
        left:145px;

    }

    </style>
</head>
<body>
<h1 class="text1"> PAYMENT HISTORY</h1>
<div class="all">

<form method="GET" action="search-transaction.php">
    <label for="search-bar" class="text5"> Search: </label>
    <input class="search-bar" type="search" name="transaction-id" id="search-bar" placeholder="Enter Transaction ID">
    <input class="search-button" type="submit" name="search-btn" id="search-btn" value="Search">
</form>


            <form method="GET" id = 'form1'action="orders-report.php" class="date-report">
                <label for="start-date" class="text5">Start Date:</label>
                <input type="date" name="start-date" id="start-date" required />
                
                <label for="end-date" class="text5">End Date:</label>
                <input type="date" name="end-date" id="end-date" required />
                <input class="search-button" type="submit" name="search-btn" id="search-btn" value="Report">
            </form>
            

            <?php
$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

$searchedOrder = null;  

$selectPaymentHistoryQuery = "SELECT * FROM orders";
$conditions = [];
$aggregatedOrder = null; 


if (isset($_GET['search-bar']) && !empty($_GET['search-bar'])) {
    $searchTransactionID = mysqli_real_escape_string($dbConnection, $_GET['search-bar']);
    $searchQuery = "SELECT * FROM orders WHERE transaction_id = '$searchTransactionID'";
    $searchResult = mysqli_query($dbConnection, $searchQuery);

    if (mysqli_num_rows($searchResult) > 0) {
        $products = [];
        $totalQuantity = 0;
        $totalPrice = 0;
        $address = '';
        $fullName = '';
        $orderDate = '';
        $paymentMethod = '';
        $status = ''; 

        while ($row = mysqli_fetch_assoc($searchResult)) {
            $products[] = $row['product_name']; 
            $totalQuantity += $row['quantity']; 
            $totalPrice += $row['total_amount'];
            $address = $row['address'];
            $fullName = $row['full_name'];
            $orderDate = $row['order_date'];
            $paymentMethod = $row['payment_method'];
            $status = $row['status']; 
        }
        $aggregatedOrder = [
            'transaction_id' => $searchTransactionID,
            'full_name' => $fullName,
            'product_names' => implode(', ', $products), 
            'total_quantity' => $totalQuantity,
            'address' => $address,
            'total_price' => $totalPrice,
            'order_date' => $orderDate,
            'payment_method' => $paymentMethod,
            'status' => $status, 
        ];
    }
}



if (isset($_POST['start-date']) && isset($_POST['end-date']) && !empty($_POST['start-date']) && !empty($_POST['end-date'])) {
    $startDate = mysqli_real_escape_string($dbConnection, $_POST['start-date']);
    $endDate = mysqli_real_escape_string($dbConnection, $_POST['end-date']);
    $conditions[] = "order_date BETWEEN '$startDate' AND '$endDate'";
}

if (!empty($conditions)) {
    $selectPaymentHistoryQuery .= " WHERE " . implode(" AND ", $conditions);
}

if (isset($_POST['reject-btn']) && isset($_POST['order_ids'])) {
    foreach ($_POST['order_ids'] as $orderId) {
        $updateStatusQuery = "UPDATE orders SET status = 'Rejected' WHERE transaction_id = '$orderId'";
        if (!mysqli_query($dbConnection, $updateStatusQuery)) {
            echo "Error updating record: " . mysqli_error($dbConnection);
        }
    }
    echo "<script>alert('The item has been rejected.');</script>";
}

if (isset($_POST['accept-btn']) && isset($_POST['order_ids'])) {
    $hasInsufficientStock = false;

    foreach ($_POST['order_ids'] as $orderId) {
        $orderQuery = "SELECT product_id, quantity, cup_size, add_ons, flavor, base FROM orders WHERE transaction_id = '$orderId'";
        $orderResult = mysqli_query($dbConnection, $orderQuery);

        if ($orderData = mysqli_fetch_assoc($orderResult)) {
            $productId = $orderData['product_id'];
            $orderQty = $orderData['quantity'];
            $cupSize = $orderData['cup_size'];
            $addOns = $orderData['add_ons'];
            $flavor = $orderData['flavor'];
            $base = $orderData['base'];

            $cupSizeQuery = "SELECT qty FROM cup_size WHERE size = '$cupSize'";
            $cupSizeResult = mysqli_query($dbConnection, $cupSizeQuery);
            if ($cupSizeData = mysqli_fetch_assoc($cupSizeResult)) {
                $cupSizeStock = $cupSizeData['qty'];

                if ($orderQty > $cupSizeStock) {
                    echo "<script>alert('Insufficient stock for cup size: $cupSize.');</script>";
                    $hasInsufficientStock = true;
                    continue;
                }
            }

            if (!empty($addOns)) {
                $addOnsList = explode(',', $addOns);
                foreach ($addOnsList as $addOn) {
                    $addOn = trim($addOn);
                    $addOnQuery = "SELECT qty FROM add_ons WHERE des = '$addOn'";
                    $addOnResult = mysqli_query($dbConnection, $addOnQuery);

                    if ($addOnData = mysqli_fetch_assoc($addOnResult)) {
                        $addOnStock = $addOnData['qty'];

                        if ($orderQty > $addOnStock) {
                            echo "<script>alert('Insufficient stock for add-on: $addOn.');</script>";
                            $hasInsufficientStock = true;
                            continue 2;
                        }
                    }
                }
            }

            $updateStatusQuery = "UPDATE orders SET status = 'Order Received' WHERE transaction_id = '$orderId'";
            if (!mysqli_query($dbConnection, $updateStatusQuery)) {
                echo "Error updating order status: " . mysqli_error($dbConnection);
            }

            $updateProductQtyQuery = "UPDATE product SET qty = qty - $orderQty WHERE id = '$productId'";
            if (!mysqli_query($dbConnection, $updateProductQtyQuery)) {
                echo "Error updating product quantity: " . mysqli_error($dbConnection);
            }

            $updateCupSizeQuery = "
                UPDATE cup_size 
                SET qty = qty - $orderQty, sold = sold + $orderQty 
                WHERE size = '$cupSize'";
            if (!mysqli_query($dbConnection, $updateCupSizeQuery)) {
                echo "Error updating cup size quantity: " . mysqli_error($dbConnection);
            }

            if (!empty($addOns)) {
                foreach ($addOnsList as $addOn) {
                    $addOn = trim($addOn);
                    $updateAddOnQuery = "
                        UPDATE add_ons 
                        SET qty = qty - $orderQty, sold = sold + $orderQty 
                        WHERE des = '$addOn'";
                    if (!mysqli_query($dbConnection, $updateAddOnQuery)) {
                        echo "Error updating add-on quantity: " . mysqli_error($dbConnection);
                    }
                }
            }

            if (!empty($flavor)) {
                $flavorQuery = "SELECT qty FROM flavor WHERE flavor = '$flavor'";
                $flavorResult = mysqli_query($dbConnection, $flavorQuery);
                if ($flavorData = mysqli_fetch_assoc($flavorResult)) {
                    $flavorStock = $flavorData['qty'];

                    if ($orderQty > $flavorStock) {
                        echo "<script>alert('Insufficient stock for flavor: $flavor.');</script>";
                        $hasInsufficientStock = true;
                        continue;
                    } else {
                        $updateFlavorQuery = "
                            UPDATE flavor 
                            SET qty = qty - $orderQty, sold = sold + $orderQty 
                            WHERE flavor = '$flavor'";
                        if (!mysqli_query($dbConnection, $updateFlavorQuery)) {
                            echo "Error updating flavor quantity: " . mysqli_error($dbConnection);
                        }
                    }
                }
            }

            if (!empty($base)) {
                $baseQuery = "SELECT qty FROM base WHERE name = '$base'";
                $baseResult = mysqli_query($dbConnection, $baseQuery);
                if ($baseData = mysqli_fetch_assoc($baseResult)) {
                    $baseStock = $baseData['qty'];

                    if ($orderQty > $baseStock) {
                        echo "<script>alert('Insufficient stock for base: $base.');</script>";
                        $hasInsufficientStock = true;
                        continue;
                    } else {
                        $updateBaseQuery = "
                            UPDATE base 
                            SET qty = qty - $orderQty, sold = sold + $orderQty 
                            WHERE name = '$base'";
                        if (!mysqli_query($dbConnection, $updateBaseQuery)) {
                            echo "Error updating base quantity: " . mysqli_error($dbConnection);
                        }
                    }
                }
            }
        }
    }

    if (!$hasInsufficientStock) {
        echo "<script>alert('The item has been approved.');</script>";
    }
}


$paymentHistoryResult = mysqli_query($dbConnection, $selectPaymentHistoryQuery);

if (!$paymentHistoryResult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

$groupedOrders = [];

while ($order = mysqli_fetch_assoc($paymentHistoryResult)) {
    $transactionId = $order['transaction_id'];
    if (!isset($groupedOrders[$transactionId])) {
        $groupedOrders[$transactionId] = [
            'transaction_id' => $transactionId,
            'full_name' => $order['full_name'],
            'address' => $order['address'],
            'order_date' => $order['order_date'],
            'payment_method' => $order['payment_method'],
            'image' => $order['image'],
            'status' => $order['status'],
            'total_quantity' => 0,
            'total_amount' => 0
        ];
    }
    $groupedOrders[$transactionId]['total_quantity'] += $order['quantity'];
    $groupedOrders[$transactionId]['total_amount'] += $order['total_amount'];
    $groupedOrders[$transactionId]['products'][] = $order['product_name'];
}

echo "<form method='POST' action=''>"; 
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr>
        <th> Transaction Id </th>
        <th>Customer Name</th>
        <th>Products</th>
        <th>Total Quantity</th>
        <th>Address</th>
        <th>Total Price</th>
        <th id = 'date'>Order Date</th>
        <th>Status</th>
        <th>Payment Method</th>
        <th>Payment</th>
        <th>Action</th>
</tr>";

foreach ($groupedOrders as $order) {
    echo "<tr>";
    echo "<td>" . $order['transaction_id'] . "</td>";
    echo "<td>" . $order['full_name'] . "</td>";
    echo "<td>" . implode('<br> <br>', $order['products']) . "</td>";
    echo "<td>" . $order['total_quantity'] . "</td>";
    echo "<td>" . $order['address'] . "</td>";
    echo "<td>₱" . $order['total_amount'] . "</td>";
    echo "<td id = 'date'>" . $order['order_date'] . "</td>";
    echo "<td>" . ($order['status'] ?: 'Pending') . "</td>";
    echo "<td>" . $order['payment_method'] . "</td>";
    echo "<td><button type='button' class='view-btn' onclick=\"openImageModal('img/" . $order['image'] . "')\">View</button></td>";
    
    $isDisabled = in_array($order['status'], ['Order Received', 'Rejected', 'Completed', 'Cancelled']) ? 'disabled' : '';
    echo "<td><input type='checkbox' name='order_ids[]' value='" . $order['transaction_id'] . "' $isDisabled></td>";
    echo "</tr>";
}

echo "</table>";
echo "<input class='accept-btn' id = 'button1' type='submit' name='accept-btn' value='Accept'>";
echo "<input class='rejbtn' id = 'button2' type='submit' name='reject-btn' value='Reject'>";
echo "</form>";
?>

</div>

<div id="imageModal" style="display:none;">
    <span onclick="document.getElementById('imageModal').style.display='none'" class="close">&times;</span>
    <img id="modalImage" src="" alt="Order Image" style="width:100%;height:auto;">
</div>

<!-- <?php if ($aggregatedOrder): ?>
<div id="orderModal">
    <div class="modal-content">
        <span onclick="document.getElementById('orderModal').style.display='none'" class="close">&times;</span>
        <h3>Order Details</h3>
        <div class="order-detail">
            <p><strong>Transaction ID:</strong> <?= $aggregatedOrder['transaction_id'] ?></p>
            <p><strong>Customer Name:</strong> <?= $aggregatedOrder['full_name'] ?></p>
            <p><strong>Product Names:</strong> <?= $aggregatedOrder['product_names'] ?></p>
            <p><strong>Total Quantity:</strong> <?= $aggregatedOrder['total_quantity'] ?></p>
            <p><strong>Address:</strong> <?= $aggregatedOrder['address'] ?></p>
            <p><strong>Total Price:</strong> ₱<?= $aggregatedOrder['total_price'] ?></p>
            <p><strong>Order Date:</strong> <?= $aggregatedOrder['order_date'] ?></p>
            <p><strong>Payment Method:</strong> <?= $aggregatedOrder['payment_method'] ?></p>
            <p><strong>Status:</strong> <?= $aggregatedOrder['status'] ?></p> 
        </div>
    </div>
</div> -->

<script>
    document.getElementById('orderModal').style.display = 'block';
</script>
<?php endif; ?>




<script>
    function openImageModal(imagePath) {
    document.getElementById('modalImage').src = imagePath;
    document.getElementById('imageModal').style.display = 'block';
}

</script>

</body>
</html>
