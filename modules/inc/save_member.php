<?php
session_start();


include 'connection.php';
if (isset($_SESSION["loggedin"])) {
} else {
    header('Location: /signin.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $changes ="";
    $id = $_POST['id'];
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
    $set = false;



// Prepare the SELECT statement
$stmt2 = $conn->prepare("SELECT id FROM members WHERE MemberID = ? AND Deleted = 0");
$stmt2->bind_param("s", $memberid);

// Execute the statement
$stmt2->execute();

// Get the result
$result = $stmt2->get_result();

// Check if any rows are returned
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['id'] != $id) {
        echo "Member ID already exists.";
        exit;
    }
} else {
    $stmt3 = $conn->prepare("SELECT id FROM members WHERE LastName = ? AND FirstName = ? AND MiddleName = ? AND Deleted = 0");
    $stmt3->bind_param("sss", $lastName, $firstName, $middleName);

    // Execute the statement
    $stmt3->execute();

    // Get the result
    $result45 = $stmt3->get_result();

    // Check if any rows are returned
    if ($result45->num_rows > 0) {
        $getname = $result45->fetch_assoc();
        if($getname['id'] != $id){
            echo "This Member Already Exists.";
            exit;
        }

    } else {
        // continue with the update statement
    }
}
// Prepare the SELECT statement
$stmt4 = $conn->prepare("SELECT * FROM members WHERE id = ? AND Deleted = 0");

// Bind the parameters to the statement
$stmt4->bind_param("i", $id);

// Execute the statement
$stmt4->execute();

// Get the result
$checkhq = $stmt4->get_result();

// Check if any rows are returned
if ($checkhq->num_rows > 0) {

    // Loop through the rows and output the data
    while ($rowhq = $checkhq->fetch_assoc()) {
        
       if($memberid != $rowhq['MemberID'] ){
        if($set == false){
            $changes .= "Changes Made\n";
            $changes .= "Member ID: " . $rowhq['MemberID'] . " to " . $memberid . "\n";
            $set = true;
        }else{
            $changes .= "Member ID: " . $rowhq['MemberID'] . " to " . $memberid . "\n";
        }


       }
         if($firstName != $rowhq['FirstName'] ){
            if($set == false){
                $changes .= "Changes Made\n";
                $set = true;
          $changes .= "First Name: " . $rowhq['FirstName'] . " to " . $firstName . "\n";
            }else{
                $changes .= "First Name: " . $rowhq['FirstName'] . " to " . $firstName . "\n";
            }
         }

            if($lastName != $rowhq['LastName'] ){
   
            if($set == false){
                $changes .= "Changes Made\n";
                $changes .= "Last Name: " . $rowhq['LastName'] . " to " . $lastName . "\n";
                $set = true;
            }else{
                $changes .= "Last Name: " . $rowhq['LastName'] . " to " . $lastName . "\n";
            }
        }

            if($middleName != $rowhq['MiddleName'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Middle Name: " . $rowhq['MiddleName'] . " to " . $middleName . "\n";
                    $set = true;
                }else{
                    $changes .= "Middle Name: " . $rowhq['MiddleName'] . " to " . $middleName . "\n";
                }


            }

            if($address != $rowhq['Address'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Address: " . $rowhq['Address'] . " to " . $address . "\n";
                    $set = true;
                }else{
                    $changes .= "Address: " . $rowhq['Address'] . " to " . $address . "\n";
                }


            }

            if($phonenum != $rowhq['PhoneNo'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Phone Number: " . $rowhq['PhoneNo'] . " to " . $phonenum . "\n";
                    $set = true;
                }else{
                    $changes .= "Phone Number: " . $rowhq['PhoneNo'] . " to " . $phonenum . "\n";
                }

            }

            if($type != $rowhq['TypeId'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Type: " . $rowhq['TypeId'] . " to " . $type . "\n";
                    $set = true;

                }else{
                    $changes .= "Type: " . $rowhq['TypeId'] . " to " . $type . "\n";
                }
            }

            if($course != $rowhq['CourseID'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Course: " . $rowhq['CourseID'] . " to " . $course . "\n";
                    $set = true;

                }else{
                    $changes .= "Course: " . $rowhq['CourseID'] . " to " . $course . "\n";
                }

            }

            if($year != $rowhq['YearID'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Year: " . $rowhq['YearID'] . " to " . $year . "\n";
                    $set = true;
                }else{
                    $changes .= "Year: " . $rowhq['YearID'] . " to " . $year . "\n";
                }

        
            }

            if($section != $rowhq['SectionID'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Section: " . $rowhq['SectionID'] . " to " . $section . "\n";
                    $set = true;
                }else{
                    $changes .= "Section: " . $rowhq['SectionID'] . " to " . $section . "\n";
                }
        
            }

            if($banned != $rowhq['Banned'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Banned: " . $rowhq['Banned'] . " to " . $banned . "\n";
                    $set = true;
                }else{
                    $changes .= "Banned: " . $rowhq['Banned'] . " to " . $banned . "\n";
                }

            }

            if($remarks != $rowhq['Remarks'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Remarks: " . $rowhq['Remarks'] . " to " . $remarks . "\n";
                    $set = true;
                }else{
                    $changes .= "Remarks: " . $rowhq['Remarks'] . " to " . $remarks . "\n";
                }

       
            }

            if($schoolyearfrom != $rowhq['SchoolYearFrom'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "School Year From: " . $rowhq['SchoolYearFrom'] . " to " . $schoolyearfrom . "\n";
                    $set = true;
                }else{
                    $changes .= "School Year From: " . $rowhq['SchoolYearFrom'] . " to " . $schoolyearfrom . "\n";
                }


            }

            if($schoolyearto != $rowhq['SchoolYearTo'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "School Year To: " . $rowhq['SchoolYearTo'] . " to " . $schoolyearto . "\n";
                    $set = true;
                }else{
                    $changes .= "School Year To: " . $rowhq['SchoolYearTo'] . " to " . $schoolyearto . "\n";
                }
 
            }

            if($books_borrowed != $rowhq['BooksBorrowed'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Books Borrowed: " . $rowhq['BooksBorrowed'] . " to " . $books_borrowed . "\n";
                    $set = true;
                }else{
                    $changes .= "Books Borrowed: " . $rowhq['BooksBorrowed'] . " to " . $books_borrowed . "\n";
                }

            }

            if($birthdate != $rowhq['BirthDate'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Birth Date: " . $rowhq['BirthDate'] . " to " . $birthdate . "\n";
                    $set = true;
                }else{
                    $changes .= "Birth Date: " . $rowhq['BirthDate'] . " to " . $birthdate . "\n";
                }

 
            }

            if($dateenlist != $rowhq['DateEnlist'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Date Enlist: " . $rowhq['DateEnlist'] . " to " . $dateenlist . "\n";
                    $set = true;
                }else{
                    $changes .= "Date Enlist: " . $rowhq['DateEnlist'] . " to " . $dateenlist . "\n";
                }

            }

            if($dategraduate != $rowhq['DatetoGrad'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Date Graduate: " . $rowhq['DatetoGrad'] . " to " . $dategraduate . "\n";
                    $set = true;
                }else{
                    $changes .= "Date Graduate: " . $rowhq['DatetoGrad'] . " to " . $dategraduate . "\n";
                }


            }

            if($school_officeswe != $rowhq['Employment'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Employment: " . $rowhq['Employment'] . " to " . $school_officeswe . "\n";
                    $set = true;
                }
                else{
                    $changes .= "Employment: " . $rowhq['Employment'] . " to " . $school_officeswe . "\n";
                }

            }



            if($parent_guardian != $rowhq['ParentGuardian'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "ParentGuardian: " . $rowhq['ParentGuardian'] . " to " . $parent_guardian . "\n";
                    $set = true;
                }else{
                    $changes .= "ParentGuardian: " . $rowhq['ParentGuardian'] . " to " . $parent_guardian . "\n";
                }


            }

            if($office_address != $rowhq['OfficeAddress'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Office Address: " . $rowhq['OfficeAddress'] . " to " . $office_address . "\n";
                    $set = true;
                }else{
                    $changes .= "Office Address: " . $rowhq['OfficeAddress'] . " to " . $office_address . "\n";
                }

            }
            
            if($head_school != $rowhq['HeadOfSchool'] ){
                if($set == false){
                    $changes .= "Changes Made\n";
                    $changes .= "Head of School: " . $rowhq['HeadOfSchool'] . " to " . $head_school . "\n";
                $set = true;
                }else{
                    $changes .= "Head of School: " . $rowhq['HeadOfSchool'] . " to " . $head_school . "\n";
                }

            }


           

           

        


    }
}


if($changes != ""){
    $stmt5 = $conn->prepare("INSERT INTO member_history(changes,id,MemberID, LastName, FirstName, MiddleName, Address, BooksBorrowed, PhoneNo, CourseID, YearID, SectionID, TypeId, SchoolYearFrom, SchoolYearTo, BirthDate, DateEnlist, DatetoGrad, Employment, OfficeAddress, HeadOfSchool, ParentGuardian, Remarks, Borrowed, Banned, Encoder, DateEncoded) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    
    $stmt5->bind_param("sisssssiiiiiisssssssssssss", $changes,$id, $memberid, $lastName, $firstName, $middleName, $address, $books_borrowed, $phonenum, $course, $year, $section, $type, $schoolyearfrom, $schoolyearto, $birthdate, $dateenlist, $dategraduate, $school_officeswe, $office_address, $head_school, $parent_guardian, $remarks, $books_borrowed, $banned, $staffname);
    
    // Execute the statement
    if ($stmt5->execute()) {
        

$stmt = $conn->prepare("UPDATE members SET MemberID=?, LastName=?, FirstName=?, MiddleName=?, Address=?, BooksBorrowed=?, PhoneNo=?, CourseID=?, YearID=?, SectionID=?, TypeId=?, SchoolYearFrom=?, SchoolYearTo=?, BirthDate=?, DateEnlist=?, DatetoGrad=?, Employment=?, OfficeAddress=?, HeadOfSchool=?, ParentGuardian=?, Remarks=?, Borrowed=?, Banned=?, Encoder=?, DateEncoded=NOW() WHERE id=?");


$stmt->bind_param("sssssiiiiiisssssssssssisi",$memberid, $lastName, $firstName, $middleName, $address, $books_borrowed, $phonenum, $course, $year, $section, $type, $schoolyearfrom, $schoolyearto, $birthdate, $dateenlist, $dategraduate, $school_officeswe, $office_address, $head_school, $parent_guardian, $remarks, $books_borrowed, $banned, $staffname, $id);

// Execute the statement
if ($stmt->execute()) {
    echo "ok";
} else {
    echo "Error updating record: " . $stmt->error;
}


    } else {
        echo "Error inserting record: " . $stmt->error;
    }
}else{
    echo "ok";
    exit;
}







}





?>