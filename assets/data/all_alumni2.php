<?php
session_start();
if (!isset($_SESSION['isSuperAdmin'])) {
  // if the cookie is not set, redirect to another page or display an error message
  header('Location: /login.php');
  exit;
}else{
    if($_SESSION['isSuperAdmin'] == 0){
        header('Location: /login.php');
        exit;
    }
}

include $_SERVER['DOCUMENT_ROOT'] . '/modules/inc/connection.php';

$coursename ='';
$yearname='';
$typename='';
$sectionname='';
$rowadd = 0;
$totalrow = 0;
// Prepare the SELECT statement
$stmt = $conn->prepare("SELECT * FROM alumni");

// Execute the statement
$stmt->execute();
$result = $stmt->get_result();
$totalrow = $result->num_rows;
// Check if any rows are returned
if ($result->num_rows > 0) {
    // Loop through the rows and output the data
    echo '{
        "data": [';
    while ($row = $result->fetch_assoc()) {


$rowadd++;

        if($rowadd != $totalrow){
            echo'
            {
              "id":'.$row['AlumniID'].',
              "img":7,
              "name":"'.$row['FirstName'].' '.$row['LastName'].' '.$row['MiddleName'].'",
              "LastName":"'.$row['LastName'].'",
              "FirstName":"'.$row['FirstName'].'",
              "MiddleName":"'.$row['MiddleName'].'"
            },
            
           ';
        }else{
            echo'
            {
              "id":'.$row['AlumniID'].',
              "img":7,
              "name":"'.$row['FirstName'].' '.$row['LastName'].' '.$row['MiddleName'].'",
              "LastName":"'.$row['LastName'].'",
              "FirstName":"'.$row['FirstName'].'",
              "MiddleName":"'.$row['MiddleName'].'"
            }
            
           ';
        }
       
    
      
    }
    echo ']
}';

} else {
    echo'[{"data":[]}]

    ';
    exit;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
