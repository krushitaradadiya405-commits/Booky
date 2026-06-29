<?php

include 'config.php';
session_start();

if(isset($_POST['reset'])){

   $email = mysqli_real_escape_string($conn, trim($_POST['email']));
   $new_password = trim($_POST['new_password']);
   $confirm_password = trim($_POST['confirm_password']);

   if(empty($email) || empty($new_password) || empty($confirm_password)){
      $message[] = 'All fields are required!';
   }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
      $message[] = 'Invalid email format!';
   }elseif($new_password != $confirm_password){
      $message[] = 'Passwords do not match!';
   }else{
      $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');

      if(mysqli_num_rows($select_users) > 0){
         $pass = mysqli_real_escape_string($conn, md5($new_password));
         mysqli_query($conn, "UPDATE `users` SET password = '$pass' WHERE email = '$email'") or die('query failed');
         // Provide a distinct success message styling
         $success_message[] = 'Password reset successfully! You can now login.';
      }else{
         $message[] = 'No account found with this email!';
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
   <title>Redy | Forgot Password</title>

   <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600&display=swap">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">

</head>
<body>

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
if(isset($success_message)){
   foreach($success_message as $message){
      echo '
      <div class="message" style="border-left: 4px solid #2ed573;">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>
   
<div class="form-container">

   <form action="" method="post">
      <h3>Reset Password</h3>
      <input type="email" name="email" placeholder="Enter your registered email" required class="box">
      <input type="password" name="new_password" placeholder="Enter your new password" required class="box">
      <input type="password" name="confirm_password" placeholder="Confirm your new password" required class="box">
      <input type="submit" name="reset" value="Reset Password" class="btn">
      <p>Remembered your password? <a href="login.php">Login Now</a></p>
   </form>

</div>

</body>
</html>
