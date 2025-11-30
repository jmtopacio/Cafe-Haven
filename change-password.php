<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {

    $dbConnection = mysqli_connect("localhost:3306", "root", "", "finalproject");

    if (!$dbConnection) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $userName = $_SESSION['user_name'];

    $currentPassword = isset($_POST['current_password']) ? mysqli_real_escape_string($dbConnection, $_POST['current_password']) : "";
    $newPassword = isset($_POST['password']) ? mysqli_real_escape_string($dbConnection, $_POST['password']) : "";
    $confirmPassword = isset($_POST['confirm_password']) ? mysqli_real_escape_string($dbConnection, $_POST['confirm_password']) : "";

    $queryPassword = "SELECT password FROM users WHERE name='$userName'";
    $resultPassword = mysqli_query($dbConnection, $queryPassword);

    if ($resultPassword && mysqli_num_rows($resultPassword) > 0) {
        $rowPassword = mysqli_fetch_assoc($resultPassword);
        $currentPasswordHash = $rowPassword['password'];

        if (password_verify($currentPassword, $currentPasswordHash)) {

            if ($currentPassword != $newPassword) {

                if (!empty($newPassword) && !empty($confirmPassword) && $newPassword === $confirmPassword) {
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $updateQuery = "UPDATE users SET password='$hashedPassword' WHERE name='$userName'";
                    $updateResult = mysqli_query($dbConnection, $updateQuery);

                    if ($updateResult) {
                        echo "<script>alert('Password Update Successfully!');</script>";
                    } else {

                        echo "Error updating password: " . mysqli_error($dbConnection);
                    }
                } else {
                    echo "<script>alert('Password and Confirm Password doesn\'t match!');</script>";
                }
            } else {
                echo "<script>alert('New password cannot be the same as the old password!');</script>";
            }
        } else {
            echo "<script>alert('Current Password is incorrect!');</script>";
        }
    } else {

        echo "Error retrieving the current password.";
    }

    mysqli_close($dbConnection);
}
?>