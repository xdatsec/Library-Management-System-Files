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
$stmt = $conn->prepare("SELECT * FROM borrowed WHERE `Return` = 1");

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
        $id = $row['ID'];
        $porpose = $row['Purpose'];
        $dateborrowed = $row['DateBorrowed'];
        $duedate = $row['DueDate'];
        $timebrt = $row['TimeBorrowed'];
                // Create a DateTime object from the time string
$timebrtd = new DateTime($timebrt);

// Format the DateTime object as 12-hour time with AM/PM
$timeborrowed = $timebrtd->format("h:i A");
        $dtm = $row['DueTime'];

                        // Create a DateTime object from the time string
$dtmd = new DateTime($dtm);

// Format the DateTime object as 12-hour time with AM/PM
$duetime = $dtmd->format("h:i A");
        $remarks = $row['Remarks'];
        $encoder = $row['Encoder'];
        $timert = $row['TimeReturned'];
        // Create a DateTime object from the time string
$dateTime = new DateTime($timert);

// Format the DateTime object as 12-hour time with AM/PM
$timereturned = $dateTime->format("h:i A");

        $datereturned = $row['DateReturned'];
        $type = $row['Type'];

        $returnedStmt = $conn->prepare("SELECT * FROM `returned` WHERE id = ?");
$returnedStmt->bind_param("i", $id);
$returnedStmt->execute();
$returnedResult = $returnedStmt->get_result();
$returnedRow = $returnedResult->fetch_assoc();
$fine = $returnedRow['Fine'];
$paid = $returnedRow['Paid'];



// Note: I've changed the variable names to reflect the new table name and column names
    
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


        
        /*

             <th> MemberID </th>
                          <th> Name </th>
                          <th> Acession No</th>
                          <th> Copies</th>
                          <th>Title </th>
                          <th>CallNum1</th>
                          <th>CallNum2</th>
                          <th>Author</th>
                          <th>Subject</th>
                          <th>Location</th>
                          <th>Date Borrowed</th>
                          <th>Due Date</th>
                          <th>Date Returned</th>
                          <th>Time Borrowed</th>
                          <th>Due Time</th>
                          <th>Time Returned</th>
                          <th>Porpose</th>
                          <th>Books Fine</th>
                          <th>Paid</th>
follow tis
                          */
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
                \"CallNum1\":\"$callnum1\",
                \"CallNum2\":\"$callnum2\",
                \"Author\":\"$author\",
                \"SubjectID\":\"$subjectid\",
                \"Location\":\"$location\",
                \"DateBorrowed\":\"$dateborrowed\",
                \"DueDate\":\"$duedate\",
                \"DateReturned\":\"$datereturned\",
                \"TimeBorrowed\":\"$timeborrowed\",
                \"DueTime\":\"$duetime\",
                \"TimeReturned\":\"$timereturned\",
                \"Purpose\":\"$porpose\",
                \"Fine\":\"$fine\",
                \"Paid\":\"$paid\"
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
                \"CallNum1\":\"$callnum1\",
                \"CallNum2\":\"$callnum2\",
                \"Author\":\"$author\",
                \"SubjectID\":\"$subjectid\",
                \"Location\":\"$location\",
                \"DateBorrowed\":\"$dateborrowed\",
                \"DueDate\":\"$duedate\",
                \"DateReturned\":\"$datereturned\",
                \"TimeBorrowed\":\"$timeborrowed\",
                \"DueTime\":\"$duetime\",
                \"TimeReturned\":\"$timereturned\",
                \"Purpose\":\"$porpose\",
                \"Fine\":\"$fine\",
                \"Paid\":\"$paid\"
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
