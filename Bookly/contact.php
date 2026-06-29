<?php

include 'config.php';
session_start();

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

if(isset($_POST['send'])){

   $name = mysqli_real_escape_string($conn, trim($_POST['name']));
   $email = mysqli_real_escape_string($conn, trim($_POST['email']));
   $number = mysqli_real_escape_string($conn, trim($_POST['number']));
   $msg = mysqli_real_escape_string($conn, trim($_POST['message']));

   if(empty($name) || empty($email) || empty($number) || empty($msg)){
      $message[] = 'All fields are required!';
   }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
      $message[] = 'Invalid email format!';
   }else{
      $select_message = mysqli_query($conn, "SELECT * FROM `message` WHERE name = '$name' AND email = '$email' AND number = '$number' AND message = '$msg'") or die('query failed');

      if(mysqli_num_rows($select_message) > 0){
         $message[] = 'Message already sent!';
      }else{
         mysqli_query($conn, "INSERT INTO `message`(user_id, name, email, number, message) VALUES('$user_id', '$name', '$email', '$number', '$msg')") or die('query failed');
         $message[] = 'Message sent successfully!';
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
   <title>Redy | Contact Us</title>

   <!-- Google Fonts -->
   <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600&display=swap">

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">

</head>
<body>
   
<?php include 'header.php'; ?>


<section class="contact">

   <div class="row">

      <div class="info">
         <h3>Get in Touch</h3>
         <p>Have a question about a rare edition or need help with your order? Our scholarly support team is ready to assist you. Connect with us through any of the channels below.</p>
         
         <div class="icons">
            <div class="box">
               <i class="fas fa-map-marker-alt"></i>
               <div>
                  <h4>Our Store</h4>
                  <p>Surat, Gujarat - 395006, India</p>
               </div>
            </div>

            <div class="box">
               <i class="fas fa-phone"></i>
               <div>
                  <h4>Phone </h4>
                  <p>+91 82382 70271</p>
               </div>
            </div>

            <div class="box">
               <i class="fas fa-envelope"></i>
               <div>
                  <h4>Email</h4>
                  <p>redy@gmail.com</p>
               </div>
            </div>
         </div>
      </div>

      <form action="" method="post">
         <h3>Send a Message</h3>
         <input type="text" name="name" required placeholder="Enter your name" class="box">
         <input type="email" name="email" required placeholder="Enter your email" class="box">
         <input type="number" name="number" required placeholder="Enter your number" class="box">
         <textarea name="message" class="box" placeholder="Enter your message" required cols="30" rows="10"></textarea>
         <input type="submit" value="Send Message" name="send" class="btn">
      </form>

   </div>

</section>

<?php include 'footer.php'; ?>

<!-- Custom JS -->
<script src="js/script.js"></script>

</body>
</html>