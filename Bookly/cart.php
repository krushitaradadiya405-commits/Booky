<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

if(isset($_POST['update_cart'])){
   $cart_id = $_POST['cart_id'];
   $cart_quantity = $_POST['cart_quantity'];
   mysqli_query($conn, "UPDATE `cart` SET quantity = '$cart_quantity' WHERE id = '$cart_id'") or die('query failed');
   $message[] = 'cart quantity updated!';
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$delete_id'") or die('query failed');
   header('location:cart.php');
}

if(isset($_GET['delete_all'])){
   mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
   header('location:cart.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>cart</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'header.php'; ?>


<section class="shopping-cart">

   <h1 class="title">My Shopping Cart</h1>

   <div class="cart-wrapper">

      <div class="cart-items-container">
         <?php
            $grand_total = 0;
            $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
            if(mysqli_num_rows($select_cart) > 0){
               while($fetch_cart = mysqli_fetch_assoc($select_cart)){   
                  $sub_total = ($fetch_cart['quantity'] * $fetch_cart['price']);
                  $grand_total += $sub_total;
         ?>
         <div class="cart-item-row">
            <a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" class="fas fa-times delete-btn-icon" onclick="return confirm('Remove this from cart?');"></a>
            <img src="uploaded_img/<?php echo $fetch_cart['image']; ?>" alt="">
            <div class="details">
               <div class="name"><?php echo $fetch_cart['name']; ?></div>
               <div class="price">₹<?php echo $fetch_cart['price']; ?>/- each</div>
            </div>
            <form action="" method="post" class="quantity-controls">
               <input type="hidden" name="cart_id" value="<?php echo $fetch_cart['id']; ?>">
               <input type="number" min="1" name="cart_quantity" value="<?php echo $fetch_cart['quantity']; ?>">
               <input type="submit" name="update_cart" value="Update" class="option-btn" style="padding: 0.8rem 1.5rem; font-size: 1.4rem;">
            </form>
            <div class="sub-total">₹<?php echo $sub_total; ?>/-</div>
         </div>
         <?php
               }
            }else{
               echo '
               <div class="empty-cart-msg" style="text-align: center; padding: 5rem 2rem;">
                  <i class="fas fa-shopping-basket" style="font-size: 8rem; color: var(--border-color); margin-bottom: 2rem;"></i>
                  <p style="font-size: 2.2rem; color: var(--text-secondary); margin-bottom: 3rem;">Your treasure chest is empty!</p>
                  <a href="shop.php" class="btn">Explore Books</a>
               </div>';
            }
         ?>
         
         <?php if($grand_total > 0): ?>
         <div style="margin-top: 2rem; text-align: left;">
            <a href="cart.php?delete_all" class="delete-btn" onclick="return confirm('Clear the entire cart?');" style="background: none; color: var(--red); padding: 0; text-transform: none; text-decoration: underline; font-size: 1.6rem;">Clear all items</a>
         </div>
         <?php endif; ?>
      </div>

      <?php if($grand_total > 0): ?>
      <div class="cart-sidebar">
         <h3>Order Summary</h3>
         <div class="total-details">
            <p>Subtotal <span>₹<?php echo $grand_total; ?>/-</span></p>
            <p>Shipping <span>Calculated at checkout</span></p>
            <div class="grand-total">
               <p>Grand Total <span>₹<?php echo $grand_total; ?>/-</span></p>
            </div>
         </div>
         <a href="checkout.php" class="btn">Proceed to Checkout</a>
         <a href="shop.php" class="option-btn">Continue Shopping</a>
      </div>
      <?php endif; ?>

   </div>

</section>








<?php include 'footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>