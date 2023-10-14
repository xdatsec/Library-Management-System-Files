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


  echo'
  {
    "data": [
      {
        "id":1,
        "img":7,
        "name":"Quail - Eggs,Fresh",
        "MemberID":173,
        "LastName":2,
        "FirstName":"$29.74",
        "MiddleName":"$29.74",
        "BooksBorrowed":"$29.74",
        "PhoneNo":"$29.74",
        "Course":"$29.74",
        "Year":"$29.74",
        "Type":"$29.74",
        "SchoolYearFrom":"$29.74",
        "SchoolYearTo":"$29.74",
        "BirthDate":"$29.74",
        "DateEnlist":"$29.74",
        "DatetoGrad":"$29.74",
        "CurBooksBorrowed":"$29.74",
        "Employment":"$29.74",
        "OfficeAddress":"$29.74",
        "HeadOfSchool":"$29.74",
        "ParentGuardian":"$29.74",
        "Remarks":"$29.74",
        "Borrowed":"$29.74",
        "Banned":"$29.74",
        "TranstoAlumni":"$29.74",
        "Encoder":"$29.74",
        "DateEncoded":"$s.74"
      }
      
       ]
  }';
header('Content-Type: application/json');

?>
