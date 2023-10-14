<?php
include 'connection.php';
session_start();
if (isset($_SESSION["loggedin"])) {
} else {
    header('Location: /signin.php');
    exit;
}

// Insert the new book record
$title2 = $_POST['title2'];
$lastname2 = $_POST['lastname2'];
$firstname2 = $_POST['firstname2'];
$middlename2 = $_POST['middlename2'];
$joint_lastname2 = $_POST['joint_lastname2'];
$joint_firstname2 = $_POST['joint_firstname2'];
$joint_middlename2 = $_POST['joint_middlename2'];
$joint_lastname22 = $_POST['joint_lastname22'];
$joint_firstname22 = $_POST['joint_firstname22'];
$joint_middlename22 = $_POST['joint_middlename22'];
$subject2 = $_POST['subject2'];
$publisher2 = $_POST['publisher2'];
$place_of_publication2 = $_POST['place_of_publication2'];
$booknumber2 = $_POST['booknumber2'];
$authornumber2 = $_POST['authornumber2'];
$encoder2 = $_POST['encoder2'];

$sql = "INSERT INTO books (Title, Author1LN, Author1FN, Author1MI, Author2LN, Author2FN, Author2MI, Author3LN, Author3FN, Author3MI, SubjectID, PublisherName, PlaceofPublication, CallNum1, CallNum2, Encoder, DateEncoded, Deleted) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 0)";

// Prepare the statement
$stmt = mysqli_prepare($conn, $sql);

// Bind the parameters to the statement
mysqli_stmt_bind_param($stmt, "ssssssssssssssss", $title2, $lastname2, $firstname2, $middlename2, $joint_lastname2, $joint_firstname2, $joint_middlename2, $joint_lastname22, $joint_firstname22, $joint_middlename22, $subject2, $publisher2, $place_of_publication2, $booknumber2, $authornumber2, $encoder2);

// Execute the statement
if (mysqli_stmt_execute($stmt)) {
  echo 'New book record created successfully';
} else {
  echo 'Error: ' . mysqli_stmt_error($stmt);
}

// Close the statement and the database connection
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>