<?php
require 'connection.php';

if (isset($_GET['ids']) && !empty($_GET['ids'])) {
    $selectedIds = explode(',', $_GET['ids']);
    
    foreach ($selectedIds as $id) {
        $deleteProductQuery = "DELETE FROM slider WHERE id = ?";
        $stmt = mysqli_prepare($conn, $deleteProductQuery);
        mysqli_stmt_bind_param($stmt, 'i', $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
        } else {
            echo "Error deleting product with ID $id: " . mysqli_error($conn);

        }
    }

    header('Location: image-slider.php');
    exit();
} else {
    echo "No product IDs provided for deletion.";
}
?>