<?php
session_start();
include ('connection.php'); // Include your database connection if needed

// Check if the file is uploaded
if (isset($_FILES['uploadImage']) && $_FILES['uploadImage']['error'] == UPLOAD_ERR_OK) {

    // Validate file size
    if ($_FILES['uploadImage']['size'] > 500000) { // Max 500KB
        echo "<script>alert('File is too large. Please upload a smaller file.'); window.history.back();</script>";
        exit;
    }

    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/png'];
    if (!in_array($_FILES['uploadImage']['type'], $allowedTypes)) {
        echo "<script>alert('Invalid file type. Please upload a JPEG or PNG image.'); window.history.back();</script>";
        exit;
    }

    // Process the file (e.g., save it to a specific folder)
    $uploadDir = 'img/'; // Make sure this directory exists and is writable
    $fileName = basename($_FILES['uploadImage']['name']);
    $targetFile = $uploadDir . uniqid() . "_" . $fileName;

    if (move_uploaded_file($_FILES['uploadImage']['tmp_name'], $targetFile)) {
        // File upload successful, continue with order processing
        echo "<script>alert('File uploaded successfully!');</script>";
        // Save the file path ($targetFile) to your database if needed
    } else {
        echo "<script>alert('Failed to upload file. Please try again.'); window.history.back();</script>";
        exit;
    }
} else {
    echo "<script>alert('No file uploaded or upload error occurred.'); window.history.back();</script>";
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['full_name'];
    $address = $_POST['address'];
    $contactNumber = $_POST['contact_number'];
    $quantity = $_POST['quantity'];
    $cupSize = $_POST['cup_size'];
    $base = $_POST['base'];
    $flavor = $_POST['flavor'];
    $addOns = $_POST['add_ons'];
    $totalPrice = $_POST['total_price'];
    $paymentMethod = $_POST['payment_method'];

    // Process uploaded image
    if (isset($_FILES['uploadImage']) && $_FILES['uploadImage']['error'] === UPLOAD_ERR_OK) {
        $imagePath = 'uploads/' . basename($_FILES['uploadImage']['name']);
        if (move_uploaded_file($_FILES['uploadImage']['tmp_name'], $imagePath)) {
            // Save order to database
            $sql = "INSERT INTO orders (full_name, address, contact_number, quantity, cup_size, base, flavor, add_ons, total_price, payment_method, payment_proof) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('sssisssssss', $fullName, $address, $contactNumber, $quantity, $cupSize, $base, $flavor, $addOns, $totalPrice, $paymentMethod, $imagePath);

            if ($stmt->execute()) {
                echo "<script>alert('Order placed successfully!'); window.location.href = 'success-page.php';</script>";
            } else {
                echo "<script>alert('Failed to place order. Please try again.'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Failed to upload payment proof. Please try again.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Please upload a payment proof.'); window.history.back();</script>";
    }
}
?>
