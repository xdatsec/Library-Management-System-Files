<?php
include 'connection.php';
session_start();
if (isset($_SESSION["loggedin"])) {
  } else {
      header('Location: /signin.php');
      exit;
  }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the POST data
    $itemno = $_POST["itemno"];
    $courseid = $_POST["courseid"];
    $cpyear = $_POST["cpyear"];
    $daterecive = $_POST["daterecives"];
    $isbn = $_POST["isbn"];
    $editionnumber = $_POST["editionnumber"];
    $pprice = $_POST["pprice"];
    $supplier = $_POST["supplier"];
    $recomend = $_POST["recomend"];
    $bpages = $_POST["bpages"];
    $encoder = $_POST["encoder"];
    $bookid = $_POST["bookid"];

    if($editionnumber == ""){
        $editionnumber = 0;
    }else{
        $editionnumber = $_POST["editionnumber"]."nd Edition";
    }



    // Prepare the SQL statement with placeholders
    $sql = "INSERT INTO `books sub table` (BookID, ItemNo, CourseID , CopyrightYear, DateReceived, ISBNNumber, EditionNumber, PurchasePrice, Supplier, Recommendedby, BPages, Encoder, Deleted) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)";

    // Prepare the statement
    $stmt = $conn->prepare($sql);

    // Bind the parameters
    $stmt->bind_param("ssssssssssss",$bookid, $itemno, $courseid, $cpyear, $daterecive, $isbn, $editionnumber, $pprice, $supplier, $recomend, $bpages, $encoder);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Data inserted successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and the connection
    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
