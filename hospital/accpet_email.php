<?php 
include_once "header.php";
include_once "../db_connection.php";
?>

<head>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
 
<tbody>
<section class="appointment-area ptb-100">
<div class="container">
<div class="section-title">

<h2>Appointment Email</h2>
</div>
<div class="appointment-form">
<form action="accpet_mailer.php" method="POST">
<div class="row">
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label> Name</label>
<input type="text" class="form-control" required  value="<?php echo  $_SESSION['nameee'] ?>" >
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label> Email</label>
<input type="email" class="form-control" required  name="email" id="email"  value="<?php echo  $_SESSION['emaill'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Preferred Hospital</label>
<input type="text" class="form-control" required  value="<?php echo  $_SESSION['center'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Message</label>
<input type="text" class="form-control" required value="<?php echo  $_SESSION['message'] ?>" >
</div>
</div>

<div class="col-lg-12 col-md-6">
<div class="form-group">
<label style="text-align: center;" >Your Vaccine</label>
<input  style="text-align: center;" type="text" class="form-control" required value="<?php echo  $_SESSION['vaccine'] ?>">
</div>
</div>

<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Appointment Time</label>
<input type="text" class="form-control" required value="<?php echo  $_SESSION['date'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Appointment Date</label>
<input type="txet" class="form-control" required  value="<?php echo  $_SESSION['time'] ?>">
</div>
</div>

<div class="col-lg-12 col-md-12">
<button type="submit" class="default-btn"><i class="flaticon-plane"></i>Email Send</button>
</div>
</div>
</form>
</div>
</div>
</section>


<?php include_once "footer.php" ?>
