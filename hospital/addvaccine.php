<head>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<?php 

include_once "header.php";
include_once "../db_connection.php";
?>

<section class="appointment-area ptb-100">
<div class="container">
<div class="section-title">

<h2>Add New Vaccine</h2>
</div>
<div class="appointment-form">
<form action="phpcode.php" method="POST">
<div class="row">
<div class="col-lg-12 col-md-6">
<div class="form-group">

<input style="text-align: center;" type="text" class="form-control" name="vac_name" required placeholder="Vaccine Name">
</div>
</div>

<div class="col-lg-12 col-md-12">
<button type="submit" name="registered" class="default-btn"><i class="flaticon-plane"></i>Add Vaccine</button>
</div>
</section>

<?php include_once "footer.php" ?>