<?php include ('header.php');?>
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

$productId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT * FROM product WHERE id = $productId";
$result = mysqli_query($dbConnection, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Product not found.");
}

$product = mysqli_fetch_assoc($result);

$sqlCupSizes = "SELECT * FROM cup_size";
$resultCupSizes = mysqli_query($dbConnection, $sqlCupSizes);
$cups = [];
if ($resultCupSizes) {
    while ($row = mysqli_fetch_assoc($resultCupSizes)) {
        $cups[] = $row;
    }
}

$sqlAddOns = "SELECT * FROM add_ons";
$resultAddOns = mysqli_query($dbConnection, $sqlAddOns);
$addOns = [];
if ($resultAddOns) {
    while ($row = mysqli_fetch_assoc($resultAddOns)) {
        $addOns[] = $row;
    }
}

$queryUserInfo = "SELECT first_name, middle_name, last_name, contact_number, address, verify FROM users WHERE name = '$userName'"; 
$resultUserInfo = mysqli_query($dbConnection, $queryUserInfo);

if ($resultUserInfo && mysqli_num_rows($resultUserInfo) > 0) {
    $userInfo = mysqli_fetch_assoc($resultUserInfo);
    $userFirstName = $userInfo['first_name'];
    $userMiddleName = $userInfo['middle_name'];
    $userLastName = $userInfo['last_name'];
    $userContactNumber = $userInfo['contact_number'];
    $userAddress = $userInfo['address'];
    $userVerify = $userInfo['verify'];  

    $fullName = $userFirstName . " " . $userMiddleName . " " . $userLastName;
} else {
    $fullName = "N/A";
    $userContactNumber = "N/A";
    $userAddress = "N/A";
    $userVerify = 0;  
}



$productPrice = $product['price'];  
$cupsPrice = []; 
$addOnsPrice = [];  


$cupsQuery = "SELECT size, price FROM cup_size";
$cupsResult = mysqli_query($conn, $cupsQuery);
while ($row = mysqli_fetch_assoc($cupsResult)) {
    $cupsPrice[$row['size']] = $row['price']; 
}

$addOnsQuery = "SELECT des, price FROM add_ons";
$addOnsResult = mysqli_query($conn, $addOnsQuery);
while ($row = mysqli_fetch_assoc($addOnsResult)) {
    $addOnsPrice[$row['des']] = $row['price'];  
}


mysqli_close($dbConnection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="icon" type="image/png" href="bee.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <style>

body {
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            transition: background-color 0.5s ease;
            background-color: <?php echo $bgColor; ?>;
            color: <?php echo $fontColor; ?>;
            background-image: url("Images/bgg2.png");
            background-size: cover;
            overflow-y:hidden;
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
            font-family: arial, Helvetica, sans-serif;
            font-weight: bold;
            color: white;
            transition: 0.2s;
            }

        .categories:hover {
            color: orange;

            border-radius: 5px;
        }
        .all {
            position:relative;
            left:200px;
            top:30px;
            margin: 50px auto;
            padding: 20px;
            width: 75vw;
            border-radius: 5px;
            font-family: verdana;
            text-align: center;
        }
        .all img {
            position:relative;
            left:-250px;
            top:-20px;
            width: 250px;
            height:300px;
            box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
            border-radius:10px;

        }
        .all h3 {
            position:relative;
            left:-250px;
            margin-bottom:40px;
            text-transform:uppercase;
            color:white;
            font-size: 24px;
            font-family:verdana;
            text-align: center;
        }

        .all .price {
            position:relative;
            top:-348px;
            left:-85px;
            color:white;
            font-size: 22px; 
            font-family:verdana;
            text-align: center;
        }

        .all .qty {
            position:relative;
            top:-320px;
            left:-65px;
            font-family:verdana;
            color:white;
            font-size: 20px;
            text-align: center;
        }
        
        .quantity-selector {
            margin-top: 20px;
            font-size: 18px;
            color: white;
        }

    .add-container {
    margin-left: -90px;
    margin-top:40px;
    display: flex;
    justify-content: center; 
    align-items: center; 
}

.add {
    padding: 10px 16px;
    border-radius: 5px;
    background-color: orange; 
    color: black;
    border: none;
    cursor: pointer;
}
.add:hover {
    background-color: #ffca00; 
}
.order-container {
    margin-left: 120px;
    margin-top:-35px;
    display: flex;
    justify-content: center; 
    align-items: center; 
}

.order {
    padding: 10px 16px;
    border-radius: 5px;
    background-color: orange; 
    color: black;
    border: none;
    cursor: pointer;
}
.order:hover {
    background-color: #ffca00; 
}

        .quantity-selector #quantity {
            position:relative;
            top:-363px;
            left:-70px;
            border-style:groove;
            border-radius:5px;
            border:1.5px solid black;
            background-color:#f5f5f5;
            width: 80px;
            height:20px;
        }

        .select-option {
            margin-top: 20px;
            font-size: 18px;
            color: white;
            background-color: #f5f5f5;
            border-radius: 5px;
            border: 1px solid black;
            padding: 5px;
        }
        .select-optionn {
            position:relative;
            left:-10px;
            top:-350px;
        }
        .select-optionn select {
            position:relative;
            left:-60px;
            top:-3px;
            height:25px;
            width: 85px;
            border-radius:5px;
            border-style:groove;
            border:1.5px solid black;

        }
        .select-optionn label {
            color:white;
            font-size: 22px; 
            font-family:verdana;
            text-align: center;
        }
    .select-optionnn {
    position:relative;
    left:-15px;
    top:-350px;
}

.select-optionnn label {
    position:relative;
    color:white;
    font-size: 22px; 
    font-family:arial;
    text-align: center;
}

.checkbox-option {
    position:relative;
    left:385px;
    top:20px;
    display: flex;
    align-items: center;
    margin-bottom: 10px; 
}

.checkbox-option input[type="checkbox"] {
    margin-right: 10px; 
    accent-color: orange; 
}

.checkbox-option label {
    font-size: 18px; 
    color: white;
    font-family: Arial, sans-serif;
    font-weight: normal;
    text-align: left;
}
#adduns {
    position:relative;
    top:10px;
    left:-45px;
}

#orderModal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: none;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background-color: white;
    padding: 20px 30px;
    border-radius: 8px;
    width: 100%;
    max-width: 350px;
    position: relative;
}

.close-btn {
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 25px;
    cursor: pointer;
}

.close-btn:hover{
    color:red;
}

.modal-content h2 {
    text-align: center;
    margin-bottom: 20px;
    font-family: Arial, sans-serif;
    text-transform:uppercase;
    font-size: 24px;
}

.modal-content form div {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-family: Arial, sans-serif;
}

.modal-content form div p {
    margin: 0;
    flex: 1; 
    text-align: left; 
}

.modal-content form div span,
.modal-content form div strong + span {
    flex: 1;
    text-align: right;
}

#orderModal input {
    position:relative;
    top:-30px;
    left:175px;
    width: 50%;
    font-size:13px;
}
#orderModal select{
    position:relative;
    left:-80px;
    top:-2px;
    height:25px;
    border-radius:5px;
    border:1.5px solid black;
}

button.order-submit {
    position:relative;
    top:-15px;
    background-color: orange;
    color: black;
    padding: 10px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    width: 102%;
}

button.order-submit:hover {
    background-color: #ffca00;
}
        

    </style>
</head>
<body>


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
                $categoryLink = "product-category.php?category=" . urlencode($row['category']) . "&user=" . urlencode($userName);
                echo "<a href='$categoryLink'>";
                echo "<div class='categories'>";
                echo "<div class='category-title'>";
                echo "<span>{$row['category']}</span>"; 
                $imagePath = "img/" . $row['image'];
                echo "</div>";
                echo "</div>";
                echo "</a>";
            }

            mysqli_close($dbConnection);
            ?>
        </div>
    </div>
</div>

<div class="all">
    <h3><?php echo $product['name']; ?></h3>
    <img src="img/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" />
    <p class="price">₱<?php echo $product['price']; ?></p>

    <div class="quantity-selector">
        <input type="number" id="quantity" name="quantity" min="1" max="<?php echo $product['qty']; ?>" value="1" />
    </div>

    <div class="select-optionn">

    <select id="cupSize">
        <?php foreach ($cups as $cup) { ?>
            <option value="<?php echo $cup['id']; ?>" data-price="<?php echo $cup['price']; ?>">
                <?php echo $cup['size']; ?> 
            </option>
        <?php } ?>
    </select>
</div>

<div class="select-optionnn">
    <label for="addOns" id="adduns">Add-Ons:</label>
    <?php foreach ($addOns as $addOn) { ?>
        <div class="checkbox-option">
            <input type="checkbox" id="addOn<?php echo $addOn['id']; ?>" value="<?php echo $addOn['id']; ?>" data-price="<?php echo $addOn['price']; ?>">
            <label for="addOn<?php echo $addOn['id']; ?>"><?php echo $addOn['des']; ?>  </label>
        </div>
    <?php } ?>

    <div class="add-container">
    <button class="add" onclick="addToCart(<?php echo $productId; ?>, '<?php echo $product['name']; ?>', '<?php echo $userName; ?>')">
         Add to cart
    </button>
</div>

<div class="order-container">
    <button class="order" onclick="orderNow()"> Order now </button>
</div>

<div id="orderModal" style="display: none;">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">×</span>
        <h2>Order Details</h2>
        <form id="orderForm" action="submit-order.php" method="POST" enctype="multipart/form-data">
            
        <div>
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
       </div>
            <div>
                <p for="fullName"> <strong> Full Name: </strong> <?php echo $fullName; ?></p>
                <input type="hidden" name="full_name" value="<?php echo $fullName; ?>">
            </div>
            <div>
                <p for="contactNumber"> <strong> Contact Number: </strong>  <?php echo $userContactNumber; ?></p>
                <input type="hidden" name="contact_number" value="<?php echo $userContactNumber; ?>">
            </div>
            <div>
                <p for="address"> <strong> Address: </strong> <?php echo $userAddress; ?></p>
                <input type="hidden" name="address" value="<?php echo $userAddress; ?>">
            </div>
            <div>
                <p for="productName"> <strong> Product Name: </strong> <?php echo $product['name']; ?></p>
                <input type="hidden" name="productName" value="<?php echo $product['name']; ?>">
            </div>
            <div>
                <p for="Price"> <strong>Price:</strong>  <?php echo $product['price']; ?> </p>
                <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
            </div>
            <div>
                <p for="Quantity"> <strong> Quantity: </strong>  <span id="modalQuantity"> </span> </p>
                <input type="hidden" name="quantity" id="hiddenQuantity" value="">
            </div>
            <div>
    <p for="Cup Size"> <strong>Cup Size:</strong>  <span id="modalCupSize"> </span></p>
    <input type="hidden" name="cup_size" id="hiddenCupSize" value="">
</div>
<div>
    <p for="Add Ons"> <strong>Add Ons: </strong>  <span id="modalAddOns">  </span></p>
    <input type="hidden" name="add_ons" id="hiddenAddOns" value="">
</div>
            <div>
                <p for="Total Price"> <strong>Total Price: </strong> <span id="modalTotalPrice"> </span></p>
                <input type="hidden" name="total_amount" value="">
            </div>
            <div>
                <p for="paymentMethod"><strong>Select Payment Method:</strong></p>
                <select id="paymentMethod" name="paymentMethod" required>
                    <option value="gcash">GCash</option>
                    <option value="paymaya">Paymaya</option>
                </select>
            </div>
            <div>
                <p for="PaymentPicture"> <strong> Upload Payment Here:</strong> </p>
            </div>
            <div>
                <input type="file" id="uploadImage" name="uploadImage" accept="image/*">
            </div>
            
            <button type="submit" class="order-submit">Confirm Payment</button>
        </form>
    </div>
</div>



<script>
    var cupsPrice = <?php echo json_encode($cupsPrice); ?>;
    var addOnsPrice = <?php echo json_encode($addOnsPrice); ?>;
    var productPrice = <?php echo $productPrice; ?>;
</script>

<script type="text/javascript">
    var userVerifyStatus = <?php echo $userVerify; ?>; 
</script>

<script>
    
    function addToCart(productId, productName, userName) {
    if (userVerifyStatus === 0) {
        alert("You are not verified and cannot add to the cart.");
        return; 
    }

    var quantity = document.getElementById('quantity').value;
    var cupSizeId = document.getElementById('cupSize').value;
    var addOns = [];
    var addOnsDescriptions = [];
    var addOnsPrices = [];
    
    document.querySelectorAll('.checkbox-option input:checked').forEach(function (checkbox) {
        var addOnId = checkbox.value;
        var addOnDescription = checkbox.nextElementSibling.innerText.split(' (')[0]; 
        var addOnPrice = parseFloat(checkbox.getAttribute('data-price'));
        
        addOns.push(addOnId); 
        addOnsDescriptions.push(addOnDescription); 
        addOnsPrices.push(addOnPrice);
    });

    if (quantity <= 0) {
        alert("Invalid Quantity!");
        return; 
    }

    var cupSizePrice = 0;
    var cupSizeSelect = document.getElementById('cupSize');
    var selectedCupSize = cupSizeSelect.options[cupSizeSelect.selectedIndex];
    cupSizePrice = parseFloat(selectedCupSize.getAttribute('data-price'));

    var basePrice = <?php echo $product['price']; ?>; 
    var totalPrice = (basePrice * quantity) + cupSizePrice + addOnsPrices.reduce((a, b) => a + b, 0);
    
    window.location.href = 'add-to-cart.php?id=' + productId +
        '&name=' + encodeURIComponent(productName) +
        '&user=' + encodeURIComponent(userName) +
        '&quantity=' + quantity +
        '&cupSize=' + cupSizeId +  
        '&addOns=' + encodeURIComponent(addOnsDescriptions.join(',')) + 
        '&totalPrice=' + totalPrice;  
}




function validateForm() {
        var fileInput = document.getElementById('uploadImage');
        if (!fileInput.files.length) {
            alert("Please upload image first.");
            return false;  
        }
        return true; 
    }

    document.getElementById('orderForm').onsubmit = validateForm;

    function orderNow() {
    if (userVerifyStatus === 0) {
        alert("You are not verified and cannot place an order.");
        return;
    }

    let quantity = document.getElementById("quantity").value;
    let cupSize = document.getElementById("cupSize").options[document.getElementById("cupSize").selectedIndex].text;
    let selectedAddOns = [];
    let basePrice = parseFloat(<?php echo $product['price']; ?>); 
    let totalPrice = basePrice;

    document.querySelectorAll('.checkbox-option input:checked').forEach(function (checkbox) {
        selectedAddOns.push(checkbox.nextElementSibling.innerText);
        totalPrice += parseFloat(checkbox.getAttribute('data-price'));
    });

    if (quantity <= 0) {
        alert("Invalid Quantity!");
        return; 
    }

    let cupSizePrice = document.getElementById("cupSize").options[document.getElementById("cupSize").selectedIndex].getAttribute('data-price');
    totalPrice += parseFloat(cupSizePrice);

    totalPrice *= parseInt(quantity);

    document.getElementById("modalQuantity").textContent = quantity;
    document.getElementById("modalCupSize").textContent = cupSize;

    if (selectedAddOns.length === 0) {
        document.getElementById("modalAddOns").textContent = "None";
        document.querySelector('[name="add_ons"]').value = "None";
    } else {
        document.getElementById("modalAddOns").textContent = selectedAddOns.join(", ");
        document.querySelector('[name="add_ons"]').value = selectedAddOns.join(", ");
    }

    document.getElementById("modalTotalPrice").textContent = '₱' + totalPrice.toFixed(2);
    document.getElementById("hiddenQuantity").value = quantity;  
    document.querySelector('[name="cup_size"]').value = cupSize;
    document.querySelector('[name="total_amount"]').value = totalPrice.toFixed(2);

    document.getElementById("orderModal").style.display = "flex";
}


function openModal(product) {
    document.querySelector('[name="product_id"]').value = product.id;  
    document.getElementById('orderModal').style.display = 'block';
}

function closeModal() {
    document.getElementById("orderModal").style.display = "none";
}

window.onclick = function(event) {
    if (event.target == document.getElementById('orderModal')) {
        closeModal();
    }
}

</script>

</body>
</html>
