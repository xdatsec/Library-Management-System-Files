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
$stmt = $conn->prepare("SELECT * FROM borrowed WHERE `Return` = 0");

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
        $memberID = $row['MemberID'];
        $accID = $row['AccID'];
        $porpose = $row['Purpose'];
        $dateborrowed = $row['DateBorrowed'];
        $duedate = $row['DueDate'];
        $tmbr = $row['TimeBorrowed'];

        
        // Create a DateTime object from the time string
$tmbrd = new DateTime($tmbr);

// Format the DateTime object as 12-hour time with AM/PM
$timeborrowed = $tmbrd->format("h:i A");

        
        $dtm = $row['DueTime'];

        
                        // Create a DateTime object from the time string
$dtmd = new DateTime($dtm);

// Format the DateTime object as 12-hour time with AM/PM
$duetime = $dtmd->format("h:i A");
        $remarks = $row['Remarks'];
        $encoder = $row['Encoder'];
        $type = $row['Type'];
    
        $memberStmt = $conn->prepare("SELECT * FROM members WHERE MemberID = ? AND Deleted = 0");
        $memberStmt->bind_param("i", $memberID);
        $memberStmt->execute();
        $memberResult = $memberStmt->get_result();
        $memberRow = $memberResult->fetch_assoc();
        $memberName = $memberRow['FirstName'] . " " . $memberRow['MiddleName'] . " " . $memberRow['LastName'];



        $accessionStmt = $conn->prepare("SELECT * FROM `books accession` WHERE AccID = ?");
$accessionStmt->bind_param("i", $accID);
$accessionStmt->execute();
$accessionResult = $accessionStmt->get_result();
$accessionRow = $accessionResult->fetch_assoc();
$acessionno = $accessionRow['AccessionNo'];
$copies = $accessionRow['Copies'];
$idno = $accessionRow['IDNo'];
$location = $accessionRow['Location'];
$bookSubStmt = $conn->prepare("SELECT * FROM  `books sub table` WHERE IDNo  = ?");
$bookSubStmt->bind_param("i", $idno);
$bookSubStmt->execute();
$bookSubResult = $bookSubStmt->get_result();
$bookSubRow = $bookSubResult->fetch_assoc();
$bookid = $bookSubRow['BookID'];


$bookStmt = $conn->prepare("SELECT * FROM `books` WHERE BookID  = ?");
$bookStmt->bind_param("i", $bookid);
$bookStmt->execute();
$bookResult = $bookStmt->get_result();
$bookRow = $bookResult->fetch_assoc();
$booktitle = $bookRow['Title'];
$author = $bookRow['Author1LN'].$bookRow['Author1FN'].$bookRow['Author1MI'];
$callnum1 = $bookRow['CallNum1'];
$callnum2 = $bookRow['CallNum2'];
$subjectid = $bookRow['SubjectID'];


        
        
$rowadd++;
$count = $rowadd;
        if($rowadd != $totalrow){
            $count--;
            echo "
            {
                \"MemberID\":\"$memberID\",
                \"Name\":\"$memberName\",
                \"AcessionNo\":\"$acessionno\",
                \"Copies\":\"$copies\",
                \"Title\":\"$booktitle\",
                \"Author\":\"$author\",
                \"Purpose\":\"$porpose\",
                \"DateBorrowed\":\"$dateborrowed\",
                \"DueDate\":\"$duedate\",
                \"TimeBorrowed\":\"$timeborrowed\",
                \"DueTime\":\"$duetime\",
                \"Remarks\":\"$remarks\",
                \"CallNum1\":\"$callnum1\",
                \"CallNum2\":\"$callnum2\",
                \"SubjectID\":\"$subjectid\",
                \"Location\":\"$location\",
                \"Encoder\":\"$encoder\",
                \"Type\":\"$type\"
            },
            ";
            
        }else{
            $count--;
            echo "
            {
                \"MemberID\":\"$memberID\",
                \"Name\":\"$memberName\",
                \"AcessionNo\":\"$acessionno\",
                \"Copies\":\"$copies\",
                \"Title\":\"$booktitle\",
                \"Author\":\"$author\",
                \"Purpose\":\"$porpose\",
                \"DateBorrowed\":\"$dateborrowed\",
                \"DueDate\":\"$duedate\",
                \"TimeBorrowed\":\"$timeborrowed\",
                \"DueTime\":\"$duetime\",
                \"Remarks\":\"$remarks\",
                \"CallNum1\":\"$callnum1\",
                \"CallNum2\":\"$callnum2\",
                \"SubjectID\":\"$subjectid\",
                \"Location\":\"$location\",
                \"Encoder\":\"$encoder\",
                \"Type\":\"$type\"
            }
            ";
            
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
