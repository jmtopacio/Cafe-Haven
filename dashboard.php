<?php include('admin-page.php'); ?>
<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            overflow-x: hidden;
            overflow-y: hidden;
        }
        .dashboard-container {
            position: relative;
            left:-10px;
            top:-10px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            padding: 10px;
            text-align: center;
            justify-content: center;
            align-items: center;
            margin: 0 auto;
            max-width: 80rem;
        }
        .sidebar label {
            position: relative;
            left:-5px;
        }
        .dashboard-item {
            position:relative;
            top:-5px;
            padding: 1px 5px;
            border-radius: 0.2rem;
            margin: 1rem;
            font-family: Arial, Helvetica, sans-serif;
        }
        .dashboard-item p {
            font-size:20px;
        }

        .dashboard-item:nth-child(1){
            position:relative;
            top:-5px;
            color:black;
            text-transform:uppercase;
            font-size:10px;
            letter-spacing:2px;
            font-family:verdana;
            background-color: orange;
            border-radius:10px;
        }

        .dashboard-item:nth-child(2){
            position:relative;
            top:-5px;
            color:black;
            text-transform:uppercase;
            font-size:10px;
            letter-spacing:2px;
            font-family:verdana;
            background-color: orange;
            border-radius:10px;
        }

        .dashboard-item:nth-child(3){
            position:relative;
            top:-5px;
            color:black;
            text-transform:uppercase;
            font-size:10px;
            letter-spacing:2px;
            font-family:verdana;
            background-color: orange;
            border-radius:10px;
        }

        .dashboard-item:nth-child(4){
            color:black;
            text-transform:uppercase;
            font-size:10px;
            letter-spacing:2px;
            font-family:verdana;
            background-color: orange;
            border-radius:10px;
        }

        .selling-item {
            position:relative;
            left:-2px;
            top:-30px;
            padding: 1px 3px;
            border-radius:10px;
            margin: 1rem;
            width: 77vw;
            font-size: 12px;
            height: 16rem;
            overflow-x: auto;
            background-color:black;
        }
        
        .selling-item img {
            max-width: 100px;
            max-height: 100px;
            margin-bottom: 10px;
        }
        .selling-container .dashboard-item {
            width: calc(50% - 10px);
        }

        .items {
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #f5f5f5;
            border-radius: 0.2rem;
            border-radius: 0.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 130px;
            padding: 1rem;
            margin: 1rem;
        }
        .rows {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            text-align: center;
            font-family: Arial, Helvetica, sans-serif;
        }
        .container-items {
            position: relative;
            bottom: 15px;
            height: 50%;
        }

        .all-containers{
            position: relative;
            top: 0px;
            left: 235px;
            width: 81vw;
            border-radius: 0.3rem;
            background-color: #f5f5f5;
        }
    
        .selling-item h1{
            position:relative;
            margin: 0;
            padding: 0;
            margin-top: 15px;
            margin-left: 20px;
            letter-spacing: 3px;
            font-family:verdana;
            color: white;
        }
    </style>
</head>
<body>
    <div class="all-containers">    
    <div class="dashboard-container">
        <?php
            $dbConnectionOrders = mysqli_connect("localhost:3306", "root", "", "finalProject");

            if (!$dbConnectionOrders) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $selectTotalSalesQuery = "SELECT SUM(total_amount) AS total_sales 
                                      FROM finalProject.orders 
                                      WHERE status = 'Order Received'";
            $totalSalesResult = mysqli_query($dbConnectionOrders, $selectTotalSalesQuery);
            if (!$totalSalesResult) {
                die('Error executing total sales query: ' . mysqli_error($dbConnectionOrders));
            }
            $totalSalesData = mysqli_fetch_assoc($totalSalesResult);
            $totalSales = isset($totalSalesData['total_sales']) ? $totalSalesData['total_sales'] : 0;
        ?>
        <div class="dashboard-item">
            <h2>Total Sales</h2>
            <p>&#8369; <?php echo $totalSales; ?></p>
        </div>

        <?php
            $selectTotalItemsSoldQuery = "SELECT SUM(o.quantity) AS total_items_sold 
                                          FROM finalProject.orders o
                                          WHERE o.status = 'Order Received'";
            $totalItemsSoldResult = mysqli_query($dbConnectionOrders, $selectTotalItemsSoldQuery);
            if (!$totalItemsSoldResult) {
                die('Error executing total items sold query: ' . mysqli_error($dbConnectionOrders));
            }
            $totalItemsSoldData = mysqli_fetch_assoc($totalItemsSoldResult);
            $totalItemsSold = isset($totalItemsSoldData['total_items_sold']) ? $totalItemsSoldData['total_items_sold'] : 0;
        ?>
        <div class="dashboard-item">
            <h2>Products Sold</h2>
            <p><?php echo $totalItemsSold; ?></p>
        </div>

        <?php
            $selectTotalOrdersQuery = "SELECT COUNT(id) AS total_orders 
                                      FROM finalProject.orders 
                                      WHERE status = 'Order Received'";
            $totalOrdersResult = mysqli_query($dbConnectionOrders, $selectTotalOrdersQuery);
            if (!$totalOrdersResult) {
                die('Error executing total orders query: ' . mysqli_error($dbConnectionOrders));
            }
            $totalOrdersData = mysqli_fetch_assoc($totalOrdersResult);
            $totalOrders = isset($totalOrdersData['total_orders']) ? $totalOrdersData['total_orders'] : 0;
        ?>
        <div class="dashboard-item">
            <h2>Total Orders</h2>
            <p><?php echo $totalOrders; ?></p>
        </div>
    </div>
    
        <?php
$selectBestSellingItemsQuery = "SELECT p.name, p.image, SUM(o.quantity) AS total_quantity_sold
FROM finalProject.orders o
JOIN finalProject.product p ON o.product_id = p.id
WHERE o.status = 'Order Received'
GROUP BY o.product_id
HAVING total_quantity_sold >= 3
ORDER BY total_quantity_sold DESC"; 

            $bestSellingItemsResult = mysqli_query($dbConnectionOrders, $selectBestSellingItemsQuery);
            if (!$bestSellingItemsResult) {
                die('Error executing best-selling query: ' . mysqli_error($dbConnectionOrders));
            }
        ?>

        <div class="container-items">
            <div class="selling-item">
            <h1>BEST SELLING ITEMS </h1>

            <?php
                if (mysqli_num_rows($bestSellingItemsResult) > 0) {
                    echo'<div class="rows">';
                    while ($row = mysqli_fetch_assoc($bestSellingItemsResult)) {
                        echo '<div class="items">';
                        echo "<img src='img/{$row['image']}' alt='{$row['name']}' style='max-width: 100px; max-height: 100px;'>";
                        echo "<div>{$row['name']}</div>";
                        echo "<div>{$row['total_quantity_sold']} sold</div>";
                        echo '</div>';
                    }
                    echo '</div>';
                } else {
                    echo "No best-selling items found.";
                }
            ?>

        </div>

        <?php
            $selectSlowSellingItemsQuery = "SELECT p.name, p.image, SUM(o.quantity) AS total_quantity_sold
            FROM finalProject.orders o
            JOIN finalProject.product p ON o.product_id = p.id
            WHERE o.status = 'Order Received'
            GROUP BY o.product_id
            HAVING total_quantity_sold <= 2
            ORDER BY total_quantity_sold ASC";
            $slowSellingItemsResult = mysqli_query($dbConnectionOrders, $selectSlowSellingItemsQuery);
            if (!$slowSellingItemsResult) {
                die('Error executing slow-selling query: ' . mysqli_error($dbConnectionOrders));
            }
        ?>
        <div class="selling-item">
            <h1> SLOW SELLING ITEMS </h1>

            <?php
                if (mysqli_num_rows($slowSellingItemsResult) > 0) {
                    echo'<div class="rows">';
                    while ($row = mysqli_fetch_assoc($slowSellingItemsResult)) {
                        echo '<div class="items">';
                        echo "<img src='img/{$row['image']}' alt='{$row['name']}' style='max-width: 100px; max-height: 100px;'>";
                        echo "<div>{$row['name']}</div>";
                        echo "<div>{$row['total_quantity_sold']} sold</div>";
                        echo '</div>';
                    }
                    echo '</div>';
                } else {
                    echo "No slow-selling items found.";
                }
            ?>
        </div>
        </div>
    </div>
</body>
</html>
