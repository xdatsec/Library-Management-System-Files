<?php
include 'connection.php';
session_start();
if (isset($_SESSION["loggedin"])) {
  } else {
      header('Location: /signin.php');
      exit;
  }


if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $staffname = $_SESSION["username"];
    $memberid = $_POST['memberid'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $middleName = $_POST['middleName'].".";
    $address = $_POST['address'];
    $phonenum = $_POST['phonenum'];
    $type = $_POST['type'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $section = $_POST['section'];
    $banned = $_POST['banned'];
    $remarks = $_POST['remarks'];
    $schoolyearfrom = $_POST['schoolyearfrom'];
    $schoolyearto = $_POST['schoolyearto'];
    $books_borrowed = $_POST['books_borrowed'];
    $birthdate = $_POST['birthdate'];
    $dateenlist = $_POST['dateenlist'];
    $dategraduate = $_POST['dategraduate'];
    $parent_guardian = $_POST['parent_guardian'];
    $school_officeswe = $_POST['school_officeswe'];
    $office_address = $_POST['office_address'];
    $head_school = $_POST['head_school'];



// Prepare the SELECT statement
$stmt2 = $conn->prepare("SELECT MemberID FROM members WHERE LastName = ? AND FirstName = ? AND MiddleName = ? AND Deleted = 0");

$stmt2->bind_param("sss", $lastName, $firstName, $middleName);

// Execute the statement
$stmt2->execute();

// Get the result
$result = $stmt2->get_result();

// Check if any rows are returned
if ($result->num_rows > 0) {
    echo "The First Name , Last Name and MiddleName for this user already exist.";
    exit;
} else {
    $stmt3 = $conn->prepare("SELECT LastName, FirstName, MiddleName FROM members WHERE MemberID = ? AND Deleted = 0");
$stmt3->bind_param("s", $memberid);

// Execute the statement
$stmt3->execute();

// Get the result
$result = $stmt3->get_result();

// Check if any rows are returned
if ($result->num_rows > 0) {
    echo "This Member ID already used";
    exit;
} else {
 
}
}


    $stmt = $conn->prepare("INSERT INTO members (MemberID, LastName, FirstName, MiddleName, Address, BooksBorrowed, PhoneNo, CourseID, YearSectionID, YearID, SectionID, TypeId, SchoolYearFrom, SchoolYearTo, BirthDate, DateEnlist, DatetoGrad, CurBooksBorrowed, Employment, OfficeAddress, HeadOfSchool, `ParentGuardian`, Remarks, Borrowed, Banned, TranstoAlumni, Deleted, Encoder, DateEncoded) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, ?, ?, ?, ?, ?, 0, 0, ?, NOW())");

    $stmt->bind_param("sssssiiiiiissssssssssiis", $memberid, $lastName, $firstName, $middleName, $address, $books_borrowed, $phonenum, $course, $year, $section, $type, $schoolyearfrom, $schoolyearto, $birthdate, $dateenlist, $dategraduate, $school_officeswe, $office_address, $head_school, $parent_guardian, $remarks, $books_borrowed, $banned, $staffname);
// E
if ($stmt->execute()) {
    $id = $conn->insert_id;

    $changes = "Added as a Member";
    $stmt5 = $conn->prepare("INSERT INTO member_history(changes,id,MemberID, LastName, FirstName, MiddleName, Address, BooksBorrowed, PhoneNo, CourseID, YearID, SectionID, TypeId, SchoolYearFrom, SchoolYearTo, BirthDate, DateEnlist, DatetoGrad, Employment, OfficeAddress, HeadOfSchool, `ParentGuardian`, Remarks, Borrowed, Banned, Encoder, DateEncoded) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    
    $stmt5->bind_param("sisssssiiiiiisssssssssssss", $changes,$id, $memberid, $lastName, $firstName, $middleName, $address, $books_borrowed, $phonenum, $course, $year, $section, $type, $schoolyearfrom, $schoolyearto, $birthdate, $dateenlist, $dategraduate, $school_officeswe, $office_address, $head_school, $parent_guardian, $remarks, $books_borrowed, $banned, $staffname);
    
    // Execute the statement
    if ($stmt5->execute()) {

    echo "ok";
    } else {
        echo "Error inserting record: " . $stmt5->error;
    }

} else {
    echo "Error inserting record: " . $stmt->error;
}


}





?>