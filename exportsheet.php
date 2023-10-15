<?php
session_start();
if (isset($_SESSION["loggedin"])) {
    
} else {
    header('Location: /signin.php');
    exit;
}
$type = filter_input(INPUT_GET, 'type', FILTER_SANITIZE_NUMBER_INT);
if (!isset($type) && empty($type)) {
   header('Location: /members.php');
   exit;
} 


require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
// Load the template file
$templatePath = 'assets/data/template.xlsx';
$spreadsheet = IOFactory::load($templatePath);
$coursename ='';
$yearname='';
$typename='';
$sectionname='';



// Get the active worksheet
$worksheet = $spreadsheet->getActiveSheet();
include 'modules/inc/connection.php';
// Define the query
$query = "";
if($type == 0){
    $query = "SELECT * FROM members WHERE Deleted = 0";
}else if($type == 1){
    $query = "SELECT * FROM members WHERE Deleted = 0 AND TypeId = 1";
}else if($type == 2){
    $query = "SELECT * FROM members WHERE Deleted = 0 AND TypeId = 2";
}else if($type == 3){
    $query = "SELECT * FROM members WHERE Deleted = 0 AND TypeId = 3";
}else if($type == 4){
    $query = "SELECT * FROM members WHERE Deleted = 0 AND TypeId = 4";
}else if($type == 5){
    $query = "SELECT * FROM members WHERE Deleted = 0 AND TranstoAlumni = 1 OR TypeId = 5 ";
}else if($type == 6){
    $query = "SELECT * FROM members WHERE Deleted = 0 AND TypeId = 6";
}else if($type == 7){
    $query = "SELECT * FROM members WHERE Deleted = 0 AND TypeId = 7";
}else{
    header('Location: /');
}
$start = 2;
// Execute the query
$result = mysqli_query($conn, $query);
// Fetch the results
if (mysqli_num_rows($result) > 0) {
while ($row = mysqli_fetch_assoc($result)) {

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
   
    $start++;
    if($type == 0){
        $worksheet->setCellValue('F1', 'ALL DATA');
    }else if($type == 1){
        $worksheet->setCellValue('F1', 'STUDENTS');
    }else if($type == 2){
        $worksheet->setCellValue('F1', 'GRADUATES');
    }else if($type == 3){
        $worksheet->setCellValue('F1', 'FACULTY');
    }else if($type == 4){
        $worksheet->setCellValue('F1', 'STAFF');
    }else if($type == 5){
        $worksheet->setCellValue('F1', 'ALUMNI');
    }else if($type == 6){
        $worksheet->setCellValue('F1', 'TRANSFERED');
    }
    
    $worksheet->setCellValue('A'.$start, ''.$row['FirstName']);
    $worksheet->setCellValue('B'.$start, ''.$row['LastName']);
    $worksheet->setCellValue('C'.$start, ''.$row['MiddleName']);
    $worksheet->setCellValue('D'.$start, ''.$row['Address']);
    $worksheet->setCellValue('E'.$start, ''.$row['BooksBorrowed']);
    $worksheet->setCellValue('F'.$start, ''.$row['PhoneNo']);
    $worksheet->setCellValue('G'.$start, ''. $coursename);
    $worksheet->setCellValue('H'.$start, ''. $yearname);
    $worksheet->setCellValue('I'.$start, ''. $sectionname);
    $worksheet->setCellValue('J'.$start, ''. $typename);
    $worksheet->setCellValue('K'.$start, ''. $row['SchoolYearFrom']);
    $worksheet->setCellValue('L'.$start, ''.$row['SchoolYearTo']);
    $worksheet->setCellValue('M'.$start, ''.$row['BirthDate']);
    $worksheet->setCellValue('N'.$start, ''.$row['DateEnlist']);
    $worksheet->setCellValue('O'.$start, ''.$row['DatetoGrad']);
    $worksheet->setCellValue('P'.$start, ''.$row['Employment']);
    $worksheet->setCellValue('Q'.$start, ''.$row['OfficeAddress']);
    $worksheet->setCellValue('R'.$start, ''.$row['HeadOfSchool']);
    $worksheet->setCellValue('S'.$start, ''.$row['ParentGuardian']);
    $worksheet->setCellValue('T'.$start, ''.$row['DateEncoded']);
    $worksheet->getStyle('A'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('B'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('C'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('D'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('E'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('F'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('G'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('H'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('I'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('J'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('K'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('L'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('M'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('N'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('O'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('P'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('Q'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('R'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('S'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('T'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $worksheet->getStyle('U'.$start)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
}


$incname = '';
if($type == 0){
    $incname = 'All';
}else if($type == 1){
    $incname = 'Students';
}else if($type == 2){
    $incname = 'Graduates';
}else if($type == 3){
    $incname = 'Faculty';
}else if($type == 4){
    $incname = 'Staff';
}else if($type == 5){
    $incname = 'Alumni';
}else if($type == 6){
    $incname = 'Transfered';
}
$filename = 'exported_'.$incname.'.xlsx';
$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save($filename);
$incname = '';
if($type == 0){
    $incname = 'All';
}else if($type == 1){
    $incname = 'Students';
}else if($type == 2){
    $incname = 'Graduates';
}else if($type == 3){
    $incname = 'Faculty';
}else if($type == 4){
    $incname = 'Staff';
}else if($type == 5){
    $incname = 'Alumni';
}else if($type == 6){
    $incname = 'Transfered';
}

$file = 'exported_'.$incname.'.xlsx';

// Set the headers
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
header('Content-Length: ' . filesize($file));

// Output the file contents
readfile($file);

$incname = '';
if($type == 0){
    $incname = 'All';
}else if($type == 1){
    $incname = 'Students';
}else if($type == 2){
    $incname = 'Graduates';
}else if($type == 3){
    $incname = 'Faculty';
}else if($type == 4){
    $incname = 'Staff';
}else if($type == 5){
    $incname = 'Alumni';
}else if($type == 6){
    $incname = 'Transfered';
}

$file = 'exported_'.$incname.'.xlsx';

if (file_exists($file)) {
    unlink($file);
} else {
}
}else{
    if($type == 0){
        ?>
        <script>
            alert("No data to be exported");
            window.location.href = "all_members.php";
        </script>
        <?php
    }else if($type == 1){
        ?>
        <script>
            alert("No data to be exported");
            window.location.href = "students.php";
        </script>
        <?php
    }else if($type == 2){
        ?>
        <script>
            alert("No data to be exported");
            window.location.href = "graduate_school.php";
        </script>
        <?php
    }else if($type == 3){
        ?>
        <script>
            alert("No data to be exported");
            window.location.href = "faculty.php";
        </script>
        <?php
    }else if($type == 4){
        ?>
        <script>
            alert("No data to be exported");
            window.location.href = "staff.php";
        </script>
        <?php
    }else if($type == 5){
        ?>
        <script>
            alert("No data to be exported");
            window.location.href = "alumni.php";
        </script>
        <?php
    }else if($type == 6){
        ?>
        <script>
            alert("No data to be exported");
            window.location.href = "transfered.php";
        </script>
        <?php
    }

  
}

// Free the result set
mysqli_free_result($result);

// Close the connection
mysqli_close($conn);






?>



