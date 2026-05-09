<?php



$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];


include 'db_connection.php';

// Fix the SQL query
$query = "UPDATE users SET name='{$name}', phone='{$phone}', email='{$email}' WHERE email='{$email}'";

$sql = mysqli_query($conn, $query);
if($sql) {
    // Redirect if query executed successfully
    header ('location: profile.php');
} else {
    // Handle the case where the query fails
    echo "Error: " . mysqli_error($conn);
}

?>
