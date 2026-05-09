<?php

$id=$_GET['id'];
include_once "../db_connection.php";
$query="update pat_apt set request='approve' where id=$id";
$sql=mysqli_query($conn,$query);
header('location:All_appointments.php');
?>