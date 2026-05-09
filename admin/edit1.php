<?php 

include_once "header.php";
include_once "../db_connection.php";
?>

<head>
<link rel="stylesheet" href="../assets/css/style.css">
</head>


<?php

$id = $_GET['id'];
$query = "SELECT * FROM pat_apt WHERE id = '{$id}'";
$sql = mysqli_query($conn, $query);
if(mysqli_num_rows($sql)>0){
    while($data = mysqli_fetch_assoc($sql)){
        ?>
<section class="appointment-area ptb-100">
<div class="container">
<div class="section-title">

<h2>Update Details</h2>
</div>
<div class="appointment-form">
<form action="update.php" method="POST">
<div class="row">
<div class="col-lg-6 col-md-6">
<div class="form-group">
<input id="create-username" name="id" hidden value="<?php echo $data['id']  ?>" type="text" placeholder="name"/>
<label> Name</label>
<input type="text" class="form-control" readonly required name="name" value="<?php echo $data['name'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label> Email</label>
<input type="email" class="form-control"  required name="email" value="<?php echo $data['email'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label> Gender</label>
<input type="text" class="form-control"  required name="gender" value="<?php echo $data['gender'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Age</label>
<input type="Text" class="form-control"  required name="age" value="<?php echo $data['age'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Number</label>
<input type="text" class="form-control"  required name="mob_no" value="<?php echo $data['mob_no'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Preferred Hospital</label>
<input type="text" class="form-control" required name="vac_center" value="<?php echo $data['vac_center'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Address</label>
<input type="text" class="form-control"  required name="address" value="<?php echo $data['address'] ?>">
</div>
</div>


<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Request</label>
<input type="text" class="form-control" required name="request" value="<?php echo $data['request'] ?>">
</div>
</div>
<div class="col-lg-12 col-md-6">
<div class="form-group">
<label style="text-align: center;">Your Vaccine	</label>
<input style="text-align: center;"  type="text" class="form-control" required name="vaccine" value="<?php echo $data['vaccine'] ?>">
</div>
</div>

<div class="col-lg-12 col-md-12">
<button  type="submit" name="submit" class="default-btn"><i class="flaticon-plane"></i>Update</button>
</div>
</div>
</form>
</div>
</div>
</section>

<?php
    }
}
?>
<?php include_once "footer.php" ?>