<head>

   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <!-- Custom fonts for this template-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
         rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
 

</head>

<?php 

include_once "../db_connection.php";
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="row">
    <div class="col-md-12">
        <div class="card">
 
<div class="card-body">
    <table class="table table-bordered">
<?php

$query ="SELECT * FROM hos_signup where request='pending' ";
$query_run =mysqli_query($conn, $query);
if(mysqli_num_rows($query_run)> 0)
foreach($query_run as $student)
{

    
?>

    <tr><th><td>Your Name</td></th><td><?=$student['name'];?></td></tr>
    <tr><th><td>Your Email</td></th><td><?=$student['email'];?></td></tr>

   <?php 
   $status=$student['request'];
   if(($status=='approve')||($status=='reject')){
    echo "<tr><th><td colspan='2'> <p style='margin-top:1%'  align='center'><i class='fa fa-print fa-2x' style='cursor: pointer;'  onclick='window.print()'></i></p></td></th></tr> ";
   }
   else{
    ?>


    <tr><th><td colspan="2">Do You Want to <a href="approve_hos.php?id=<?php echo $student['id'] ?>"><button class="btn btn-outline-success"> Approve</button></a> |
    <a href="reject_hos.php?id=<?php echo $student['id'] ?>"><button class="btn btn-outline-danger"> Reject</button></a></td></th>
</tr>
<?php
   
}
   ?>

<?php

}
else{

    echo"<h5>No Record found</h5>";
}
?>
       
        </tbody>
    </table>
</div>
</div>
    </div>
</div>




<?php 
include_once "footer.php"
?>