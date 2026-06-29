<?php

include 'config.php';

if(isset($_GET['query'])){
   $search_query = mysqli_real_escape_string($conn, $_GET['query']);
   $suggestions = [];

   if(!empty($search_query)){
      $select_products = mysqli_query($conn, "SELECT name, image FROM `products` WHERE name LIKE '%{$search_query}%' LIMIT 8") or die('query failed');
      
      if(mysqli_num_rows($select_products) > 0){
         while($row = mysqli_fetch_assoc($select_products)){
            $suggestions[] = $row;
         }
      }
   }

   header('Content-Type: application/json');
   echo json_encode($suggestions);
}

?>
