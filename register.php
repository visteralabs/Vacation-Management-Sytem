<?php
     include "links.php";

   

    //Load Composer's autoloader
    require 'vendor/autoload.php';

    include 'db_connection.php';
    $msg = "";

    if (isset($_POST['submit'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $password = mysqli_real_escape_string($conn, md5($_POST['password']));
        $confirm_password = mysqli_real_escape_string($conn, md5($_POST['confirm-password']));
        $code = mysqli_real_escape_string($conn, md5(rand()));

        if (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE email='{$email}'")) > 0) {
            $msg = "<div class='alert alert-danger'>{$email} - This email address has been already exists.</div>";
        } else {
            if ($password === $confirm_password) {
                $sql = "INSERT INTO users (name, phone, email, password, code) VALUES ('{$name}', '{$phone}', '{$email}','{$password}', '{$code}')";
                $result = mysqli_query($conn, $sql);

                if ($result) {
                  
                    $msg = "<div class='alert alert-info' id='black'>You Have Successfully Registerd<br> <b>LOGIN NOW!</b></div>";
                } else {
                    $msg = "<div class='alert alert-danger'>Something wrong went.</div>";
                }
            } else {
                $msg = "<div class='alert alert-danger'>Password and Confirm Password do not match</div>";
            }
        }
    }
?>

 <head>
    
    <link href="//fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://kit.fontawesome.com/af562a2a63.js" crossorigin="anonymous"></script>
    <style>
        #black b{
font-weight:20%;

        }
    </style>
 </head>
 <body>
    



<section class="w3l-mockup-form" style=" margin-top: 10%;">
<div class="container"> 
<div class="workinghny-form-grid">
<div class="main-mockup" style="  box-shadow: 2px 9px 30px -17px black;">
<div class="w3l_form align-self">       
</div>
<div class="content-wthree">
<?php echo $msg; ?>
<form action="" method="post">
<input type="text" class="name" name="name" placeholder="Enter Your Name" value="<?php if (isset($_POST['submit'])) { echo $name; } ?>" required>
<input type="text" class="phone" name="phone" placeholder="Enter Your Number" value="<?php if (isset($_POST['submit'])) { echo $phone; } ?>" required>
<input type="email" class="email" name="email" placeholder="Enter Your Email" value="<?php if (isset($_POST['submit'])) { echo $email; } ?>" required>
<input type="password" class="password" name="password" placeholder="Enter Your Password" required>
<input type="password" class="confirm-password" name="confirm-password" placeholder="Enter Your Confirm Password" required>
<button name="submit" class="btn" type="submit">Register</button>
</form>
<div class="social-icons"><p>Have an account! <a href="login.php">Login</a></p>
</div> 
</div>
</div>
</div>
</div>
</section>


</body>
</html>

 

