<?php
require 'connection.php';

if (isset($_GET['ids']) && !empty($_GET['ids'])) {
    $selectedIds = explode(',', $_GET['ids']);

    $deletedProductCategories = [];
    foreach ($selectedIds as $id) {
        $categoryQuery = mysqli_query($conn, "SELECT category_id FROM product WHERE id = '$id'");
        $categoryRow = mysqli_fetch_assoc($categoryQuery);
        $category_id = $categoryRow['category_id'];
        $deletedProductCategories[$category_id] = isset($deletedProductCategories[$category_id]) ? $deletedProductCategories[$category_id] + 1 : 1;
    }
    
    foreach ($selectedIds as $id) {
        $deleteProductQuery = "DELETE FROM product WHERE id = ?";
        $stmt = mysqli_prepare($conn, $deleteProductQuery);
        mysqli_stmt_bind_param($stmt, 'i', $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

        } else {
            echo "Error deleting product with ID $id: " . mysqli_error($conn);

        }
    }

    foreach ($deletedProductCategories as $category_id => $deletedCount) {
        $updateQuery = "UPDATE category SET product_count = product_count - $deletedCount WHERE id = '$category_id'";
        if (mysqli_query($conn, $updateQuery)) {
            echo "Category $category_id updated successfully. ";
        } else {
            echo "Error updating category $category_id: " . mysqli_error($conn);
        }
    }

    header('Location: add-product.php');
    exit();
} else {
    echo "No product IDs provided for deletion.";
}
?>