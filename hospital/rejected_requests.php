<?php
include_once "header.php";
include_once "../db_connection.php";
?>

<head>
  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Global Styles */
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        .container {
            padding: 20px;
        }
        
        .card-title {
            color: #4e73df;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 14px;
        }

        /* Table Styles */
        .table {
            background-color: #fff;
        }
        .table th, .table td {
            text-align: center;
            vertical-align: middle;
            padding: 12px;
        }
        .table th {
            background-color: #4e73df;
            color: #fff;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(78, 115, 223, 0.1);
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container mt-5">
<h3 class="text-center mb-4">Rejected Covid Test Requests</h3>
  
        <div class="card-body">
      
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Names</th>
                            <th>Emails</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Number</th>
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
                        $query = "SELECT * FROM pat_test WHERE request='reject'";
                        $sql = mysqli_query($conn, $query);
                        $total = mysqli_num_rows($sql);

                        // Save the total in session
                        $_SESSION['rejected'] = $total;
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
                                    <td><a href="rejected_save.php?id=<?php echo $data['id']; ?>" ><i class="fa-regular fa-paper-plane"></i></a> </td>
            
                                </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="9" class="text-center">No Pending Requests</td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
