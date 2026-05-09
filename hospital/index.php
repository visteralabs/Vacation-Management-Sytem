<?php 
include_once "../db_connection.php";
include_once "links.php";
?>

<head>
    
<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link rel="stylesheet" href="css/login.css">
 
</head>
<body>



<!------ Hospital login form ---------->

<form style="margin-top: 13%;" method="post" action="phpcode.php">
    <h1>Login Form</h1>
  <label>
    <p class="label-txt">ENTER HOSPITA NAME</p>
    <input type="text" name="name" class="input" required>
    <div class="line-box">
      <div class="line"></div>
    </div>
  </label>
 
  <label>
    <p class="label-txt">ENTER PASSWORD</p>
    <input type="password" name="password" class="input" required>
    <div class="line-box">
      <div class="line"></div>
    </div>
  </label>
 <div class="login">
  
  <a href="signup.php">Register Now</a>
  <button type="submit" name="login_btn">Login</button>

  </div>

</form>


</body>
</html>