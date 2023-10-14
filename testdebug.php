<?php
$originalString="sssDSD
SDSD
DSSD";


$newString = preg_replace('/\s+/', '', $originalString);
echo $newString;



?>
  <pre><?php echo htmlspecialchars($originalString); ?></pre>

  <pre><?php echo htmlspecialchars($newString); ?></pre>
