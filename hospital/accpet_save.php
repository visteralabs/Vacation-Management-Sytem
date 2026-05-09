<?php 

include_once "header.php";
include_once "../db_connection.php";
?>

<head>
<link rel="stylesheet" href="../assets/css/style.css">
</head>


<?php
$_SESSION['message'] = "Your Request Has Been Approved";
$id = $_GET['id'];
$query = "SELECT * FROM pat_apt WHERE id = '{$id}'";
$sql = mysqli_query($conn, $query);
if(mysqli_num_rows($sql)>0){
    while($data = mysqli_fetch_assoc($sql)){
        ?>
<section class="appointment-area ptb-100">
<div class="container">
<div class="section-title">

<h2>Save Appointment</h2>
</div>
<div class="appointment-form">
<form action="phpcode.php" method="POST">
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
<input type="email" class="form-control" readonly required name="email" value="<?php echo $data['email'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Preferred Hospital</label>
<input type="text" class="form-control" readonly required name="center" value="<?php echo $data['vac_center'] ?>">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Message</label>
<input type="text" class="form-control" readonly required name="message" value="<?php echo $_SESSION['message'] ?>">
</div>
</div>

<div class="col-lg-12 col-md-6">
<div class="form-group">
<label style="text-align: center;">Your Vaccine	</label>
<input style="text-align: center;" readonly type="text" class="form-control" required name="vaccine" value="<?php echo $data['vaccine'] ?>">
</div>
</div>

<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Appointment Time</label>
<input type="time" class="form-control" required name="date" placeholder="2021-10-09">
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Appointment Date</label>
<input type="date" class="form-control" required name="time" placeholder="2021-10-09">
</div>
</div>

<div class="col-lg-12 col-md-12">
<button  type="submit" name="submit" class="default-btn"><i class="flaticon-plane"></i> Send</button>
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