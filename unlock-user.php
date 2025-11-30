<?php include('admin-page.php'); ?>
<?php

$conn = mysqli_connect("localhost:3306", "root", "", "finalProject");

function validateAdminPassword($conn, $enteredPassword)
{
    $queryPassword = "SELECT password FROM admin WHERE email = 'admin@gmail.com'";
    $resultPassword = mysqli_query($conn, $queryPassword);

    if ($resultPassword && mysqli_num_rows($resultPassword) > 0) {
        $rowPassword = mysqli_fetch_assoc($resultPassword);
        $currentPasswordHash = $rowPassword['password'];
        return password_verify($enteredPassword, $currentPasswordHash);
    }
    return false;
}

function block($conn, $emails)
{
    foreach ($emails as $email) {
        $blockSql = "UPDATE users SET blocked = 1, verify = 0 WHERE email = '$email'";
        mysqli_query($conn, $blockSql);
    }
}

function unBlock($conn, $emails)
{
    foreach ($emails as $email) {
        $resetSql = "UPDATE users SET blocked = 0, attempts = 0 WHERE email = '$email'";
        mysqli_query($conn, $resetSql);
    }
}

function deleteUser($conn, $emails)
{
    foreach ($emails as $email) {
        $deleteSql = "DELETE FROM users WHERE email = '$email'";
        if (!mysqli_query($conn, $deleteSql)) {
            echo "Error deleting user with email $email: " . mysqli_error($conn);
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["action"])) {
    $action = $_POST["action"];
    $adminPassword = $_POST["adminPassword"];
    $selectedEmails = $_POST["selectedEmails"] ?? [];

    if (!validateAdminPassword($conn, $adminPassword)) {
        echo "<script>alert('Invalid admin password!');</script>";
    } else {
        $count = 0;

        foreach ($selectedEmails as $email) {
            $userQuery = "SELECT name, blocked FROM users WHERE email = '$email'";
            $userResult = mysqli_query($conn, $userQuery);
            if ($userResult && mysqli_num_rows($userResult) > 0) {
                $row = mysqli_fetch_assoc($userResult);
                $isBlocked = $row['blocked'];

                if ($action === "block" && $isBlocked == 0) {
                    block($conn, [$email]);
                    $count++;
                } elseif ($action === "unblock" && $isBlocked == 1) {
                    unBlock($conn, [$email]);
                    $count++;
                } elseif ($action === "delete") {
                    deleteUser($conn, [$email]);
                    $count++;
                }
            }
        }

        if ($count > 0) {
            $actionMessage = "";
            if ($action === "block") {
                $actionMessage = "$count user have been blocked.";
            } elseif ($action === "unblock") {
                $actionMessage = "$count user have been unblocked.";
            } elseif ($action === "delete") {
                $actionMessage = "$count user have been deleted.";
            }
            echo "<script>alert('$actionMessage');</script>";
        } else {
            echo "<script>alert('No users were processed.');</script>";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["searchEmail"])) {
    $searchEmail = mysqli_real_escape_string($conn, $_GET["searchEmail"]);
    $sql = "SELECT * FROM users WHERE email LIKE '%$searchEmail%'";
} else {
    $sql = "SELECT * FROM users";
}

$sqlVerified = "SELECT * FROM users WHERE verify = 1"; 
$sqlUnverified = "SELECT * FROM users WHERE verify = 0"; 

$resultVerified = mysqli_query($conn, $sqlVerified);
$resultUnverified = mysqli_query($conn, $sqlUnverified);
$result = mysqli_query($conn, $sql);

echo "<h1 class='text1'>USER MANAGEMENT</h1>";
echo "<button class='report-btn' onclick='generateReport()'> Generate Report </button>";
echo "<a href = 'unlock-user.php'> <img src = 'Images/rotate-right.png' class = 'refresh'></a>";
echo "<div class='view'>";
echo "<h2 class='text2'> USER LIST</h2>";


echo "<form method='get' action='unlock-user.php'>";
echo "<label for='searchEmail' class='text5'>Search Email: </label>";
echo "<input type='email' name='searchEmail' class='searchtxt' id='searchEmail' placeholder='Enter email address' required>";
echo "<button type='submit' class='btnSearch'>Search</button>";
echo "</form>";

echo "<form method='POST' id='actionForm'>";
echo "<table border=1 cellspacing=0 cellpadding=10 class='viewTable'>";
echo "<tr class='thView'>";
echo "<th>Username</th>";
echo "<th>Email</th>";
echo "<th>Attempts</th>";
echo "<th>Blocked</th>";
echo "<th>Verify</th>"; 
echo "<th>Action</th>";
echo "</tr>";

while ($row = mysqli_fetch_array($result)) {
    $temp0 = $row['name'];
    $temp1 = $row['email'];
    $temp2 = $row['attempts'];
    $temp3 = $row['blocked'];
    $temp4 = $row['verify']; 

    $verifyStatus = $temp4 == 1 ? 'Verified' : 'Unverified'; 

    echo "<tr>";
    echo "<td>$temp0</td>";
    echo "<td>$temp1</td>";
    echo "<td>$temp2</td>";
    echo "<td>$temp3</td>";
    echo "<td>$verifyStatus</td>"; 
    echo "<td><input type='checkbox' name='selectedEmails[]' value='$temp1'></td>";
    echo "</tr>";
}

echo "</table>";
echo "<button type='button' class='un' onclick='openPopup(\"unblock\")'>Unblock</button>";
echo "<button type='button' class='bl' onclick='openPopup(\"block\")'>Block</button>";
echo "<button type='button' class='del' onclick='openPopup(\"delete\")'>Delete</button>";
echo "</form>";



mysqli_close($conn);
echo "</div>";
?>

<div id="popup" class="popup">
    <h3>Admin Verification</h3>
    <input type="password" id="adminPassword" class="searchtxtt" placeholder="Enter admin password" required>
    <input type="hidden" id="actionField">
    <button type="button" class="confirmBtn" onclick="submitPopup()">Confirm</button>
    <button type="button" class="cancelBtn" onclick="closePopup()">Cancel</button>
</div>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE, edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNBLOCK USER</title>
    <style>
        body{
            margin: 0;
            padding: 0; 
            box-sizing: border-box;
            background-color: #f5f5f5;
            overflow-x: hidden;
            overflow-y: hidden;
        }
        .text1{
            position: relative;
            font-family:verdana;
            top: 20px;
            left: 500px;
            margin:0;
            padding: 0;
            font-size: 40px;
            color: black;
            letter-spacing: 5px;
            width: max-content;
        }
        .text2{
            margin: 0;
            padding: 0;
            margin-left: 430px;
            margin-bottom: 10px;
            font-family: verdana;
            letter-spacing: 3px;
            height: max-content;
        }
        .view{
            margin-left: 230px;
            margin-top: 30px;
            margin-bottom: -55px;
            padding: 20px;
            width: 79vw;
            overflow: auto;
            background-color: #f5f5f5;
            height: 85vh;
            border-radius: 5px;
        }

        .text5{
            margin-left: 7px;
            letter-spacing: 2px;
            font-family: verdana; 
            font-size: 20px;
        }
        .searchtxt{
            width: 50vw;
            height: 25px;
            font-size: 14px;
            padding-left: 7px;
            border-style:groove;
            border-radius:5px;
            border:1.5px solid black;
        }
        .textt5{
            margin-left: 7px;
            letter-spacing: 2px;
            font-family: verdana; 
            font-size: 20px;
        }
        .searchtxtt{
            margin-top:30px;
            width: 51.5vw;
            height: 25px;
            font-size: 14px;
            padding-left: 7px;
        }
        .btnSearch{
            margin-left: 5px;
            margin-top: 3px;
            padding: 6px 35px 6px 35px;
            background-color: orange;
            font-family:verdana;
            color: black;
            border: none;
            border-radius: 3px;
        } 
        .btnSearch:hover{
            background-color: #ffca00;
        }
        .viewTable{
            position: relative;          
            text-align: center;
            margin-left: 1px;
            margin-top: 15px;
            width: 79vw;
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
        }
        .thView{
            background-color: black;
            color: white;
            font-family: arial;
        }

        .thView th{
            font-size: 14px;
            padding: 15px;
            font-weight: 100;
        }

        .thView td{
            font-size: 16px;
            padding: 15px;
        }
        
        .del{
            margin-left: 897px;
            margin-top: -70px;
            padding: 6px 35px; 
            background-color: orange;
            font-family: verdana;
            color: black;
            border: none;
            border-radius: 3px; 
        }
        .bl{
            position:relative;
            left:660px;
            top:22px;
            padding: 6px 37px 6px 37px;
            background-color: orange;
            font-family: verdana;
            color: black;
            border: none;
            border-radius: 3px; 
        }
        .un{
            position:relative;
            left:640px;
            top:22px;
            padding: 6px 28px 6px 30px;
            background-color: orange;
            font-family: verdana;
            color: black;
            border: none;
            border-radius: 3px; 
        }
        .block button:hover,
        .bl:hover,
        .un:hover,
        .del:hover {
            background-color: #ffca00; 
        }
        .refresh {
            position:relative;
            left:1220px;
            top:125px;
            width: 30px;
        }
        .popup {
            position: fixed;
            top: 50%;
            left: 55%;
            transform: translate(-50%, -50%);
            /* background-color: white; */
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            z-index: 1000;
            display: none;
            background-color:#FAF7F0;
            /* box-shadow: rgba(17, 17, 26, 0.1) 0px 4px 16px, rgba(17, 17, 26, 0.05) 0px 8px 32px; */
        }
        .popup h3 {
            text-align:center;
            margin-bottom: -10px;
            font-family: verdana;
            font-size:25px;
            text-transform:uppercase;
        }
        .confirmBtn, .cancelBtn {
            margin: 5px;
            padding: 10px;
            background-color: orange;
            border: none;
            border-radius: 4px;
            font-family: verdana;
        }
        .confirmBtn:hover, .cancelBtn:hover {
            background-color: #ffca00;
        }
        .cancelBtn, .confirmBtn {
            position:relative;
            left:110px;
            width: 100px;
            top:5px;
        }
        .searchtxtt {
            width: 90%;
            margin-bottom: 10px;
            margin-left:17px;
            padding: 5px;
            font-size: 14px;
            border-radius:5px;
            border-style:groove;
            border:1.5px solid black;
        }
        .report-btn{
            position: absolute;
            top: 0%;
            left: 87.7%;
            padding: 10px 20px 10px 20px;
            font-size: 16px;
            font-family: Arial, Helvetica, sans-serif;
            color: black;
            border: none;
            border-radius: 5px;
        }
        .report-btn:hover{
            color: black;
            background-color: #ffca00;
        }
        
    </style>
<script>
    function generateReport() {
        window.location.href = 'users-report.php';
        }

    function openPopup(action) {
        document.getElementById('popup').style.display = 'block';
        document.getElementById('actionField').value = action;
    }

    function closePopup() {
        document.getElementById('popup').style.display = 'none';
    }

    function submitPopup() {
        const adminPassword = document.getElementById('adminPassword').value;
        const action = document.getElementById('actionField').value;

        const mainForm = document.getElementById('actionForm');
        const passwordField = document.createElement('input');
        passwordField.type = 'hidden';
        passwordField.name = 'adminPassword';
        passwordField.value = adminPassword;

        const actionField = document.createElement('input');
        actionField.type = 'hidden';
        actionField.name = 'action';
        actionField.value = action;

        mainForm.appendChild(passwordField);
        mainForm.appendChild(actionField);

        mainForm.submit();
    }
</script>

</head>
<body>
    
</body>
</html>







