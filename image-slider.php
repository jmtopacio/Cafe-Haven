<?php
include('admin-page.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'connection.php';

if (isset($_POST["submit"])) {
    try {

        $fileName = $_FILES["image"]["name"];
        $fileSize = $_FILES["image"]["size"];
        $tmpName = $_FILES["image"]["tmp_name"];

        $validImageExtension = ['jpg', 'jpeg', 'png'];
        $imageExtension = explode('.', $fileName);
        $imageExtension = strtolower(end($imageExtension));
        
        if (!in_array($imageExtension, $validImageExtension)) {
            echo "<script>alert('Invalid Image Extension');</script>";
        } else if ($fileSize > 50000000) {
            echo "<script>alert('Image Size Is Too Large');</script>";
        } else {
            $newImageName = uniqid() . '.' . $imageExtension;

            if (move_uploaded_file($tmpName, 'img/' . $newImageName)) {
                $query = "INSERT INTO slider (image) VALUES ('$newImageName')";
                
                if (mysqli_query($conn, $query)) {
                    echo "<script>alert('Image Uploaded Successfully');</script>";
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            } else {
                echo "<script>alert('Failed to upload image');</script>";
            }
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title> IMAGE SLIDER </title>

    <style> 
        .text1 {
            position: relative;
            top: 10px;
            left: 340px;
            margin: 0;
            margin-bottom:40px;
            padding: 0;
            font-size: 40px;
            color: black;
            letter-spacing: 5px;
            width: max-content;
            font-family: verdana;
            text-transform:uppercase;
        }
        .viewTable {
            margin-top:-70px;
            text-align: center;
            margin-left: 35px;
            width: 76vw;
            font-size: 14px;
        }
        .viewTable th{
            background-color: black;
            color: white;
            font-family:sans-serif;
        }
        .viewTable img {
            max-width:200px;
            object-fit: cover;
        }
        .viewTable input[type="checkbox"]{
            height: 20px;
            width: 20px;
        }
        td {
            font-size: 16px;
        }
        .viewTable button {
            padding:9px 30px 21px 30px;
            background-color: orange;
            border: none;
            font-size: white;
            border-radius: 5px;
            height: 25px;
        }
        .viewTable button:hover{
            background-color: #ffca00;
        }
        .deletebtn {
            position: relative;
            top:-80px;
            margin-left:89%;
            margin-top:10px;
            width: 110px;
            height:30px;
            background-color: orange;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            border: none;
        }
        .deletebtn:hover {
            background-color: #ffca00;
        }
        .add .buttonProduct {
            position: relative;
            left:50px;
            top: -50px;
            width: 100px;
            height:30px;
            background-color: orange;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            border: none;
        }
        .buttonProduct:hover {
            background-color: #ffca00;

        }
        .add #image {
            position:relative;
            top:5px;
            left:170px;
            font-size:15px;
            border-style:groove;
            border:1.5px solid black;
            padding:7px 5px;
            border-radius:5px;
        }
        body {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color:#f5f5f5;
            color: <?php echo $fontColor; ?>;
            font-family: Arial, sans-serif;
            transition: background-color 0.5s ease;
            overflow-x: hidden;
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
            .btnupdate {
                position:relative;
                width:120px;
                top:25px;
                left:-110px;
            }
            .tab-content h2 {
                padding-top:10px;
                position:relative;
                font-size: 40px;
                font-family:verdana;
                text-transform:uppercase;
                letter-spacing: 5px;
                text-align:center;
            }

            .report-btn {
            position: relative;
            top: -10px;
            left: 0%;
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
</head>
<body>

    <div class="container">
        <div class="tab-container">
            <a href="customer-design-setting.php"><div class="tab" onclick="showTab('colorSettings')">Color Settings</div></a>
            <a href="customer-design-setting.php"><div class="tab" onclick="showTab('logoShop')">Logo & Shop Name</div></a>
            <a href="image-slider.php"><div class="tab active" onclick="showTab('imageSlideshow')">Image Slideshow</div></a>
        </div>

        <button class="report-btn" onclick="generateReport()"> Generate Report</button>
        
        <h1 class="text1">Image Slider</h1>
    <div class="add">       
    <form action="" method="post" autocomplete="off" enctype="multipart/form-data" onsubmit="validateForm(event);">
        <input type="file" name="image" id="image" accept=".jpg, .jpeg, .png" onchange="previewImage(this);" required /> <br> <br>
        <button type="submit" name="submit" class="buttonProduct"> ADD </button>
    </form>
    </div> 

    <form action="" method="post" id="deleteForm">
        <button type="submit" class="deletebtn" onclick="deleteProducts();"> Delete</button>
    </form>

    <table border="1" cellspacing="0" cellpadding="10" class="viewTable">
        <tr class="thView">
            <th>ID</th>
            <th>Image</th>
            <th>Update</th>
            <th>Action</th>
        </tr>

        <?php

        $query = "SELECT * FROM slider";
        $rows = mysqli_query($conn, $query);

        $i = 1;
        if ($rows && mysqli_num_rows($rows) > 0) {
            foreach ($rows as $row) {
                echo '<tr>';
                echo '<td>' . $i++ . '</td>';
                echo '<td> <img src="img/' . $row["image"] . '" width="200" title="' . $row['image'] . '"> </td>';
                echo '<td>';
                echo '<button class="editbtn" onclick="editProduct(' . $row['id'] . ');"> <span> Edit </span></button> ';
                echo '</td>';
                echo '<td><input type="checkbox" name="delete[]" value="' . $row['id'] . '"></td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="4">No images found.</td></tr>';
        }
        ?>
    </table>

    </div>   

<script>
    function editProduct(productId) {
        window.open('edit-slider.php?id=' + productId, '_self');
    }

    function deleteProducts() {
        var selectedProducts = document.querySelectorAll('input[name="delete[]"]:checked');
        var selectedIds = Array.from(selectedProducts).map(function (product) {
            return product.value;
        });
        if (selectedIds.length > 0) {
            if (confirm("Are you sure you want to delete these products? Items you delete can't be restored")) {
                document.getElementById('deleteForm').action = 'delete-slider.php?ids=' + selectedIds.join(',');
            } else {
                return false;
            }
        } else {
            alert("Please select at least one image to delete.");
            return false;
        }
    }

    function generateReport() {
            window.location.href = 'design-setting-report.php';
        }


</script>
</body>
</html>
