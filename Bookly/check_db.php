<?php
include 'config.php';
$result = mysqli_query($conn, "DESCRIBE `products`") or die('query failed');
while($row = mysqli_fetch_assoc($result)){
   echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
