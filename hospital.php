<?php include "links.php"?>
<?php include "header.php"?>
<?php include "db_connection.php"?>
<div class="row">
<head>
  <style>
    .card-title{
      font-size: 30px;
      font-weight: bold  ;

    }
  </style>
</head>
<section class="page-title-area">
<div class="container">
<div class="page-title-content">
<h2>Our Registered Hospitals</h2>
<ul>
<li><a href="index.html">Home</a></li>
<li>Hospitals</li>
</ul>
</div>
</div>
</section>



<?php
$fetch_sql = "SELECT * FROM hos_signup WHERE request='approve' ";
$result = mysqli_query($conn, $fetch_sql);
if ($result) {
  while ($data = mysqli_fetch_assoc($result)) {
    ?>
    <!-- Start Single Gallery -->
 

      <div class="card text-center" style="margin-top: 5%;">
    
    <div class="card-body">
      <h5 class="card-title"><?php echo $data['name'] ?></h5>
      <p class="card-text">Hospital Email:
              <?php echo $data['email'] ?></p>
              <a href="test_request.php?id=<?php echo $data['id'] ?>" class="btn btn-primary" style="background-color:#4F87FB; border:#2ba3af">Covid Test
              Request</a>
              <a href="apt.php?id=<?php echo $data['id'] ?>" class="btn btn-primary" style="background-color:#4F87FB; border:#2ba3af">Vaccine
              Register</a>
    </div>
    
  </div>
    <?php
  }
}
?>
        </div>
