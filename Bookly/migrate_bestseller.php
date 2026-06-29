<?php
include 'config.php';

// Add bestseller column if it doesn't exist
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM `products` LIKE 'bestseller'");
if(mysqli_num_rows($check_column) == 0){
    mysqli_query($conn, "ALTER TABLE `products` ADD COLUMN `bestseller` TINYINT(1) DEFAULT 0");
    echo "Column 'bestseller' added successfully.<br>";
} else {
    echo "Column 'bestseller' already exists.<br>";
}

// Randomly mark some books as bestsellers for demonstration
mysqli_query($conn, "UPDATE `products` SET bestseller = 1 ORDER BY RAND() LIMIT 15");
echo "Updated 15 random books as bestsellers.<br>";

echo "<a href='shop.php'>Go to Shop</a>";
?>
