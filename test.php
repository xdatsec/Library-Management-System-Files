<?php
if (php_sapi_name() === 'cli') {
    echo "Hi i am AI, im here to UPDATE the Alumni Tab\n";
    echo "UPDATING ALUMNI TABLE\n";
} else {
    exit;
}

include __DIR__ . '/modules/inc/connection.php';
date_default_timezone_set('Asia/Manila');
$date = date('Y-m-d H:i:s');
$originalDate = substr($date, 0, 10);
// Prepare the SELECT statement
$sql = "SELECT * FROM members WHERE DatetoGrad LIKE ? AND Deleted = 0 AND TranstoAlumni = 0";
$stmt = $conn->prepare($sql);


$searchKeyword = $originalDate . '%';

$stmt->bind_param("s", $searchKeyword);

$stmt->execute();

// Get the result set
$result = $stmt->get_result();

if($result->num_rows > 0){
    while ($row = $result->fetch_assoc()) {

        //CHECK IF ALREADY EXIST
        $checkalumni = $conn->prepare("SELECT * FROM alumni WHERE LastName = ? AND FirstName = ? AND MiddleName = ? AND TypeId = ? AND Deleted = 0");
        $checkalumni->bind_param("sssi", $row['LastName'], $row['FirstName'], $row['MiddleName'], $row['TypeId']);
        $checkalumni->execute();
        $checkalumniresult = $checkalumni->get_result();
        //CHECK IF ALREADY EXIST
        if($checkalumniresult->num_rows > 0){
            $checkalumni->close();
            continue;
            echo "ALREADY EXIST: " . $row['LastName'] . " " . $row['FirstName'] . " " . $row['MiddleName'] . "\n Found Duplicate records  \n";
        }else{
            $insertalumni = $conn->prepare("INSERT INTO alumni (LastName, FirstName,MiddleName,TypeId ) VALUES (?, ?, ?, ?)");
            $insertalumni->bind_param("sssi", $row['LastName'], $row['FirstName'], $row['MiddleName'], $row['TypeId']);
            $insertalumni->execute();
            $insertalumni->close();
            $checkalumni->close();
            echo "INSERTED: " . $row['LastName'] . " " . $row['FirstName'] . " " . $row['MiddleName'] . " has been added to Alumni Table\n";
        }
   

        
       
       

    }
    echo 'DONE!';
}else{
    echo 'no data';
}


// Close the statement and the connection
$stmt->close();
$conn->close();
?>
