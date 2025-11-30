<?php 
include('header.php');
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History</title>
    <style>
        * {
            scroll-behavior: smooth;
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f5f5f5;
            overflow-x: hidden;
            transition: background-color 0.5s ease;
            font-family: Arial, sans-serif;
        }

        .all {
            margin: 30px auto;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            width: 95vw;
            max-width: 1200px;
            border-radius: 8px;
            overflow: hidden;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 700;
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            letter-spacing:3px;
            margin-top:10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: black;
            color: #fff;
            font-weight: bold;
        }

        .cancelbt {
            display: block;
            margin: 20px auto;
            margin-right:0px;
            padding: 10px 30px;
            font-size: 1rem;
            color: black;
            background-color: orange;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .cancelbt:hover {
            background-color: #ffca00;
        }
    </style>
</head>
<body>

<div class="all">
    <h1>PAYMENT HISTORY</h1>
    <?php
    $dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

    if (!$dbConnection) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel-btn'], $_POST['order_ids'])) {
        foreach ($_POST['order_ids'] as $orderId) {
            $orderId = mysqli_real_escape_string($dbConnection, $orderId);
            $updateStatusQuery = "UPDATE orders SET status = 'Cancelled' WHERE transaction_id = '$orderId'";
            if (mysqli_query($dbConnection, $updateStatusQuery)) {
                echo "<script>alert('Order ID $orderId has been successfully cancelled.');</script>";
            } else {
                echo "<script>alert('Failed to cancel Order ID $orderId.');</script>";
            }
        }
    }

    $selectPaymentHistoryQuery = "SELECT * FROM orders";
    if (isset($_GET['search-bar']) && !empty($_GET['search-bar'])) {
        $searchTransactionID = mysqli_real_escape_string($dbConnection, $_GET['search-bar']);
        $selectPaymentHistoryQuery .= " WHERE transaction_id = '$searchTransactionID'";
    }

    $paymentHistoryResult = mysqli_query($dbConnection, $selectPaymentHistoryQuery);

    if (!$paymentHistoryResult) {
        die("Error in SQL query: " . mysqli_error($dbConnection));
    }

    $ordersByTransactionId = [];
    while ($order = mysqli_fetch_assoc($paymentHistoryResult)) {
        $transactionId = $order['transaction_id'];
        if (!isset($ordersByTransactionId[$transactionId])) {
            $ordersByTransactionId[$transactionId] = [
                'orders' => [],
                'total_quantity' => 0,
                'total_amount' => 0.0,
                'status' => $order['status']
            ];
        }
        $ordersByTransactionId[$transactionId]['orders'][] = $order;
        $ordersByTransactionId[$transactionId]['total_quantity'] += $order['quantity'];
        $ordersByTransactionId[$transactionId]['total_amount'] += $order['total_amount'];
    }

    echo "<form method='POST' action=''>";
    echo "<table border='1' cellpadding='8' cellspacing='0'>";
    echo "<tr>

            <th>Transaction ID </th>
            <th>Product Names</th>
            <th>Cup Sizes</th>
            <th>Total Quantity</th> 
            <th>Total Price</th>
            <th>Status</th>
            <th>Select</th>
          </tr>";

          foreach ($ordersByTransactionId as $transactionId => $data) {
            echo "<tr>";
            echo "<td>" . $transactionId . "</td>"; 
            echo "<td>" . implode('<br> <br>', array_column($data['orders'], 'product_name')) . "</td>";
            echo "<td>" . implode('<br> <br>', array_column($data['orders'], 'cup_size')) . "</td>";
            echo "<td>" . $data['total_quantity'] . "</td>";
            echo "<td>₱" . number_format($data['total_amount'], 2) . "</td>";
            echo "<td>" . ($data['status'] ?: 'Pending') . "</td>";
        
            $isDisabled = ($data['status'] === 'Cancelled' || $data['status'] === 'Rejected' || $data['status'] === 'Order Received') ? 'disabled' : '';
            echo "<td><input type='checkbox' name='order_ids[]' value='$transactionId' $isDisabled></td>";
            echo "</tr>";
        }
    echo "</table>";
    echo "<button type='submit' class='cancelbt' name='cancel-btn'>Cancel</button>";
    echo "</form>";

    mysqli_close($dbConnection);
?>

</div>
</body>
</html>
