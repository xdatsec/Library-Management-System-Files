<?php
$mysqli = new mysqli("localhost", "root", "", "lib_sis");
if ($mysqli->connect_errno) {
    die('Connection Error');
}

session_start();
if (isset($_SESSION["loggedin"])) {
 
  } else {
      header('Location: /signin.php');
      exit;
  }
if($_SERVER['REQUEST_METHOD'] == 'POST'){
$empId = $_REQUEST['empId'];
$newValue = $_REQUEST['newValue'];
$colName = $_REQUEST['colName'];
session_start();
$username = $_SESSION['username'];
$computerName = gethostname();
$changes = '';

if($colName == 'Author1MI' || $colName == 'Author2MI' || $colName =='Author3MI'){
    $newValue = $newValue.'.';
}

if($colName == 'EditionNumber'){
    print($newValue);
    if ($empId != '' && $newValue != '' && $colName != '') {
        if($newValue !='0'){
            $suffix = array('th','st','nd','rd','th','th','th','th','th','th');
            if (($newValue % 100) >= 11 && ($newValue % 100) <= 13) {
                $newValue1 = $newValue . 'th Ed.';
            } else {
                $newValue1 = $newValue . $suffix[$newValue % 10] . ' Ed.';
            }
     
            
            $update = "update `books sub table` set " . $colName . " = '" . $mysqli->real_escape_string($newValue1) . "' where IDNo  = " . (int)$empId;
            if ($mysqli->query($update)) {
                
            } else {
                echo 'Error in Updation';
            }
        }else{
            $update = "update `books sub table` set " . $colName . " = '" . $mysqli->real_escape_string($newValue) . "' where IDNo  = " . (int)$empId;
            if ($mysqli->query($update)) {
                
            } else {
                echo 'Error in Updation';
            }
        }
    
    }
}else{
    if ($empId != '' && $newValue != '' && $colName != '') {
        $update = "update `books sub table` set " . $colName . " = '" . $mysqli->real_escape_string($newValue) . "' where IDNo  = " . (int)$empId;
        if ($mysqli->query($update)) {
            
        } else {
            echo 'Error in Updation';
        }
    }
}


$mysqli->close();
}
?>
