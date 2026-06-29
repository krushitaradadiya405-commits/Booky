<?php

include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

// Database Migration & Seeder for Categories
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'categories'");
if(mysqli_num_rows($check_table) == 0){
   mysqli_query($conn, "CREATE TABLE `categories` (
      `id` int(100) NOT NULL AUTO_INCREMENT,
      `name` varchar(100) NOT NULL,
      PRIMARY KEY (`id`)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4") or die('migration failed');
}

// Initial Seed: Populate with the 10 famous genres if empty
$check_empty = mysqli_query($conn, "SELECT id FROM `categories` LIMIT 1");
if(mysqli_num_rows($check_empty) == 0){
    $initial_categories = ['Spirituality', 'Literacy', 'Political', 'Money Management', 'Comic', 'Science', 'History', 'Mystery', 'Biography', 'Fiction'];
    foreach($initial_categories as $cat){
        mysqli_query($conn, "INSERT INTO `categories`(name) VALUES('$cat')");
    }
}

// Add Category
if(isset($_POST['add_category'])){
   $name = mysqli_real_escape_string($conn, trim($_POST['name']));
   
   $select_cat = mysqli_query($conn, "SELECT name FROM `categories` WHERE name = '$name'") or die('query failed');

   if(empty($name)){
      $message[] = 'Category name cannot be empty!';
   }elseif(mysqli_num_rows($select_cat) > 0){
      $message[] = 'Category already exists!';
   }else{
      mysqli_query($conn, "INSERT INTO `categories`(name) VALUES('$name')") or die('query failed');
      $message[] = 'Category added successfully!';
   }
}

// Delete Category
if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `categories` WHERE id = '$delete_id'") or die('query failed');
   header('location:admin_categories.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Redy | Categories Management</title>

   <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600&display=swap">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="add-products">
   <h1 class="title">Manage Categories</h1>

   <form action="" method="post">
      <h3>Add New Genre</h3>
      <input type="text" name="name" class="box" placeholder="e.g. Science Fiction, Romance..." required>
      <input type="submit" value="Create Category" name="add_category" class="btn">
   </form>
</section>

<section class="show-products">
   <div class="box-container" style="max-width: 800px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
      <?php
         $select_cats = mysqli_query($conn, "SELECT * FROM `categories` ORDER BY name ASC") or die('query failed');
         if(mysqli_num_rows($select_cats) > 0){
            while($fetch_cats = mysqli_fetch_assoc($select_cats)){
      ?>
      <div class="box" style="padding: 2rem; display: flex; flex-direction: column; align-items: center; gap: 1rem;">
         <div class="name" style="font-size: 2.2rem; font-family: 'Playfair Display', serif; color: var(--accent);"><?php echo $fetch_cats['name']; ?></div>
         <a href="admin_categories.php?delete=<?php echo $fetch_cats['id']; ?>" class="delete-btn" onclick="return confirm('Delete this category? Books in this genre will remain tagged, but the filter will be removed.');" style="font-size: 1.4rem;">Remove</a>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty" style="grid-column: 1/-1;">No categories added yet!</p>';
      }
      ?>
   </div>
</section>

<script src="js/admin_script.js"></script>

</body>
</html>
