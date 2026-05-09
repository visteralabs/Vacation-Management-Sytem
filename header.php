<!-- login failed error -->

            <?php 
            session_start(); 
            if(isset($_SESSION['errorMessage'])){
            header('Location:index.php');
            echo $_SESSION['errorMessage'];
            unset($_SESSION['errorMessage']);
            }
            ?>

<?php include "links.php"?>

<!------------------Nav Start -------------------->
<head>
    <style>
        .fa-syringe{
            font-size: 20px;
            color: #fff;
           

        }

    </style>
</head>
<div class="navbar-area navbar-style-two">
<div class="cognizance-responsive-nav">
<div class="container">
<div class="cognizance-responsive-menu">
<div class="logo">
<a class="navbar-brand" href="index.php">
<a class="nav-brand" href="index.php"><img src="../vms/vms logo.png" alt=""><i class="fa-solid fa-syringe fa-lg"></i></a>
</a>
</div>
</div>
</div>
</div>
<div class="cognizance-nav">
<div class="container">
<nav class="navbar navbar-expand-md navbar-light">
<a class="navbar-brand" href="index.php">
<a class="nav-brand" href="index.php"><img src="../vms/vms logo.png" width="400px" height="400px" alt="logo"> <i class="fa-solid fa-syringe fa-lg"></i></a>
</a>
<div class="collapse navbar-collapse mean-menu">
<ul class="navbar-nav">
<li class="nav-item"><a href="index.php" class="nav-link active">Home </i></a></li>
<li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
<li class="nav-item"><a href="hospital_btn.php" class="nav-link active">Hospital</i></a></li>
<li class="nav-item"><a href="covid_report_btn.php" class="nav-link">Covid Report</a></li>
<li class="nav-item"><a href="contact-btn.php" class="nav-link">Contact</a></li>

<?php
if(isset($_SESSION['SESSION_EMAIL'])){
?>
<li class="nav-item"><a href="profile.php" class="nav-link">Profile</a></li>
<?php 
}
else{
}

?>

</ul>

<?php

if(isset($_SESSION['SESSION_EMAIL'])){
                    ?>
<div class="others-option d-flex align-items-center">
<div class="option-item">
<a href="logout.php" class="default-btn">Logout<i class="fa-solid fa-right-from-bracket"></i></a>
</div>
</div>
<?php
}
else{
?>

<div class="others-option d-flex align-items-center">
<div class="option-item">
<a href="login.php" class="default-btn">Login<i class="fa-solid fa-user-plus"></i></a>
</div>
</div>

<?php
}
?>

</div>
</nav>
</div>
</div>

<div class="others-option-for-responsive">
<div class="container">
<div class="dot-menu">
<div class="inner">
<div class="circle circle-one"></div>
<div class="circle circle-two"></div>
<div class="circle circle-three"></div>
</div>
</div>
<div class="container">
<div class="option-inner">
<div class="others-option">
<div class="option-item">
<a href="login.php" class="default-btn"><i class="flaticon-open-book"></i>Login</a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>


<div class="search-overlay">
<div class="d-table">
<div class="d-table-cell">
<div class="search-overlay-layer"></div>
<div class="search-overlay-layer"></div>
<div class="search-overlay-layer"></div>
<div class="search-overlay-close">
<span class="search-overlay-close-line"></span>
<span class="search-overlay-close-line"></span>
</div>
<div class="search-overlay-form">
<form>
<input type="text" class="input-search" placeholder="Search here...">
<button type="submit"><i class="bx bx-search-alt"></i></button>
</form>
</div>
</div>
</div>
</div>