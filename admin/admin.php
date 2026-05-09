<?php include "header.php";
include_once "../db_connection.php";
?>

<?php 

$query="select count(id) as id from pat_apt";
$sql= mysqli_query($conn ,$query);
$row=mysqli_fetch_assoc($sql);
$_SESSION['totalapt'] = $row['id'];


$query="select count(id) as id from hos_signup";
$sql= mysqli_query($conn ,$query);
$row=mysqli_fetch_assoc($sql);
$_SESSION['totaluser'] = $row['id'];


?>
<?php 
$query="SELECT COUNT(id) as id 
FROM pat_apt 
WHERE request = 'approve';";
$sql =mysqli_query($conn,$query);
$row = mysqli_fetch_array($sql);
$_SESSION['accept'] = $row['id'];


?>
<?php 
$query="SELECT COUNT(id) as id 
FROM pat_apt 
WHERE request = 'reject';";
$sql =mysqli_query($conn,$query);
$row = mysqli_fetch_array($sql);
$_SESSION['reject'] = $row['id'];

$query="select count(id) as id from pat_test";
$sql= mysqli_query($conn ,$query);
$row=mysqli_fetch_assoc($sql);
$_SESSION['totalcovid'] = $row['id'];


$query="SELECT COUNT(id) as id 
FROM pat_test
WHERE request = 'approve';";
$sql =mysqli_query($conn,$query);
$row = mysqli_fetch_array($sql);
$_SESSION['accepted'] = $row['id'];


$query="SELECT COUNT(id) as id 
FROM pat_test 
WHERE request = 'reject';";
$sql =mysqli_query($conn,$query);
$row = mysqli_fetch_array($sql);
$_SESSION['rejected'] = $row['id'];

$query="SELECT COUNT(id) as id 
FROM hos_signup
WHERE request = 'pending';";
$sql =mysqli_query($conn,$query);
$row = mysqli_fetch_array($sql);
$_SESSION['pending_hos'] = $row['id'];


$query="SELECT COUNT(id) as id 
FROM hos_signup
WHERE request = 'approve';";
$sql =mysqli_query($conn,$query);
$row = mysqli_fetch_array($sql);
$_SESSION['accepted_hos'] = $row['id'];


$query="SELECT COUNT(id) as id 
FROM hos_signup 
WHERE request = 'reject';";
$sql =mysqli_query($conn,$query);
$row = mysqli_fetch_array($sql);
$_SESSION['rejected_hos'] = $row['id'];

$query="select count(vac_id) as id from vaccination";
$sql= mysqli_query($conn ,$query);
$row=mysqli_fetch_assoc($sql);
$_SESSION['totalvaccine'] = $row['id'];

$query="select count(id) as id from hos_signup";
$sql= mysqli_query($conn ,$query);
$row=mysqli_fetch_assoc($sql);
$_SESSION['total_hos'] = $row['id'];


?>
      <!-- Begin Page Content -->
      <div class="container-fluid">

<!-- Page Heading -->


<!-- Content Row -->
<div class=" row">



<section class="jumbotron text-center col-xl-12 col-md-12 mb-12">
<h1>Hospital Arroval</h1>  

<div class="container">
      <?php


$query ="SELECT * FROM hos_signup where request='pending' ";
$query_run =mysqli_query($conn, $query);
if(mysqli_num_rows($query_run)> 0)
foreach($query_run as $student)
{


?>
          
              <h1 class="jumbotron-heading"><?php echo $student['name'];?></h1>
                <p class="lead text-muted"><?php echo $student['email']; ?></p>
                <p>
                  <a href="approve_hos.php?id=<?php echo $student['id'] ?>" class="btn btn-primary my-2">Accept</a>
                  <a href="reject_hos.php?id=<?php echo $student['id'] ?>" class="btn btn-secondary my-2">Reject</a>
                </p>
              <?php

}

else{

echo"<h5>No Hospital Request Found </h5>";
}
?>
    
  </div>
    
</section>


    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><a href="#" style="text-decoration: none;">
                            Total Vaccination Requests</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['totalapt'] ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Accepted Vaccination Requests</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['accept']  ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-square-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
    <!-- Pending Requests Card Example -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Rejected Vaccination Requests</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['reject']?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-calendar-xmark fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>







<!-- Content Row -->
<div class="row">

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Total Covid Test Requests</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['totalcovid'] ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Accepted Covid Test Requests</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['accepted']; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-square-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Rejected Covid Test Requests</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['rejected'] ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-calendar-xmark fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Pending Hospital LogIn Request</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['pending_hos'] ?></div>
                    </div>
                    <div class="col-auto">
                    <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Accepted Hospital Log In Request</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['accepted_hos'] ?></div>
                    </div>
                    <div class="col-auto">
                    <i class="fa-solid fa-square-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Rejected Hospital Log In Request</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['rejected_hos'] ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-calendar-xmark fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Total vaccines Registered In Hospitals</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['totalvaccine']; ?></div>
                    </div>
                    <div class="col-auto">
                    <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Total Hospitals Available</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['total_hos'] ?></div>
                    </div>
                    <div class="col-auto">
                    <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-12 col-md-6 mb-4">
        <div class="card border-bottom-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        <a href="#" style="text-decoration: none;">Accepted Hospital Log In Request</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['accepted_hos'] ?></div>
                    </div>
                    <div class="col-auto">
                    <i class="fa-solid fa-square-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
  



</div>



</div>
    

<?php 
require_once "footer.php";
?>