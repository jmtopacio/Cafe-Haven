<?php
$conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (isset($_POST['logout'])) {
    header("Location: login.php");
    exit();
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

if (!isset($_COOKIE['transaction_id'])) {
    $transaction_id = uniqid('');
    setcookie('transaction_id', $transaction_id, time() + 3600);
} else {
    $transaction_id = $_COOKIE['transaction_id'];
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $add_ons = isset($_POST['add_ons']) ? $_POST['add_ons'] : [];
    $flavor = $_POST['flavor'];
    $cup_size = $_POST['cup_size'];
    $qty = $_POST['qty'];
    $price = $_POST['price'];

    $additional_cost = calculate_additional_cost($flavor, $cup_size, $add_ons);
    $total_price = ($price + $additional_cost) * $qty;

    $add_ons_str = implode(", ", $add_ons);

    $stmt = $conn->prepare("SELECT * FROM pos_cart WHERE transaction_id = ? AND product_id = ? AND add_ons = ? AND flavor = ? AND cup_size = ?");
    $stmt->bind_param("sisss", $transaction_id, $product_id, $add_ons_str, $flavor, $cup_size);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $cart_item = $result->fetch_assoc();
        $new_qty = $cart_item['qty'] + $qty;
        $new_total_price = $new_qty * ($price + $additional_cost);

        $update_stmt = $conn->prepare("UPDATE pos_cart SET qty = ?, total_price = ? WHERE id = ?");
        $update_stmt->bind_param("idi", $new_qty, $new_total_price, $cart_item['id']);
        $update_stmt->execute();
    } else {
        $insert_stmt = $conn->prepare("INSERT INTO pos_cart (transaction_id, product_id, product_name, add_ons, flavor, cup_size, qty, price, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("sissssidd", $transaction_id, $product_id, $product_name, $add_ons_str, $flavor, $cup_size, $qty, $price, $total_price);
        $insert_stmt->execute();
        echo "<script>alert('Successfully Added to Cart.');</script>";

    }
}

function calculate_additional_cost($flavor, $cup_size, $add_ons) {
    $additional_cost = 0;

    $flavor_query = $GLOBALS['conn']->prepare("SELECT * FROM flavor WHERE flavor = ?");
    $flavor_query->bind_param("s", $flavor);
    $flavor_query->execute();
    $flavor_result = $flavor_query->get_result();
    if ($flavor_data = $flavor_result->fetch_assoc()) {
        $additional_cost += $flavor_data['price'];
    }

    $cup_size_query = $GLOBALS['conn']->prepare("SELECT * FROM cup_size WHERE size = ?");
    $cup_size_query->bind_param("s", $cup_size);
    $cup_size_query->execute();
    $cup_size_result = $cup_size_query->get_result();
    if ($cup_size_data = $cup_size_result->fetch_assoc()) {
        $additional_cost += $cup_size_data['price'];
    }

    if (!empty($add_ons)) {
        foreach ($add_ons as $add_on) {
            $add_on_query = $GLOBALS['conn']->prepare("SELECT * FROM add_ons WHERE des = ?");
            $add_on_query->bind_param("s", $add_on);
            $add_on_query->execute();
            $add_on_result = $add_on_query->get_result();
            if ($add_on_data = $add_on_result->fetch_assoc()) {
                $additional_cost += $add_on_data['price'];
            }
        }
    }

    return $additional_cost;
}

$category_result = $conn->query("SELECT DISTINCT category FROM product");
if (!$category_result) {
    die("Error fetching categories: " . $conn->error);
}


$selected_category = isset($_POST['category']) ? $_POST['category'] : 'Smoothie';

$category_filter_sql = "WHERE category = ?";

$product_query = "SELECT * FROM product " . $category_filter_sql;
$stmt = $conn->prepare($product_query);
$stmt->bind_param("s", $selected_category);
$stmt->execute();
$product_result = $stmt->get_result();


function fetch_products($conn, $category_filter_sql, $selected_category) {
    if ($category_filter_sql) {
        $stmt = $conn->prepare("SELECT * FROM product $category_filter_sql");
        $stmt->bind_param("s", $selected_category);
    } else {
        $stmt = $conn->prepare("SELECT * FROM product");
    }
    $stmt->execute();
    $result = $stmt->get_result();

    while ($product = $result->fetch_assoc()) {
        echo "<tr>
                <td class = 'txt'><img src='img/{$product['image']}'  title='{$product['image']}'></td>
                <td class = 'txt' >{$product['name']}</td>
                <td class = 'txt' >{$product['price']}</td>
                <td>
                    <form method='post' action='pos.php'>
                        <input type='hidden' name='product_id' value='{$product['id']}'>
                        <input type='hidden' name='product_name' value='{$product['name']}'>
                        <input type='hidden' name='price' value='{$product['price']}'>";

        echo "<select class = 'selflav' name='flavor'>";
        $flavor_result = $GLOBALS['conn']->query("SELECT * FROM flavor WHERE status = 'available'");
        while ($flavor = $flavor_result->fetch_assoc()) {
            echo "<option value='{$flavor['flavor']}'>{$flavor['flavor']}</option>";
        }
        echo "</select>";

        echo "<select class = 'selflav' name='cup_size'>";
        $cup_size_result = $GLOBALS['conn']->query("SELECT * FROM cup_size WHERE status = 'available'");
        while ($cup_size = $cup_size_result->fetch_assoc()) {
            echo "<option value='{$cup_size['size']}'>{$cup_size['size']}</option>";
        }
        echo "</select>";

        echo "<div>";
        $add_ons_result = $GLOBALS['conn']->query("SELECT * FROM add_ons WHERE status = 'available'");
        while ($add_on = $add_ons_result->fetch_assoc()) {
            echo "<input type='checkbox' id = 'adduns'name='add_ons[]' value='{$add_on['des']}'> {$add_on['des']}<br>";
        }
        echo "</div>";

        echo "<input type='number'  id = 'qty' name='qty' value='1' min='1' max='{$product['qty']}' required>
              <button type='submit' id = 'add' name='add_to_cart'> ADD </button>
          </form>
        </td>
      </tr>";
    }
}

if (isset($_POST['checkout'])) {
    $payment_amount = floatval($_POST['payment_amount']);
    
    $cart_items = $conn->query("SELECT * FROM pos_cart WHERE transaction_id = '$transaction_id'");
    $total_amount = 0;
    while ($item = $cart_items->fetch_assoc()) {
        $total_amount += $item['total_price'];
    }

    $change = $payment_amount - $total_amount;

    if ($payment_amount >= $total_amount) {
        $conn->begin_transaction();
        try {
            $queue_type = isset($_POST['is_priority']) ? 'P' : 'R';
            
            $last_queue = $conn->query("SELECT queue_number FROM pos_orders WHERE queue_number LIKE '$queue_type%' ORDER BY order_id DESC LIMIT 1");
            $last_queue_number = 0;
            if ($last_queue && $row = $last_queue->fetch_assoc()) {
                $last_queue_number = intval(substr($row['queue_number'], 1));
            }
            $queue_number = $queue_type . str_pad($last_queue_number + 1, 3, '0', STR_PAD_LEFT);

            $cart_items = $conn->query("SELECT * FROM pos_cart WHERE transaction_id = '$transaction_id'");
            while ($item = $cart_items->fetch_assoc()) {

                $cup_size_check = $conn->prepare("SELECT qty FROM cup_size WHERE size = ?");
                $cup_size_check->bind_param("s", $item['cup_size']);
                $cup_size_check->execute();
                $cup_size_result = $cup_size_check->get_result();
                $cup_size_data = $cup_size_result->fetch_assoc();

                if ($cup_size_data['qty'] < $item['qty']) {
                    throw new Exception("Insufficient stock for cup size: " . $item['cup_size']);
                }

                $flavor_check = $conn->prepare("SELECT qty FROM flavor WHERE flavor = ?");
                $flavor_check->bind_param("s", $item['flavor']);
                $flavor_check->execute();
                $flavor_result = $flavor_check->get_result();
                $flavor_data = $flavor_result->fetch_assoc();

                if ($flavor_data['qty'] < $item['qty']) {
                    throw new Exception("Insufficient stock for flavor: " . $item['flavor']);
                }

                if (!empty($item['add_ons'])) {
                    $add_ons = explode(", ", $item['add_ons']);
                    foreach ($add_ons as $add_on) {
                        $add_on_check = $conn->prepare("SELECT qty FROM add_ons WHERE des = ?");
                        $add_on_check->bind_param("s", $add_on);
                        $add_on_check->execute();
                        $add_on_result = $add_on_check->get_result();
                        $add_on_data = $add_on_result->fetch_assoc();

                        if ($add_on_data['qty'] < $item['qty']) {
                            throw new Exception("Insufficient stock for add-on: " . $add_on);
                        }
                    }
                }

                $stmt = $conn->prepare("INSERT INTO pos_orders (queue_number, product_id, product_name, add_ons, flavor, cup_size, qty, price, total_price, payment, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'processing')");
                $stmt->bind_param(
                    "sissssiidd", 
                    $queue_number, 
                    $item['product_id'], 
                    $item['product_name'], 
                    $item['add_ons'], 
                    $item['flavor'], 
                    $item['cup_size'], 
                    $item['qty'], 
                    $item['price'], 
                    $item['total_price'], 
                    $payment_amount
                );
                $stmt->execute();

                $cup_size_update = $conn->prepare("UPDATE cup_size SET qty = qty - ?, sold = sold + ? WHERE size = ?");
                $cup_size_update->bind_param("iis", $item['qty'], $item['qty'], $item['cup_size']);
                $cup_size_update->execute();

                $flavor_update = $conn->prepare("UPDATE flavor SET qty = qty - ?, sold = sold + ? WHERE flavor = ?");
                $flavor_update->bind_param("iis", $item['qty'], $item['qty'], $item['flavor']);
                $flavor_update->execute();

                if (!empty($item['add_ons'])) {
                    foreach ($add_ons as $add_on) {
                        $add_on_update = $conn->prepare("UPDATE add_ons SET qty = qty - ?, sold = sold + ? WHERE des = ?");
                        $add_on_update->bind_param("iis", $item['qty'], $item['qty'], $add_on);
                        $add_on_update->execute();
                    }
                }

                $product_update = $conn->prepare("UPDATE product SET qty = qty - ? WHERE id = ?");
                $product_update->bind_param("ii", $item['qty'], $item['product_id']);
                $product_update->execute();
            }

            $conn->query("DELETE FROM pos_cart WHERE transaction_id = '$transaction_id'");
            $conn->commit();

            $receipt = generate_receipt($queue_number, $total_amount, $payment_amount, $change);

            echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        document.body.innerHTML += `" . addslashes($receipt) . "`; 
                    });
                </script>";

        } catch (Exception $e) {
            $conn->rollback();
            echo "<script>alert('Error: " . addslashes($e->getMessage()) . "');</script>";
        }
    } else {
        echo "<script>alert('Payment amount is insufficient!');</script>";
    }
}

$total_amount = 0;
$cart_items = $conn->query("SELECT * FROM pos_cart WHERE transaction_id = '$transaction_id'");
while ($item = $cart_items->fetch_assoc()) {
    $total_amount += $item['total_price'];
}

$change = 0;
$payment_amount = isset($_POST['payment_amount']) ? (float) $_POST['payment_amount'] : 0; 
$total_amount = (float) $total_amount; 
$change = max($payment_amount - $total_amount, 0);


if (isset($_POST['delete_selected'])) {
    if (!empty($_POST['delete_items'])) {
        $delete_ids = $_POST['delete_items'];

        $placeholders = implode(',', array_fill(0, count($delete_ids), '?'));
        $types = str_repeat('i', count($delete_ids));
        $params = array_merge($delete_ids);

        if (!empty($transaction_id)) {
            $stmt = $conn->prepare("DELETE FROM pos_cart WHERE id IN ($placeholders) AND transaction_id = ?");
            $types .= 's';
            $params[] = $transaction_id;

            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {

                $total_amount = 0;
                $cart_items = $conn->query("SELECT * FROM pos_cart WHERE transaction_id = '$transaction_id'");
                while ($item = $cart_items->fetch_assoc()) {
                    $total_amount += $item['total_price'];
                }
                echo "<script>
            alert('Selected items have been successfully deleted from the cart.');
            window.location.href = 'pos.php'; 
          </script>";
            } else {
                echo "<p style='color: red;'>Error deleting items: " . $stmt->error . "</p>";
            }
        } else {
            echo "<p style='color: red;'>Invalid transaction ID.</p>";
        }
    } else {
        echo "<script>
        alert('No items selected for deletion.');
        window.location.href = 'pos.php'; 
      </script>";
    }
}


function generate_receipt($queue_number, $total_amount, $payment_amount, $change) {
    global $conn;
    $receipt = "
<div id='receipt'>
                    <h3 style='text-align:center;'>Receipt</h3>
                    <p><strong>Queue Number:</strong> $queue_number</p>
                    <hr>
                    <div class='receipt-items'>";
    
    $order_items = $conn->query("SELECT * FROM pos_orders WHERE queue_number = '$queue_number'");
    while ($item = $order_items->fetch_assoc()) {
        $receipt .= "<div class='receipt-item'>
                        <p><strong>Product Name:</strong> {$item['product_name']}</p>
                        <p><strong>Add-Ons:</strong> {$item['add_ons']}</p>
                        <p><strong>Flavor:</strong> {$item['flavor']}</p>
                        <p><strong>Cup Size:</strong> {$item['cup_size']}</p>
                        <p><strong>Quantity:</strong> {$item['qty']}</p>
                        <p><strong>Total Price:</strong> ₱" . number_format($item['total_price'], 2) . "</p>
                        <hr>
                    </div>";
    }

    $receipt .= "</div>
                <div class='receipt-total'>
                    <p><strong>Total Amount:</strong> ₱" . number_format($total_amount, 2) . "</p>
                    <p><strong>Payment:</strong> ₱" . number_format($payment_amount, 2) . "</p>
                    <p><strong>Change:</strong> ₱" . number_format($change, 2) . "</p>
                </div>
                <hr>
                <a href = 'queue.php'> <p class = 'ty' style='text-align:center;'>Thank you for your purchase!</p>  </a>
            </div>";

    return $receipt;
}

?>

<html>
<head>
    <title>POS System</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia&effect=neon|outline|emboss|shadow-multiple">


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
            .selflav{
                width: 150px;
                margin-left:10px;
            }
            #adduns{
                margin-left:13px;
                margin-bottom:10px;
            }
            #qty {
                width:130px;
                margin-left:11px;
                margin-top:5px;
            }
            #add {
                padding:8px 60px;
                margin-left:10px;
            }
            #add:hover{
                background-color: #ffca00;
            }
            body {
                font-family: Arial, sans-serif;
                background-color: #f9f9f9;
                margin: 0;
                padding: 20px;
            }
                
            h1 {
                position:relative;
                left:500px;
                width: 400px;
                color: black;
                font-family:verdana;
                font-size:40px;
                text-transform:uppercase;
            }
            h1:hover{
                color:orange;
            }
            form {
                margin-bottom: 20px;
            }
            label {
                font-weight: bold;
                margin-right: 10px;
            }
            input[type="text"],
            input[type="number"],
            select {
                padding: 8px;
                margin-bottom: 10px;
                border-radius: 4px;
                border: 1px solid #ccc;
                width: calc(100% - 20px);
            }
            button {
                background-color: orange;
                color: black;
                padding: 10px 20px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
            }
            table {
                width: 83%;
                border-collapse: collapse;
                margin-bottom: 20px;
                margin-left:220px;
                border:none;
                border:1px #f5f5f5;
            }
            tr{
                border:1px #f5f5f5;
            }
            th, td {
                padding: 20px;
                border-bottom: 1px solid #ddd;
            }
            .txt {
                text-align:center;
            }
            th {
                text-align:center;
                background-color: black;
                color:white;
                font-size:15px;
                text-transform:uppercase;
            }
            #category {
                width: calc(20% - 20px);
                padding: 8px;
                margin-bottom: -10px;
                margin-left:220px;
                border-radius: 4px;
                border: 1px solid #ccc;
            }
            #payment_amount{
                position:relative;
                width: 200px;
                border:1.5px solid black;
                border-radius:5px;
            }
            #change{
                position:relative;
                width: 200px;
                border:1.5px solid black;
                border-radius:5px;
            }
            img {
                max-width:150px;
                border-radius:10px;
            }
            .total_amount {
                margin-left:220px;
            }
            .enter_payment {
                margin-left:220px;
                margin-top:10px;
            }
            .change {
                margin-left:220px;
                margin-top:10px;
            }
            .order_now{   
                background-color:orange;
                color:black;
                margin-left:220px;
            }
            .order_now:hover{
                background-color: #ffca00;
            }
            .void{
                background-color:orange;
                color:black;

            }
            .void:hover{
                background-color: #ffca00;
            }
            #receipt {
                position:relative;
                top:-1258px;
                left:70px;
                font-family: Arial, sans-serif;
                width: 280px;
                margin: 0 auto;
                padding: 10px;
                border: 1px solid #ddd;
                box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
                background-color: white;      
                border-radius:10px;      
            }

            #receipt h3 {
                font-size: 30px;
                font-family:verdana;
                text-transform:uppercase;
                margin-bottom: 30px;
                margin-top:10px;
            }

            #receipt p {
                font-size: 15px;
                margin: 5px 0;
            }

            .receipt-items {
                margin-bottom: 20px;
            }

            .receipt-item p {
                margin: 0px 0;
                font-size: 13px;
            }

            .receipt-item hr {
                margin: 5px 0;
                border-top: 1px dashed #ccc;
            }

            .receipt-total {
                margin-top: 15px;
            }

            .receipt-total p {
                font-size: 15px;

            }

            hr {
                border: none;
                border-top: 1px solid #ddd;
                margin: 10px 0;
            }

            #receipt p:last-child {
                margin-bottom: 0;
                font-size: 15px;
            }
            .ty {
                position:relative;
                top:-5px;
                text-decoration:none;
                color:black;
            }
            .ty:hover{
                background-color: #ffca00;
            }
            td{
                border:1px #f5f5f5;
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
   <a href = "walkin.php">  <h1>Point of Sales</h1> </a>
    
    <form method="post" action="pos.php">
        <select name="category" id="category" onchange="this.form.submit()">
            <?php
            while ($category = $category_result->fetch_assoc()) {
                $selected = $selected_category == $category['category'] ? 'selected' : '';
                echo "<option value='{$category['category']}' $selected>{$category['category']}</option>";
            }
            ?>
        </select>
        
    </form>

    <div id="productTableContainer">
        <table  id="productTable">
            <?php fetch_products($conn, $category_filter_sql, $selected_category); ?>
        </table>
    </div>

    <?php
        $cart_items = $conn->query("SELECT * FROM pos_cart WHERE transaction_id = '$transaction_id'");
        if ($cart_items->num_rows > 0) {
            echo "<form method='post' action='pos.php'>
                    <table border='1'>
                        <tr>
                        </tr>";
                        while ($item = $cart_items->fetch_assoc()) {
                            $addOnsDescriptions = !empty($item['add_ons']) ? explode(", ", $item['add_ons']) : [];

                            echo "<tr>
                                    <td><input type='checkbox' name='delete_items[]' value='{$item['id']}'></td>
                                    <td>{$item['product_name']}</td>
                                    <td>" . (!empty($addOnsDescriptions) ? implode(", ", $addOnsDescriptions) : "N/A") . "</td>
                                    <td>{$item['flavor']}</td>
                                    <td>{$item['cup_size']}</td>
                                    <td>{$item['qty']}</td>
                                    <td>" . number_format($item['price'], 2) . "</td>
                                    <td>" . number_format($item['total_price'], 2) . "</td>
                                </tr>";
                        }
            echo "</table>
                <p class='total_amount'>Total Amount: ₱" . number_format($total_amount, 2) . "</p>
                <input type='number' placeholder='Enter Payment Amount' class='enter_payment' name='payment_amount' id='payment_amount' step='0.01' value='" . (isset($_POST['payment_amount']) ? htmlspecialchars($_POST['payment_amount']) : '') . "' oninput='calculateChange()'>
                <p class='change'>Change: ₱ <span id='changeAmount'>" . number_format($change, 2) . "</span></p>
                <br><br>
                <button type='submit' class='order_now' name='checkout'>Order Now</button>
                <button type='submit' class='void' name='delete_selected'>Void Item</button>
                </form>";
        }
    ?>

    <script>
        
        function calculateChange() {
            var totalAmount = <?php echo $total_amount; ?>; 
            var paymentAmount = parseFloat(document.getElementById('payment_amount').value) || 0; 
            var change = paymentAmount - totalAmount; 

            document.getElementById('changeAmount').textContent = change >= 0 ? change.toFixed(2) : '0.00'; 
        }

    </script>
</body>
</html>