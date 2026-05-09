<?php
session_start();
include 'db_connection.php';
$msg = "";

if (isset($_POST['submit'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, md5($_POST['password']));
    $sql = "SELECT * FROM users WHERE email='{$email}' AND password='{$password}'";
    $result = mysqli_query($conn, $sql);
   
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        if (empty($row['code'])) {
            
            echo "<script>window.location.href='apt.php';</script>";
        } else {
            $_SESSION['name'] = $row['name'];
            $_SESSION['SESSION_EMAIL'] = $email;
            echo "<script>window.location.href='index.php';</script>";
        }
    } else {
        
        $msg = "<div class='alert alert-danger'>Email or password do not match.</div>";
    }
}

?>

<?php include "links.php"?>

<head>
    
    <link href="//fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/af562a2a63.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style.css">

</head>
<body>

<section class="w3l-mockup-form" style=" margin-top: 15%;">
        <div class="container">
            <div class="workinghny-form-grid">
            <div class="main-mockup" style="  box-shadow: 2px 9px 30px -17px black;">
                    <div class="w3l_form align-self">
                    </div>
                    <div class="content-wthree">
                        <h2>Login Now</h2>
                        <?php echo $msg; ?>
                        <form action="" method="post">
                            <input type="email" class="email" name="email" placeholder="Enter Your Email" required>
                            <input type="password" class="password" name="password" placeholder="Enter Your Password" style="margin-bottom: 2px;" required>
                            <p><a href="forgot-password.php" style="margin-bottom: 15px; display: block; text-align: right;">Forgot Password?</a></p>
                            <button name="submit" name="submit" class="btn" type="submit">Login</button>
                        </form>
                        <div class="social-icons">
                            <p>Create Account! <a href="register.php">Register</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


 <script src="js/jquery.min.js"></script>

</body>
</html>