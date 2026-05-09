<head>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<?php 

include_once "header.php";
include_once "../db_connection.php";?>



<?php

 $editid = $_GET['accpt_id'];
 $query = "SELECT * FROM accpt_test WHERE id = '{$editid}'";
$sql = mysqli_query($conn, $query);
if(mysqli_num_rows($sql)>0){
    while($data = mysqli_fetch_assoc($sql)){
        ?>
<section class="appointment-area ptb-100">
<div class="container">

<div class="section-title">
<h2>Update Vaccine</h2>
</div>

<div class="appointment-form">
<form action="accept_test.php" method="POST">
<div class="row">
<div class="col-lg-12 col-md-6">
<div class="form-group">

<input style="text-align: center;" type="hidden" class="form-control" name="id" value="<?php echo $data['id']  ?>">
<input style="text-align: center;" type="text" class="form-control" name="name" value="<?php echo $data['name']  ?>">
<input style="text-align: center;" type="text" class="form-control" name="email" value="<?php echo $data['email']  ?>">
<input style="text-align: center;" type="text" class="form-control" name="center" value="<?php echo $data['center']  ?>">
<input style="text-align: center;" type="text" class="form-control" name="message" value="<?php echo $data['message']  ?>">
<input style="text-align: center;" type="text" class="form-control" name="date" value="<?php echo $data['date']  ?>">
<input style="text-align: center;" type="text" class="form-control" name="time" value="<?php echo $data['time']  ?>">
</div>
</div>

<div class="col-lg-12 col-md-12">
<button type="submit" class="default-btn">Update Vaccine</button>
</div>
</div>
</section>

<?php
    }
}
?>

<?php include_once "footer.php" ?> 