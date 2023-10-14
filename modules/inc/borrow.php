<?php
date_default_timezone_set('Asia/Manila');

session_start();

if (isset($_SESSION["loggedin"])) {
} else {
  header('Location: /signin.php');
  exit;
}

include 'connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $memberID = $_POST['memberID'];
  $purpose = $_POST['purpose'];
  $dateBorrowed = $_POST['dateBorrowed'];
  $timeBorrowed = $_POST['timeBorrowed'];
  $booked = $_POST['BookC'];





    // Prepare the SELECT statement
  $stmt = $conn->prepare("INSERT INTO borrowed (AccID, `Return`, MemberID, Purpose, DateBorrowed, TimeBorrowed,DueDate, DueTime, TimeReturned, Remarks, `Type`, Encoder) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssssssssss", $accID, $return, $memberID, $purpose, $dateBorrowed, $timeBorrowed, $dueDate,  $dueTime, $timeReturned, $remarks, $type, $encoder);

  // Set the values of the bind parameters
  $accID = $_POST['AccID'];

  $return = 0;
  $memberID = $_POST['memberID'];
  $purpose = $_POST['purpose'];
$dateStr = $_POST['dateBorrowed'];
  $dateTime = DateTime::createFromFormat('m/d/Y', $dateStr);
$dateBorrowed = $dateTime->format('Y-m-d H:i:s');

  $timeStr = $_POST['timeBorrowed'];

// Create a DateTime object with the given time
$dateTime = DateTime::createFromFormat('h:i:s A', $timeStr);

// Format the DateTime object in 24-hour format
$twentyFourHourTime = $dateTime->format('H:i:s');

$timeBorrowed = $dateBorrowed." ".$twentyFourHourTime;
$originalDateTime = $dateBorrowed; // Original date in the format 'YYYY-MM-DD'
$daysToAdd = 1; // Number of days to add

// Create a DateTime object for the original date and time
$dateTime = new DateTime($originalDateTime);

// Adjust the date by adding the specified number of days
$dateTime->modify("+$daysToAdd day");

// Format the adjusted date and time
$adjustedDateTime = $dateTime->format('Y-m-d H:i:s');


$dueTime = $timeBorrowed;
  $dueDate = $adjustedDateTime; // Replace with the correct value for your database
  $timeReturned = "0000-00-00 00:00:00";
  $remarks = "In";
  $type = "Books";
  $encoder = $_SESSION['username'];

  if ($stmt->execute()) {
    $insertid = $conn->insert_id;
    // Prepare the SQL statement for the first update
    $sql1 = "UPDATE members SET CurBooksBorrowed = ?, Borrowed = 1, BooksBorrowed = BooksBorrowed + 1 WHERE MemberID = ?";

    // Prepare the statement for the first update
    $stmt1 = $conn->prepare($sql1);

    // Bind the parameters for the first update
    $stmt1->bind_param("ii", $booked, $memberID);

    if ($stmt1->execute()) {
        // Prepare the SQL statement for the second update
        $sql2 = "UPDATE `books accession` SET Remarks = 'Out' WHERE AccID = ?";

        // Prepare the statement for the second update
        $stmt2 = $conn->prepare($sql2);

        // Bind the parameter for the second update
        $stmt2->bind_param("i", $accID);

        if ($stmt2->execute()) {
               // Now, select all the relevant data from the "borrowed" table
$selectStmt = $conn->prepare("SELECT * FROM borrowed WHERE AccID = ? AND MemberID = ? AND ID = ?");
$selectStmt->bind_param("iii", $accID, $memberID, $insertid);
$selectStmt->execute();
$result = $selectStmt->get_result();

// Free the memory associated with the previous result set
$selectStmt->free_result();

// Insert selected data into the "returned" table
while ($row = $result->fetch_assoc()) {
  // Insert selected data into the "returned" table with constant values
  $insertStmt = $conn->prepare("INSERT INTO returned (AccID, MemberID, Purpose, DateBorrowed, DueDate, DateReturned, TimeBorrowed, DueTime, TimeReturned, Paid, Type, Encoder,id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, 0, ?, ?)");

  // Bind the parameters for the insert statement
  $insertStmt->bind_param("iisssssssss", $row['AccID'], $row['MemberID'], $row['Purpose'], $row['DateBorrowed'], $row['DueDate'], $row['DateReturned'], $row['TimeBorrowed'], $row['DueTime'], $row['Type'], $encoder, $row['ID']);

  if ($insertStmt->execute()) {
    
  } else {
    echo "Error inserting data into 'returned' table: " . $insertStmt->error;
  }

  // Close the insert statement
  $insertStmt->close();
}
        } else {
            // The second update operation failed
            echo "Error in the second update: " . $stmt2->error;
        }
    } else {
        // The first update operation failed
        echo "Error in the first update: " . $stmt1->error;
    }
} else {
    // The initial execute operation failed
    echo "Error: " . $stmt->error;
}


  // Close the prepared statement and the database connection
  $stmt->close();
  $conn->close();
}
?>