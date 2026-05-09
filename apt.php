<?php include "links.php"?>
<?php include "header.php"?>
<?php include "db_connection.php"?>



<?php
require "db_connection.php";

if (isset($_POST['fixed'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $mob_no = $_POST['mob_no'];
    $address = $_POST['address'];
    $vaccine = $_POST['vaccine'];
    $center = $_POST['vac_center'];
    
    // Check if email already exists
    $usercheck = "SELECT * FROM pat_apt WHERE email='$email'";
    $resultt = mysqli_query($conn, $usercheck);
    $count = mysqli_num_rows($resultt);
    
    if ($count > 0) {
        echo "<script>alert('This email is already registered.');</script>";
        echo "<script>window.location.href='hospital.php'</script>";
    } else {
        // Proceed with insertion
        $insert_sql = "INSERT INTO pat_apt (name, email, gender, age, mob_no, address, vaccine, vac_center, request) 
                       VALUES ('$name', '$email', '$gender', '$age', '$mob_no', '$address', '$vaccine', '$center', 'pending')";
        $result = mysqli_query($conn, $insert_sql);
        
        if ($result) {
            echo "<script>alert('You are Successfully Registered');</script>";
            echo "<script>window.location.href='hospital.php'</script>";
        } else {
            echo "<script>alert('Error occurred');</script>";
        }
    }
}
?>

<section class="page-title-area">
<div class="container">
<div class="page-title-content">
<h2>Appointment</h2>
<ul>
<li><a href="main.php">Home</a></li>
<li>Appointment</li>
</ul>
</div>
</div>
</section>


<section class="appointment-area ptb-100">
<div class="container">
<div class="section-title">
<span class="sub-title">Appointment</span>
<h2>Book an Appointment</h2>
</div>
<div class="appointment-form">
<form method="POST" action="apt.php">
<div class="row">
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Your Name</label>
<input type="text" class="form-control" name="name" placeholder="Your Name" required>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Your Email</label>
<input type="email" class="form-control" name="email" placeholder="Your Email"  required>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Gender</label>
<div class="select-box">
<select class="form-control" name="gender">
<option>Male</option>
<option>Female</option>
<option>Prefer Not To Say</option>
</select>
</div>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Age</label>
<input type="text" name="age" class="form-control" placeholder="Your age" required>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Mobile No</label>
<input type="text" name="mob_no" class="form-control" placeholder="Your Mobile No" required>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label>Address</label>
<input type="text" name="address" class="form-control" placeholder="Your address"required>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label for="vac_center">Preferred Center For Vaccination</label>

<?php 

$id = $_GET['id'];
$fetch_sql = "Select * from hos_signup where id = '{$id}' ";
$res = mysqli_query($conn, $fetch_sql);
$total_rows = mysqli_num_rows($res);
if ($total_rows != 0){
    while ($data = mysqli_fetch_assoc($res)){
       ?> 
       <input type="text" name="vac_center" class="form-control" placeholder="Your address" readonly value="<?php echo $data['name']?>" required>
    <?php
    };
};
?>
</div>
</div>
<div class="col-lg-6 col-md-6">
<div class="form-group">
<label for="vac_center">Vaccines</label>
<select class="form-select form-control" name="vaccine" for="vaccine" id="" required>
        <option selected disabled>Select---</option>
<?php 
 $fetch_sql = "SELECT * FROM vaccination";
 $resu = mysqli_query($conn, $fetch_sql);
 $total_rows = mysqli_num_rows($resu);
 if ($total_rows != 0) {
     while ($data = mysqli_fetch_assoc($resu)) {
         ?>
         <option value="<?php echo $data['vac_name'] ?>"><?php echo $data['vac_name'] ?>
         </option>
         <?php
     };
 };
 ?>
</select>

</div>
</div>

<div class="col-lg-12 col-md-12">
<button type="submit" name="fixed" class="default-btn"><i class="flaticon-plane"></i> Book Appointment</button>
</div>


</div>
</form>
</div>
</div>
</section>


<?php include "footer.php"?>