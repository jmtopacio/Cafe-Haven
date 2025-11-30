<?php  include('admin-page.php');?>
<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $selectProductQuery = "SELECT * FROM product WHERE id = ?";
    $stmtProduct = mysqli_prepare($conn, $selectProductQuery);
    mysqli_stmt_bind_param($stmtProduct, 'i', $id);
    if (mysqli_stmt_execute($stmtProduct)) {
        $result = mysqli_stmt_get_result($stmtProduct);
        $product = mysqli_fetch_assoc($result);
    } else {
        echo "Error fetching product details: " . mysqli_stmt_error($stmtProduct);
    }
    mysqli_stmt_close($stmtProduct);

    if ($product) {
        if (isset($_POST['submit'])) {
            $newName = mysqli_real_escape_string($conn, $_POST['name']);
            $newCategory = mysqli_real_escape_string($conn, $_POST['category']);
            $newFlavor = mysqli_real_escape_string($conn, $_POST['flavor']);
            $newQty = (int)$_POST['qty'];
            $newPrice = mysqli_real_escape_string($conn, $_POST['price']);

            $newImageName = $product['image']; 

            if (!empty($_FILES['image']['name'])) {
                $fileName = $_FILES['image']['name'];
                $fileSize = $_FILES['image']['size'];
                $tmpName = $_FILES['image']['tmp_name'];

                $validImageExtension = ['jpg', 'jpeg', 'png'];
                $imageExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                if (!in_array($imageExtension, $validImageExtension)) {
                    echo "<script>alert('Invalid Image Extension');</script>";
                } elseif ($fileSize > 5000000) {
                    echo "<script>alert('Image Size Is Too Large');</script>";
                } else {
                    $newImageName = uniqid() . '.' . $imageExtension;
                    if (move_uploaded_file($tmpName, 'img/' . $newImageName)) {
                        if ($product['image'] && file_exists('img/' . $product['image'])) {
                            unlink('img/' . $product['image']);
                        }
                    } else {
                        echo "<script>alert('Failed to upload the image');</script>";
                    }
                }
            }

            $updateProductQuery = "UPDATE product SET name = ?, category = ?, flavor = ?, qty = ?, price = ?, image = ? WHERE id = ?";
            $stmtUpdate = mysqli_prepare($conn, $updateProductQuery);
            mysqli_stmt_bind_param($stmtUpdate, 'sssissi', $newName, $newCategory, $newFlavor, $newQty, $newPrice, $newImageName, $id);

            if (mysqli_stmt_execute($stmtUpdate)) {
                echo "<script>alert('Product Details Updated Successfully'); document.location.href = 'add-product.php';</script>";
            } else {
                echo "Error updating product details: " . mysqli_stmt_error($stmtUpdate);
            }

            mysqli_stmt_close($stmtUpdate);
        }
    } else {
        echo "<script>alert('Product not found with ID: $id');</script>";
    }
} else {
    echo "<script>alert('Product ID not provided');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Product</title>
    <style>
        body {
            background-color:#f5f5f5;
            overflow: hidden; 
            height: 100vh;   
            margin: 0;        
        }
        h1 {
            margin-top:10px;
            margin-left:370px;
            font-size:40px;
            font-family:verdana;
            text-transform:uppercase;
            letter-spacing:
        }
        .all label{
            margin-left: -45px;
            font-family: verdana;
            letter-spacing:3px;
            text-transform:uppercase;
            font-size: 23px;
        }
        .prod-image {
            position:relative;
            top:500px;
            width: 31vw;
            height: 67vh;
            /* border: 2px solid black; */
            display: flex;
            justify-content: center;
            /* align-items: center; */
            /* overflow: hidden; */
            border-radius:25px;
        }
        .p3 {
            position:relative;
            top:400px;
            left:422px;
            font-size:20px;
        }
        .p1 {
            position:relative;
            left:295px;
            top:20px;
        }
        .p2 {
            position:relative;
            left:53px;
            top:60px;
            padding:10px 110px 10px 10px;
        }
        .p4 {
            position:relative;
            top:-550px;
            left:610px;
        }
        .p5 {
            position:relative;
            top:-510px;
            left:450px;
            padding:10px 130px 15px 10px;
        }
        .p6 {
            position:relative;
            top:-510px;
            left:300px;
        }
        .p7 {
            position:relative;
            left:170px;
            top:-470px;
            padding:10px 110px 10px 10px;
        }
        .p8 {
            position:relative;
            top:-568px;
            left:610px;
        }
        .p9 {
            position:relative;
            padding:10px 77px 10px 10px;
            left:455px;
            top:-528px;
        }
        .p10 {
            position:relative;
            top:-510px;
            left:540px;
        }
        .p11 {
            position:relative;
            top:-470px;
            left:365px;
            padding:10px 77px 10px 10px;
        }
        .buttonupdate{
            position:relative;
            top:-470px;
            left:422px;
            padding: 15px 100px 15px 100px;
            background-color: orange;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            border:none;
            font-family:verdana;
        }
        .buttonback{
            position:relative;
            top:-411px;
            left:165px;
            padding: 15px 105px 15px 105px;
            background-color: orange;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            border:none;
            font-family:verdana;
        }
        .buttonupdate:hover{
            background-color: #ffca00;
            color: black;
        }
        .buttonback:hover{
            background-color: #ffca00;
            color: black;
        }
        .all {
            position:relative;
            left:180px;
            top:-20px;
        }


    </style>
</head>
<body>
    <h1>Update Product Information</h1>
    <div class="all">
    <div class="add">
        <br>
        <form action="" method="post" autocomplete="off" enctype="multipart/form-data" onsubmit="return validateForm(event)">
    <label for="name" class="p1">Product Name:</label>
    <input type="text" name="name" class="p2" id="name" required autocomplete="name" value="<?php echo htmlspecialchars($product['name']); ?>"> 
    <br><br>

    <input type="file" class="p3" name="image" id="image" accept=".jpg, .jpeg, .png">
    <?php if (!empty($product['image'])): ?>
        <img src="img/" class="prod-image" alt=".">
    <?php endif; ?>
    <br><br>

    <label for="category" class="p4">Category:</label>
    <select name="category" class="p5" id="category" required>
        <?php
        $categoryQuery = mysqli_query($conn, "SELECT DISTINCT category FROM category");
        while ($categoryRow = mysqli_fetch_assoc($categoryQuery)) {
            $selected = ($categoryRow['category'] === $product['category']) ? "selected" : "";
            echo "<option value='" . htmlspecialchars($categoryRow['category']) . "' $selected>" . htmlspecialchars($categoryRow['category']) . "</option>";
        }
        ?>
    </select>
    <br><br>

    <label for="flavor" class="p6">Flavor:</label>
    <input type="text" name="flavor" class="p7" id="flavor" required value="<?php echo htmlspecialchars($product['flavor']); ?>"> 
    <br><br>

    <label for="qty" class="p8">Quantity:</label>
    <input type="number" name="qty" class="p9" id="qty" required value="<?php echo (int)$product['qty']; ?>"> 
    <br><br>

    <label for="price" class="p10">Price:</label>
    <input type="text" name="price" class="p11" id="price" required value="<?php echo htmlspecialchars($product['price']); ?>"> 
    <br><br>

    <button type="submit" name="submit" class="buttonupdate"> UPDATE </button>
    <a href = "add-product.php" class = "buttonback"> BACK </a>
</form>
    </div> 
</div>

</body>
</html>


<script>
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
        const price = parseFloat(document.getElementById('price').value);
        const qty = parseInt(document.getElementById('qty').value);

        if (price < 0) {
            alert("Invalid, Please try again.");
            event.preventDefault();
            return false;
        }

        if (qty < 0) {
            alert("Invalid, Please try again.");
            event.preventDefault();
            return false;
        }

        return true; 
    }
</script>
