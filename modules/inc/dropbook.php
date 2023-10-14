<?php
include 'connection.php';
session_start();
if (isset($_SESSION["loggedin"])) {
} else {
    header('Location: /signin.php');
    exit;
}
if($_SERVER['REQUEST_METHOD'] == 'POST'){
$empId = $_REQUEST['empId'];

if ($empId != '') {
    $update = "update books set Deleted = 1 where BookID  = " . (int)$empId;
    if ($conn->query($update)) {
        echo 'Updated successfully';
    } else {
        echo 'Error in Updation';
    }
}

$conn->close();
}
?>
