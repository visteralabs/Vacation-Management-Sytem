<?php
include_once "header.php";
include_once "../db_connection.php";

$query = "SELECT * FROM pat_test WHERE request='approve'";
$sql = mysqli_query($conn, $query);
$total = mysqli_num_rows($sql);

?>


<head>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
</head>
<body>
    <div class="container mt-5">
        <h3 class="text-center mb-4">Accepted Covid Test Requests</h3>
        <div class="table-responsive"> 
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Mobile No</th>
                        <th>Address</th>
                        <th>Hospital</th>
                        <th>Cause</th>
                        <th>Symptoms</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($total > 0) {
                        while ($data = mysqli_fetch_assoc($sql)) {
                    ?>
                            <tr>
                                <td><?php echo $data['name'] ?></td>
                                <td><?php echo $data['email'] ?></td>
                                <td><?php echo $data['gender'] ?></td>
                                <td><?php echo $data['age'] ?></td>
                                <td><?php echo $data['mob_no'] ?></td>
                                <td><?php echo $data['address'] ?></td>
                                <td><?php echo $data['vac_center'] ?></td>
                                <td><?php echo $data['reason'] ?></td>
                                <td><?php echo $data['textarea'] ?></td>
                                <td><?php echo $data['request'] ?></td>
                                <td><a href="accpeted_save.php?id=<?php echo $data['id']; ?>" ><i class="fa-regular fa-paper-plane"></i></a> </td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="9" class="text-center no-records">No Pending Requests</td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
    include 'footer.php';
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
