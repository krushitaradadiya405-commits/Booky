<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>

<header class="header">

   <div class="flex">

      <a href="admin_page.php" class="logo">Redy<span>Admin.</span></a>

      <nav class="navbar">
         <a href="admin_page.php">Dashboard</a>
         <a href="admin_products.php">Products</a>
         <a href="admin_categories.php">Categories</a>
         <a href="admin_orders.php">Orders</a>
         <a href="admin_users.php">Users</a>
         <a href="admin_contacts.php">Messages</a>
      </nav>

      <div class="icons">
         <div id="user-btn" class="fas fa-user"></div>
      </div>

      <div class="account-box">
         <div class="user-avatar">
            <?php echo isset($_SESSION['admin_name']) ? substr($_SESSION['admin_name'], 0, 1) : 'A'; ?>
         </div>
         <p>Hi, <span><?php echo $_SESSION['admin_name']; ?></span></p>
         <p>Email: <span><?php echo $_SESSION['admin_email']; ?></span></p>
         <a href="logout.php" class="delete-btn">Logout</a>
         <div>New <a href="login.php">Login</a> | <a href="register.php">Register</a></div>
      </div>

   </div>

</header>