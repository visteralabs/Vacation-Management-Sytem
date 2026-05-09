<?php
include_once "../db_connection.php";
$deleteid=$_GET['vac_id'];
$query="delete from vaccination  where vac_id='{$deleteid}';";
$sql=mysqli_query($conn,$query);
header('Location:showvaccines.php');
?>