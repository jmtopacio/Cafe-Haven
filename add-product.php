<?php include('admin-page.php');?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'connection.php';

if (isset($_POST["submit"])) {
    $name = $_POST["name"];
    $category = $_POST["category"];
    $flavor = $_POST["flavor"];
    $qty = (int)$_POST["qty"];
    $price = $_POST["price"];

    try {
        $fileName = $_FILES["image"]["name"];
        $fileSize = $_FILES["image"]["size"];
        $tmpName = $_FILES["image"]["tmp_name"];

        $validImageExtension = ['jpg', 'jpeg', 'png'];
        $imageExtension = explode('.', $fileName);
        $imageExtension = strtolower(end($imageExtension));
        if (!in_array($imageExtension, $validImageExtension)) {
            echo "<script> alert('Invalid Image Extension'); </script>";
        } else if ($fileSize > 5000000) {
            echo "<script> alert('Image Size Is Too Large'); </script>";
        } else {
            $newImageName = uniqid();
            $newImageName .= '.' . $imageExtension;

            $res = move_uploaded_file($tmpName, 'img/' . $newImageName);
            if ($res) {
                $query = "INSERT INTO product (name, image, category, flavor, qty, price) 
                          VALUES ('$name', '$newImageName', '$category', '$flavor', $qty, '$price')";
                if (mysqli_query($conn, $query)) {

                    mysqli_query($conn, "UPDATE category SET product_count = product_count + 1 WHERE id = (SELECT id FROM category WHERE category = '$category')");

                    echo "<script>alert('Successfully Added'); document.location.href = 'add-product.php';</script>";
                } else {
                    echo "Error: " . $query . "<br>" . mysqli_error($conn);
                }
            } else {
                echo "Failed to upload";
            }
        }
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title> PRODUCT MANAGEMENT </title>
</head>
<body>

<style>
        body{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f5f5f5;
            overflow-x: hidden;
        }
        .all{
            position: absolute;
            
            left: 290px;
            display: grid;
            grid-template-rows: auto auto;
            gap: 15px;
            width: 78.7vw;
        }
        .add{
            position:relative;
            left:-60px;
            top:-110px;
            display: grid;
            grid-template-columns: auto auto;
            margin-top: 7px;  
            overflow: auto; 
            padding: 60px;     
            background-color: transparent; 
            width: 55vw;
            height: 65vh;
        }
        .text1{
            position: relative;
            top: 10px;
            margin-left:150px;
            font-size: 40px;
            color: black;
            letter-spacing: 5px;
            font-family:verdana;
        }
        .text2{
            margin-top: -55px;
            margin-left: 375px;
            margin-bottom: 15px;
            font-family: verdana;
            letter-spacing: 3px;
            font-size:20px;
        }
        .view{
            position:relative;
            top:-155px;
            left:-58px;
            background-color: #f5f5f5;
            height: max-content;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        .deletebtn{
            position:fixed;
            left:249px;
            top:630px;
            margin-left: 139.5vh;
            margin-bottom: 15px;
            padding: 7px 20px 7px 22px;
            background-color: orange;
            color: black;
            border-radius:5px;
            border: none;
        }
        .add label{
            margin-left: -45px;
            font-family: verdana;
            letter-spacing:3px;
            text-transform:uppercase;
            font-size: 23px;
        }
        .text3{
            margin: 0;
            margin-top: 15px;
            margin-left: 30px;
            margin-bottom: 15px;
            font-family: Arial;
            letter-spacing: 3px;
        }

        .text4{
            position:relative;
            left:370px;
            top:-px;
            font-size:25px;
            font-family:verdana;
            margin: 10px 0 10px 20px;
            letter-spacing: 5px;
        }

        .text5{
            margin-left: 20px;
            letter-spacing: 2px;
            font-family: arial; 
            font-size: 20px;
        }
        .btnSearch{
            margin-left: 0px;
            margin-top: 3px;
            padding: 6px 20px 6px 10px;
            background-color: white;
            color: black;
            border: none;
            border-radius: 3px;
            border:1.5px solid black;
        } 
        .view input[type="text"]{
            width: 35vw;
            height: 20px;
            font-size: 14px;
            padding-left: 7px;
        }

        /* .btnSearch:hover{
            background-color: #ffca00;
            color: black;
        } */
        .deletebtn:hover{
            background-color: #ffca00;
            color: black;
        }

        .buttonProduct:hover{
            background-color: #ffca00;
            color: black;
        }

        .viewTable{
            text-align: center;
            margin-left: 10px;
            width: 79.5vw;
            font-size: 14px;
        }

        .thView{
            background-color: black;
            color: white;
            font-family:sans-serif;

        }
        .thView th{
            font-size: 10px;
            padding: 10px 26px 10px 26px;
            font-weight: 100;
            
        }

        .thView td{
            font-size: 16px;
            padding: 10px 32px 10px 32px;
        }

        table img{
            height: 100px;
            width: 100px;
            object-fit: cover;
        }
        .view input[type="checkbox"]{
            height: 20px;
            width: 20px;
        }

        .prodVar th{
            padding-left: 6px;
            font-size: 18px;
            font-family: Arial, Helvetica, sans-serif;
        }
        
        .imageProd {
            margin:-570px 550px;
            background-color: #f5f5f5;
            width: 31.5vw;
            height: 62vh;
            /* box-shadow: rgba(0, 0, 0, 0.17) 0px -23px 25px 0px inset, rgba(0, 0, 0, 0.15) 0px -36px 30px 0px inset, rgba(0, 0, 0, 0.1) 0px -79px 40px 0px inset, rgba(0, 0, 0, 0.06) 0px 2px 1px, rgba(0, 0, 0, 0.09) 0px 4px 2px, rgba(0, 0, 0, 0.09) 0px 8px 4px, rgba(0, 0, 0, 0.09) 0px 16px 8px, rgba(0, 0, 0, 0.09) 0px 32px 16px; */
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            border-radius:15px;
            /* border: 1.5px solid black; */
        }
        .imageProd img {
            max-width: 100%;
            height: 103%;
            object-fit: cover;
        }
        .noimg{
            width: 100%;
        }
        .varTF{
            margin-left: 25px;
        }

        .editbtn{
            padding: 5px 20px 5px 20px;
            background-color: orange;
            border: none;
            width: max-content;
            font-size: white;
            border-radius: 5px;
            width: max-content;
            height: 25px;
        }
        .editbtn span{
            padding: 0;
            margin: 0;
            color: black;
        }

        .editbtn i{
            padding: 0;
            margin: 0;
        }

        .editbtn:hover{
            color: black;
            background-color: #ffca00;
        }

        .p1 {
            position:relative;
            left:0px;
            top:70px;
        }
        .p2 {
            position:relative;
            left:-245px;
            top:117px;
            padding:10px 110px 10px 10px;
        }
        .p3 {
            position:relative;
            top:230px;
        }
        .p4 {
            position:relative;
            top:-40px;
            left:320px;
        }
        #image {
            position:relative;
            top:270px;
            left:-260px;
            font-size:15px;
            border:1px solid black;
            padding:7px 0px 7px 7px;
            width: 280px;
        }
        .p5 {
            position:relative;
            top:-0px;
            left:150px;
            padding:10px 130px 15px 10px;
        }
        .p6 {
            position:relative;
            top:0px;
        }
        .p7 {
            position:relative;
            left:-130px;
            top:40px;
            padding:10px 110px 10px 10px;
        }
        .p8 {
            position:relative;
            top:-55px;
            left:320px;
        }
        .p9 {
            position:relative;
            padding:10px 77px 10px 10px;
            left:155px;
            top:-15px;
        }
        .p10 {
            position:relative;
            top:-0px;
            left:320px;
        }
        .p11 {
            position:relative;
            top:40px;
            left:210px;
            padding:10px 77px 10px 10px;
        }
        .buttonProduct{
            position:relative;
            top:35px;
            left:130px;
            padding: 15px 112px 15px 112px;
            background-color: orange;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            border:none;
        }
        .refresh {
            position:relative;
            width: 20px;
            left:420px;
            top:33px;
        }
        .report-btn {
            position: relative;
            top: 0px;
            left: 87.6%;
            padding: 20px 20px 20px 20px;
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
            color: black;
            border: none;
            border-radius: 5px;
            margin-bottom:-30px;
        }
        .report-btn:hover{
            color: black;
            background-color: #ffca00;
        }


    </style>


<button class="report-btn" onclick="generateReport()"> Generate Report</button>

<div class="all">
    <h1 class="text1">PRODUCT MANAGEMENT</h1>
    <div class="add">       
    <form action="" method="post" autocomplete="off" enctype="multipart/form-data" onsubmit="validateForm(event);">
    <label for="name" class="p1"> Product Name: </label> 
    <input type="text" name="name" class="p2" id="name" required autocomplete="name" value=""> <br> <br>

    <label for="image" class="p3">Product Image: </label>
    <input type="file" name="image" id="image" accept=".jpg, .jpeg, .png" onchange="previewImage(this);" required /> <br> <br>

    <label for="category" class="p4"> Category: </label>
    <select name="category" class="p5" id="category" required>
        <?php
        $categoryQuery = mysqli_query($conn, "SELECT DISTINCT category FROM category");
        while ($categoryRow = mysqli_fetch_assoc($categoryQuery)) {
            echo "<option value='" . $categoryRow['category'] . "'>" . $categoryRow['category'] . "</option>";
        }
        ?>
    </select> <br> <br>

    <label for="flavor" class="p6">Flavor: </label>
    <input type="text" class="p7" name="flavor" id="flavor" required value=""> <br> <br>

    <label for="qty" class="p8">Quantity: </label>
    <input type="number" class="p9" name="qty" id="qty" required value=""> <br> <br>

    <label for="price" class="p10">Price: </label>
    <input type="text" class="p11" name="price" id="price" required value=""> <br> <br>

    <button type="submit" name="submit" class="buttonProduct"> ADD </button>
</form>
    </div> 

    <div class="imageProd">
        <img src="noimage.png" id="imagePreview" alt="Image Preview">
    </div>

    <div class="view">
        <h1 class="text4">PRODUCT LIST</h1>

        <a href = "add-product.php"> <img src = "Images/rotate-right.png" class = "refresh"> </a>

        
        <form action="" method="post" id="sortForm">
    <label for="sortCategory" class="text5">Sort by Category:</label>
    <select name="sortCategory" id="sortCategory" class="btnSearch" onchange="this.form.submit();">
        <option value="all" class="dropdown"> SELECT CATEGORY </option>
        <?php
        $categoryQuery = mysqli_query($conn, "SELECT DISTINCT category FROM category");
        while ($categoryRow = mysqli_fetch_assoc($categoryQuery)) {
            echo "<option value='" . $categoryRow['category'] . "'>" . $categoryRow['category'] . "</option>";
        }
        ?>
    </select>
</form> <br>

        <form action = "" method="post" id="deleteForm">
            <button type="submit" class="deletebtn" onclick="deleteProducts();"> Delete</button>
        </form>

        <table border="1" cellspacing="0" cellpadding="10" class="viewTable">
            <tr class="thView">
                <th>ID</th>
                <th>Name</th>
                <th>Image</th> 
                <th>Category</th>
                <th>Cup Size</th>
                <th>Add Ons</th>
                <th>Flavor</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>

            <?php
$sortCategory = isset($_POST['sortCategory']) ? $_POST['sortCategory'] : '';


$query = "SELECT * FROM product";
if ($sortCategory && $sortCategory !== 'all') {
    $query .= " WHERE category = '$sortCategory'";
}
$query .= " ORDER BY id DESC";

$rows = mysqli_query($conn, $query);

$sortCategory = isset($_POST['sortCategory']) ? $_POST['sortCategory'] : '';

$query = "SELECT * FROM product";
if ($sortCategory && $sortCategory !== 'all') {
    $query .= " WHERE category = '$sortCategory'";
}
$query .= " ORDER BY id DESC";

$rows = mysqli_query($conn, $query);

$i = 1;
if ($rows && mysqli_num_rows($rows) > 0) {
    foreach ($rows as $row) {
                    echo '<tr>';
                    echo '<td>' . $i++ . '</td>';
                    echo '<td>' . $row["name"] . '</td>';
                    echo '<td> <img src="img/' . $row["image"] . '" width="200" title="' . $row['image'] . '"> </td>';
                    echo '<td>' . $row["category"] . '</td>';
                    echo '<td><select class="dropdown">';
                    $cupSizeQuery = mysqli_query($conn, "SELECT size FROM cup_size");
                    while ($cupSizeRow = mysqli_fetch_assoc($cupSizeQuery)) {
                        $selected = $row['cup_size'] === $cupSizeRow['size'] ? 'selected' : '';
                        echo "<option value='" . $cupSizeRow['size'] . "' $selected>" . $cupSizeRow['size'] . "</option>";
                    }
                    echo '</select></td>';
                    echo '<td><select class="dropdown">';
                    $addOnsQuery = mysqli_query($conn, "SELECT des FROM add_ons");
                    while ($addOnsRow = mysqli_fetch_assoc($addOnsQuery)) {
                        $selected = $row['add_ons'] === $addOnsRow['des'] ? 'selected' : '';
                        echo "<option value='" . $addOnsRow['des'] . "' $selected>" . $addOnsRow['des'] . "</option>";
                    }
                    echo '</select></td>';
                    echo '<td>' . $row["flavor"] . '</td>';
                    echo '<td>' . $row["qty"] . '</td>';
                    echo '<td>' . $row["price"] . '</td>';
                    echo '<td>';
                    echo '<button class="editbtn" onclick="editProduct(' . $row['id'] . ');"> <span> Edit </span></button> ';
                    echo '</td>';
                    echo '<td><input type="checkbox" name="delete[]" value="' . $row['id'] . '"></td>';
                    echo '</tr>';
                }
            } else {
                echo '<tr><td colspan="9">No products found.</td></tr>';
            }
            ?>
        </table>

    </div> 
</div> 

<script>
    function editProduct(productId) {
        window.open('edit-product.php?id=' + productId, '_self');
    }

    function deleteProducts() {
        var selectedProducts = document.querySelectorAll('input[name="delete[]"]:checked');
        var selectedIds = Array.from(selectedProducts).map(function (product) {
            return product.value;
        });
        if (selectedIds.length > 0) {
            if (confirm("Are you sure you want to delete these products? Items you delete can't be restored")) {
                document.getElementById('deleteForm').action = 'delete-product.php?ids=' + selectedIds.join(',');
            } else {
                return false;
            }
        } else {
            alert("Please select at least one product to delete.");
            return false;
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                var imagePreview = document.getElementById("imagePreview");
                imagePreview.src = e.target.result;
                imagePreview.style.display = "block";
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    function validateForm(event) {
        const price = document.getElementById('price').value;
        const qty = document.getElementById('qty').value;

        if (parseFloat(price) < 0) {
            alert("Invalid, Please try again.");
            event.preventDefault(); 
            return false;
        }

        if (parseInt(qty) < 0) {
            alert("Invalid, Please try again.");
            event.preventDefault(); 
            return false;
        }
    }

    function generateReport() {
            window.location.href = 'all-product-report.php';
        }

</script>
</body>
</html>