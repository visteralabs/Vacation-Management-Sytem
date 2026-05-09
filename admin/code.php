
<?php
include_once "../db_connection.php";
if (isset($_POST['login_btn'])) {
    $name = $_POST['name']; 
    $password=($_POST['password']);

    $query = "SELECT * FROM imagecrud WHERE name='{$name}' AND password='{$password}'";
    $sql = mysqli_query($conn, $query); 
    $total_rows = mysqli_num_rows($sql);  
    if ($total_rows > 0) { 
        $_SESSION['login'] = "alert";
        while ($data = mysqli_fetch_assoc($sql)){
            
            $_SESSION['name'] = $data['name'];
            $_SESSION['email'] = $data['email'];
        }
        
        echo "<script>window.location.href='admin.php';</script>";
        exit; 
    } else {
        echo "<script>alert('Username or Password is incorrect');</script>";
        echo "<script>window.location.href='index.php';</script>";
    }
}

?>














