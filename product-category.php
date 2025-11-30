<?php include ('header.php'); ?>

<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);


$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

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


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />


    <style>
        *{
            scroll-behavior: smooth;
        }

            body{
                overflow-x: hidden;
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                transition: background-color 0.5s ease;
                background-color: #f5f5f5;
                color: <?php echo $fontColor; ?>;
                background-image: url("Images/bgg2.png");
                background-size: cover;
            }

            .titlemenu{
                color: <?php echo $fontColor; ?>;
                text-transform:uppercase;
                font-size:13px;
                font-family:verdana;
                letter-spacing:2px;
                font-weight:bold;
            }

            .content-categories {
                position: fixed;
                top: 140px;
                left: 0;
                width: 200px;
                height: calc(100vh - 90px);

                overflow-y: auto;
                padding: 10px 0;
                box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
                
            }

            .containers-category {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
                padding-left: 10px;
                
            }
            .content-categories label {
                position:fixed;
                top:90px;
                left:20px;
                font-size:30px;
                font-family:verdana;
                font-weight:bold;
                color:#f5f5f5;
                letter-spacing:2px;
            }
            .content-categories label:hover{
                color:orange;
            }

            .containers-category a {
                text-decoration: none;
                color: white;
                width: 100%;
            }

            .categories {
                display: block;
                width: 100%;
                padding: 10px;
                text-align: left;
                font-size: 15px;
                font-family: Arial, Helvetica, sans-serif;
                font-weight: bold;
                color: white;
                transition: 0.2s;
                }

            .categories:hover {
                color: orange;
                border-radius: 5px;
            }
            
            .shopnow-button{
                position: relative;
                top: 0px;
                background-color:orange;
                color:black;
                font-family:verdana;
                opacity: 0;
                transition: opacity 0.2s
            }

            .items:hover .shopnow-button{
                opacity: 1;
                /* border-radius:5px; */
            } 

            .shopnow-button p{
                padding: 4px;
            }

            .grid-items a{
                text-decoration: none;
                color:black;
            }

            .items{
                /* padding-top:20px; */
                max-width: fit-content;
                text-align: center;
                height:280px;
                transition: 0.2s;
                background-color:orange;
                box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
                /* border-radius:20px; */
                
            }
            .items img{
                object-fit: cover;
            }

            .grid-items{
                margin-top: 100px;
                display: grid;
                grid-template-columns: auto auto auto ;
                padding: 10px;
                justify-content: center;
                gap: 50px;
                            
            }
            .discover-description{
                position: relative;
                top: 6px;
                font-size: 16px;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .discover-price p{
                position: relative;
                top: 0px;
                background-color: black;
                color:#fff;
                box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                margin-left: auto;
                margin-right: auto;
                border-radius: 5px;
                width: 130px;
                font-size: 15px;
            }
            .page{
                display: flex;
                justify-content:center;
                text-align:center;
                gap: 10px;
            }
            .pagination-link{
                position:relative;
                top:-15px;
                background-color: orange;
                box-shadow: rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
                border-radius: 3px;
                padding: 8px 12px 8px 12px;
                font-family: Arial, Helvetica, sans-serif;
                transition: 0.2s;
                cursor: pointer;
                text-decoration:none;
                color:black;
            }
            .content-topProduct {
                position: absolute;
                top: 230px;
                left: 320px;
                width: 650px;
                height: 240px;
                background-color:white;
                border-radius: 5px;
                border: 2px solid thistle;
            }
            #topproductstxt p {
                color: black;
                font-size: 17px;
                font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                letter-spacing: 5px;
                font-weight: bold;
                width: 650px;
                text-align: center;
                background-color: thistle;
                margin-top: 0px;
                margin-left: 0px;
                padding: 5px 0px 6px 0px;
                border-top-left-radius: 3px;
                border-top-right-radius: 3px;
                border-bottom: 2px solid black;
            }
            
            .containers-topProduct {
                position: relative;
                left: 15px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: row;
                gap: 20px;
                width: max-content;
                height: 230px;
            }
            
            .topProduct {
                margin: 0;
                border-radius: 5px;
                padding: 50px 20px;
                width: 100px;
                height: 80px;
                transition: 0.2s;
                margin-bottom: 61px;
                background-color: white;
            }
            
            .topProduct:hover {
                box-shadow: 1px 1px 6px rgb(0, 0, 0);
            }
            
            .prod-img {
                height: 70px;
                width: 70px;
                margin-left: auto;
                margin-right: auto;
            }
            
            .prod-img img {
                position: relative;
                bottom: 50px;
                right: 35px;
                height: 130px;
                width: 140px;
                object-fit: cover;
                border-top-left-radius: 5px;
                border-top-right-radius: 5px;
            }
            
            .prod-title {
                position: relative;
                font-size: 16px;
                top: 20px;
                right: 20px;
                text-align: center;
                width: 140px;
                padding: 5px 0px 5px 0px;
                background-color: thistle;
                font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            }

            .content-topProduct a{
                text-decoration: none;
                color: black;
            }
            .custom {
                position:relative;
                top:320px;
                left:540px;
            }
            #custombtn {
                margin-left:-90px;
                width: 400px;
                height:40px;
                background-color:orange;
                color:black;
                border-style:none;
                border-radius:5px;
            }
            #custombtn:hover {
                background-color: #ffca00; 

            }

    </style>
</head>

<body>
<?php if (!isset($_GET['category'])): ?>
    <div class="content-topProduct">
        <div>
            <div id="topproductstxt">
                <p>CAFE HAVEN BEST SELLING ITEMS</p>
            </div>

            <div class="containers-topProduct">
                <?php
                $topSalesQuery = "SELECT p.* 
                                  FROM product p
                                  JOIN (
                                      SELECT product_id, SUM(quantity) AS total_sales
                                      FROM orders
                                      WHERE status = 'Order Received'
                                      GROUP BY product_id
                                      ORDER BY total_sales DESC
                                      LIMIT 4
                                  ) o ON p.id = o.product_id";

                $topSalesResult = mysqli_query($dbConnection, $topSalesQuery);

                if ($topSalesResult) {
                    while ($product = mysqli_fetch_assoc($topSalesResult)) {
                        echo "<a href='product-details.php?id={$product['id']}'>";
                        echo "<div class='topProduct'>";
                        echo "<div class='prod-img'>";
                        echo "<img src='img/{$product['image']}' alt='{$product['name']}' />";
                        echo "</div>";
                        echo "<div class='prod-title'>";
                        echo "<span>{$product['name']}</span>";
                        echo "</div>";
                        echo "</div>";
                        echo "</a>";
                    }
                } else {
                    echo "Error fetching top sales products: " . mysqli_error($dbConnection);
                }
                ?>
            </div>
        </div>
    </div>
<?php endif; ?>


        <div class="content-categories">
        <label> COFFEE MENU </label>
            <div>
                <div class="containers-category">
                   
                    <?php
                    $dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

                    if (!$dbConnection) {
                        die("Connection failed: " . mysqli_connect_error());
                    }


                    $query = "SELECT * FROM category";
                    $result = mysqli_query($dbConnection, $query);

                    if (!$result) {
                        die("Error in SQL query: " . mysqli_error($dbConnection));
                    }

                    while ($row = mysqli_fetch_assoc($result)) {
                        $categoryLink = "product-category.php?category=" . urlencode($row['category']);
                        echo "<a href='$categoryLink'>";
                        echo "<div class='categories'>";
                        echo "<div class='category-title'>";
                        echo "<span>{$row['category']}</span>";
                        echo "</div>";
                        echo "</div>";
                        echo "</a>";
                    }

                    mysqli_close($dbConnection);
                    ?>
                </div>
            </div>
        </div>


        

                <div class="grid-items">
                    <?php

                    $dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");


                    if (!$dbConnection) {
                        die("Connection failed: " . mysqli_connect_error());
                    }


                    $itemsPerPage = 6;

                    $filterType = isset($_GET['filter']) ? $_GET['filter'] : 'all';


                    switch ($filterType) {
                        case 'all':

                            $category = isset($_GET['category']) ? urldecode($_GET['category']) : '';
                            $page = isset($_GET['page']) ? $_GET['page'] : 1;
                            $offset = ($page - 1) * $itemsPerPage;
                            $query = "SELECT * FROM product WHERE category = '$category' LIMIT $offset, $itemsPerPage";
                            break;

                        default:

                            $category = '';
                            $query = '';
                            break;
                    }

                    $result = mysqli_query($dbConnection, $query);

                    if (!$result) {
                    die("Error in SQL query: " . mysqli_error($dbConnection));
                    }


                    while ($product = mysqli_fetch_assoc($result)) {
                        echo "<a href='product-details.php?id={$product['id']}'>";
                        echo "<div class='items'>";
                        echo "<img src='img/{$product['image']}' alt='{$product['name']}' height='195' width='200' />";
                        echo "<div class='discover-description'>";
                        echo "<span class='titlemenu'>{$product['name']}</span>";
                        echo "</div>";
                        echo "<div class='discover-price'>";
                        echo "<p>₱{$product['price']}</p>";
                        echo "</div>";
                        echo "<div class='shopnow-button'>";
                        echo "<p> BUY NOW</p>";
                        echo "</div>";
                        echo "</div>";
                        echo "</a>";
                    }

                    ?>
                </div>
            </div>
                <?php
                    if ($filterType == 'all') {
                        echo "<br> <div class='page'>";
                        $totalProductsQuery = "SELECT COUNT(*) AS total FROM product WHERE category = '$category'";
                        $totalResult = mysqli_query($dbConnection, $totalProductsQuery);
                    
                        if (!$totalResult) {
                            die("Error in SQL query: " . mysqli_error($dbConnection));
                        }
                        $totalProducts = mysqli_fetch_assoc($totalResult)['total'];
                        $totalPages = ceil($totalProducts / $itemsPerPage);
                    
                        for ($i = 1; $i <= $totalPages; $i++) {
                            echo "<a href='?filter=$filterType&category=$category&page=$i&user=$userName' class='pagination-link'>$i</a>";
                        }
                    
                        echo "</div>";
                    }

                    mysqli_close($dbConnection);
                ?>
        </div>

        <div>
            <a href = "customized-drinks.php" class = 'custom'> <button id = 'custombtn'> CUSTOMIZED YOUR DRINK NOW  </button></a>
        </div>


</body>
</html>