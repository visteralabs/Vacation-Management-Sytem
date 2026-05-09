<?php include_once "../db_connection.php"; ?>
<?php include "links.php"; ?>



<head>
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        .container {
            margin-top: 20px;
        }
        .table th, .table td {
            vertical-align: middle !important;
        }
        .print-icon {
            cursor: pointer;
            color: #4e73df;
        }
        .print-icon:hover {
            color: #2e59d9;
        }
        .btn-custom {
            margin: 5px;
        }
    </style>
</head>

<body>
    <div class="container" style="margin-top: 12%;">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        <table class="table table-bordered">
                            <?php
                            $id = $_GET['id'];
                            $query = "SELECT * FROM pat_apt WHERE id=$id";
                            $query_run = mysqli_query($conn, $query);

                            if (mysqli_num_rows($query_run) > 0) {
                                foreach ($query_run as $student) {
                            ?>
                                    <tr>
                                        <th>Your Name</th>
                                        <td><?= htmlspecialchars($student['name']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Your Email</th>
                                        <td><?= htmlspecialchars($student['email']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Gender</th>
                                        <td><?= htmlspecialchars($student['gender']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Age</th>
                                        <td><?= htmlspecialchars($student['age']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Mobile No</th>
                                        <td><?= htmlspecialchars($student['mob_no']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Address</th>
                                        <td><?= htmlspecialchars($student['address']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Hospital</th>
                                        <td><?= htmlspecialchars($student['vac_center']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Vaccines</th>
                                        <td><?= htmlspecialchars($student['vaccine']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td><?= htmlspecialchars($student['request']); ?></td>
                                    </tr>
                                    <?php
                                    $status = $student['request'];
                                    if ($status == 'approve' || $status == 'reject') {
                                        echo "<tr><td colspan='2' class='text-center'><i class='fa fa-print fa-2x print-icon' onclick='window.print()'></i></td></tr>";
                                    } else {
                                    ?>
                                        <tr>
                                          

                                    <td colspan="2" class="text-center"> 
                                    <a href="approve.php?id=<?php echo $student['id'] ?>" class="btn btn-primary" style="background-color:#4F87FB; border-color:#2ba3af;">Approve</a>
                                    <a href="reject.php?id=<?php echo $student['id'] ?>" class="btn btn-primary" style="background-color:#4F87FB; border-color:#2ba3af;">Reject</a>
                            
                                   </td>

                                     </tr>
                            <?php
                                    }
                                }
                            } else {
                                echo "<tr><td colspan='2' class='text-center'><h5>No Record found</h5></td></tr>";
                            }
                            ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once "footer.php"; ?>
</body>

</html>
