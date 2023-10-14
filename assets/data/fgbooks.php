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
$stmt = $conn->prepare("SELECT * FROM books WHERE Deleted = 0");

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

        $subject_stmt = $conn->prepare("SELECT Subject FROM subject WHERE SubjectID = ?");
        $subject_stmt->bind_param("i", $row['SubjectID']);
        $subject_stmt->execute();
        $subject_result = $subject_stmt->get_result();
        $subject_row = $subject_result->fetch_assoc();
        $subject = $subject_row['Subject'];

        
$rowadd++;
$count = $rowadd;
        if($rowadd != $totalrow){
            $count--;
            echo'
            {
              "BookID":'.$row['BookID'].',
              "Title":"'.$row['Title'].'",
              "SubjectID":"'.$subject.'",
              "PublisherName":"'.$row['PublisherName'].'",
              "PlaceofPublication":"'.$row['PlaceofPublication'].'",
              "CallNum1":"'.$row['CallNum1'].'",
              "CallNum2":"'.$row['CallNum2'].'",
              "Count":"'.$count.'"
            },
            
           ';
        }else{
            $count--;
            echo'
            {
                "BookID":'.$row['BookID'].',
                "Title":"'.$row['Title'].'",
                "SubjectID":"'.$subject.'",
                "PublisherName":"'.$row['PublisherName'].'",
                "PlaceofPublication":"'.$row['PlaceofPublication'].'",
                "CallNum1":"'.$row['CallNum1'].'",
                "CallNum2":"'.$row['CallNum2'].'",
                "Count":"'.$count.'"
            }
            
           ';
        }
       
    
      
    }
    echo ']
}';

} else {
    echo'[{"data":[]}]

    ';

}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
