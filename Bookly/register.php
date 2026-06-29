<?php

include 'config.php';

if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, trim($_POST['name']));
   $email = mysqli_real_escape_string($conn, trim($_POST['email']));
   $password = trim($_POST['password']);
   $cpassword = trim($_POST['cpassword']);
   $pass = mysqli_real_escape_string($conn, md5($password));
   $cpass = mysqli_real_escape_string($conn, md5($cpassword));
   $user_type = 'user';

   if(empty($name) || empty($email) || empty($password) || empty($cpassword)){
      $message[] = 'All fields are required!';
   }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
      $message[] = 'Invalid email format!';
   }elseif(strlen($password) < 8){
      $message[] = 'Password must be at least 8 characters long!';
   }elseif(!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)){
      $message[] = 'Password must be alphanumeric (letters and numbers)!';
   }else{
      $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');

      if(mysqli_num_rows($select_users) > 0){
         $message[] = 'User already exists!';
      }else{
         if($pass != $cpass){
            $message[] = 'Confirm password not matched!';
         }else{
            mysqli_query($conn, "INSERT INTO `users`(name, email, password, user_type) VALUES('$name', '$email', '$cpass', '$user_type')") or die('query failed');
            $message[] = 'Registered successfully!';
            header('location:login.php');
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
   <title>Redy | Register</title>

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

   <form action="" method="post">
      <h3>Create Account</h3>
      <input type="text" name="name" placeholder="Enter your name" required class="box">
      <input type="email" name="email" placeholder="Enter your email" required class="box">
      <div class="password-field">
         <input type="password" name="password" id="register-password" placeholder="Enter your password" required class="box" minlength="8">
         <i class="fas fa-eye show-hide-btn" id="toggle-pass"></i>
      </div>
      <div class="strength-meter">
         <div class="strength-track">
            <div class="strength-bar"></div>
         </div>
         <span class="strength-text">Password Strength</span>
      </div>
      <div class="password-field">
         <input type="password" name="cpassword" id="register-cpassword" placeholder="Confirm your password" required class="box" minlength="8">
         <i class="fas fa-eye show-hide-btn" id="toggle-cpass"></i>
      </div>
      <input type="submit" name="submit" value="Register Now" class="btn">
      <p>Already have an account? <a href="login.php">Login Now</a></p>
   </form>

</div>

<script>
const passwordInput = document.getElementById('register-password');
const strengthMeter = document.querySelector('.strength-meter');
const strengthText = document.querySelector('.strength-text');

passwordInput.addEventListener('input', () => {
   const val = passwordInput.value;
   let score = 0;

   if (val.length >= 8) score++;
   if (/[A-Za-z]/.test(val)) score++;
   if (/[0-9]/.test(val)) score++;
   if (/[@$!%*#?&]/.test(val)) score++;

   strengthMeter.classList.remove('weak', 'medium', 'strong');

   if (val === '') {
      strengthText.textContent = 'Password Strength';
   } else if (score <= 2) {
      strengthMeter.classList.add('weak');
      strengthText.textContent = 'Weak';
   } else if (score === 3) {
      strengthMeter.classList.add('medium');
      strengthText.textContent = 'Medium';
   } else {
      strengthMeter.classList.add('strong');
      strengthText.textContent = 'Strong';
   }
});

// Password Show/Hide Toggle
function setupPasswordToggle(toggleId, inputId) {
   const toggleBtn = document.getElementById(toggleId);
   const inputField = document.getElementById(inputId);

   toggleBtn.addEventListener('click', () => {
      const isPassword = inputField.type === 'password';
      inputField.type = isPassword ? 'text' : 'password';
      toggleBtn.classList.toggle('fa-eye');
      toggleBtn.classList.toggle('fa-eye-slash');
   });
}

setupPasswordToggle('toggle-pass', 'register-password');
setupPasswordToggle('toggle-cpass', 'register-cpassword');
</script>

</body>
</html>