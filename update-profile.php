<?php
include("user-profile-settings.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newUsername = htmlspecialchars($_POST["new_username"]);
    $address = htmlspecialchars($_POST["address"]);
    $contactNumber = htmlspecialchars($_POST["contact_number"]);
    $firstName = htmlspecialchars($_POST["first_name"]);
    $middleName = htmlspecialchars($_POST["middle_name"]);
    $lastName = htmlspecialchars($_POST["last_name"]);

    $targetFile = null;

    if (isset($_FILES["profile_picture"]) && !empty($_FILES["profile_picture"]["name"])) {
        $targetDir = "img/"; 
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($_FILES["profile_picture"]["name"], PATHINFO_EXTENSION));
        $targetFile = $targetDir . uniqid() . '.' . $imageFileType;

        $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
        if ($check === false) {
            echo "File is not an image.";
            $uploadOk = 0;
        }

        if ($_FILES["profile_picture"]["size"] > 500000) {
            echo "Sorry, your file is too large.";
            $uploadOk = 0;
        }

        $allowedFormats = array("jpg", "jpeg", "png", "gif");
        if (!in_array($imageFileType, $allowedFormats)) {
            echo "Sorry, only JPG, JPEG, PNG, and GIF files are allowed.";
            $uploadOk = 0;
        }

        if ($uploadOk == 0) {
            echo "Sorry, your file was not uploaded.";
        } else {
            if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $targetFile)) {
                echo "<script>alert('The file " . basename($_FILES["profile_picture"]["name"]) . " has been uploaded.');</script>";

                $_SESSION['image_path'] = $targetFile;

                echo '<script type="text/javascript">updateProfileImage("' . $_SESSION['image_path'] . '?' . time() . '");</script>';
            }
        }
    }

    $imagePath = $targetFile;
    $dbConnection = mysqli_connect("localhost:3306", "root", "", "finalproject");

    // Check if new username already exists
    $checkUsernameQuery = "SELECT * FROM users WHERE name = ?";
    $stmtCheck = mysqli_prepare($dbConnection, $checkUsernameQuery);
    mysqli_stmt_bind_param($stmtCheck, "s", $newUsername);
    mysqli_stmt_execute($stmtCheck);
    $resultCheck = mysqli_stmt_get_result($stmtCheck);

    if (mysqli_num_rows($resultCheck) > 0 && $newUsername !== $_SESSION['user_name']) {
        echo "<script>alert('Username already exists. Please choose a different username.'); window.location.href = 'user-profile-settings.php';</script>";
    } else {
        $updateQuery = "UPDATE users SET name=?, address=?, contact_number=?, first_name=?, middle_name=?, last_name=? " . ($targetFile ? ", image_path=?" : "") . " WHERE name=?";

        $stmt = mysqli_prepare($dbConnection, $updateQuery);

        if ($stmt) {
            if ($targetFile) {
                mysqli_stmt_bind_param($stmt, "ssssssss", $newUsername, $address, $contactNumber, $firstName, $middleName, $lastName, $imagePath, $_SESSION['user_name']);
            } else {
                mysqli_stmt_bind_param($stmt, "sssssss", $newUsername, $address, $contactNumber, $firstName, $middleName, $lastName, $_SESSION['user_name']);
            }

            $result = mysqli_stmt_execute($stmt);

            if ($result) {

                $_SESSION['user_name'] = $newUsername;

                unset($_SESSION['first_name']);
                unset($_SESSION['middle_name']);
                unset($_SESSION['last_name']);
                unset($_SESSION['address']);
                unset($_SESSION['contact_number']);

                mysqli_stmt_close($stmt);

                mysqli_close($dbConnection);

                echo "Profile updated successfully!";
                echo '<script>window.location.href = "user-profile-settings.php";</script>';
            } else {
                echo "Error updating profile: " . mysqli_stmt_error($stmt);
            }
        } else {
            echo "Error preparing statement: " . mysqli_error($dbConnection);
        }
    }
} else {
    header("Location: error-page.php");
    exit;
}
?>