<?php include "header.php";?>
<?php include_once "../db_connection.php";?>

<head>
<link rel="stylesheet" href="../assets/css/style.css">
</head>



<?php
 $editid = $_GET['vac_id'];
 $query = "SELECT * FROM vaccination WHERE vac_id = '{$editid}'";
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
<form action="vac_update.php" method="POST">
<div class="row">
<div class="col-lg-12 col-md-6">
<div class="form-group">

<input style="text-align: center;" type="hidden" class="form-control" name="vac_id" value="<?php echo $data['vac_id']  ?>">
<input style="text-align: center;" type="text" class="form-control" name="vac_name" value="<?php echo $data['vac_name']  ?>">
</div>
</div>

<div class="col-lg-12 col-md-12">
<button type="submit" class="default-btn">Update Vaccine</button>
</div>
</section>

<?php
    }
}
?>

<?php include_once "footer.php" ?> 