<?php
$mysqli = new mysqli("localhost", "root", "", "lib_sis");
if ($mysqli->connect_errno) {
    die('Connection Error');
}
session_start();
if (isset($_SESSION["loggedin"])) {
    include "connection.php";
  } else {
      header('Location: /signin.php');
      exit;
  }
if($_SERVER['REQUEST_METHOD'] == 'POST'){
$empId = $_REQUEST['empId'];
$newValue = $_REQUEST['newValue'];
$colName = $_REQUEST['colName'];
if($colName == 'MiddleName'){
    $newValue = $newValue.'.';
}
if ($empId != '' && $newValue != '' && $colName != '') {
    $update = "update members set " . $colName . " = '" . $mysqli->real_escape_string($newValue) . "' where id = " . (int)$empId;
    if ($mysqli->query($update)) {
        echo 'Updated successfully';
    } else {
        echo 'Error in Updation';
    }
}

$mysqli->close();
}
?>
