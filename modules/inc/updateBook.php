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
$username = $_SESSION['username'];
$computerName = gethostname();
$changes = '';

if($colName == 'Author1MI' || $colName == 'Author2MI' || $colName =='Author3MI'){
    $newValue = $newValue.'.';
}

if ($empId != '' && $newValue != '' && $colName != '') {
    $update = "update books set " . $colName . " = '" . $mysqli->real_escape_string($newValue) . "' where BookID  = " . (int)$empId;
    if ($mysqli->query($update)) {
        if($colName == 'Title'){
            $changes = 'Changes Made:'."\n".'Title  => ' . $newValue;
        }else if($colName == 'Author1FN'){
            $changes='Changes Made:'."\n".'Author First => ' . $newValue;

        }else if($colName == 'Author1LN'){

            $changes = 'Changes Made:'."\n".'Joint Author Last Name  =>' . $newValue;
        }else if($colName == 'Author1MI'){
            $changes = 'Changes Made:'."\n".'Joint Author Middle Initial  => ' . $newValue;
        }else if($colName == 'Author2FN'){
            $changes = 'Changes Made:'."\n".'Joint Author First Name  => ' . $newValue;
        }else if($colName == 'Author2LN'){
            $changes = 'Changes Made:'."\n".'Joint Author Last Name  => ' . $newValue;
        }else if($colName == 'Author2MI'){
            $changes = 'Changes Made:'."\n".'Joint Author Middle Initial  => ' . $newValue;
        }else if($colName == 'Author3FN'){
            $changes = 'Changes Made:'."\n".'Joint Author First Name  =>' . $newValue;
        }else if($colName == 'Author3LN'){
            $changes = 'Changes Made:'."\n".'Joint Author Last Name  =>' . $newValue;
        }else if($colName == 'Author3MI'){
            $changes = 'Changes Made:'."\n".'Joint Author Middle Initial  => ' . $newValue;
          
        }else if($colName == 'SubjectID'){
            $subjects = $_POST['subject'];
            $sql33 = "SELECT * FROM subject WHERE SubjectID = ?";
            
            // Prepare the statement
            $stmt33 = $mysqli->prepare($sql33);
            
            // Bind the parameter to the statement
            $stmt33->bind_param("i", $subjects); // Use $subjects here
            
            // Execute the statement
            $stmt33->execute();
            
            // Get the result set
            $result33 = $stmt33->get_result();
            
            // Initialize the $changes variable
            $changes = 'Changes Made:' . "\n";
            
            // Loop through the result set and append changes to $changes
            while ($row33 = $result33->fetch_assoc()) {
                $changes .= 'Subject  => ' . $row33['Subject'] . "\n";
            }
        
        }else if($colName == 'PublisherName'){
            $changes = 'Changes Made:'."\n".'Publisher Name  => ' . $newValue;
        }else if($colName == 'PlaceofPublication'){
            $changes = 'Changes Made:'."\n".'Place of Publication  => ' . $newValue;
        }else if($colName == 'CallNum1'){
            $changes = 'Changes Made:'."\n".'Book Number  => ' . $newValue;
        }else if($colName == 'CallNum2'){
            $changes = 'Changes Made:'."\n".'Author Number  => ' . $newValue;
        }


        $sql2 = "INSERT INTO history(IDNo, DateTime, UserName,ComputerName, Comments) VALUES (?, NOW(), ?, ?, ?)";
    
        // Prepare the statement
        $stmt2 = $mysqli->prepare($sql2);
        
        // Bind the parameters to the statement
        $stmt2->bind_param("ssss", $empId, $username, $computerName, $changes);
        
        // Execute the statement
        if ($stmt2->execute()) {
            echo '';
        } else {
            echo 'Error: ' . $stmt->error;
        }
    } else {
        echo 'Error in Updation';
    }
}

$mysqli->close();
}
?>
