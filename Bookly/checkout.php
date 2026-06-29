<?php

include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

if(isset($_POST['order_btn'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $number = $_POST['number'];
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $method = mysqli_real_escape_string($conn, $_POST['method']);
   $address = mysqli_real_escape_string($conn, 'flat no. '. $_POST['flat'].', '. $_POST['street'].', '. $_POST['city'].', '. $_POST['country'].' - '. $_POST['pin_code']);
   $placed_on = date('d-M-Y');

   if($method === 'razorpay'){
      $message[] = 'Use Pay with Razorpay to complete online payment.';
   }else{

   $cart_total = 0;
   $cart_products[] = '';

   $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
   if(mysqli_num_rows($cart_query) > 0){
      while($cart_item = mysqli_fetch_assoc($cart_query)){
         $cart_products[] = $cart_item['name'].' ('.$cart_item['quantity'].') ';
         $sub_total = ($cart_item['price'] * $cart_item['quantity']);
         $cart_total += $sub_total;
      }
   }

   $total_products = implode(', ',$cart_products);

   $order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE name = '$name' AND number = '$number' AND email = '$email' AND method = '$method' AND address = '$address' AND total_products = '$total_products' AND total_price = '$cart_total'") or die('query failed');

   if($cart_total == 0){
      $message[] = 'your cart is empty';
   }else{
      if(mysqli_num_rows($order_query) > 0){
         $message[] = 'order already placed!'; 
      }else{
         mysqli_query($conn, "INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price, placed_on, payment_status) VALUES('$user_id', '$name', '$number', '$email', '$method', '$address', '$total_products', '$cart_total', '$placed_on', 'pending')") or die('query failed');
         $message[] = 'order placed successfully!';
         mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
      }
   }

   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Redy | Checkout</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">

</head>
<body>
   
<?php include 'header.php'; ?>


<section class="checkout-container">

   <div class="checkout">
      <form action="" method="post" id="checkout_form" class="checkout-form">
         <h3>Shipping & Payment</h3>
         <div class="flex">
            <div class="inputBox">
               <span>Full Name :</span>
               <input type="text" name="name" required placeholder="Enter your full name">
            </div>
            <div class="inputBox">
               <span>Phone Number :</span>
               <input type="number" name="number" required placeholder="Enter your phone number">
            </div>
            <div class="inputBox">
               <span>Email Address :</span>
               <input type="email" name="email" required placeholder="Enter your email address">
            </div>
            <div class="inputBox">
               <span>Payment Method :</span>
               <select name="method" id="payment_method">
                  <option value="razorpay">Razorpay (UPI / Card / Netbanking)</option>
                  <option value="cash on delivery">Cash on Delivery</option>
               </select>
            </div>
            <div class="inputBox">
               <span>Flat No. :</span>
               <input type="number" min="0" name="flat" required placeholder="e.g. Flat no. / House no.">
            </div>
            <div class="inputBox">
               <span>Street Name :</span>
               <input type="text" name="street" required placeholder="e.g. Street name / Area">
            </div>
            <div class="inputBox">
               <span>City :</span>
               <input type="text" name="city" required placeholder="e.g. Mumbai">
            </div>
            <div class="inputBox">
               <span>State :</span>
               <input type="text" name="state" required placeholder="e.g. Maharashtra">
            </div>
            <div class="inputBox">
               <span>Country :</span>
               <input type="text" name="country" required placeholder="e.g. India">
            </div>
            <div class="inputBox">
               <span>Pin Code :</span>
               <input type="number" min="0" name="pin_code" required placeholder="e.g. 123456">
            </div>
         </div>
         <input type="submit" value="Pay with Razorpay" class="btn" name="order_btn" id="checkout_submit">
      </form>
   </div>

   <div class="display-order">
      <h3>Order Summary</h3>
      <?php  
         $grand_total = 0;
         $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
         if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
               $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
               $grand_total += $total_price;
      ?>
      <div class="order-item">
         <p><?php echo $fetch_cart['name']; ?> <strong>(x<?php echo $fetch_cart['quantity']; ?>)</strong></p>
         <span>₹<?php echo $total_price; ?>/-</span>
      </div>
      <?php
            }
         }else{
            echo '<p class="empty">Your cart is empty</p>';
         }
      ?>
      <div class="grand-total"> 
         <p>Grand Total</p>
         <span>₹<?php echo $grand_total; ?>/-</span>
      </div>
   </div>

</section>









<?php include 'footer.php'; ?>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
  var form = document.getElementById('checkout_form');
  var methodEl = document.getElementById('payment_method');
  var submitBtn = document.getElementById('checkout_submit');
  var grandTotal = <?php echo (int) $grand_total; ?>;

  function setSubmitLabel() {
    if (!methodEl || !submitBtn) return;
    submitBtn.value = methodEl.value === 'razorpay' ? 'Pay with Razorpay' : 'order now';
  }

  if (methodEl) methodEl.addEventListener('change', setSubmitLabel);
  setSubmitLabel();

  if (!form || !methodEl) return;

  function readJsonResponse(r) {
    return r.text().then(function (text) {
      try {
        return JSON.parse(text);
      } catch (ignore) {
        var snippet = (text || '').replace(/\s+/g, ' ').trim().slice(0, 200);
        var err = new Error(
          snippet
            ? 'Server did not return JSON (often a PHP/MySQL error): ' + snippet
            : 'Empty response from server (HTTP ' + r.status + ').'
        );
        throw err;
      }
    });
  }

  form.addEventListener('submit', function (e) {
    if (methodEl.value !== 'razorpay') return;

    e.preventDefault();
    if (grandTotal < 1) {
      alert('Your cart is empty.');
      return;
    }
    if (!form.reportValidity()) return;

    var fd = new FormData(form);
    fd.delete('order_btn');

    submitBtn.disabled = true;

    fetch('razorpay_create_order.php', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    })
      .then(readJsonResponse)
      .then(function (data) {
        if (!data.success) {
          alert(data.error || 'Could not start payment.');
          submitBtn.disabled = false;
          return;
        }

        var options = {
          key: data.key_id,
          amount: data.amount,
          currency: data.currency,
          name: 'Redy Book Store',
          description: 'Book order',
          order_id: data.order_id,
          handler: function (response) {
            submitBtn.disabled = true;
            var v = new URLSearchParams();
            v.set('razorpay_order_id', response.razorpay_order_id);
            v.set('razorpay_payment_id', response.razorpay_payment_id);
            v.set('razorpay_signature', response.razorpay_signature);

            fetch('razorpay_verify.php', {
              method: 'POST',
              headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
              body: v.toString(),
              credentials: 'same-origin'
            })
              .then(readJsonResponse)
              .then(function (res) {
                if (res.success) {
                  window.location.href = res.redirect || 'orders.php';
                } else {
                  alert(res.error || 'Payment verification failed.');
                  submitBtn.disabled = false;
                }
              })
              .catch(function (err) {
                alert((err && err.message) ? err.message : 'Could not confirm payment.');
                submitBtn.disabled = false;
              });
          },
          prefill: {
            name: (form.querySelector('[name="name"]') || {}).value || '',
            email: (form.querySelector('[name="email"]') || {}).value || '',
            contact: (form.querySelector('[name="number"]') || {}).value || ''
          },
          theme: { color: '#2563eb' },
          modal: {
            ondismiss: function () {
              submitBtn.disabled = false;
            }
          }
        };

        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function () {
          submitBtn.disabled = false;
        });
        rzp.open();
      })
      .catch(function (err) {
        var msg = (err && err.message) ? err.message : 'Network error. Use the PHP built-in server (e.g. php -S localhost:8000 from the Redy folder), not file://.';
        alert(msg);
        submitBtn.disabled = false;
      });
  });
})();
</script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>