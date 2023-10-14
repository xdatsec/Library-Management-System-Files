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
$stmt = $conn->prepare("SELECT * FROM `books sub table` WHERE Deleted = 0 AND BookID = ?");
$stmt->bind_param("i", $ids);
$ids = $_GET['ids'];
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

        $rowadd++;
        if($rowadd != $totalrow){
            $price = $row['PurchasePrice'];
            $formattedPrice = '₱' . number_format($price, 2);

                echo'
                {
                  "IDNo":'.$row['IDNo'].',
                    "ItemNo":"'.$row['ItemNo'].'",
                    "CourseID":"'.$row['CourseID'].'",
                    "CopyRightYear":"'.$row['CopyrightYear'].'",
                    "DateReceived":"'.$row['DateReceived'].'",
                    "ISBNNumber":"'.$row['ISBNNumber'].'",
                    "EditionNumber":"'.$row['EditionNumber'].'",
                    "PurchasePrice":"'.$formattedPrice.'",
                    "Supplier":"'.$row['Supplier'].'",
                    "Recommendedby":"'.$row['Recommendedby'].'",
                    "BPages":"'.$row['BPages'].'",
                    "Encoder":"'.$row['Encoder'].'"
    
                },
                
               ';
            

           
        }else{
            $price = $row['PurchasePrice'];
            $formattedPrice = '₱' . number_format($price, 2);
            echo'
            {
                "IDNo":'.$row['IDNo'].',
                "ItemNo":"'.$row['ItemNo'].'",
                "CourseID":"'.$row['CourseID'].'",
                "CopyRightYear":"'.$row['CopyrightYear'].'",
                "DateReceived":"'.$row['DateReceived'].'",
                "ISBNNumber":"'.$row['ISBNNumber'].'",
                "EditionNumber":"'.$row['EditionNumber'].'",
                "PurchasePrice":"'.$formattedPrice.'",
                "Supplier":"'.$row['Supplier'].'",
                "Recommendedby":"'.$row['Recommendedby'].'",
                "BPages":"'.$row['BPages'].'",
                "Encoder":"'.$row['Encoder'].'"
            }
            
           ';
        }
       
    
      
    }
    echo ']
}';

} else {
    echo'[{"data":[]}]

    ';

}

// Close the statement and connection
$stmt->close();
$conn->close();
?>
