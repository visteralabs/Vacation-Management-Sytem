<?php 
include_once "../db_connection.php";;
include "links.php";
?>


<head>
  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/custom-styles.css" rel="stylesheet">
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
            background-color: #4F87FB;
            border-color: #2ba3af;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow mt-5">
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <?php
                            $id = $_GET['id'];
                            $query = "SELECT * FROM pat_test WHERE id=$id";
                            $query_run = mysqli_query($conn, $query);

                            if (mysqli_num_rows($query_run) > 0) {
                                foreach ($query_run as $student) {
                            ?>
                                    <tr>
                                        <th width="30%">Field</th>
                                        <th width="70%">Details</th>
                                    </tr>
                                    <tr>
                                        <td>Name</td>
                                        <td><?= htmlspecialchars($student['name']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td><?= htmlspecialchars($student['email']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Gender</td>
                                        <td><?= htmlspecialchars($student['gender']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Age</td>
                                        <td><?= htmlspecialchars($student['age']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Mobile No</td>
                                        <td><?= htmlspecialchars($student['mob_no']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Address</td>
                                        <td><?= htmlspecialchars($student['address']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Hospital</td>
                                        <td><?= htmlspecialchars($student['vac_center']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Cause</td>
                                        <td><?= htmlspecialchars($student['reason']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Symptoms</td>
                                        <td><?= htmlspecialchars($student['textarea']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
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
                                                <a href="approve_request.php?id=<?= $student['id'] ?>" class="btn btn-custom">Approve</a>
                                                <a href="reject_request.php?id=<?= $student['id'] ?>" class="btn btn-custom">Reject</a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                            <?php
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
