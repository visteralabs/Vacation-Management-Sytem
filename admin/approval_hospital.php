<?php 
include_once "header.php";
include_once "../db_connection.php";
?>
  <head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  </head>

  <body>

   
    <main role="main">

      <section class="jumbotron text-center">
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

    echo"<h5>No Record found</h5>";
}
?>
          
        </div>
          
      </section>

    </main>


 
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
  </body>
</html>
