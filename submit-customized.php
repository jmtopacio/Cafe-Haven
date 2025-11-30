<?php
include('connection.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = $_POST['full_name'] ?? '';
    $address = $_POST['address'] ?? '';
    $contact_number = $_POST['contact_number'] ?? '';
    $quantity = $_POST['quantity'] ?? ''; 
    $cup_size_id = $_POST['cup_size'] ?? ''; 
    $add_ons_ids = $_POST['add_ons'] ?? ''; 
    $total_price = $_POST['total_price'] ?? ''; 
    $payment_method = $_POST['paymentMethod'] ?? ''; 
    $base_id = $_POST['base'] ?? ''; 
    $flavor_id = $_POST['flavor'] ?? ''; 

    $cup_size = '';
    if ($cup_size_id) {
        $query = "SELECT size FROM cup_size WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $cup_size_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $cup_size);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    }

    $add_ons = '';
    if (!empty($add_ons_ids)) {
        if (!is_array($add_ons_ids)) {
            $add_ons_ids = explode(',', $add_ons_ids);  
        }
    
        $add_ons_array = [];
        $query = "SELECT des FROM add_ons WHERE id IN (" . implode(",", array_fill(0, count($add_ons_ids), '?')) . ")";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, str_repeat('s', count($add_ons_ids)), ...$add_ons_ids);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $add_on);
        while (mysqli_stmt_fetch($stmt)) {
            $add_ons_array[] = $add_on;
        }
        $add_ons = implode(", ", $add_ons_array);
        mysqli_stmt_close($stmt);
    }

    $base = '';
    if ($base_id) {
        $query = "SELECT name FROM base WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $base_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $base);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    }

    $flavor = '';
    if ($flavor_id) {
        $query = "SELECT flavor FROM flavor WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $flavor_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $flavor);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    }

    $imageName = ''; 
    if (isset($_FILES['modal-uploadImage']) && $_FILES['modal-uploadImage']['error'] == 0) {
        $uploadedImage = $_FILES['modal-uploadImage'];
        $imageName = basename($uploadedImage['name']);
        $uploadDir = 'img/';
    
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
    
        $imagePath = $uploadDir . $imageName;
    
        if (!move_uploaded_file($uploadedImage['tmp_name'], $imagePath)) {
            die('Failed to upload image.');
        }
    }

    $transactionId = str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT);

    $product_name = 'Customized Drinks'; 

    $query = "INSERT INTO orders (transaction_id, full_name, address, contact_number, product_name, quantity, cup_size, add_ons, total_amount, payment_method, image, base, flavor, status) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $query);
    
    if ($stmt === false) {
        die('MySQL prepare error: ' . mysqli_error($conn));
    }
    
    $status = 'pending';
    
    mysqli_stmt_bind_param(
        $stmt,
        'ssssssssssssss',
        $transactionId,
        $fullName,
        $address,
        $contact_number,
        $product_name,
        $quantity,
        $cup_size,
        $add_ons,
        $total_price,
        $payment_method,
        $imageName, // Save only the filename here
        $base,
        $flavor,
        $status
    );
    
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
            alert('Order placed successfully');
            window.location.href = 'customized-drinks.php'; // Redirect after success
        </script>";
    } else {
        echo "<script>
            alert('Failed to place order');
        </script>";
    }
}
?>

