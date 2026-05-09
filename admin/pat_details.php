<?php 
include_once "header.php";
include_once "../db_connection.php";
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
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
        .card {
            border: none;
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
       
        .table th, .table td {
            text-align: center;
            padding: 12px;
        }
        .table th {
            background-color: #4e73df;
            color: #fff;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(78, 115, 223, 0.1);
        }
    </style>
</head>
<body>

<div class="container mt-5">
<h3 class="text-center mb-4">Patient Details</h3>
    <div class="row">
        <div class="col">
          
                <div class="card-body">
            
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Number</th>
                                    <th>Address</th>
                                    <th>Hospital</th>
                                    <th>Vaccine</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM pat_apt";
                                $query_run = mysqli_query($conn, $query);

                                if (mysqli_num_rows($query_run) > 0) {
                                    while ($student = mysqli_fetch_assoc($query_run)) {
                                        ?>
                                        <tr>
                                            <td><?php echo $student['name']; ?></td>
                                            <td><?php echo $student['email']; ?></td>
                                            <td><?php echo $student['gender']; ?></td>
                                            <td><?php echo $student['age']; ?></td>
                                            <td><?php echo $student['mob_no']; ?></td>
                                            <td><?php echo $student['address']; ?></td>
                                            <td><?php echo $student['vac_center']; ?></td>
                                            <td><?php echo $student['vaccine']; ?></td>
                                            <td>
                                            <a href="edit1.php?id=<?php echo $student['id']; ?>" ><i class="fa-solid fa-pen"></i></a>
                                                <a href="delete1.php?id=<?php echo $student['id']; ?>" >|<i class="fa-solid fa-trash"></i></a>

                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <tr>
                                        <td colspan="9" class="text-center">No Records Found</td>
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
    </div>
</div>

<?php include_once "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>