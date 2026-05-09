<?php include "header.php"?>

<?php




 ?>
<?php
include "db_connection.php";

$email = $_SESSION['SESSION_EMAIL'];
$query = "select * from users where email ='$email'";
$sql = mysqli_query($conn , $query);
if(mysqli_num_rows($sql) > 0){
    while($rows = mysqli_fetch_assoc($sql)){
        ?>
<?php include "links.php"?>

<section class="page-title-area">
<div class="container">
<div class="page-title-content">
<h2>Profile</h2>
<ul>
<li><a href="main.php">Home</a></li>
<li>Profile</li>
</ul>
</div>
</div>
</section>


<section class="appointment-area ptb-100">
<div class="container">
<div class="section-title">
<span class="sub-title">Profile</span>
<h2>Update Your Profile</h2>
</div>
<div class="appointment-form" style="  box-shadow: 0 8px 16px 0 rgba(79, 131, 228, 0.2);">
<form  action="update.php" method="POST">
<div class="row">
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Your Name</label>
<input type="text" class="form-control" name="name"  value="<?php echo $rows['name']?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Your Number</label>
<input type="text" class="form-control" name="phone" value="<?php echo $rows['phone']?>" >
</div>
</div>

<div class="col-lg-12 col-md-12">
<div class="form-group">
<label style="text-align: center;">Your Email</label>
<input style="text-align: center;" type="email" class="form-control" name="email" value="<?php echo $rows['email']?>" >
</div>
</div> 


<div class="col-lg-12 col-md-12">
<button type="submit" class="default-btn"><i class="flaticon-plane"></i>Save Change</button>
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

