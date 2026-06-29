<?php

include 'config.php';
session_start();

if(isset($_POST['submit'])){

   $email = mysqli_real_escape_string($conn, trim($_POST['email']));
   $password = trim($_POST['password']);
   $pass = mysqli_real_escape_string($conn, md5($password));

   if(empty($email) || empty($password)){
      $message[] = 'All fields are required!';
   }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
      $message[] = 'Invalid email format!';
   }else{
      $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

      if(mysqli_num_rows($select_users) > 0){
         $row = mysqli_fetch_assoc($select_users);
         if($row['user_type'] == 'admin'){
            $_SESSION['admin_name'] = $row['name'];
            $_SESSION['admin_email'] = $row['email'];
            $_SESSION['admin_id'] = $row['id'];
            header('location:admin_page.php');
         }elseif($row['user_type'] == 'user'){
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_id'] = $row['id'];
            header('location:home.php');
         }
      }else{
         $message[] = 'Incorrect email or password!';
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
   <title>Redy | Login</title>

   <!-- Google Fonts -->
   <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Inter:wght@300;400;500;600&display=swap">

   <!-- Font Awesome CDN -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- Custom CSS -->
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
?>
   
<div class="form-container">

   <form action="" method="post" id="loginForm" novalidate>
      <h3>Welcome Back</h3>
      <input type="email" id="email" name="email" placeholder="Enter your email" required class="box" spellcheck="false" style="margin-bottom: 0.5rem;">
      <span id="email-error" style="display: none; color: #e84118; font-size: 1.3rem; text-align: left; width: 100%; margin-bottom: 1rem; font-weight: 500;"></span>
      
      <input type="password" name="password" placeholder="Enter your password" required class="box">
      <input type="submit" name="submit" value="Login Now" class="btn">
      <p>Forgot your password? <a href="forgot_password.php">Reset Here</a></p>
      <p>Don't have an account? <a href="register.php">Register Now</a></p>
   </form>

</div>

<script>
   const form = document.getElementById('loginForm');
   const emailInput = document.getElementById('email');
   const emailError = document.getElementById('email-error');

   function validateEmail() {
      if(emailInput.value.length === 0) {
         emailError.style.display = 'none';
         return false;
      }
      
      if(!emailInput.value.includes('@')) {
         emailError.textContent = `Please include an '@' in the email address. '${emailInput.value}' is missing an '@'.`;
         emailError.style.display = 'inline-block';
         emailInput.style.borderColor = '#e84118';
         return false;
      } else if (!emailInput.value.match(/@[^.]+\./)) {
         emailError.textContent = `Please enter a complete email address (e.g. name@domain.com).`;
         emailError.style.display = 'inline-block';
         emailInput.style.borderColor = '#e84118';
         return false;
      } else {
         emailError.style.display = 'none';
         emailInput.style.borderColor = 'var(--border-color)';
         return true;
      }
   }

   emailInput.addEventListener('input', validateEmail);

   form.addEventListener('submit', function(e) {
      if(!validateEmail() || emailInput.value.length === 0) {
         e.preventDefault();
         if(emailInput.value.length === 0){
             emailError.textContent = 'Please fill out this field.';
             emailError.style.display = 'inline-block';
             emailInput.style.borderColor = '#e84118';
         }
      }
      // Password empty check
      const pass = document.querySelector('input[name="password"]');
      if(pass.value.length === 0) {
          e.preventDefault();
      }
   });
</script>

</body>
</html>