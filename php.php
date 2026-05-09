<?php
require "db_connection.php";
if (isset($_POST['fixed'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $mob_no = $_POST['mob_no'];
    $address = $_POST['address'];
    $vaccine = $_POST['vaccine'];
    $center = $_POST['vac_center'];
    $insert_sql = "Insert Into pat_apt(name,email,gender,age,mob_no,address,vaccine,vac_center,request) values('{$name}','{$email}','{$gender}','{$age}','{$mob_no}','{$address}','{$vaccine}','{$center}','pending')";
    $result = mysqli_query($conn, $insert_sql);
    $usercheck = "SELECT * FROM pat_apt WHERE email='$email'";
    $resultt = mysqli_query($conn, $usercheck);
    $count = mysqli_num_rows($resultt);
    if ($result) {
        echo "<script>alert('You are Successfully Registered');</script>";
        echo "<script>window.location.href='hospital.php'</script>";
    }if($count > 0){
        
        echo "<script>alert('this email is already exist')</script>";
        echo "<script>window.location.href='hospital.php'</script>";
         }  
    
    else {
        echo "<script>alert('error occured')</script>";
    };

};
?>

