<?php
include_once "../db_connection.php";
$deleteid=$_GET['id'];

$query="delete from hos_signup  where id='{$deleteid}';";

$sql=mysqli_query($conn,$query);
header('Location:all_hospitals.php');
?>