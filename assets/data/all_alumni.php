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
$stmt = $conn->prepare("SELECT * FROM members WHERE TypeId = 5 OR TranstoAlumni=1  AND Deleted = 0");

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

if($row['CourseID'] == 0){
    $coursename = 'N/A';
}else{
$getcourse = $conn->prepare("SELECT * FROM course WHERE CourseID = ?");

// Bind the parameter to the statement
$getcourse->bind_param("i", $row['CourseID']);

// Execute the statement
$getcourse->execute();
$courseresult = $getcourse->get_result();

// Check if any rows are returned
if ($courseresult->num_rows > 0) {
    // Loop through the rows and output the data
    while ($courserow = $courseresult->fetch_assoc()) {
        $coursename = $courserow['Course'];
    }
} else {
    $coursename = 'N/A';
}
$getcourse->close();
}

if($row['YearID'] == 0){
    $yearname = 'N/A';
}else{
$getsyear = $conn->prepare("SELECT * FROM year WHERE YearID = ?");

// Bind the parameter to the statement
$getsyear->bind_param("i", $row['YearID']);

// Execute the statement
$getsyear->execute();
$yearresult = $getsyear->get_result();

// Check if any rows are returned
if ($yearresult->num_rows > 0) {
    // Loop through the rows and output the data
    while ($yearrow = $yearresult->fetch_assoc()) {
        $yearname = $yearrow['Year'];
    }
} else {
    $yearname = 'N/A';
}
$getsyear->close();
}

if($row['SectionID'] == 0){
    $sectionname = 'N/A';
}else{
$getsection = $conn->prepare("SELECT * FROM section2 WHERE SectionID = ?");

// Bind the parameter to the statement
$getsection->bind_param("i", $row['SectionID']);

// Execute the statement
$getsection->execute();
$sectionresult = $getsection->get_result();

// Check if any rows are returned
if ($sectionresult->num_rows > 0) {
    
    // Loop through the rows and output the data
    while ($sectionrow = $sectionresult->fetch_assoc()) {
        $sectionname = $sectionrow['Section'];
    }
} else {
    $sectionname = 'N/A';
}
$getsection->close();
}

if($row['TypeId'] == 0){
    $typename = 'N/A';
}else{
$gettype = $conn->prepare("SELECT * FROM type WHERE TypeId = ?");

// Bind the parameter to the statement
$gettype->bind_param("i", $row['TypeId']);

// Execute the statement
$gettype->execute();
$typeresult = $gettype->get_result();

// Check if any rows are returned
if ($typeresult->num_rows > 0) {
    // Loop through the rows and output the data
    while ($typerow = $typeresult->fetch_assoc()) {
        $typename = $typerow['Type'];
    }
} else {
    $typename = 'N/A';
}
$gettype->close();
}
$rowadd++;
$text = preg_replace('/\s+/', '', $row['Remarks']);
$remarks = "";
$maxLength = 10;
if (mb_strlen($text) > $maxLength) {
    $remarks =  mb_substr($text, 0, $maxLength) . '...';
}else{
    $remarks = $text;
}
        if($rowadd != $totalrow){
        
            echo'
            {
              "id":'.$row['id'].',
              "img":7,
              "name":"'.$row['FirstName'].' '.$row['LastName'].' '.$row['MiddleName'].'",
              "MemberID":"'.$row['MemberID'].'",
              "LastName":"'.$row['LastName'].'",
              "FirstName":"'.$row['FirstName'].'",
              "MiddleName":"'.$row['MiddleName'].'",
              "Address":"'.$row['Address'].'",
              "BooksBorrowed":"'.$row['BooksBorrowed'].'",
              "PhoneNo":"'.$row['PhoneNo'].'",
              "Course":"'.$coursename.'",
              "Year":"'.$yearname.'",
              "Type":"'.$typename.'",
              "SchoolYearFrom":"'.$row['SchoolYearFrom'].'",
              "SchoolYearTo":"'.$row['SchoolYearTo'].'",
              "BirthDate":"'.$row['BirthDate'].'",
              "DateEnlist":"'.$row['DateEnlist'].'",
              "DatetoGrad":"'.$row['DatetoGrad'].'",
              "CurBooksBorrowed":"'.$row['CurBooksBorrowed'].'",
              "Employment":"'.$row['Employment'].'",
              "OfficeAddress":"'.$row['OfficeAddress'].'",
              "HeadOfSchool":"'.$row['HeadOfSchool'].'",
              "ParentGuardian":"'.$row['ParentGuardian'].'",
              "Remarks":"'.$remarks.'",
              "Borrowed":"'.$row['Borrowed'].'",
              "Banned":"'.$row['Banned'].'",
              "TranstoAlumni":"'.$row['TranstoAlumni'].'",
              "Encoder":"'.$row['Encoder'].'",
              "DateEncoded":"'.$row['DateEncoded'].'"
            },
            
           ';
        }else{
            echo'
            {
              "id":'.$row['id'].',
              "img":7,
              "name":"'.$row['FirstName'].' '.$row['LastName'].' '.$row['MiddleName'].'",
              "MemberID":"'.$row['MemberID'].'",
              "LastName":"'.$row['LastName'].'",
              "FirstName":"'.$row['FirstName'].'",
              "MiddleName":"'.$row['MiddleName'].'",
              "Address":"'.$row['Address'].'",
              "BooksBorrowed":"'.$row['BooksBorrowed'].'",
              "PhoneNo":"'.$row['PhoneNo'].'",
              "Course":"'.$coursename.'",
              "Year":"'.$yearname.'",
              "Type":"'.$typename.'",
              "SchoolYearFrom":"'.$row['SchoolYearFrom'].'",
              "SchoolYearTo":"'.$row['SchoolYearTo'].'",
              "BirthDate":"'.$row['BirthDate'].'",
              "DateEnlist":"'.$row['DateEnlist'].'",
              "DatetoGrad":"'.$row['DatetoGrad'].'",
              "CurBooksBorrowed":"'.$row['CurBooksBorrowed'].'",
              "Employment":"'.$row['Employment'].'",
              "OfficeAddress":"'.$row['OfficeAddress'].'",
              "HeadOfSchool":"'.$row['HeadOfSchool'].'",
              "ParentGuardian":"'.$row['ParentGuardian'].'",
              "Remarks":"'.$remarks.'",
              "Borrowed":"'.$row['Borrowed'].'",
              "Banned":"'.$row['Banned'].'",
              "TranstoAlumni":"'.$row['TranstoAlumni'].'",
              "Encoder":"'.$row['Encoder'].'",
              "DateEncoded":"'.$row['DateEncoded'].'"
            }
            
           ';
        }
       
    
      
    }
    echo ']
}';

} else {
    echo'[{"data":[]}]

    ';
    exit;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
