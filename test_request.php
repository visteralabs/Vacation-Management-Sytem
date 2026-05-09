<?php include "links.php"?>
<?php include "header.php"?>
<?php include "db_connection.php"?>


<?php 
$id = $_GET['id'];
$fetch_sql="Select * From hos_signup where id='{$id}'";
$res = mysqli_query($conn, $fetch_sql);
$total_rows = mysqli_num_rows($res);
if ($total_rows != 0){
while($data = mysqli_fetch_assoc($res)){
$center = $data['name'];
$hos_email = $data['email'];
};
};

if (isset($_POST['fixed2'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $mob_no = $_POST['mob_no'];
    $address = $_POST['address'];
    $center = $_POST['vac_center'];
    $reason = $_POST['reason'];
    $textarea = $_POST['textarea'];
    $insert_sql = "Insert Into pat_test(name,email,gender,age,mob_no,address,vac_center,reason,textarea,request) values('{$name}','{$email}','{$gender}','{$age}','{$mob_no}','{$address}','{$center}','{$reason}','{$textarea}','pending')";
    $result = mysqli_query($conn, $insert_sql);
    if ($result) {
        echo "<script>alert('Your request successfully submitted, you will be replied within 24     hours at your mail.');</script>";
        echo "<script>window.location.href='hospital.php'</script>";
    } else {
        echo "<script>alert('error occured')</script>";
    };

};
?>



<section class="page-title-area">
<div class="container">
<div class="page-title-content">
<h2>Covid Test</h2>
<ul>
<li><a href="main.php">Home</a></li>
<li>Covid Test Request</li>
</ul>
</div>
</div>
</section>


<section class="appointment-area ptb-100">
<div class="container">
<div class="section-title">
<span class="sub-title">Covid Test Request</span>
<h2>Book An Appointment For Covid Test</h2>
</div>
<div class="appointment-form">
<form method="POST" action="test_request.php">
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
<input type="email" value="<?php echo $_SESSION['SESSION_EMAIL'] ?>"  class="form-control" name="email" placeholder="Your Email" required>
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
$fetch_sql = "Select * from hos_signup where id='{$id}'";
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
<label for="reason">Reason For Covid Test</label>
<select class="form-select form-control" name="reason" for="reason" id="" required>
        <option selected>Fever</option>
        <option>Shortness of breath or difficulty breathing</option>
        <option>Cough</option>
        <option>New loss of taste or smell</option>
        <option>Sore throat</option>
        <option>Fatigue</option>
        <option>Muscle or body aches</option>
        <option>Nausea or vomiting</option>
</select>

</div>
</div>

<div class="col-lg-12 col-md-12">
<div class="form-group">
<label for="vac_center">Symptoms</label>
<textarea name="textarea" row="5" cols="100" class="form-control" required></textarea>
</div>
</div>


<div class="col-lg-12 col-md-12">
<button type="submit" name="fixed2" class="default-btn"><i class="flaticon-plane"></i>Book Appointment</button>
</div>


</div>
</form>
</div>
</div>
</section>


<?php include "footer.php"?>
