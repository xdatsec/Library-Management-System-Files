<?php

session_start();
if (isset($_SESSION["loggedin"])) {
  } else {
      header('Location: /signin.php');
      exit;
  }

include 'connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $memberID = $_POST['memberID'];
    $accessionno = '';
    $returns ='';
    $copies = '';
    $location = '';
    $bookTitle = '';
    $bookAuthor = '';
    $bookCallNum1 = '';
    $bookCallNum2 = '';
    $bookSubject = '';
    $dateborrowed = '';
    $duedate = '';
    $duetime = '';
    $datereturned = '';
    $timeborrowed = ''; 
    $timereturned = '';
    $fineAmount = 0;
    $porpose = '';
    $accid = '';
    $paid = '';

$borrowedSql = "SELECT * FROM borrowed WHERE MemberID = ?   AND `Return` = 0";
$borrowedStmt = $conn->prepare($borrowedSql);
$borrowedStmt->bind_param('i', $memberID);
$borrowedStmt->execute();
$borrowedResult = $borrowedStmt->get_result();

// Check if there are any borrowed books
if ($borrowedResult->num_rows > 0) {
    // Initialize an empty array to store the book data
    $books = array();

    // Loop through each borrowed book
    while ($borrowedRow = $borrowedResult->fetch_assoc()) {
        $fineAmount = 0;
        $returns = $borrowedRow['Return'];
$currentDate = new DateTime();
$dueDateStr = $borrowedRow['DueDate']; // Due date in string format

// Create a DateTime object for the due date
$dueDate = new DateTime($dueDateStr);

// Check if the due date is in the past (overdue)
if ($currentDate > $dueDate) {
    $daysOverdue = $currentDate->diff($dueDate)->days;
    $fineAmount = $daysOverdue * 1; // Fine rate is 1 pesos per day
}else{
    $fineAmount = 0;
} 
$accid = $borrowedRow['AccID'];

$dateborrowed = $borrowedRow['DateBorrowed'];
$duedate = $borrowedRow['DueDate'];
$duetime = $borrowedRow['DueTime'];
$datereturned = $borrowedRow['DateReturned'];
$timeborrowed = $borrowedRow['TimeBorrowed'];
$timereturned = $borrowedRow['TimeReturned'];
$porpose = $borrowedRow['Purpose'];
$id = $borrowedRow['ID'];



        $accessionSql = "SELECT * FROM `books accession` WHERE AccID = ?";
        $accessionStmt = $conn->prepare($accessionSql);
        $accessionStmt->bind_param('i', $borrowedRow['AccID']);
        $accessionStmt->execute();
        $accessionResult = $accessionStmt->get_result();

        // Check if there's a result and fetch the book data
        if ($accessionResult) {
            $accessionRow = $accessionResult->fetch_assoc();
            $accessionno = $accessionRow['AccessionNo'];
            $copies = $accessionRow['Copies'];
            $location = $accessionRow['Location'];

            
            $subTableSql = "SELECT BookID FROM `books sub table` WHERE IDNo = ?";
            $subTableStmt = $conn->prepare($subTableSql);
            $subTableStmt->bind_param('i', $accessionRow['IDNo']);
            $subTableStmt->execute();
            $subTableResult = $subTableStmt->get_result();
            $subTableRow = $subTableResult->fetch_assoc();
            $bookID = $subTableRow['BookID'];
            

            // Select the book data from the `books` table
            $bookSql = "SELECT * FROM `books` WHERE BookID = ?";
            $bookStmt = $conn->prepare($bookSql);
            $bookStmt->bind_param('i', $bookID);
            $bookStmt->execute();
            $bookResult = $bookStmt->get_result();
            $bookRow = $bookResult->fetch_assoc();
            
            $bookTitle = $bookRow['Title'];
            $bookAuthor = $bookRow['Author1FN'] . ' ' . $bookRow['Author1LN'];
            $bookCallNum1 = $bookRow['CallNum1'];
            $bookCallNum2 = $bookRow['CallNum2'];
            $bookSubjectID = $bookRow['SubjectID'];

    // Select the subject data from the `subject` table
$subjectSql = "SELECT * FROM `subject` WHERE SubjectID = ?";
$subjectStmt = $conn->prepare($subjectSql);
$subjectStmt->bind_param('i', $bookSubjectID);
$subjectStmt->execute();
$subjectResult = $subjectStmt->get_result();

// Check if there are any rows returned
if ($subjectResult->num_rows > 0) {
  $subjectRow = $subjectResult->fetch_assoc();
  $bookSubject = $subjectRow['Subject'];
} else {
  $bookSubject = 'N/A';
}

            $returnedSql = "SELECT * FROM returned WHERE id  = ?";
$returnedStmt = $conn->prepare($returnedSql);
$returnedStmt->bind_param('i', $id);
$returnedStmt->execute();
$returnedResult = $returnedStmt->get_result();

// Check if there are any returned books
if ($returnedResult->num_rows > 0) {
   $returnrow = $returnedResult->fetch_assoc();
   $paid = $returnrow['Paid'];
}



            // Add the book data to the array
            $books[] = array(
                'Return' => $returns,
                'Fine' => $fineAmount,
                'AccessionNo' => $accessionno,
                'Copies' => $copies,
                'Title' => $bookTitle,
                'CallNum1' => $bookCallNum1,
                'CallNum2' => $bookCallNum2,
                'Author' => $bookAuthor,
                'Subject' => $bookSubject,
                'Location' => $location,
                'DateBorrowed' => $dateborrowed,
                'DueDate' => $duedate,
                'DateReturned' => $datereturned,
                'TimeBorrowed' => $timeborrowed,
                'DueTime' => $duetime,
                'TimeReturned' => $timereturned,
                'Purpose' => $porpose,
                'AccID' => $accid,
                'id' => $id,
                'Paid' => $paid

            );

            // Prepare the SQL statement
$updateStmt = $conn->prepare("UPDATE returned SET Fine = ? WHERE AccID = ? AND id = ?");

// Bind the parameters to the placeholders
$updateStmt->bind_param("iii", $fineAmount, $accid, $id);

// Execute the prepared statement
if ($updateStmt->execute()) {
  
} else {
  echo "Error updating record: " . $updateStmt->error;
}

$updateStmt->close();
        }

        
    }
    
    // Encode the book data as JSON
    $json = json_encode($books);

    // Do something with the JSON data
    echo $json;
} else {
    $data = array();
    $json = json_encode($data);
    
    // Send the JSON response
    header('Content-Type: application/json');
    echo $json;
}
    $conn->close();
}






?>