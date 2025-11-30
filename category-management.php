<?php include('admin-page.php'); ?>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'connection.php';

if (isset($_POST["submit"])) {
    $name = $_POST["name"];
    $categoryId = $_POST["category_id"]; 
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
        }
    }

    if (!empty($categoryId)) {
        if (!empty($newImageName)) {
            $query = "UPDATE category SET category='$name', image='$newImageName' WHERE id=$categoryId";
        } else {
            $query = "UPDATE category SET category='$name' WHERE id=$categoryId";
        }
        mysqli_query($conn, $query);
        echo "<script>alert('Category Updated Successfully');</script>";
    } else {
        // Add Category
        $query = "INSERT INTO category (category, image) VALUES('$name', '$newImageName')";
        mysqli_query($conn, $query);
        echo "<script>alert('Successfully Added');</script>";
    }
}

if (isset($_POST["edit"])) {
    $editCategoryId = $_POST["edit_id"];
    $editCategoryName = mysqli_real_escape_string($conn, $_POST["edit_name"]);

    $oldCategoryQuery = "SELECT category FROM category WHERE id = $editCategoryId";
    $oldCategoryResult = mysqli_query($conn, $oldCategoryQuery);

    if ($oldCategoryResult && mysqli_num_rows($oldCategoryResult) > 0) {
        $oldCategory = mysqli_fetch_assoc($oldCategoryResult)['category'];

        $editQuery = "UPDATE category SET category = '$editCategoryName' WHERE id = $editCategoryId";
        mysqli_query($conn, $editQuery);

        $updateProductQuery = "UPDATE product SET category = '$editCategoryName' WHERE category = '$oldCategory'";
        mysqli_query($conn, $updateProductQuery);

        echo "<script>alert('Category and related products updated successfully.');</script>";
    } else {
        echo "<script>alert('Category not found. Update failed.');</script>";
    }
}



if (isset($_POST["delete_selected"])) {
    if (isset($_POST["selected_categories"]) && is_array($_POST["selected_categories"])) {
        foreach ($_POST["selected_categories"] as $selectedCategoryId) {
            $categoryQuery = "SELECT category FROM category WHERE id = $selectedCategoryId";
            $categoryResult = mysqli_query($conn, $categoryQuery);

            if ($categoryResult && mysqli_num_rows($categoryResult) > 0) {
                $categoryName = mysqli_fetch_assoc($categoryResult)['category'];

                $deleteProductsQuery = "DELETE FROM product WHERE category = '$categoryName'";
                mysqli_query($conn, $deleteProductsQuery);

                $deleteCategoryQuery = "DELETE FROM category WHERE id = $selectedCategoryId";
                mysqli_query($conn, $deleteCategoryQuery);
            }
        }
        echo "<script>alert('Successfully Deleted.');</script>";
    } else {
        echo "<script>alert('No categories selected for deletion.');</script>";
    }
}

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
$searchQuery = "SELECT * FROM category WHERE category LIKE '%$searchTerm%'";
$result = mysqli_query($conn, $searchQuery);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>CATEGORY</title>
    <style>
        *{
            scroll-behavior: smooth;
        }
        body {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: white;
            overflow-x:hidden;

            background-color: #f5f5f5;
        }
        .all {
            position: absolute;
            left: 240px;
            display: grid;
            grid-template-rows: auto auto;
            gap: 4px;
            width: 78.7vw;
        }
        .view {
            background-color: #f5f5f5;
            height: max-content;
            border-radius: 5px;
            margin-bottom: 15px;
            margin-top: 20px;
        }
        .text1 {
            position: relative;
            top: 15px;
            left: 430px;
            margin: 0;
            margin-bottom:40px;
            padding: 0;
            font-size: 40px;
            color: black;
            letter-spacing: 5px;
            width: max-content;
            font-family: verdana;
        }
        #modal {
            position: fixed;
            top: 50%;
            left: 55%;
            transform: translate(-50%, -50%);
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 50px;
            height:150px;
            width: 400px;
            z-index: 600;
            display: none;
            background-color:#FAF7F0;
            box-shadow: rgba(17, 17, 26, 0.1) 0px 4px 16px, rgba(17, 17, 26, 0.05) 0px 8px 32px;
        }
        #modal h2 {
            position:absolute;
            font-size:20px;
            font-family:verdana;
            letter-spacing:1.5px;
            top:27px;
            left:90px;

        }
        #modal #name {
            position:relative;
            top:40px;
            width: 90%;
            padding: 10px;
            font-size: 14px;
            border-radius:5px;
            border-style:groove;
            border:1.5px solid black;
        }
        #modal #image {
            position:relative;
            top:50px;
            border:1.5px solid black;
            padding:5px;
            border-radius:5px;
            left:65px;
        }
        #modal button {
            position:relative;
            left:90px;
            top:-400px;
            width: 100px;
            height:30px;
            border: none;
            border-radius: 4px;
            font-family: verdana;
            background-color:orange;
        }
        #modal button:hover { 
        background-color: #ffca00;
        }
        #modal .save {
            position:relative;
            top:100px;
            left:-180px;
        }
        #modal .cancel {
            position:relative;
            top:67px;
            left:200px;
        }
        .viewTable {
            margin-top:10px;
            text-align: center;
            margin-left: 20px;
            width: 76vw;
            font-size: 14px;
        }
        .viewTable th{
            background-color: black;
            color: white;
            font-family:sans-serif;
        }
        .viewTable img {
            max-width:80px;
            object-fit: cover;
        }
        .viewTable input[type="checkbox"]{
            height: 20px;
            width: 20px;
        }
        td {
            font-size: 16px;
            /* padding: 10px 32px 10px 32px; */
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
            /* left:-182px;
            top: -605px; */
            margin-left:87.5%;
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
        .btnSubmit {
            position: relative;
            margin-left: 77%;
            margin-top:-49px;
            width: 100px;
            height:30px;
            background-color: orange;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            border: none;
        }

        .btnSubmit:hover {
            background-color: #ffca00;
        }
        .searchtxt {
            padding-left:5px;
            position: relative;
            padding-left:10px;
            width: 415px;
            height:25px;
            border-style:groove;
            border:1.5px solid black;
            color: black;
            border-radius:5px;
        }
        .btnSearch{
            position: relative;
            left:10px;
            top: 0px;
            width: 100px;
            height:30px;
            background-color: orange;
            color: black;
            text-decoration: none;
            border-radius: 5px;
            border: none;
        }
        .btnSearch:hover {
            background-color: #ffca00;
        }
        .txtsearch {
            margin-left: 20px;
            letter-spacing: 2px;
            font-family: arial;
            font-size: 20px;
        }
        .refresh {
            position:relative;
            left:15px;
            top:8px;
            width: 25px;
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
</head>
<body>
<button class="report-btn" onclick="generateReport()"> Generate Report</button>
    <h1 class = "text1">CATEGORY MANAGEMENT</h1>
    <div class="all">
        <div class="view">
            <form action="" method="get">
                <label for="search" class = "txtsearch">Search Category:</label>
                <input type="text" name="search" id="search" class = "searchtxt" placeholder="Enter category name">
                <button type="submit" class = "btnSearch">Search</button>
                <a href = 'category-management.php'> <img src = 'Images/rotate-right.png' class = 'refresh'> </a>
            </form>
            
            <form action="" method="post">
                <table border="1" cellspacing="0" cellpadding="10" class="viewTable">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['category'] ?></td>
                        <td><img src="img/<?= $row['image'] ?>" alt="Category Image"></td>
                        <td><button type="button" onclick="openEditModal(<?= $row['id'] ?>, '<?= $row['category'] ?>', 'img/<?= $row['image'] ?>')">Edit</button></td>
                        <td><input type="checkbox" name="selected_categories[]" value="<?= $row['id'] ?>"></td>
                    </tr>
                    <?php endwhile; ?>
                </table>
                <button type="submit" name="delete_selected" class = "deletebtn">Delete</button>
            </form>
        </div>

        <button class = "btnSubmit" onclick="openAddModal()">Add</button>

        <div id="modal" class="modal">
            <form method="POST" enctype="multipart/form-data">
                <h2> CATEGORY MANAGEMENT </h2>
                <input type="hidden" name="category_id" id="category_id">
                <input type="text" name="name" id="name" required placeholder = "Enter category name"><br>
                <input type="file" name="image" id="image" accept=".jpg, .jpeg, .png" onchange="previewImage(this)">
                <button type="submit" class = "save" name="submit">Save</button>
                <button type="button" class = "cancel" onclick="closeModal()">Cancel</button>
            </form>
        </div>
    </div>

    <script>
    function openAddModal() {
        document.getElementById('modal').style.display = 'block';
        document.getElementById('category_id').value = '';
        document.getElementById('name').value = '';
        document.getElementById('imagePreview').src = 'no-image.webp';
    }

    function openEditModal(id, name, image) {
        document.getElementById('modal').style.display = 'block';
        document.getElementById('category_id').value = id;
        document.getElementById('name').value = name;
        document.getElementById('imagePreview').src = image;
        document.querySelector('#modal h2').textContent = 'Edit Category'; 
    }

    function closeModal() {
        document.getElementById('modal').style.display = 'none';
    }

    function generateReport() {
            window.location.href = 'category-report.php';
        }
</script>

</body>
</html>
