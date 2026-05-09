<?php
include_once "header.php";
include_once "../db_connection.php";
?>

<head>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"  />
    <link rel="icon" href="google-forms.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lugrasimo&display=swap" rel="stylesheet">

</head>
<style>
body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

      
        .container {
            padding: 20px;
            width: 100%;
            overflow-x: auto; 
        }

      
        .table {
            width: 100%;
            margin-top: 20px;
            border: 1px solid #dee2e6;
        }

      
        .table th {
            background-color: #4e73df;
            color: #fff;
            text-align: center;
        }

       
        .table td {
            vertical-align: middle;
            text-align: center;
        }

       
        .no-records {
            text-align: center;
            padding: 10px;
        }


</style>
<body>
<div class="container mt-5">




<div class="container mt-5">
        <h3 class="text-center mb-4">Patient Accepted Test</h3>
        <div class="table-responsive"> 
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Center</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Time</th>
                        
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
<?php
$query ="SELECT * FROM accpt_test";
$query_run =mysqli_query($conn, $query);
if(mysqli_num_rows($query_run)> 0)
foreach($query_run as $accpt_test)
{
//echo $student['id'];
?>
 <tr>
                                <td><?php echo $accpt_test['id'] ?></td>
                                <td><?php echo $accpt_test['name'] ?></td>
                                <td><?php echo $accpt_test['email'] ?></td>
                                <td><?php echo $accpt_test['center'] ?></td>
                                <td><?php echo $accpt_test['message'] ?></td>
                                <td><?php echo $accpt_test['date'] ?></td>
                                <td><?php echo $accpt_test['time'] ?></td>
                                

    <!--button-->
    <td>
<a href="accpt_edit.php?accpt_id=<?php echo $data['id']; ?>" ><i class="fa-solid fa-pen"></i></a>
|
<a href="accpt_delete.php?accpt_id=<?php echo $accpt_test['id']; ?>"><i class="fa-solid fa-trash"></i></a>
    </td>
      <!--button-->
    </td>
    </tr>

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
</div>



    
<!----->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>