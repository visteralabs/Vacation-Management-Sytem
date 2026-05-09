<?php

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$mob_no = $_POST['mob_no'];
$vac_center = $_POST['vac_center'];
$address = $_POST['address'];
$request = $_POST['request'];
$vaccine = $_POST['vaccine'];



include_once "../db_connection.php";


$query = "UPDATE pat_apt SET name='{$name}', email='{$email}', gender='{$gender}' , age='{$age}' , mob_no='{$mob_no}',
vac_center='{$vac_center}', address='{$address}', request='{$request}' , vaccine='{$vaccine}' WHERE id='{$id}'";

$sql = mysqli_query($conn, $query);
if($sql) {
    
    header ('location: pat_details.php');
} else {
 
    echo "Error: " . mysqli_error($conn);
}

?>
