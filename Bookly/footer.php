<footer class="footer">

   <div class="box-container">

      <div class="box">
         <h3>Discover</h3>
         <a href="home.php">Home</a>
         <a href="about.php">About</a>
         <a href="shop.php">Shop</a>
         <a href="contact.php">Contact</a>
      </div>

      <div class="box">
         <h3>Account</h3>
         <a href="login.php">Login</a>
         <a href="register.php">Register</a>
         <a href="cart.php">My Cart</a>
         <a href="orders.php">My Orders</a>
      </div>

      <div class="box">
         <h3>Contact Us</h3>
         <p> <i class="fas fa-phone"></i> +91 82382 70271 </p>
         <p> <i class="fas fa-envelope"></i> redy@gmail.com </p>
         <p> <i class="fas fa-map-marker-alt"></i> Surat, Gujarat - 395006 </p>
      </div>

      <div class="box">
         <h3>Follow Us</h3>
         <a href="#"> <i class="fab fa-facebook-f"></i> Facebook </a>
         <a href="#"> <i class="fab fa-twitter"></i> Twitter </a>
         <a href="#"> <i class="fab fa-instagram"></i> Instagram </a>
         <a href="#"> <i class="fab fa-linkedin"></i> Linkedin </a>
      </div>

   </div>

   <p class="credit"> &copy; <?php echo date('Y'); ?> <span>Redy.</span> | All rights reserved. </p>

   <!-- Product Quick View Modal -->
   <div class="quick-view-modal">
      <div id="close-quick-view" class="fas fa-times"></div>
      <div class="modal-content">
         <div class="image-container">
            <img src="" alt="" id="modal-img">
         </div>
         <div class="details-container">
            <h3 id="modal-name">Book Title</h3>
            <p class="price" id="modal-price">₹0/-</p>
            <form action="" method="post">
               <input type="number" name="product_quantity" value="1" min="1" class="qty">
               <input type="hidden" name="product_name" id="hidden-name">
               <input type="hidden" name="product_price" id="hidden-price">
               <input type="hidden" name="product_image" id="hidden-img">
               <input type="submit" value="add to cart" name="add_to_cart" class="btn">
            </form>
         </div>
      </div>
   </div>

</footer>