<?php include('admin-page.php'); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory</title>

    <style>

        body {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f5f5f5;
            overflow-x: hidden;
            transition: background-color 0.5s ease;
        }
        .all {
            margin-top: 10px;
            margin-left: 18%;
            margin-bottom: 20px;
            padding: 20px;
            background-color: #f5f5f5;
            width: 79vw;
            height: max-content;
        }
        .text1 {
            margin-top: 15px;
            margin-left: 20%;
            font-size: 40px;
            font-family: verdana;
            text-align: center;
            color: black;
            letter-spacing: 5px;
        }
        .text5 {
            letter-spacing: 2px;
            font-size: 20px;
            font-family: Arial, Helvetica, sans-serif;
        }
        .table {
            text-align: center;
            margin-top:20px;
            margin-left: 20px;
            width: 76vw;
            font-size: 14px;
            font-family: Arial, Helvetica, sans-serif;
            color: black;
        }

        th {
            padding: 10px 32px;
            background-color: black;
            color: white;
            font-size: 14px;
            font-weight: 100;
        }

        td {
            padding: 10px 32px;
            font-size: 16px;
            color: black;
        }
        .report-btn {
            position: absolute;
            top: 0%;
            left: 88.5%;
            padding: 10px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
        }
        .report-btn:hover {
            background-color:orange;
        }
        h2 {
            margin-left:370px;
            margin-top:-50px;
            text-align:center;
            text-transform:uppercase;
            font-size:35px;
            font-family:verdana;
            letter-spacing:2px;
            width: 300px;
        }

        .tab {
            display: flex;
            justify-content: space-around;
            margin-bottom: 40px;
            margin-top:-20px;
        }
        .tab button {
            padding: 10px 20px;
            cursor: pointer;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        .tab button:hover{
            background-color: orange;
        }

        .tab button.active {
            background-color: orange;
            color: black;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }


        #delcup {
            padding:7px 40px;
            margin-top:10px;
            margin-left:875px;
            border-radius:5px;
            border: none;
            background-color:orange;
        }
        #deladd {
            padding:7px 35px;
            margin-top:10px;
            margin-left:885px;
            border-radius:5px;
            border: none;
            background-color:orange;
        }
        #delbeys {
            padding:7px 35px;
            margin-top:10px;
            margin-left:1130px;
            border-radius:5px;
            border: none;
            background-color:orange;
        }
        #delcup:hover{
            background-color: #ffca00;
        }
        #deladd:hover{
            background-color: #ffca00;
        }



            #popupForm {
            position: fixed;
            top: 0;
            left: 0px;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); 
            display: none;
            justify-content: center;
            align-items: center;
        }
        .popup-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            width: 400px;
            text-align: center;
        }
        #popupForm h3 {
            position:relative;
            top:-5px;
            text-align:center;
            margin-top:0px;
            font-size:23px;
            font-family:verdana;
            text-transform:uppercase;
        }
        #popupForm select {
            position:relative;
            top:-10px;
            width: 350px;
            height:35px;
            border-radius:5px;
            border:1.5px solid black;
            padding-left:5px;
        }
        #popupForm #name {
            position:relative;
            left:5px;
            top:-15px;
            width: 300px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;
        }
        #popupForm #quantity {
            position:relative;
            left:10px;
            top:-20px;
            width: 250px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;
        }
        #popupForm #price {
            position:relative;
            left:15px;
            top:-25px;
            width: 180px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;

        }
        #popupForm .add {
            position:relative;
            top:-20px;
            left:5px;
            padding:8px 25px 7px 25px;
            background-color:orange;
            border:none;
            border-radius:5px;
        }
        #popupForm .cancel {
            position:relative;
            top:-20px;
            left:10px;
            padding:8px 30px 7px 30px;
            background-color:orange;
            border:none;
            border-radius:5px;
        }



        #popupForm0 {
            position: fixed;
            top: 0;
            left: 0px;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); 
            display: none;
            justify-content: center;
            align-items: center;
        }
        .popup-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            width: 400px;
            text-align: center;
        }
        #popupForm0 h3 {
            position:relative;
            top:-5px;
            text-align:center;
            margin-top:0px;
            font-size:23px;
            font-family:verdana;
            text-transform:uppercase;
        }
        #popupForm0 select {
            position:relative;
            top:-10px;
            width: 350px;
            height:35px;
            border-radius:5px;
            border:1.5px solid black;
            padding-left:5px;
        }
        #popupForm0 #name {
            position:relative;
            left:5px;
            top:-15px;
            width: 300px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;
        }
        #popupForm0 #quantity {
            position:relative;
            left:10px;
            top:-20px;
            width: 250px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;
        }
        #popupForm0 #price {
            position:relative;
            left:15px;
            top:-25px;
            width: 180px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;

        }
        #popupForm0 .add {
            position:relative;
            top:-20px;
            left:5px;
            padding:8px 25px 7px 25px;
            background-color:orange;
            border:none;
            border-radius:5px;
        }
        #popupForm0 .cancel {
            position:relative;
            top:-20px;
            left:10px;
            padding:8px 30px 7px 30px;
            background-color:orange;
            border:none;
            border-radius:5px;
        }























        #popupForm1 {
            position: fixed;
            top: 0;
            left: 0px;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); 
            display: none;
            justify-content: center;
            align-items: center;
        }
        .popup-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            width: 400px;
            text-align: center;
        }
        #popupForm1 h3 {
            position:relative;
            top:-5px;
            text-align:center;
            margin-top:0px;
            font-size:23px;
            font-family:verdana;
            text-transform:uppercase;
        }
        #popupForm1 select {
            position:relative;
            top:-10px;
            width: 350px;
            height:35px;
            border-radius:5px;
            border:1.5px solid black;
            padding-left:5px;
        }
        #popupForm1 #name {
            position:relative;
            left:5px;
            top:-15px;
            width: 300px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;
        }
        #popupForm1 #quantity {
            position:relative;
            left:10px;
            top:-20px;
            width: 250px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;
        }
        #popupForm1 #price {
            position:relative;
            left:15px;
            top:-25px;
            width: 180px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;

        }
        #popupForm1 .add {
            position:relative;
            top:-20px;
            left:5px;
            padding:8px 25px 7px 25px;
            background-color:orange;
            border:none;
            border-radius:5px;
        }
        #popupForm1 .cancel {
            position:relative;
            top:-20px;
            left:10px;
            padding:8px 30px 7px 30px;
            background-color:orange;
            border:none;
            border-radius:5px;
        }
        #popupForm2 {
            position: fixed;
            top: 0;
            left: 0px;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); 
            display: none;
            justify-content: center;
            align-items: center;
        }
        .popup-content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            width: 400px;
            text-align: center;
        }
        #popupForm2 h3 {
            position:relative;
            top:-5px;
            text-align:center;
            margin-top:0px;
            font-size:23px;
            font-family:verdana;
            text-transform:uppercase;
        }
        #popupForm2 select {
            position:relative;
            top:-10px;
            width: 350px;
            height:35px;
            border-radius:5px;
            border:1.5px solid black;
            padding-left:5px;
        }
        #popupForm2 #name {
            position:relative;
            left:5px;
            top:-15px;
            width: 300px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;
        }
        #popupForm2 #quantity {
            position:relative;
            left:10px;
            top:-20px;
            width: 250px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;
        }
        #popupForm2 #price {
            position:relative;
            left:15px;
            top:-25px;
            width: 180px;
            height:25px;
            border-radius:5px;
            border-style:groove;
            border: 1.5px solid black;
            padding-left:10px;
            padding-top:3px;
            padding-bottom:3px;

        }
        #popupForm2 .add {
            position:relative;
            top:-20px;
            left:5px;
            padding:8px 25px 7px 25px;
            background-color:orange;
            border:none;
            border-radius:5px;
        }
        #popupForm2 .cancel {
            position:relative;
            top:-20px;
            left:10px;
            padding:8px 30px 7px 30px;
            background-color:orange;
            border:none;
            border-radius:5px;
        }
        .add-btn {
            position:relative;
            top:10px;
            margin-left:875px;
            padding:7px 45px;
            border-radius:5px;
            border:none;
            background-color:orange;
        }
        .add-btnn {
            position:relative;
            top:-30px;
            margin-left:1125px;
            padding:7px 45px;
            border-radius:5px;
            border:none;
            background-color:orange;
        }
        .add-btnn:hover {
            background-color: #ffca00;
        }
        .add-btn:hover {
            background-color: #ffca00;
        }
        #flavorTabContent {
            position:relative;
            left:250px;
            top:-40px;
         }

         #cupedit {
            padding:5px 30px 5px 30px;
            border-radius:5px;
            background-color:orange;
            border:none;
         }
         #addonedit {
            padding:5px 30px 5px 30px;
            border-radius:5px;
            background-color:orange;
            border:none;
         }
         #flavoredit {
            padding:5px 30px 5px 30px;
            border-radius:5px;
            background-color:orange;
            border:none;
         }
         #flavoredit:hover{
            background-color: #ffca00;
         }
         #addonedit:hover{
            background-color: #ffca00;
         }
         #cupedit:hover{
            background-color: #ffca00;
         }
        #editPopup h3 {
            position:relative;
            top:5px;
            text-align:center;
            margin-top:0px;
            font-size:23px;
            font-family:verdana;
            text-transform:uppercase;
         }
        #editPopup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        #editPopup .modal-content {
            background: white;
            padding: 20px;
            border-radius: 5px;
            width: 400px;
            text-align: center;
        }

        #editPopup .modal-content input {
            width: calc(80% - 20px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1.5px solid black;
            border-style:groove;
            border-radius: 5px;
        }

        #editPopup .modal-content button {
            position:relative;
            top:-10px;
            padding: 10px 25px;
            background: orange;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right:10px;
        }

        #editPopup .modal-content button:hover {
            background-color: #ffca00;
        }

        #editPopup .modal-content button:last-child {
            margin-top: 20px;
        }
        td img {
            width: 100px;
        }
        .td2 img {
            width: 100px;
        }
        #tablebeys{
            margin-left:265px;
            margin-top:-10px;
        }
        #beys{
            margin-top:-80px;
            margin-left:600px;
        }
        .input {
            position:relative;
            top:-18px;
            left:7px;
            border-style:groove;
            border:1.5px solid black;
            border-radius:5px;
            padding:7px 13px;
        }
</style>

</head>



<body>
    <h1 class="text1">PRODUCT INVENTORY</h1>
    <button class="report-btn" onclick="generateReport()"> Generate Report</button>

    <div class="all">

    <div class="tab">
    <button id="cupSizeTab" class="active" onclick="openTab('cupSize')">Cup Sizes</button>
    <button id = "baseTab" onclick = "openTab('base')"> Base </button>
    <button id="addOnTab" onclick="openTab('addOn')">Add-Ons</button>
    <button id="flavorTab" onclick="openTab('flavor')">Syrup</button> 
</div>



        <div id="cupSizeTabContent" class="tab-content active">
            <button class="add-btn" onclick="openPopup()">Add</button>
            <div id="popupForm">
    <div class="popup-content">
        <h3>Add Item</h3>
        <form method="POST" action="">
            <select id="type" name="type" required>
                <option value="cup_size">Cup Size</option>
                <option value="add_on">Add-On</option>
                <option value="flavor">Syrup</option>
            </select><br><br>
            
            <input type="text" id="name" name="name" placeholder="Enter item name" required><br><br>

            <input type="number" id="quantity" name="quantity" placeholder="Enter quantity" required><br><br>

            <input type="number" id="price" name="price" placeholder="Enter price" required><br><br>

            <button type="submit" name="submit" class="add">Add Item</button>
            <button type="button" onclick="closePopup()" class="cancel">Cancel</button>
        </form>
    </div>
</div>

            <h2>Cup Sizes</h2>
            <form method="POST" action="">
                <table class="table" border="1" cellpadding="20" cellspacing="0">
                    <tr>
                        <th>ID</th>
                        <th>Size</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Sold</th>
                        <th>Edit</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

                    $cupSizesQuery = "SELECT id, size, qty, price, sold, status FROM cup_size";
                    $cupSizesResult = mysqli_query($dbConnection, $cupSizesQuery);

                    while ($cupSize = mysqli_fetch_assoc($cupSizesResult)) {
                        echo "<tr>";
                        echo "<td>" . $cupSize['id'] . "</td>";
                        echo "<td>" . $cupSize['size'] . "</td>";
                        echo "<td>" . $cupSize['qty'] . "</td>";
                        echo "<td>" . $cupSize['price'] . "</td>";
                        echo "<td>" . $cupSize['sold'] . "</td>";
                        echo "<td><button type='button' id='cupedit' onclick='openEditModal(" . json_encode($cupSize) . ")'>Edit</button></td>";
                        echo "<td><input type='checkbox' name='selected_cup_sizes[]' value='" . $cupSize['id'] . "'></td>";
                        echo "</tr>";
                    }
                    ?>
                </table>
                <button type="submit" name="delete_cup_sizes" class="delete-btn" id = "delcup">Delete</button>
            </form>
        </div>

        <div id="addOnTabContent" class="tab-content">
    <button class="add-btn" onclick="openPopup1()">Add</button>
    <div id="popupForm1">
        <div class="popup-content">
            <h3>Add Item</h3>
            <form method="POST" action="" enctype="multipart/form-data"> 
                <select id="type" name="type" required>
                    <option value="add_on">Add-Ons</option>
                    <option value="cup_size">Cup Size</option>
                    <option value="flavor">Syrup</option>
                </select><br><br>

                <input type="text" id="name" name="name" placeholder="Enter item name" required><br><br>

                <input type="file" class = 'input' name="image" id="image" accept=".jpg, .jpeg, .png" onchange="previewImage(this)"><br><br>

                <input type="number" id="quantity" name="quantity" placeholder="Enter quantity" required><br><br>

                <input type="number" id="price" name="price" placeholder="Enter price" required><br><br>

                <button type="submit" name="submit" class="add">Add Item</button>
                <button type="button" onclick="closePopup1()" class="cancel">Cancel</button>
            </form>
        </div>
    </div>

    <h2>Add-Ons</h2>
    <form method="POST" action="">
        <table class="table" id = "table2" border="1" cellpadding="20" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Image</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Sold</th>
                <th>Edit</th>
                <th>Action</th>
            </tr>
            <?php
            $addOnsQuery = "SELECT id, des, image, qty, price, sold, status FROM add_ons";
            $addOnsResult = mysqli_query($dbConnection, $addOnsQuery);

            while ($addOn = mysqli_fetch_assoc($addOnsResult)) {
                echo "<tr>";
                echo "<td>" . $addOn['id'] . "</td>";
                echo "<td>" . $addOn['des'] . "</td>";
                echo "<td class = 'td1'> <img src='img/{$addOn['image']}' alt='{$addOn['des']}' style='width:100px;'></td>";
                echo "<td>" . $addOn['qty'] . "</td>";
                echo "<td>" . $addOn['price'] . "</td>";
                echo "<td>" . $addOn['sold'] . "</td>";
                echo "<td><button type='button' id='addonedit' onclick='openEditModalAddOns(" . json_encode($addOn) . ")'>Edit</button></td>";
                echo "<td><input type='checkbox' name='selected_add_ons[]' value='" . $addOn['id'] . "'></td>";
                echo "</tr>";
            }
            
            ?>
        </table>
        <button type="submit" name="delete_add_ons" class="delete-btn" id="deladd">Delete</button>
    </form>
</div>

    </div>

























    <div id="baseTabContent" class="tab-content">
    <button class="add-btnn" onclick="openPopup0()">Add</button>
    <div id="popupForm0">
        <div class="popup-content">
            <h3>Add Item</h3>
            <form method="POST" action="" enctype="multipart/form-data"> 
                <select id="type" name="type" required>
                    <option value="base"> Base </option>
                    <option value="add_on">Add-Ons</option>
                    <option value="cup_size">Cup Size</option>
                    <option value="flavor">Syrup</option>
                </select><br><br>

                <input type="text" id="name" name="name" placeholder="Enter item name" required><br><br>
                <input type="file" class = 'input' name="image" id="image" accept=".jpg, .jpeg, .png" onchange="previewImage(this)"><br><br> 
                <input type="number" id="quantity" name="quantity" placeholder="Enter quantity" required><br><br>

                <input type="number" id="price" name="price" placeholder="Enter price" required><br><br>

                <button type="submit" name="submit" class="add">Add Item</button>
                <button type="button" onclick="closePopup0()" class="cancel">Cancel</button>
            </form>
        </div>
    </div>

    <h2 id = 'beys'> Base </h2>
    <form method="POST" action="">
        <table class="table" id = "tablebeys" border="1" cellpadding="20" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Image</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Sold</th>
                <th>Edit</th>
                <th>Action</th>
            </tr>
            <?php
            $addOnsQuery = "SELECT id, name, image, qty, price, sold, status FROM base";
            $addOnsResult = mysqli_query($dbConnection, $addOnsQuery);

            while ($addOn = mysqli_fetch_assoc($addOnsResult)) {
                echo "<tr>";
                echo "<td>" . $addOn['id'] . "</td>";
                echo "<td>" . $addOn['name'] . "</td>";
                echo "<td class = 'td1'> <img src='img/{$addOn['image']}' alt='{$addOn['name']}' style='width:100px;'></td>";
                echo "<td>" . $addOn['qty'] . "</td>";
                echo "<td>" . $addOn['price'] . "</td>";
                echo "<td>" . $addOn['sold'] . "</td>";
                echo "<td><button type='button' id='addonedit' onclick='openEditModalBase(" . json_encode($addOn) . ")'>Edit</button></td>";
                echo "<td><input type='checkbox' name='selected_base[]' value='" . $addOn['id'] . "'></td>";
                echo "</tr>";
            }
            
            ?>
        </table>
        <button type="submit" name="delete_base" class="delete-btn" id="delbeys">Delete</button>
    </form>
</div>

    </div>


    <div id="flavorTabContent" class="tab-content">
    <button class="add-btn" onclick="openPopup2()">Add</button>

    <div id="popupForm2">
        <div class="popup-content">
            <h3>Add Item</h3>
            <form method="POST" action="" enctype="multipart/form-data">
                <select id="type" name="type" required>
                    <option value="flavor">Syrup</option>
                    <option value="add_on">Add-On</option>
                    <option value="cup_size">Cup Size</option>
                </select><br><br>

                <input type="text" id="name" name="name" placeholder="Enter item name" required><br><br>

                <input type="file" class = 'input' name="image" id="image" accept=".jpg, .jpeg, .png" onchange="previewImage(this)"><br><br>
                
                <input type="number" id="quantity" name="quantity" placeholder="Enter quantity" required><br><br>

                <input type="number" id="price" name="price" placeholder="Enter price" required><br><br>

                <button type="submit" name="submit" class="add">Add Item</button>
                <button type="button" onclick="closePopup2()" class="cancel">Cancel</button>
            </form>
        </div>
    </div>

    <h2>Syrup</h2>
    <form method="POST" action="">
        <table class="table" border="1" cellpadding="20" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Flavor</th>
                <th>Image</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Sold</th>
                <th>Edit</th>
                <th>Action</th>
            </tr>
            <?php
            $selectProductsQuery = "SELECT id, flavor, image, qty, price, sold, status FROM flavor";
            $productsResult = mysqli_query($dbConnection, $selectProductsQuery);

            while ($product = mysqli_fetch_assoc($productsResult)) {
                echo "<tr>";
                echo "<td>" . $product['id'] . "</td>";
                echo "<td>" . $product['flavor'] . "</td>";
                echo "<td><img src='img/{$product['image']}' alt='Flavor Image' width='50'></td>";
                echo "<td>" . $product['qty'] . "</td>";
                echo "<td>" . $product['price'] . "</td>";
                echo "<td>" . $product['sold'] . "</td>";
                echo "<td><button type='button' id='flavoredit' onclick='openEditModalFlavor(" . json_encode($product) . ")'>Edit</button></td>";
                echo "<td><input type='checkbox' name='selected_flavors[]' value='" . $product['id'] . "'></td>";
                echo "</tr>";
            }
            ?>
        </table>
        <button type="submit" name="delete_flavors" class="delete-btn" id="deladd">Delete</button>
    </form>
</div>


<div id="editPopup">
        <div class="modal-content">
            <h3>Edit Item</h3>
            <form method="POST" action="">
                <input type="hidden" id="edit-id" name="edit-id">
                <input type="text" id="edit-size" name="edit-size" placeholder="Name" required><br>
                <input type="number" id="edit-qty" name="edit-qty" placeholder="Quantity" required><br>
                <input type="number" id="edit-price" name="edit-price" placeholder="Price" required><br>
                <button type="submit" name="update">Update</button>
                <button type="button" onclick="closeEditModal()"> Cancel </button>
            </form>
        </div>
    </div>



    <?php



    
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $type = $_POST['type'];
    $name = $_POST['name'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $newImageName = '';

    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $fileName = $_FILES["image"]["name"];
        $fileSize = $_FILES["image"]["size"];
        $tmpName = $_FILES["image"]["tmp_name"];

        $validImageExtension = ['jpg', 'jpeg', 'png'];
        $imageExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (in_array($imageExtension, $validImageExtension) && $fileSize <= 1000000) {
            $newImageName = uniqid() . '.' . $imageExtension;
            move_uploaded_file($tmpName, 'img/' . $newImageName);
        } else {
            echo "<script>alert('Invalid Image Extension or Image Size Is Too Large');</script>";
            exit;
        }
    }

    if ($type === 'flavor') {
        $checkQuery = "SELECT * FROM flavor WHERE flavor = '$name'";
        $checkResult = mysqli_query($dbConnection, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            echo "<script>alert('Flavor already exists!'); window.location.href = 'product-inventory.php';</script>";
            exit;
        }
        $insertQuery = "INSERT INTO flavor (flavor, image, qty, price, status) VALUES ('$name', '$newImageName', '$quantity', $price, 'Available')";
    } elseif ($type === 'add_on') {
        $checkQuery = "SELECT * FROM add_ons WHERE des = '$name'";
        $checkResult = mysqli_query($dbConnection, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            echo "<script>alert('Add-on already exists!'); window.location.href = 'product-inventory.php';</script>";
            exit;
        }
        $insertQuery = "INSERT INTO add_ons (des, image, qty, price, status) VALUES ('$name', '$newImageName', '$quantity', $price, 'Available')";
    } elseif ($type === 'cup_size') {
        $checkQuery = "SELECT * FROM cup_size WHERE size = '$name'";
        $checkResult = mysqli_query($dbConnection, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            echo "<script>alert('Cup size already exists!'); window.location.href = 'product-inventory.php';</script>";
            exit;
        }
        $insertQuery = "INSERT INTO cup_size (size, qty, price, status) VALUES ('$name', '$quantity', $price, 'Available')";
    } elseif ($type === 'base') {
        $checkQuery = "SELECT * FROM base WHERE name = '$name'";
        $checkResult = mysqli_query($dbConnection, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            echo "<script>alert('Base already exists!'); window.location.href = 'product-inventory.php';</script>";
            exit;
        }
        $insertQuery = "INSERT INTO base (name, image, qty, price, status) VALUES ('$name', '$newImageName', '$quantity', $price, 'Available')";
    } else {
        echo "Invalid type selected!";
        exit;
    }

    if (mysqli_query($dbConnection, $insertQuery)) {
        echo "<script>alert('Successfully added!'); window.location.href = 'product-inventory.php';</script>";
    } else {
        echo "Error: " . mysqli_error($dbConnection);
    }
}



    if (isset($_POST['delete_cup_sizes'])) {
        $selectedCupSizes = $_POST['selected_cup_sizes'] ?? [];
        foreach ($selectedCupSizes as $id) {
            $deleteQuery = "DELETE FROM cup_size WHERE id = $id";
            mysqli_query($dbConnection, $deleteQuery);
            echo "<script>alert('Successfully deleted!'); window.location.href = 'product-inventory.php';</script>";
        }
    }

    if (isset($_POST['delete_base'])) {
        $selectedAddOns = $_POST['selected_base'] ?? [];
        $successMessage = '';
        $errorMessage = '';
    
        foreach ($selectedAddOns as $id) {
            $deleteQuery = "DELETE FROM base WHERE id = $id";
            if (mysqli_query($dbConnection, $deleteQuery)) {
                $successMessage = 'Successfully deleted!';
            } else {
                $errorMessage = 'There was an error deleting some items.';
            }
        }
    
        if ($successMessage) {
            echo "<script>alert('$successMessage'); </script>";
        } elseif ($errorMessage) {
            echo "<script>alert('$errorMessage'); </script>";
        }
    }


    if (isset($_POST['delete_add_ons'])) {
        $selectedAddOns = $_POST['selected_add_ons'] ?? [];
        $successMessage = '';
        $errorMessage = '';
    
        foreach ($selectedAddOns as $id) {
            $deleteQuery = "DELETE FROM add_ons WHERE id = $id";
            if (mysqli_query($dbConnection, $deleteQuery)) {
                $successMessage = 'Successfully deleted!';
            } else {
                $errorMessage = 'There was an error deleting some items.';
            }
        }
    
        if ($successMessage) {
            echo "<script>alert('$successMessage'); </script>";
        } elseif ($errorMessage) {
            echo "<script>alert('$errorMessage'); </script>";
        }
    }
    

    if (isset($_POST['delete_flavors'])) {
        $selectedFlavors = $_POST['selected_flavors'] ?? [];
        $successMessage = '';
        $errorMessage = '';
    
        foreach ($selectedFlavors as $id) {
            $deleteQuery = "DELETE FROM flavor WHERE id = $id";
            if (mysqli_query($dbConnection, $deleteQuery)) {
                $successMessage = 'Successfully deleted!';
            } else {
                $errorMessage = 'There was an error deleting some items.';
            }
        }
    
        if ($successMessage) {
            echo "<script>alert('$successMessage'); </script>";
        } elseif ($errorMessage) {
            echo "<script>alert('$errorMessage'); </script>";
        }
    }

    if (isset($_POST['update'])) {
        $id = $_POST['edit-id'];
        $size = $_POST['edit-size'];
        $qty = $_POST['edit-qty'];
        $price = $_POST['edit-price'];
    
        $updateQuery = "UPDATE cup_size SET size = '$size', qty = '$qty', price = '$price' WHERE id = '$id'";
        
        if (mysqli_query($dbConnection, $updateQuery)) {
            echo "<script>alert('Updated successfully!'); window.location.href = 'product-inventory.php';</script>";
        } else {
            echo "Error: " . mysqli_error($dbConnection);
        }
    }

    if (isset($_POST['update'])) {
        $id = $_POST['edit-id'];
        $description = $_POST['edit-size']; 
        $quantity = $_POST['edit-qty'];
        $price = $_POST['edit-price'];
    
        $updateAddOnQuery = "UPDATE base SET name='$description', qty='$quantity', price='$price' WHERE id='$id'";
        mysqli_query($dbConnection, $updateAddOnQuery);
    
        echo "<script>alert('Base updated successfully'); window.location.href='product-inventory.php';</script>";
    }

    if (isset($_POST['update'])) {
        $id = $_POST['edit-id'];
        $description = $_POST['edit-size']; 
        $quantity = $_POST['edit-qty'];
        $price = $_POST['edit-price'];
    
        $updateAddOnQuery = "UPDATE add_ons SET des='$description', qty='$quantity', price='$price' WHERE id='$id'";
        mysqli_query($dbConnection, $updateAddOnQuery);
    
        echo "<script>alert('Add-On updated successfully'); window.location.href='product-inventory.php';</script>";
    }

    if (isset($_POST['update'])) {
        $id = $_POST['edit-id'];
        $description = $_POST['edit-size']; 
        $quantity = $_POST['edit-qty'];
        $price = $_POST['edit-price'];
    
        $updateAddOnQuery = "UPDATE flavor SET flavor ='$description', qty='$quantity', price='$price' WHERE id='$id'";
        mysqli_query($dbConnection, $updateAddOnQuery);
    
        echo "<script>alert('Flavor updated successfully'); window.location.href='product-inventory.php';</script>";
        
    }





    ?>

    <script>
        
function openTab(tabName) {
    const cupSizeTab = document.getElementById('cupSizeTabContent');
    const baseTab = document.getElementById('baseTabContent');
    const addOnTab = document.getElementById('addOnTabContent');
    const flavorTab = document.getElementById('flavorTabContent'); 
    const cupSizeBtn = document.getElementById('cupSizeTab');
    const baseBtn = document.getElementById('baseTab');
    const addOnBtn = document.getElementById('addOnTab');
    const flavorBtn = document.getElementById('flavorTab'); 


    if (tabName === 'cupSize') {
        cupSizeTab.classList.add('active');
        baseTab.classList.remove('active');
        addOnTab.classList.remove('active');
        flavorTab.classList.remove('active'); 
        cupSizeBtn.classList.add('active');
        baseBtn.classList.remove('active');
        addOnBtn.classList.remove('active');
        flavorBtn.classList.remove('active'); 
    } 
    else if (tabName === 'base') {
        cupSizeTab.classList.remove('active');
        baseTab.classList.add('active');
        addOnTab.classList.remove('active');
        flavorTab.classList.remove('active'); 
        cupSizeBtn.classList.remove('active');
        baseBtn.classList.add('active');
        addOnBtn.classList.remove('active');
        flavorBtn.classList.remove('active'); 
    }
    else if (tabName === 'addOn') {
        cupSizeTab.classList.remove('active');
        baseTab.classList.remove('active');
        addOnTab.classList.add('active');
        flavorTab.classList.remove('active');
        cupSizeBtn.classList.remove('active');
        baseBtn.classList.remove('active');
        addOnBtn.classList.add('active');
        flavorBtn.classList.remove('active');
    } else if (tabName === 'flavor') {
        cupSizeTab.classList.remove('active');
        baseTab.classList.remove('active');
        addOnTab.classList.remove('active');
        flavorTab.classList.add('active'); 
        cupSizeBtn.classList.remove('active');
        baseBtn.classList.remove('active');
        addOnBtn.classList.remove('active');
        flavorBtn.classList.add('active'); 
    }
    
}

        function generateReport() {
            window.location.href = 'inventory-report.php';
        }
    </script>

<script>

function openEditModal(rowData) {

    const { id, size, qty, price} = rowData;
    document.getElementById("edit-id").value = id;
    document.getElementById("edit-size").value = size;
    document.getElementById("edit-qty").value = qty;
    document.getElementById("edit-price").value = price;
    document.getElementById("editPopup").style.display = "flex";
}

function closeEditModal() {
    document.getElementById("editPopup").style.display = "none";
}

function openEditModalBase(base) {
    document.getElementById('edit-id').value = base.id;
    document.getElementById('edit-size').value = base.name; 
    document.getElementById('edit-qty').value = base.qty;
    document.getElementById('edit-price').value = base.price;
    document.getElementById('editPopup').style.display = 'flex';
}


function openEditModalAddOns(addOn) {
    document.getElementById('edit-id').value = addOn.id;
    document.getElementById('edit-size').value = addOn.des; 
    document.getElementById('edit-qty').value = addOn.qty;
    document.getElementById('edit-price').value = addOn.price;
    document.getElementById('editPopup').style.display = 'flex';
}

function openEditModalFlavor(product) {
    document.getElementById('edit-id').value = product.id;
    document.getElementById('edit-size').value = product.flavor; 
    document.getElementById('edit-qty').value = product.qty;
    document.getElementById('edit-price').value = product.price;
    document.getElementById('editPopup').style.display = 'flex';
}
</script>

<script>
            function openPopup() {
            document.getElementById('popupForm').style.display = 'flex';
        }

        function closePopup() {
            document.getElementById('popupForm').style.display = 'none';
        }
</script>

<script>
            function openPopup0() {
            document.getElementById('popupForm0').style.display = 'flex';
        }

        function closePopup0() {
            document.getElementById('popupForm0').style.display = 'none';
        }
</script>

<script>
        function openPopup1() {
            document.getElementById('popupForm1').style.display = 'flex';
        }
        function closePopup1() {
            document.getElementById('popupForm1').style.display = 'none';
        }
</script>

<script>
        function openPopup2() {
            document.getElementById('popupForm2').style.display = 'flex';
        }
        function closePopup2() {
            document.getElementById('popupForm2').style.display = 'none';
        }
</script>

</body>

</html>
