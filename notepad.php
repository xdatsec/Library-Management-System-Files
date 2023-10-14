<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Previous and Next Example</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
  <?php
  // Step 1: Connect to MySQL database
  $servername = "localhost";
  $username = "root";
  $password = "";
  $dbname = "lib_sis";

  $conn = new mysqli($servername, $username, $password, $dbname);
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  // Step 2: Fetch data from the database
  $sql = "SELECT * FROM members";
  $result = $conn->query($sql);


  if ($result->num_rows > 0) {
    $items = array();
    while ($row = $result->fetch_assoc()) {
      $items[] = $row;
    }
    ?>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title"><?php echo $items[0]['title']; ?></h5>
        <p class="card-text"><?php echo $items[0]['description']; ?></p>
      </div>
    </div>

    <div class="mt-3">
      <button id="prevBtn" class="btn btn-primary mr-2">Previous</button>
      <button id="nextBtn" class="btn btn-primary">Next</button>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
      var items = <?php echo json_encode($items); ?>;
      var currentIndex = 0;

      function showItem(index) {
        var item = items[index];
        $('.card-title').text(item.MemberID);
        $('.card-text').text(item.FirstName);
      }

      $('#prevBtn').on('click', function() {
        if (currentIndex > 0) {
          currentIndex--;
          showItem(currentIndex);
        }
      });

      $('#nextBtn').on('click', function() {
        if (currentIndex < items.length - 1) {
          currentIndex++;
          showItem(currentIndex);
        }
      });

      // Show the first item on page load
      showItem(currentIndex);
    </script>
  <?php
  } else {
    echo "
";
  }

  // Close the database connection
  $conn->close();
  ?>
</div>

</body>
</html>
