<?php include "header.php" ?>
<?php include_once "../db_connection.php"; ?>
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


?>
      <!-- Begin Page Content -->
      <div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Content Row -->
<div class="row">

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1"><a href="All_appointments.php" style="text-decoration: none;">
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
                        <a href="accepted_appointments.php" style="text-decoration: none;">Accepted Vaccination Requests</a></div>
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
                        <a href="rejected_appointments.php" style="text-decoration: none;">Rejected Vaccination Requests</a></div>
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
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        <a href="All_requests.php" style="text-decoration: none;">Total Covid Test Requests</a></div>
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
                        <a href="accepted_requests.php" style="text-decoration: none;">Accepted Covid Test Requests</a></div>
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
                        <a href="rejected_requests.php" style="text-decoration: none;">Rejected Covid Test Requests</a></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $_SESSION['rejected'] ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fa-solid fa-calendar-xmark fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

               
<?php 
include_once "footer.php";
?>