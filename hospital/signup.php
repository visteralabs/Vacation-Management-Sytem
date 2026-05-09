<?php include_once "../db_connection.php";?>
<?php include "links.php";?>


<head>
   
<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link rel="stylesheet" href="css/login.css">

</head>
<body>

<!------ Hospital Signup Form ---------->

<form style="margin-top: 13%;" method="post" action="phpcode.php">
    <h1>Register Your Hospital</h1>
  <label>
    <p class="label-txt">ENTER HOSPITAL NAME</p>
    <input type="text" name="name" class="input" required>
    <div class="line-box">
      <div class="line"></div>
    </div>
  </label>
 
  <label>
    <p class="label-txt">ENTER hOSPITAL EMAIL</p>
    <input type="text" name="email" class="input" required>
    <div class="line-box">
      <div class="line"></div>
    </div>
  </label>

  <label>
    <p class="label-txt">ENTER HOSPITAL NUMBER</p>
    <input type="text" name="number" class="input" required>
    <div class="line-box">
      <div class="line"></div>
    </div>
  </label>

  <label>
    <p class="label-txt">ENTER  PASSWORD</p>
    <input type="password" name="password" class="input" required>
    <div class="line-box">
      <div class="line"></div>
    </div>
  </label>
  
  <div class="login">
 
  
  <a href="index.php">Login Form</a>
  <button type="submit" name="signup_submit" >REGISTER NOW</button>
  </div>
 

</form>

<?php


?>





</body>
</html>