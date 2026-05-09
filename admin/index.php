<?php include "links.php"
?>
<head>
   
<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<link rel="stylesheet" href="css/login.css">
    

   <style>
    @media (max-width: 768px) {
            form {
                margin: 50px auto;
                padding: 10px;
                margin-top:30%;
            }
            h1 {
                font-size: 24px;
                margin-bottom: 20px;
            }
            .label-txt {
                font-size: 12px;
                top: -30px;
            }
        }
   </style>


</head>
<body>



<!------ Include the above in your HEAD tag ---------->

<form style="margin-top: 18%;" method="post" action="code.php">
    <h1>Login Form</h1>
  <label>
    <p class="label-txt">ENTER YOUR USERNAME</p>
    <input type="text" name="name" class="input" required>
    <div class="line-box">
      <div class="line"></div>
    </div>
  </label>
 
  <label>
    <p class="label-txt">ENTER YOUR PASSWORD</p>
    <input type="text" name="password" class="input" required>
    <div class="line-box">
      <div class="line"></div>
    </div>
  </label>
 

 <div class="login">

  <button type="submit" name="login_btn">Login</button>

  </div>

  
 
</form>


</body>
</html>