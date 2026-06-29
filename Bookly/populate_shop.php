<?php
include 'config.php';

echo "<h2>Populating Shop Data...</h2>";

// 1. Insert Books
include 'bulk_insert_books.php';
echo "<p>Bulk insertion completed.</p>";

// 2. Migrate Bestseller Column & Data
include 'migrate_bestseller.php';
echo "<p>Bestseller migration completed.</p>";

echo "<h3>All operations successful!</h3>";
echo "<a href='shop.php' style='display:inline-block; padding:1.2rem 2rem; background:var(--accent); color:#fff; border-radius:8px; text-decoration:none;'>View Shop</a>";
?>
