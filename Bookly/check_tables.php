<?php
include 'config.php';
$result = mysqli_query($conn, "SHOW TABLES") or die('query failed');
while($row = mysqli_fetch_array($result)){
   echo $row[0] . "\n";
}
?>
