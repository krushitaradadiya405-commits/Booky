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

   <div class="header-1">
      <div class="flex">
         <div class="auth-box">
            <?php if(!isset($_SESSION['user_id'])): ?>
               <a href="login.php" class="auth-link"><i class="fas fa-sign-in-alt"></i> Login</a>
               <span class="divider">|</span>
               <a href="register.php" class="auth-link"><i class="fas fa-user-plus"></i> Register</a>
            <?php else: ?>
               <div class="welcome-msg">
                  <i class="fas fa-user-circle"></i>
                  <span>Hello, <b><?php echo $_SESSION['user_name']; ?></b></span>
               </div>
            <?php endif; ?>
         </div>
      </div>
   </div>

   <div class="header-2">
      <div class="flex">
         <a href="home.php" class="logo">Redy<span>.</span></a>

         <nav class="navbar">
            <a href="home.php">Home</a>
            <a href="about.php">About</a>
            <a href="shop.php">Shop</a>
            <a href="contact.php">Contact</a>
            <a href="orders.php">Orders</a>
         </nav>

         <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <a href="search_page.php" class="fas fa-search"></a>
            <div id="user-btn" class="fas fa-user"></div>
            <?php
               $cart_rows_number = 0;
               if(isset($_SESSION['user_id'])){
                  $user_id_safe = mysqli_real_escape_string($conn, $_SESSION['user_id']);
                  $select_cart_number = @mysqli_query($conn, "SELECT id FROM `cart` WHERE user_id = '$user_id_safe'");
                  if($select_cart_number){
                     $cart_rows_number = mysqli_num_rows($select_cart_number); 
                  }
               }
            ?>
            <a href="cart.php" class="cart-icon"> 
               <i class="fas fa-shopping-cart"></i> 
               <span><?php echo $cart_rows_number; ?></span> 
            </a>
         </div>

         <div class="user-box">
            <?php if(isset($_SESSION['user_id'])): ?>
               <div class="user-avatar">
                  <?php echo substr($_SESSION['user_name'], 0, 1); ?>
               </div>
               <p>Hello, <span style="color:var(--accent); font-weight:600; font-size:1.8rem;"><?php echo $_SESSION['user_name']; ?></span></p>
               <p style="color:var(--text-secondary); font-size:1.4rem; margin-bottom:1.5rem;"><?php echo $_SESSION['user_email']; ?></p>
               <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
               <p style="margin-bottom: 1.5rem; font-size: 1.6rem; color: var(--text-secondary);">Please login first</p>
               <a href="login.php" class="btn" style="display:block; margin-bottom: 1rem; width:100%;">Login</a>
               <a href="register.php" class="btn white-btn" style="display:block; width:100%;">Register</a>
            <?php endif; ?>
          </div>
      </div>
   </div>

<!-- Categories Sidebar -->
<div class="side-navbar">
   <div id="close-side-navbar" class="fas fa-times"></div>
   <div class="logo">Categories</div>
   <nav class="categories-list">
      <a href="shop.php">All Collections</a>
      <?php
         $select_cats = @mysqli_query($conn, "SELECT * FROM `categories` ORDER BY name ASC");
         if($select_cats && mysqli_num_rows($select_cats) > 0){
            while($fetch_cats = mysqli_fetch_assoc($select_cats)){
               echo '<a href="shop.php?category='.$fetch_cats['name'].'">'.$fetch_cats['name'].'</a>';
            }
         }
      ?>
   </nav>
</div>

<div class="side-navbar-overlay"></div>

</header>