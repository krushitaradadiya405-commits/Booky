<?php

include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

// Database Migration & Seeder
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM `products` LIKE 'category'");
if(mysqli_num_rows($check_column) == 0){
   mysqli_query($conn, "ALTER TABLE `products` ADD `category` VARCHAR(100) NOT NULL AFTER `image`") or die('migration failed');
}

// Auto-Seeder: Fill catalog with 15 famous books per category if empty
$check_empty = mysqli_query($conn, "SELECT id FROM `products` LIMIT 1");
if(mysqli_num_rows($check_empty) == 0){
    $categories = [
        'Spirituality' => ['Autobiography of a Yogi', 'The Alchemist', 'The Secret', 'A New Earth', 'The Power of Now', 'Man\'s Search for Meaning', 'The Art of Happiness', 'Meditations', 'The Four Agreements', 'Tuesdays with Morrie', 'Eat Pray Love', 'The Road Less Traveled', 'Siddhartha', 'The Prophet', 'Zen and the Art of Motorcycle Maintenance'],
        'Literacy' => ['Ulysses', 'The Great Gatsby', 'To Kill a Mockingbird', '1984', 'Pride and Prejudice', 'Wuthering Heights', 'Great Expectations', 'Jane Eyre', 'Animal Farm', 'Brave New World', 'Fahrenheit 451', 'The Catcher in the Rye', 'The Book Thief', 'Life of Pi', 'The Kite Runner'],
        'Political' => ['Why Nations Fail', 'The Prince', 'The Republic', 'The Communist Manifesto', 'State and Revolution', 'Anarchy State and Utopia', 'The Clash of Civilizations', 'The End of History', 'Common Sense', 'On Liberty', 'The Origins of Totalitarianism', 'Inside the Third Reich', 'The Gulag Archipelago', 'Dark Money', 'The Road to Serfdom'],
        'Money Management' => ['Rich Dad Poor Dad', 'The Psychology of Money', 'The Intelligent Investor', 'Think and Grow Rich', 'The Total Money Makeover', 'Your Money or Your Life', 'The Richest Man in Babylon', 'I Will Teach You to Be Rich', 'Millionaire Fastlane', 'A Random Walk Down Wall Street', 'Common Stocks and Uncommon Profits', 'Bogleheads Guide to Investing', 'The Simple Path to Wealth', 'One Up On Wall Street', 'Quit Like a Millionaire'],
        'Comic' => ['Watchmen', 'The Sandman', 'Maus', 'Persepolis', 'Batman: Year One', 'V for Vendetta', 'The Walking Dead', 'Saga', 'Kingdom Come', 'The Killing Joke', 'Bone', 'A Contract with God', 'Fun Home', 'Y: The Last Man', 'Sin City'],
        'Science' => ['A Brief History of Time', 'Sapiens', 'The Selfish Gene', 'Cosmos', 'The Elegant Universe', 'The Gene', 'Astrophysics for People in a Hurry', 'The Emperor of All Maladies', 'Brief Answers to the Big Questions', 'The Body', 'The Man Who Mistook His Wife for a Hat', 'Chaos', 'The Double Helix', 'Silent Spring', 'Guns Germs and Steel'],
        'History' => ['Discovery of India', 'The History of the Ancient World', '1776', 'Guns of August', 'A People\'s History of the United States', 'Collapse', 'Postwar', 'The Rise and Fall of the Third Reich', 'SPQR', 'Team of Rivals', 'The Silk Roads', 'Battle Cry of Freedom', 'The Wright Brothers', 'D-Day', 'Alexander Hamilton'],
        'Mystery' => ['The Adventures of Sherlock Holmes', 'And Then There Were None', 'In the Woods', 'The Da Vinci Code', 'Murder on the Orient Express', 'The Maltese Falcon', 'The Shadow of the Wind', 'Postmortem', 'The Alienist', 'Defending Jacob', 'The Silent Patient', 'Big Little Lies', 'The Girl with the Dragon Tattoo', 'Gone Girl', 'The Big Sleep'],
        'Biography' => ['Steve Jobs', 'Elon Musk', 'Long Walk to Freedom', 'The Diary of a Young Girl', 'The Autobiography of Malcolm X', 'I Know Why the Caged Bird Sings', 'Becoming', 'Unbroken', 'Educated', 'Open', 'The Glass Castle', 'Wait Till Next Year', 'Shoe Dog', 'Grant', 'Leonardo da Vinci'],
        'Fiction' => ['Harry Potter and the Sorcerer\'s Stone', 'The Lord of the Rings', 'The Shadow of the Wind', 'The Night Circus', 'American Gods', 'Circe', 'The Seven Husbands of Evelyn Hugo', 'Daisy Jones & The Six', 'Ready Player One', 'The Martian', 'Station Eleven', 'Where the Crawdads Sing', 'Small Great Things', 'Little Fires Everywhere', 'One Hundred Years of Solitude']
    ];

    $images = ["a suitable boy.jpg", "an equal music.jpg", "an era of darkness.jpg", "bhagavad gita.jpg", "from heaven lake.jpg", "half girlfriend.webp", "india positive.jpg", "inglorious empire.jpg", "kai po che.jpg", "malgudi days.jpg", "my days a memoir.jpg", "prime minister.jpg", "revolution twenty20.jpg", "scion of lkshvaku.jpg", "sita.jpg", "suheldev.jpg", "swami and friends.jpg", "the 3 mistakes of my life.jpg", "the alchemist.jpg", "the english teacher.jpg", "the great indian novel.jpg", "the lowland.jpeg", "the namesake.jpg", "unaccustomed earth.jpg", "wings of fire.webp"];

    foreach ($categories as $genre => $titles) {
        foreach ($titles as $title) {
            $price = rand(299, 899);
            $image = $images[rand(0, count($images)-1)];
            $safe_title = mysqli_real_escape_string($conn, $title);
            mysqli_query($conn, "INSERT INTO `products`(name, price, category, image) VALUES('$safe_title', '$price', '$genre', '$image')");
        }
    }
}

if(isset($_POST['add_product'])){

   $name = mysqli_real_escape_string($conn, trim($_POST['name']));
   $price = $_POST['price'];
   $category = mysqli_real_escape_string($conn, $_POST['category']);
   $image = $_FILES['image']['name'];
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;
   $image_ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));
   $allowed_ext = array('jpg', 'jpeg', 'png');

   $select_product_name = mysqli_query($conn, "SELECT name FROM `products` WHERE name = '$name'") or die('query failed');

   if(empty($name) || empty($price)){
      $message[] = 'All fields are required!';
   }elseif(!is_numeric($price) || $price <= 0){
      $message[] = 'Price must be a positive number!';
   }elseif(mysqli_num_rows($select_product_name) > 0){
      $message[] = 'Product name already added!';
   }elseif(!in_array($image_ext, $allowed_ext)){
      $message[] = 'Only JPG, JPEG, and PNG files are allowed!';
   }elseif($image_size > 2000000){
      $message[] = 'Image size is too large (Max 2MB)!';
   }else{
      $add_product_query = mysqli_query($conn, "INSERT INTO `products`(name, price, category, image) VALUES('$name', '$price', '$category', '$image')") or die('query failed');
      if($add_product_query){
         move_uploaded_file($image_tmp_name, $image_folder);
         $message[] = 'Product added successfully!';
      }else{
         $message[] = 'Product could not be added!';
      }
   }
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_image_query = mysqli_query($conn, "SELECT image FROM `products` WHERE id = '$delete_id'") or die('query failed');
   $fetch_delete_image = mysqli_fetch_assoc($delete_image_query);
   if($fetch_delete_image){
      unlink('uploaded_img/'.$fetch_delete_image['image']);
      mysqli_query($conn, "DELETE FROM `products` WHERE id = '$delete_id'") or die('query failed');
   }
   header('location:admin_products.php');
}

if(isset($_POST['update_product'])){

   $update_p_id = $_POST['update_p_id'];
   $update_name = mysqli_real_escape_string($conn, trim($_POST['update_name']));
   $update_price = $_POST['update_price'];
   $update_category = mysqli_real_escape_string($conn, $_POST['update_category']);

   if(empty($update_name) || empty($update_price)){
      $message[] = 'Fields cannot be empty!';
   }elseif(!is_numeric($update_price) || $update_price <= 0){
      $message[] = 'Price must be a positive number!';
   }else{
      mysqli_query($conn, "UPDATE `products` SET name = '$update_name', price = '$update_price', category = '$update_category' WHERE id = '$update_p_id'") or die('query failed');

      $update_image = $_FILES['update_image']['name'];
      $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
      $update_image_size = $_FILES['update_image']['size'];
      $update_folder = 'uploaded_img/'.$update_image;
      $update_old_image = $_POST['update_old_image'];

      if(!empty($update_image)){
         $update_image_ext = strtolower(pathinfo($update_image, PATHINFO_EXTENSION));
         $allowed_ext = array('jpg', 'jpeg', 'png');

         if(!in_array($update_image_ext, $allowed_ext)){
            $message[] = 'Invalid image format! Use JPG, JPEG, or PNG.';
         }elseif($update_image_size > 2000000){
            $message[] = 'Image file size is too large!';
         }else{
            mysqli_query($conn, "UPDATE `products` SET image = '$update_image' WHERE id = '$update_p_id'") or die('query failed');
            move_uploaded_file($update_image_tmp_name, $update_folder);
            unlink('uploaded_img/'.$update_old_image);
         }
      }
      $message[] = 'Product updated successfully!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Redy | Product Management</title>

   <!-- Google Fonts -->
   <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600&display=swap">

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom Admin CSS -->
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="add-products">

   <h1 class="title">Manage Collections</h1>

   <form action="" method="post" enctype="multipart/form-data">
      <h3>New Addition</h3>
      <input type="text" name="name" class="box" placeholder="Enter product name" required>
      <input type="number" min="0" name="price" class="box" placeholder="Enter product price" required>
      <select name="category" class="box" required>
         <option value="" disabled selected>Select Category</option>
         <?php
            $select_cats = mysqli_query($conn, "SELECT name FROM `categories` ORDER BY name ASC") or die('query failed');
            while($fetch_cats = mysqli_fetch_assoc($select_cats)){
               echo '<option value="'.$fetch_cats['name'].'">'.$fetch_cats['name'].'</option>';
            }
         ?>
      </select>
      <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="box" required>
      <input type="submit" value="Add to Catalog" name="add_product" class="btn">
   </form>

</section>

<section class="show-products">

   <div class="box-container">

      <?php
         $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
      <div class="box">
         <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="">
         <div class="name"><?php echo $fetch_products['name']; ?></div>
         <div class="category" style="font-size: 1.5rem; color: var(--text-secondary); margin-bottom: 0.5rem; font-style: italic;">Genre: <?php echo $fetch_products['category']; ?></div>
         <div class="price">₹<?php echo $fetch_products['price']; ?>/-</div>
         <a href="admin_products.php?update=<?php echo $fetch_products['id']; ?>" class="option-btn">Update Details</a>
         <a href="admin_products.php?delete=<?php echo $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('Delete this product?');">Remove</a>
      </div>
      <?php
         }
      }else{
         echo '<p class="empty">No products added yet!</p>';
      }
      ?>
   </div>

</section>

<section class="edit-product-form">

   <?php
      if(isset($_GET['update'])){
         $update_id = $_GET['update'];
         $update_query = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$update_id'") or die('query failed');
         if(mysqli_num_rows($update_query) > 0){
            while($fetch_update = mysqli_fetch_assoc($update_query)){
   ?>
   <form action="" method="post" enctype="multipart/form-data">
      <input type="hidden" name="update_p_id" value="<?php echo $fetch_update['id']; ?>">
      <input type="hidden" name="update_old_image" value="<?php echo $fetch_update['image']; ?>">
      <img src="uploaded_img/<?php echo $fetch_update['image']; ?>" alt="">
      <input type="text" name="update_name" value="<?php echo $fetch_update['name']; ?>" class="box" required placeholder="Enter product name">
      <input type="number" name="update_price" value="<?php echo $fetch_update['price']; ?>" min="0" class="box" required placeholder="Enter product price">
    <select name="update_category" class="box" required>
         <option value="<?php echo $fetch_update['category']; ?>" selected><?php echo $fetch_update['category']; ?> (Current)</option>
         <?php
            $select_cats = mysqli_query($conn, "SELECT name FROM `categories` ORDER BY name ASC") or die('query failed');
            while($fetch_cats = mysqli_fetch_assoc($select_cats)){
               if($fetch_cats['name'] != $fetch_update['category']){
                   echo '<option value="'.$fetch_cats['name'].'">'.$fetch_cats['name'].'</option>';
               }
            }
         ?>
      </select>
      <input type="file" class="box" name="update_image" accept="image/jpg, image/jpeg, image/png">
      <div style="display: flex; gap: 1rem; justify-content: center;">
         <input type="submit" value="Save Changes" name="update_product" class="btn">
         <a href="admin_products.php" class="delete-btn">Cancel</a>
      </div>
   </form>
   <?php
         }
      }
      }else{
         echo '<script>document.querySelector(".edit-product-form").style.display = "none";</script>';
      }
   ?>

</section>

<!-- Custom Admin JS -->
<script src="js/admin_script.js"></script>

</body>
</html>