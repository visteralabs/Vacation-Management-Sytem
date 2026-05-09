<?php

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];


include_once "../db_connection.php";

// Fix the SQL query
$query = "UPDATE hos_signup SET name='{$name}', email='{$email}'  WHERE id='{$id}'";

$sql = mysqli_query($conn, $query);
if($sql) {
    // Redirect if query executed successfully
    header ('location: all_hospitals.php');
} else {
    // Handle the case where the query fails
    echo "Error: " . mysqli_error($conn);
}

?>
