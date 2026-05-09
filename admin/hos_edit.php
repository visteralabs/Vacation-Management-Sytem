<head>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<?php 

include_once "header.php";

?>


<?php

include_once "../db_connection.php";
 $id = $_GET['id'];
 $query = "SELECT * FROM hos_signup WHERE id = $id ";


$sql = mysqli_query($conn, $query);
if(mysqli_num_rows($sql)>0){
    while($data = mysqli_fetch_assoc($sql)){
        ?>
<section class="appointment-area ptb-100">
<div class="container">

<div class="section-title">
<h2>Update Hospital</h2>
</div>

<div class="appointment-form">
<form action="hos_update.php" method="POST">
<div class="row">
<div class="col-lg-12 col-md-6">
<div class="form-group">

<input style="text-align: center;" type="hidden" class="form-control" name="id" value="<?php echo $data['id']  ?>">
<input style="text-align: center;" type="text" class="form-control" name="name" value="<?php echo $data['name']  ?>">
<input style="text-align: center;" type="text" class="form-control" name="email" value="<?php echo $data['email']  ?>">

</div>
</div>

<div class="col-lg-12 col-md-12">
<button type="submit" class="default-btn">Update Hospital </button>
</div>
</section>


<?php
    }
}
?>

<?php include_once "footer.php" ?> 