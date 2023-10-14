<?php
include "connection.php";
session_start();
if (isset($_SESSION["loggedin"])) {
} else {
    header('Location: /signin.php');
    exit;
}

$bookid = $_GET['bookid'];
$newValue = $_GET['newvalue'];

// Fetch the current AccessionNo values associated with the specified book ID
$sql = "SELECT AccessionNo FROM books WHERE BookID = $bookid";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $currentValues = $row['AccessionNo'];

    // Append the new value to the current values
    if ($currentValues) {
        $currentValues .= ", " . $newValue;
    } else {
        $currentValues = $newValue;
    }

    // Update the database with the modified values
    $updateSql = "UPDATE books SET AccessionNo = '$currentValues' WHERE BookID = $bookid";

    if ($conn->query($updateSql) === TRUE) {
        echo "Column updated successfully";
    } else {
        echo "Error updating column: " . $conn->error;
    }
} else {
    echo "No data found for the specified book ID.";
}

// Close the database connection
$conn->close();
?>
