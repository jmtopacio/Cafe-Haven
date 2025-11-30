<?php
session_start();
$dbConnection = mysqli_connect("localhost:3306", "root", "", "finalProject");

if (!$dbConnection) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['newAddress'])) {
    $newAddress = mysqli_real_escape_string($dbConnection, $_POST['newAddress']);
    $userName = $_SESSION['user_name'];

    $query = "UPDATE users SET address2 = '$newAddress' WHERE name = '$userName'";
    
    if (mysqli_query($dbConnection, $query)) {

        $_SESSION['address'] = $newAddress;
        echo "Address updated successfully!";
    } else {
        echo "Error updating address: " . mysqli_error($dbConnection);
    }
}
?>