<?php 
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transactionId = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);
    $productId = $_POST['product_id'] ?? null;
    $fullName = $_POST['full_name'] ?? null;
    $contactNumber = $_POST['contact_number'] ?? null;
    $address = $_POST['address'] ?? null;
    $productName = $_POST['productName'] ?? null;
    $price = $_POST['price'] ?? null;
    $quantity = $_POST['quantity'] ?? null;
    $totalPrice = $_POST['total_amount'] ?? null;
    $paymentMethod = $_POST['paymentMethod'] ?? null;
    $cupSize = $_POST['cup_size'] ?? null;
    $addOns = $_POST['add_ons'] ?? 'None';  

    if (empty($productId) || empty($fullName) || empty($contactNumber) || empty($address) || empty($productName) || empty($price) || empty($quantity) || empty($paymentMethod)) {
        echo "<script>alert('Please fill in all required fields.');</script>";
        exit;
    }

    $uploadImage = $_FILES['uploadImage']['name'] ?? null;
    $uploadTmpName = $_FILES['uploadImage']['tmp_name'] ?? null;
    $uploadFolder = "img/" . basename($uploadImage);

    if ($uploadImage && $uploadTmpName) {
        if (!file_exists('img')) {
            mkdir('img', 0777, true); 
        }

        if (move_uploaded_file($uploadTmpName, $uploadFolder)) {
            $fullNameEscaped = mysqli_real_escape_string($conn, $fullName);
            $productNameEscaped = mysqli_real_escape_string($conn, $productName);
            $addressEscaped = mysqli_real_escape_string($conn, $address);

            $sql = "INSERT INTO orders 
                    (transaction_id, product_id, full_name, product_name, quantity, price, image, total_amount, payment_method, address, contact_number, cup_size, add_ons) 
                    VALUES 
                    ('$transactionId', '$productId', '$fullNameEscaped', '$productNameEscaped', '$quantity', '$price', '$uploadImage', '$totalPrice', '$paymentMethod', '$addressEscaped', '$contactNumber', '$cupSize', '$addOns')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Order placed successfully!');window.location.href = 'product-category.php';</script>";
                exit;
            } else {
                echo "Error inserting order: " . mysqli_error($conn);
            }
        } else {
            echo "<script>alert('Failed to upload payment proof.');</script>";
        }
    } else {
        echo "<script>alert('No payment proof uploaded.');</script>";
    }
} else {
    echo "<script>alert('Invalid request method.');</script>";
}
?>
