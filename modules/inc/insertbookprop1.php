<?php
include 'connection.php';
session_start();
if (isset($_SESSION["loggedin"])) {
} else {
    header('Location: /signin.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Initialize an array to store the names of empty fields
   
        $sql = "INSERT INTO `books accession` (ItemNo, AccessionNo, Copies, `Location`, BookLocation, Source, Donor, SubClass1, SubClass2, SubClass3, SubClass4, Replacedfor, Remarks, `MR Page`, `Status`, Encoder, IDNo, Deleted) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        // Bind the values to the statement
        $stmt = $conn->prepare($sql);

        $bookid = $_POST["bookid"];
        $itemno = $_POST["itemno"];
        $accessionno = $_POST["accessionno"];
        $copies = $_POST["copies"];
        $location = $_POST["location"];
        $booklocation = $_POST["booklocation"];
        $source = $_POST["source"];
        $donor = $_POST["donor"];
        $subclass1 = $_POST["subclass1"];
        $subclass2 = $_POST["subclass2"];
        $subclass3 = $_POST["subclass3"];
        $subclass4 = $_POST["subclass4"];
        $replacedFor = $_POST["replacefor"];
        $remarks = $_POST["remarks"];
        $mrpage = $_POST["mrpage"];
        $status = $_POST["status"];
        $idno = $_POST["idno"];
        $encoder = $_POST["encoder"];
        $deleted = 0;

        // Bind the parameters
        $stmt->bind_param("sissssssssssssssss", $itemno, $accessionno, $copies, $location, $booklocation, $source, $donor, $subclass1, $subclass2, $subclass3, $subclass4, $replacedFor, $remarks, $mrpage, $status, $encoder, $idno, $deleted);

        // Execute the statement
        if ($stmt->execute()) {

      
$newValue = $accessionno;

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

        } else {
            echo "Error inserting data: " . $stmt->error;
        }
    
} else {
    echo "Invalid request method.";
}
?>
