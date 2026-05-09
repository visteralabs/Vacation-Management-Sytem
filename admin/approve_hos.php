<?php

$id=$_GET['id'];
include_once "../db_connection.php";
$query="update hos_signup set request='approve' where id=$id";
$sql=mysqli_query($conn,$query);
header('location:admin.php');
?>