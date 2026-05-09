<?php
$deleteid=$_GET['id'];
$conn=mysqli_connect("localhost","root","","vms");
$query="delete from pat_apt  where id='{$deleteid}';";
$sql=mysqli_query($conn,$query);
header('Location:pat_details.php');

?>