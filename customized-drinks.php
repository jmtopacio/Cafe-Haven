<?php include('header.php'); ?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

$query_cup_size = "SELECT * FROM cup_size";
$query_base = "SELECT * FROM base";
$query_flavor = "SELECT * FROM flavor";
$query_add_ons = "SELECT * FROM add_ons";

$result_cup_size = mysqli_query($conn, $query_cup_size);
$result_base = mysqli_query($conn, $query_base);
$result_flavor = mysqli_query($conn, $query_flavor);
$result_add_ons = mysqli_query($conn, $query_add_ons);

$queryUserInfo = "SELECT first_name, middle_name, last_name, contact_number, address FROM users WHERE name = '$userName'";
$resultUserInfo = mysqli_query($dbConnection, $queryUserInfo);

if ($resultUserInfo && mysqli_num_rows($resultUserInfo) > 0) {
    $userInfo = mysqli_fetch_assoc($resultUserInfo);
    $userFirstName = $userInfo['first_name'];
    $userMiddleName = $userInfo['middle_name'];
    $userLastName = $userInfo['last_name'];
    $userContactNumber = $userInfo['contact_number'];
    $userAddress = $userInfo['address'];

    $fullName = $userFirstName . " " . $userMiddleName . " " . $userLastName;
} else {
    $fullName = "N/A";
    $userContactNumber = "N/A";
    $userAddress = "N/A";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Page</title>
    <style>
        body {
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: background-color 0.5s ease;
            background-color: #f5f5f5;
            color: #333;
            background-size: cover;
            overflow-y:hidden;
        }


        form {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding: 20px;
            border-radius: 5px;
            position: relative;
            top: 80px;
            width: 100%;
            max-width: 500px;
        }

        label {
            margin-bottom: 10px;
            color: black;
            font-size: 20px;
            font-family: verdana;
        }

        select {
            width: 37%;
            padding: 10px;
            margin-bottom: 20px;
            background-color: white;
            color: black;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        #add_ons {
            display: flex;
            flex-direction: column; 
            margin-bottom: 20px;
        }

        #add_ons label {
            margin: 5px 0;
            font-size: 18px;
            color: white;
        }

        #add_ons input[type="checkbox"] {
            margin-right: 10px;
        }

        .price {
            color: #ddd;
            font-size: 18px;
            margin-left: 10px;
        }
    #image-container {
    position:relative;
    top:530px;
    left:-425px;
    display: flex;
    justify-content: center; 
    align-items: center; 
    position: relative; 
    width: 110%;
    height: 400px; 
}
#add_ons-image {
    position:absolute;
    top:-90px;
    left:-5px;
    width: 440px;
    border-radius: 5px;
    display: block;
}

#base-image {
    margin-top:-950px;
    margin-left:800px;
    max-width: 110%;
    height:90%;
    border-radius: 5px;
    display: block; 
}

#flavor-image {
    position:absolute;
    top:-10px;
    left:5px;
    width: 430px;
    display: block;
}
        .total-price {
            position:relative;
            left:380px;
            top:-150px;
            margin-top: 55px;
            color: black;
            font-size: 20px;
            font-family: verdana;
            text-transform:uppercase;
        }
        .total-quantity {
            margin-top: -5px;
            color: black;
            font-size: 20px;
            font-family: verdana;
        }
        #quantity{
            position:relative;
            top:35px;
            left:-100px;
            height:25px;
            width: 175px;
        }


        #orderDetailsModal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}

.modal-content {
    position:relative;
    top:-20px;
    background-color: #fff;
    margin: 10% auto;
    padding: 20px;
    border-radius: 10px;
    width: 70%;
    height: 70%;
    max-width: 370px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    text-align: left; 
    font-family: Arial, sans-serif;
}

.modal-content h3 {
    margin-top:5px;
    margin-bottom:30px;
    text-align:center;
    font-size: 24px;
    color: black;
    text-transform: uppercase;
    font-family: verdana;
}

.modal-content p {
    margin: 10px 0;
    font-size: 16px;
    color: black;
}

.modal-content button {
    position:relative;
    top:-30px;
    margin: 10px 5px;
    padding: 6px 125px;
    font-size: 16px;
    color: black;
    background-color: orange;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.modal-content button:hover {
    background-color: #ffca00;
}

.close-btn {
    position: relative;
    top:-510px;
    left:355px;
    font-size: 40px;
    cursor: pointer;
    color:black;
}

.close-btn:hover {
    color: red;
}

.select {
    position:relative;
    top:-4px;
    left:3px;
    color: black;
    font-size: 14px;
}
#paymentMethod {
    position:relative;
    top:-5px;
    left:2px;
    border-radius:5px;
    border:1.5px solid black;
    padding:5px 7px;
    width: 100px;
}
.upload {
    position:relative;
    top:-20px;
    left:3px;
    color: black;
    font-size: 14px;
}
#modal-uploadImage {
    position:relative;
    left:185px;
    top:-40px;
}
.custom {
    position:absolute;
    top:70px;
    left:320px;
    color:black;
    font-family:verdana;
}


.img-custom {
    position: absolute;
    top: 75px;
    left: 680px;
    width: 400px;
    height: 420px;
    background-color: #FFFDEC;
    border-radius: 10px; 
    border:1.5px solid black;
    box-shadow: rgba(0, 0, 0, 0.25) 0px 54px 55px, rgba(0, 0, 0, 0.12) 0px -12px 30px, rgba(0, 0, 0, 0.12) 0px 4px 6px, rgba(0, 0, 0, 0.17) 0px 12px 13px, rgba(0, 0, 0, 0.09) 0px -3px 5px;
    padding: 20px; 
}

#label1 {
    position:relative;
    left:130px;
    top:98px;
    text-transform:uppercase;
}
.cups1 {
    position:relative;
    left:130px;
    top:98px;
    border:1.5px solid black;
}
#label2 {
    position:relative;
    left:380px;
    top:5px;
    text-transform:uppercase;
}
.base2 {
    position:relative;
    top:5px;
    left:380px;
    border:1.5px solid black;
}
#label3 {
    position:relative;
    left:130px;
    top:10px;
    text-transform:uppercase;
}
.flavor3{
    position:relative;
    left:130px;
    top:10px;
    border:1.5px solid black;
}
#label4 {
    position:relative;
    left:380px;
    top:-80px;
    text-transform:uppercase;
}
.toppings4{
    position:relative;
    left:380px;
    top:-82px;
    border:1.5px solid black;
}
#qty {
    position:relative;
    top:-59px;
    left:130px;
    text-transform:uppercase;
}
.quantite {
    margin-left:-17px;
    border:1.5px solid black;
    border-radius:5px;
    padding:5px 1.5px;
}
.tutal {
    position:relative;
    left:-145px;
    top:40px;

}
.ordernowpls {
            position:relative;
            top:-85px;
            left:240px;
            background-color:orange;
            border:none;
            border-radius:5px;
            padding:15px 50px;
            margin-top:20px;
            text-transform:uppercase;
        }
        .ordernowpls:hover{
            background-color: #ffca00;
        }

    </style>


</head>
<body>





<form id="orderForm" action="submit-customized.php" method="POST" enctype="multipart/form-data">
    <label for="cup_size" id = 'label1'>Cup Size:</label>
    <select name="cup_size" class = 'cups1' id="cup_size" onchange="updateTotalPrice()" >
        <option value="" >Select Cup Size</option>
        <?php while($row = mysqli_fetch_assoc($result_cup_size)) { ?>
            <option value="<?php echo $row['id']; ?>" data-price="<?php echo $row['price']; ?>">
                <?php echo $row['size']; ?> 
                <span class="price">(₱<?php echo $row['price']; ?>)</span>
            </option>
        <?php } ?>
    </select>

    <label for="base" id = 'label2'>Base:</label>
    <select name="base" class = 'base2' id="base" onchange="updateBaseAndFlavorImages()">
        <option value="">Select Base</option>
        <?php while($row = mysqli_fetch_assoc($result_base)) { ?>
            <option value="<?php echo $row['id']; ?>" data-price="<?php echo $row['price']; ?>" data-image="<?php echo 'img/' . $row['image']; ?>">
                <?php echo $row['name']; ?> 
                <span class="price">(₱<?php echo $row['price']; ?>)</span>
            </option>
        <?php } ?>
    </select>

    <label for="flavor" id = 'label3'>Syrup:</label>
    <select name="flavor" class = 'flavor3' id="flavor" onchange="updateBaseAndFlavorImages()">
        <option value="">Select Flavor</option>
        <?php while($row = mysqli_fetch_assoc($result_flavor)) { ?>
            <option value="<?php echo $row['id']; ?>" data-price="<?php echo $row['price']; ?>" data-image="<?php echo 'img/' . $row['image']; ?>">
                <?php echo $row['flavor']; ?> 
                <span class="price">(₱<?php echo $row['price']; ?>)</span>
            </option>
        <?php } ?>
    </select>

    <label for="add_ons" id = 'label4'>Toppings:</label>
    <select name="add_ons" class = 'toppings4'id="add_ons" onchange="updateBaseAndFlavorImages()">
        <option value="">Select Toppings</option>
        <?php while($row = mysqli_fetch_assoc($result_add_ons)) { ?>
            <option value="<?php echo $row['id']; ?>" data-price="<?php echo $row['price']; ?>" data-image="<?php echo 'img/' . $row['image']; ?>">
                <?php echo $row['des']; ?> 
                <span class="price">(₱<?php echo $row['price']; ?>)</span>
            </option>
        <?php } ?>
    </select>

    <div class="total-quantity" id = 'qty'> Quantity: 
    <span>
        <input type="number" class = 'quantite' id="quantity" value="1" min="1" oninput="validateQuantity()">
    </span>
</div>

    <div class="total-price">
        Total Price:  <span class = 'tutal'id="total-price">0</span>
    </div>


    <input type="hidden" id="full_name" name="full_name">
    <input type="hidden" id="address" name="address">
    <input type="hidden" id="contact_number" name="contact_number">
    <input type="hidden" id="cup_size1" name="cup_size1">
    <input type="hidden" id="add_ons1" name="add_ons1">
    <input type="hidden" id="base1" name="base1">
    <input type="hidden" id="flavor1" name="flavor1">
    <input type="hidden" id="quantity1" name="quantity">
    <input type="hidden" id="total_price" name="total_price">
    <input type="hidden" id="paymentMethod" name="paymentMethod">
    <input type="hidden" id="uploadImage1" name="uploadImage1">
    <input type="hidden" id="order_status" name="order_status" value="Pending">
    
    <button type="button" class = 'ordernowpls' onclick="showOrderDetails()">Order Now</button>



    <div class = 'img-custom'> 
    <div id="image-container">
        <img id="base-image" src="" >
    </div>

    <div id="toppings-container">
        <img id="add_ons-image" src="" >
    </div>
    
    <div id="flavor-container">
        <img id="flavor-image" src="" >
    </div>

    </div>

    

<div id="orderDetailsModal" style="display: none;">
    <div class="modal-content">
        <h3>Order Details</h3>
<p><strong>Full Name:</strong> <span id="name"></span></p>
<p><strong>Address:</strong> <span id="address"> Banga 2nd Bulacan</span></p>
<p><strong>Contact Number:</strong> <span id="contact-number"></span></p>
<p><strong>Product:</strong> Customized Drinks</p>
<p><strong>Total Quantity:</strong> <span id="modal-quantity"></span></p>
<p><strong>Cup Size:</strong> <span id="modal-cup-size"></span></p>
<p><strong>Base:</strong> <span id="modal-base"></span></p>
<p><strong>Syrup:</strong> <span id="modal-flavor"></span></p>
<p><strong>Toppings:</strong> <span id="modal-add-ons"></span></p>
<p><strong>Total Price:</strong> ₱<span id="modal-total-price"></span></p>

        <div>
            <label for="paymentMethod" class = 'select'><strong>Select Payment Method:</strong></label>
            <select id="paymentMethod" name="paymentMethod" required>
                <option value="gcash">GCash</option>
                <option value="paymaya">Paymaya</option>
            </select>
        </div>

        <div>
            <label for="modal-uploadImage"><strong class = 'upload'>Upload Payment Here:</strong></label>
        </div>
        <div>
            <input type="file" id="modal-uploadImage" name="modal-uploadImage" accept="image/*" required>
        </div>

        <button type="button" onclick="submitOrder()">Confirm Order</button>
        
        <span class="close-btn" onclick="closeModal()">×</span>
    </div>
</div>
</form>

<div class = 'custom'>
    <h1> CUSTOMIZED YOUR DRINK NOW !!! </h1>
</div>




<script>
    function displayBaseImage() {
    const baseSelect = document.getElementById('base');
    const selectedBase = baseSelect.options[baseSelect.selectedIndex];
    const baseImageUrl = selectedBase.getAttribute('data-image');
    const baseImage = document.getElementById('base-image');
    
    if (baseImageUrl) {
        baseImage.src = 'img/' + baseImageUrl; 
        baseImage.style.display = 'block'; 
    } else {
        baseImage.style.display = 'none'; 
    }
}

function displayAddonsImage() {
    const addonsSelect = document.getElementById('add_ons');
    const selectedAddon = addonsSelect.options[addonsSelect.selectedIndex];
    const addonsImageUrl = selectedAddon ? selectedAddon.getAttribute('data-image') : '';
    const addonsImage = document.getElementById('add_ons-image');
    
    if (addonsImageUrl) {
        addonsImage.src = addonsImageUrl;
        addonsImage.style.display = 'block'; 
    } else {
        addonsImage.style.display = 'none'; 
    }
}

function displayFlavorImage() {
    const flavorSelect = document.getElementById('flavor');
    const selectedFlavor = flavorSelect.options[flavorSelect.selectedIndex];
    const flavorImageUrl = selectedFlavor.getAttribute('data-image');
    const flavorImage = document.getElementById('flavor-image');
    
    if (flavorImageUrl) {
        flavorImage.src = 'img/' + flavorImageUrl; 
        flavorImage.style.display = 'block'; 
    } else {
        flavorImage.style.display = 'none'; 
    }
}
function updateBaseAndFlavorImages() {
    const base = document.getElementById('base');
    const selectedBase = base.options[base.selectedIndex];
    const baseImage = selectedBase ? selectedBase.getAttribute('data-image') : '';

    const flavor = document.getElementById('flavor');
    const selectedFlavor = flavor.options[flavor.selectedIndex];
    const flavorImage = selectedFlavor ? selectedFlavor.getAttribute('data-image') : '';

    const addOns = document.getElementById('add_ons');
    const selectedAddOn = addOns.options[addOns.selectedIndex];
    const addOnImage = selectedAddOn ? selectedAddOn.getAttribute('data-image') : '';


    const baseImageElement = document.getElementById('base-image');
    if (baseImage) {
        baseImageElement.src = baseImage;
        baseImageElement.style.display = 'block'; 
    } else {
        baseImageElement.style.display = 'none'; 
    }

    const flavorImageElement = document.getElementById('flavor-image');
    if (flavorImage) {
        flavorImageElement.src = flavorImage;
        flavorImageElement.style.display = 'block';
    } else {
        flavorImageElement.style.display = 'none'; 
    }

    const addOnImageElement = document.getElementById('add_ons-image');
    if (addOnImage) {
        addOnImageElement.src = addOnImage;
        addOnImageElement.style.display = 'block'; 
    } else {
        addOnImageElement.style.display = 'none'; 
    }

    updateTotalPrice(); 
}

function updateTotalPrice() {
    let total = 0;

    const cupSize = document.getElementById('cup_size');
    const selectedCupSize = cupSize.options[cupSize.selectedIndex];
    if (selectedCupSize && selectedCupSize.hasAttribute('data-price')) {
        total += parseFloat(selectedCupSize.getAttribute('data-price'));
    }

    const base = document.getElementById('base');
    const selectedBase = base.options[base.selectedIndex];
    if (selectedBase && selectedBase.hasAttribute('data-price')) {
        total += parseFloat(selectedBase.getAttribute('data-price'));
    }

    const flavor = document.getElementById('flavor');
    const selectedFlavor = flavor.options[flavor.selectedIndex];
    if (selectedFlavor && selectedFlavor.hasAttribute('data-price')) {
        total += parseFloat(selectedFlavor.getAttribute('data-price'));
    }

    const addOns = document.getElementById('add_ons');
    const selectedAddOn = addOns.options[addOns.selectedIndex];
    if (selectedAddOn && selectedAddOn.hasAttribute('data-price')) {
        total += parseFloat(selectedAddOn.getAttribute('data-price'));
    }


    const quantity = document.getElementById('quantity').value;


    total *= parseInt(quantity);

    document.getElementById('total-price').textContent = total.toFixed(2);
}


document.getElementById('quantity').addEventListener('input', updateTotalPrice);

updateTotalPrice();





function showOrderDetails() {
    const cupSize = document.getElementById('cup_size');
    const base = document.getElementById('base');
    
    if (cupSize.value === "") {
        alert("Please select cup size first before you order.");
        return; 
    } else if (base.value === "") {
        alert("Please select base first before you order.");
        return; 
    }

    document.getElementById('name').textContent = "<?php echo $fullName; ?>";
    document.getElementById('address').textContent = "<?php echo $userAddress; ?>";
    document.getElementById('contact-number').textContent = "<?php echo $userContactNumber; ?>";
    document.getElementById('modal-quantity').textContent = document.getElementById('quantity').value;

    document.getElementById('modal-cup-size').textContent = cupSize.options[cupSize.selectedIndex].text;
    document.getElementById('modal-base').textContent = base.options[base.selectedIndex].text;

    const flavor = document.getElementById('flavor');
    document.getElementById('modal-flavor').textContent = flavor.options[flavor.selectedIndex].text;

    const addOns = document.getElementById('add_ons');
    let addOnsText = "";
    for (let option of addOns.selectedOptions) {
        addOnsText += option.text + ", ";
    }
    document.getElementById('modal-add-ons').textContent = addOnsText.slice(0, -2);

    document.getElementById('quantity').value = document.getElementById('modal-quantity').textContent;

    document.getElementById('modal-total-price').textContent = document.getElementById('total-price').textContent;

    document.getElementById('orderDetailsModal').style.display = "block";
}



function closeModal() {
    document.getElementById("orderDetailsModal").style.display = "none";
}

function submitOrder() {
    document.getElementById('full_name').value = document.getElementById('name').textContent;
    document.getElementById('address').value = document.getElementById('address').textContent;
    document.getElementById('contact_number').value = document.getElementById('contact-number').textContent;
    document.getElementById('quantity1').value = document.getElementById('modal-quantity').textContent;
    document.getElementById('cup_size1').value = document.getElementById('modal-cup-size').textContent;
    document.getElementById('add_ons1').value = document.getElementById('modal-add-ons').textContent;
    document.getElementById('total_price').value = document.getElementById('modal-total-price').textContent;
    document.getElementById('paymentMethod').value = document.getElementById('paymentMethod').value;
    document.getElementById('base1').value = document.getElementById('modal-base').textContent;
    document.getElementById('flavor1').value = document.getElementById('modal-flavor').textContent;
    document.getElementById('uploadImage1').value = document.getElementById('modal-uploadImage').textContent;
    document.getElementById("orderForm").submit();
    closeModal();
}


function validateQuantity() {
        var quantity = document.getElementById("quantity").value;
        if (quantity < 1) {
            document.getElementById("quantity").value = 1;
            alert("Quantity cannot be less than 1.");
        }
    }

</script>

</body>
</html>
