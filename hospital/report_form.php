<?php 
include_once "header.php";
include_once "../db_connection.php";
?>

<head>
<link rel="stylesheet" href="../assets/css/style.css">
</head>


<?php

$id = $_GET['id'];
$query = "SELECT * FROM pat_test WHERE id = '{$id}'";
$sql = mysqli_query($conn, $query);
if(mysqli_num_rows($sql)>0){
    while($data = mysqli_fetch_assoc($sql)){
        ?>
<section class="appointment-area ptb-100">
<div class="container">
<div class="section-title">

<h2>Covid Test Report</h2>
</div>
<div class="appointment-form">
<form action="report_php.php" method="POST">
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
<label>Email</label>
<input type="email" class="form-control" readonly required name="email" value="<?php echo $data['email'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Mobile No</label>
<input type="text" class="form-control" readonly required name="mob_no" value="<?php echo $data['mob_no'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label> Hospital</label>
<input type="text" class="form-control" readonly required name="hospital" value="<?php echo $data['vac_center'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Gender</label>
<input type="text" class="form-control" readonly required name="gender" value="<?php echo $data['gender'] ?>">
</div>
</div>

<div class="col-lg-6 col-md-6">
<div class="form-group">
<label >Covid Result	</label>
<input   type="text" class="form-control" required name="result"  placeholder="Enter CovidResult">
</div>
</div>



<div class="col-lg-12 col-md-12">
<button  type="submit" name="submit_report" class="default-btn">Report Send</button>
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