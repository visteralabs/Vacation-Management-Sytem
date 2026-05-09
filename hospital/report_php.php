
<?php
if(isset($_POST['submit_report'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mob_no = $_POST['mob_no'];
    $hospital = $_POST['hospital'];
    $gender = $_POST['gender'];
    $result = $_POST['result'];

    $conn = mysqli_connect("localhost", "root", "", "vms");
    $query = "INSERT INTO covid_test_report(name, email, phone, hospital, gender, covid_result) 
              VALUES ('{$name}', '{$email}','{$mob_no}', '{$hospital}', '{$gender}', '{$result}')";
              
    $sql = mysqli_query($conn, $query);
    if ($sql) {
        echo "<script>alert('Request submitted successfully');</script>";
        echo "<script>window.location.href='covid_report.php';</script>";
        exit;
    } else {
        echo "<script>alert('Query failed: " . mysqli_error($conn) . "');</script>";
    }
}

?>