<?php
session_start();
include 'connection.php';
if (isset($_SESSION["loggedin"])) {
} else {
    header('Location: /signin.php');
    exit;
}
if ($_SERVER["REQUEST_METHOD"]) {
    $selectedItems = $_POST["id"];
    // Here you can perform the deletion logic based on the selected items
    // For this example, let's just print the item IDs that would be deleted
    $sql = "UPDATE members SET Deleted = 1 WHERE id = $selectedItems";
      if ($conn->query($sql) === TRUE) {
        echo "Items dropped!";
      } else {
        echo "ERROR";
      }
}

?>