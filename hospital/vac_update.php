<?php include_once "../db_connection.php";?>

<?php
$id = $_POST['vac_id'];
$vac_name = $_POST['vac_name'];
$query = "UPDATE vaccination SET vac_name='{$vac_name}' WHERE vac_id='{$id}'";
$sql = mysqli_query($conn, $query);
if($sql) {
    header ('location: showvaccines.php');
} else {
  
    echo "Error: " . mysqli_error($conn);
}

?>
