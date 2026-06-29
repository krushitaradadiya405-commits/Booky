<?php
include('config.php');
$query = "SELECT * FROM products LIMIT 6";
$result = mysqli_query($conn, $query);
if(!$result){
    echo 'Error: ' . mysqli_error($conn);
} else {
    echo 'Success';
}
?>
