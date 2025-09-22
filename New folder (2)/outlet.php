<?php
session_start(); // Start session
if ($_SESSION['asanalogin'] == false) {
    header('Location: /');
}

$businessname = "";
$Outletname = "";
$outletemail = "";
$telephone = "";
$mobile = "";

if (isset($_POST['submit'])) {
    $success = false; // Flag to track successful insert

    if (isset($_POST['businessname'])) {
        $_SESSION['businessname'] = trim($_POST['businessname']);
        $businessname = $_SESSION['businessname'];
    }

    if (isset($_POST['Outletname'])) {
        $_SESSION['Outletname'] = trim($_POST['Outletname']);
        $Outletname = $_SESSION['Outletname'];
    }

    if (isset($_POST['outletemail'])) {
        $_SESSION['outletemail'] = trim($_POST['outletemail']);
        $outletemail = $_SESSION['outletemail'];
    }

    if (isset($_POST['telephone'])) {
        $_SESSION['telephone'] = trim($_POST['telephone']);
        $telephone = $_SESSION['telephone'];
    }

    if (isset($_POST['mobile'])) {
        $_SESSION['mobile'] = trim($_POST['mobile']);
        $mobile = $_SESSION['mobile'];
    }

    $dbhost = 'localhost';
    $dbuser = 'root';
    $dbpw = '';
    $db = 'warehouse';

    $conn = mysqli_connect($dbhost, $dbuser, $dbpw, $db);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO outlets (bname, outletname, email, phone, mobile) VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $businessname, $Outletname, $outletemail, $telephone, $mobile);

    $success = $stmt->execute();

    if ($success) {
        unset($_SESSION['businessname'], $_SESSION['Outletname'], $_SESSION['outletemail'], $_SESSION['telephone'], $_SESSION['mobile']); // Clear session variables after successful insert
        header('Location:outlet.html');
    } else {
        echo "Error inserting outlet";
    }

    $sql1="SELECT * from outlets";

    

    $stmt->close();
    $conn->close();
}

?>