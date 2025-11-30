<?php
include ('admin-page.php');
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
            margin-left: 32%;
            font-size: 40px;
            color: black;
            letter-spacing: 3px;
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

        .report-btn {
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
            margin-left:240px;
            margin-top:-30px;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: black;
            color: #fff;
            font-weight: bold;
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
            background-color: orange;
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
    .walkin {
        font-size:20px;
        text-transform:uppercase;
        font-family:verdana;
        color:black;
        margin-left:150px;
        margin-top:20px;
    }
    .walkin:hover{
        color:orange;
    }
    #orderModal {
        display: none;
        position: absolute;
        z-index: 1000;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        width: 100%;
        height: 100%;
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
    </style>
</head>
<body>
<h1 class="text1"> WALK IN PAYMENT HISTORY</h1>
<div class="all">

            <form method="GET" action="">
                <label for="search-bar" class="text5"> Search: </label>
                <input class="search-bar" type="search" name="search-bar" id="search-bar" placeholder="Enter Queue Number">
                <input class="search-button" type="submit" name="search-btn" id="search-btn" value="Search">
            </form>
                
            </form>

    <?php
    $dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

    if (!$dbConnection) {
        die("Connection failed: " . mysqli_connect_error());
    }


$searchedOrder = null;  
$selectPaymentHistoryQuery = "SELECT * FROM pos_orders";
$conditions = [];
$aggregatedOrder = null; 


if (isset($_GET['search-bar']) && !empty($_GET['search-bar'])) {
    $searchTransactionID = mysqli_real_escape_string($dbConnection, $_GET['search-bar']);
    $searchQuery = "SELECT * FROM pos_orders WHERE queue_number = '$searchTransactionID'";
    $searchResult = mysqli_query($dbConnection, $searchQuery);

    if (mysqli_num_rows($searchResult) > 0) {
        $products = [];
        $totalQuantity = 0;
        $totalPrice = 0;
        $address = '';
        $fullName = '';
        $orderDate = '';
        $paymentMethod = 'cash'; 
        $status = 'Pending'; 

        while ($row = mysqli_fetch_assoc($searchResult)) {
            $products[] = $row['product_name']; 
            $totalQuantity += $row['qty']; 
            $totalPrice += $row['total_price']; 

            $orderDate = $row['order_date'];
            $paymentMethod = !empty($row['payment_method']) ? $row['payment_method'] : 'cash';
            $status = !empty($row['status']) ? $row['status'] : 'Pending'; 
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


    ?>
 </div>

<?php


$selectWalkInQuery = "SELECT * FROM pos_orders ORDER BY queue_number";
$walkInHistoryResult = mysqli_query($dbConnection, $selectWalkInQuery);

if (!$walkInHistoryResult) {
    die("Error in SQL query: " . mysqli_error($dbConnection));
}

echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr>
        <th>Queue No</th>
        <th>Product Name</th>
        <th>Cup Size</th>
        <th>Quantity</th>
        <th>Total Price</th>
        <th>Payment Method</th>
        <th>Payment</th>
        <th>Order Date</th>
        <th>Status</th>
</tr>";

$previousQueueNumber = null;
$productNames = [];
$flavors = [];
$addOns = [];
$cupSizes = [];
$quantities = [];
$totalPrices = [];
$paymentMethod = [];
$orderDates = [];
$statuses = [];
$payments = []; 

while ($posOrder = mysqli_fetch_assoc($walkInHistoryResult)) {

    if ($posOrder['queue_number'] == $previousQueueNumber) {
        $productNames[] = $posOrder['product_name'];
        $flavors[] = $posOrder['flavor'];
        $addOns[] = empty($posOrder['add_ons']) ? 'N/A' : $posOrder['add_ons'];
        $cupSizes[] = $posOrder['cup_size'];
        $quantities[] = $posOrder['qty'];
        $totalPrices[] = $posOrder['total_price'];
        $paymentMethod[] = 'Cash';
        $orderDates[] = $posOrder['order_date'];
        $statuses[] = $posOrder['status'];
        $payments[] = $posOrder['payment'];
    } else {
        
        if ($previousQueueNumber !== null) {
            echo "<tr>";
            echo "<td>" . $previousQueueNumber . "</td>";
            echo "<td>" . implode('<br><br>', $productNames) . "</td>";

            echo "<td>" . implode('<br><br>', $cupSizes) . "</td>";
            echo "<td>" . array_sum($quantities) . "</td>";
            echo "<td>₱" . array_sum($totalPrices) . "</td>";
            echo "<td>" . $paymentMethod[0] . "</td>";
            echo "<td>₱" . $payments[0] . "</td>"; 
            echo "<td>" . $orderDates[0] . "</td>";
            echo "<td>" . $statuses[0] . "</td>";
            echo "</tr>";
        }

        $previousQueueNumber = $posOrder['queue_number'];
        $productNames = [$posOrder['product_name']];
        $flavors = [$posOrder['flavor']];
        $addOns = [empty($posOrder['add_ons']) ? 'N/A' : $posOrder['add_ons']];
        $cupSizes = [$posOrder['cup_size']];
        $quantities = [$posOrder['qty']];
        $totalPrices = [$posOrder['total_price']];
        $paymentMethod = ['Cash'];
        $orderDates = [$posOrder['order_date']];
        $statuses = [$posOrder['status']];
        $payments = [$posOrder['payment']]; 
    }
}

if ($previousQueueNumber !== null) {
    echo "<tr>";
    echo "<td>" . $previousQueueNumber . "</td>";
    echo "<td>" . implode('<br><br>', $productNames) . "</td>";
    echo "<td>" . implode('<br><br>', $cupSizes) . "</td>";
    echo "<td>" . array_sum($quantities) . "</td>";
    echo "<td>₱" . array_sum($totalPrices) . "</td>";
    echo "<td>" . $paymentMethod[0] . "</td>"; 
    echo "<td>₱" . $payments[0] . "</td>"; 
    echo "<td>" . $orderDates[0] . "</td>"; 
    echo "<td>" . $statuses[0] . "</td>"; 
    echo "</tr>";
}

echo "</table>";

?>

<?php if ($aggregatedOrder): ?>
<div id="orderModal">
    <div class="modal-content">
        <span onclick="document.getElementById('orderModal').style.display='none'" class="close">&times;</span>
        <h3>Order Details</h3>
        <div class="order-detail">
            <p><strong>Queue Numnber:</strong> <?= $aggregatedOrder['transaction_id'] ?></p>
            <p><strong>Product Names:</strong> <?= $aggregatedOrder['product_names'] ?></p>
            <p><strong>Total Quantity:</strong> <?= $aggregatedOrder['total_quantity'] ?></p>
            <p><strong>Total Price:</strong> ₱<?= $aggregatedOrder['total_price'] ?></p>
            <p><strong>Order Date:</strong> <?= $aggregatedOrder['order_date'] ?></p>
            <p><strong>Payment Method:</strong> <?= $aggregatedOrder['payment_method'] ?></p>
            <p><strong>Status:</strong> <?= $aggregatedOrder['status'] ?></p>
        </div>
    </div>
</div>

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