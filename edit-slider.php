<?php
include('admin-page.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $selectProductQuery = "SELECT * FROM slider WHERE id = ?";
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
            $newImageName = $product['image']; 

            if (!empty($_FILES['image']['name'])) {
                $fileName = $_FILES['image']['name'];
                $fileSize = $_FILES['image']['size'];
                $tmpName = $_FILES['image']['tmp_name'];

                $validImageExtension = ['jpg', 'jpeg', 'png'];
                $imageExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                if (!in_array($imageExtension, $validImageExtension)) {
                    echo "<script>alert('Invalid Image Extension');</script>";
                } elseif ($fileSize > 50000000) {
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

            $updateProductQuery = "UPDATE slider SET image = ? WHERE id = ?";
            $stmtUpdate = mysqli_prepare($conn, $updateProductQuery);
            mysqli_stmt_bind_param($stmtUpdate, 'si', $newImageName, $id);

            if (mysqli_stmt_execute($stmtUpdate)) {
                echo "<script>alert('Image Updated Successfully'); document.location.href = 'image-slider.php';</script>";
            } else {
                echo "Error updating Image details: " . mysqli_stmt_error($stmtUpdate);
            }

            mysqli_stmt_close($stmtUpdate);
        }
    } else {
        echo "<script>alert('Image not found with ID: $id');</script>";
    }
} else {
    echo "<script>alert('Image ID not provided');</script>";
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
            overflow-x:hidden;
        }
        .container {
            position:relative;
            top:-20px;
            left:-89.5px;
            width: 1000px;
            margin: 20px 320px;
        }
        .tab-container {
            display: flex;
            cursor: pointer;
            margin-bottom: 15px;
        }
            .tab {
                flex: 1;
                padding: 10px;
                text-align: center;
                background-color: #ddd;
                color: #333;
                font-weight: bold;
                transition: background-color 0.3s;
                width: 330px;
                font-family:verdana;
            }
            .tab:hover {
                background-color: #ccc;
            }
            .tab.active {
                background-color: #333;
                color: white;
            }
            .tab-content {
                display: none;
                background-color: #f5f5f5;
                border: 1px solid #ddd;
                border-top: none;
                height:570px;
            }
            .tab-content.active {
                display: block;
            }
            .tab-content h2 {
                font-size: 24px;
                margin-top: 0;
                letter-spacing: 2px;
            }
            .tab-content label {
                font-size: 18px;
            }
            .tab-content button {
                padding: 10px 20px;
                margin-left:5px;
                background-color: black;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                transition: background-color 0.3s;
            }
            .all h1 {
            text-align:center;
            margin-top:20px;
            font-size:40px;
            text-transform:uppercase;
            font-family:verdana;
            letter-spacing:3px;
        }
        .all input {
            position:relative;
            top:275px;
            left:320px;
            font-size:17px;
            border-style:groove;
            padding:10px 15px;
            border-radius:5px;
            border:1.5px solid black;
        }
        .all button {
            position:relative;
            padding:15px 150px;
            top:80px;
            left:320px;
            border-radius:5px;
            border:none;
            background-color:orange;
        }
        .all button:hover {
            background-color: #ffca00;
        }
        .all a {
            position:relative;
            padding:15px 154px;
            top:135px;
            left:-37px;
            border-radius:5px;
            border:none;
            background-color:orange;
            text-decoration:none;
            color:black;
        }
        .all a:hover{
            background-color: #ffca00;

        }
            .prod-image {
                position:relative;
                left:-5px;
                display: block;
                margin-top: -55px;
                max-width: 48%;
                margin-left: auto;
                margin-right: auto;
                border: 2px solid #ddd;
                padding: 10px;
                background-color: #f5f5f5;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            }
    </style>
</head>
<body>
<div class="container">
        <div class="tab-container">
            <a href="customer-design-setting.php"><div class="tab" onclick="showTab('colorSettings')">Color Settings</div></a>
            <a href="customer-design-setting.php"><div class="tab" onclick="showTab('logoShop')">Logo & Shop Name</div></a>
            <a href="image-slider.php"><div class="tab active" onclick="showTab('imageSlideshow')">Image Slideshow</div></a>
        </div>

    
    <div class="all">
    <h1>Update Image Slideshow</h1>
        <div class="add">
            <form action="" method="post" autocomplete="off" enctype="multipart/form-data" onsubmit="return validateForm(event)">
                <input type="file" class="p3" name="image" id="image" accept=".jpg, .jpeg, .png" onchange="previewImage(this);">
                <?php if (!empty($product['image'])): ?>
                    <img src="img/<?php echo $product['image']; ?>" id="imagePreview" class="prod-image" alt="Product Image">
                <?php else: ?>
                    <img src="noimage.png" id="imagePreview" class="prod-image" alt="No Image">
                <?php endif; ?>

                <button type="submit" name="submit" class="buttonupdate"> UPDATE </button>
                <a href="image-slider.php" class="buttonback"> BACK </a>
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
</script>