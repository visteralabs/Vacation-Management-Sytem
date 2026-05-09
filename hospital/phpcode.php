<?php include_once "../db_connection.php";
session_start();?>


<?php
// SignUp Php code Starts//
if(isset($_POST['signup_submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $password =  md5($_POST['password']);
    
    

    $query = "INSERT INTO hos_signup (name, email,number,password,request) VALUES ('{$name}', '{$email}', '{$number}', '{$password}','pending')";
    $sql = mysqli_query($conn,$query);
    if ($sql) {
       
        echo "<script>alert('Your account request is now pending for approval. Please wait for confirmation. Thank you.');</script>";
        echo "<script>window.location.href='index.php';</script>";
        exit;
    } else {
        echo "<script>alert('Query Failed')</script>";
    }
};


// SignUp Php code Ends//


// LogIn Php code Starts//

if (isset($_POST['login_btn'])) {
    $name = $_POST['name']; 
    $password= md5($_POST['password']);

    $query = "SELECT * FROM hos_signup WHERE name='{$name}' AND password='{$password}' and request='approve' ";
    $sql = mysqli_query($conn, $query); 
    $total_rows = mysqli_num_rows($sql);  
    if ($total_rows > 0) { 
       
        while ($data = mysqli_fetch_assoc($sql)) {
            
            $_SESSION['name_hospital'] = $data['name'];
            $_SESSION['email'] = $data['email'];
        }
        
        echo "<script>window.location.href='main.php';</script>";
        exit; 
    } else {
        echo "<script>alert('Your credentials are not ready to loged In.');</script>";
        echo "<script>window.location.href='index.php';</script>";
    }
};

// LogIn Php code Ends//

?>


<?php

// SignUp image Php code Starts //

if(isset($_POST['signup_submit'])){
    echo $name=$_POST['name'];
    echo $email=$_POST['email'];
    echo $number=$_POST['number'];
    echo $password=$_POST['password'];
    if(isset($_FILES['image'])){
        echo $filename=$_FILES['image']['name'];
        echo $filesize=$_FILES['image']['size'];
        echo $filetype=$_FILES['image']['type'];
        echo $filetamp=$_FILES['image']['tmp_name'];
         move_uploaded_file($filetamp,'media/'.$filename);
         $folder="media/";


         if(strtolower($filetype)=="image/jpg"||strtolower($filetype)=="image/jpeg"|| strtolower($filetype)=="image/png"){
            if($filesize<=10000000){
                $img_path="media/".$filename;
                $conn=mysqli_connect("localhost","root","","vms");
                $query="insert into hos_signup (name,email,number,password,img_path) values ('{$email}','{$email}','{$number}','{$password}','{$img_path}') ";
                $sql=mysqli_query($conn,$query);
                if($sql){
                    move_uploaded_file($filetamp,$img_path);
                    $_SESSION['successfull']="data inserted successfully";
                    echo "<script>window.location.href='index.php'</script>";
                }
                
                else{

                    $_SESSION['error']="data not inserted ";
                    echo "<script>window.location.href='index.php'</script>";

                }
            
            }

            else{
                $_SESSION['error']="img should be less then 1mb ";
                echo "<script>window.location.href='index.php'</script>";


            }
         }
         else{
            $_SESSION['error']="format not supported";
            echo "<script>window.location.href='index.php'</script>";


         }
    }
}

// SignUp image Php code Ends //

?>


<?php

if(isset($_POST['registered'])){

    $vac_name = $_POST['vac_name'];

    $query = "INSERT INTO vaccination (vac_name) VALUES ('{$vac_name}')";
    $sql = mysqli_query($conn, $query);
    if ($sql) {
        header('Location: addvaccine.php');
        
        echo "<script>alert('You are added new vaccine');</script>";
        exit;
    } else {
        echo "<script>alert('Query Failed')</script>";
    }
};


?>





<?php

// SignUp Php code Starts//


include_once "../db_connection.php";


if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $center = $_POST['center'];
    $message = $_POST['message'];
    $vaccine = $_POST['vaccine'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    
   

    $query = "INSERT INTO accpt_apt (name, email,center,message,vaccine,time,date) VALUES ('{$name}', '{$email}', '{$center}', '{$message}', '{$vaccine}','{$date}', '{$time}')";
    $sql = mysqli_query($conn,$query);
    if ($sql) {
        $_SESSION['nameee'] = $name;
        $_SESSION['emaill'] = $email;
        $_SESSION['center'] = $center;
        $_SESSION['message'] = $message;
        $_SESSION['vaccine'] = $vaccine;
        $_SESSION['date'] = $date;
        $_SESSION['time'] = $time;
        echo "<script>alert('Request Submit Successfully');</script>";
        echo "<script>window.location.href='accpet_email.php';</script>";
        exit;
    } else {
        echo "<script>alert('Query Failed')</script>";
    }
};

?>



<?php

// SignUp Php code Starts//


include_once "../db_connection.php";


if(isset($_POST['reject_submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
  
    
   

    $query = "INSERT INTO reject_apt (name, email,message) VALUES ('{$name}', '{$email}',  '{$message}')";
    $sql = mysqli_query($conn,$query);
    if ($sql) {
        $_SESSION['reject_name'] = $name;
        $_SESSION['reject_email'] = $email;
        $_SESSION['reject_messagemessage'] = $message;
    
        echo "<script>alert('Request Submit Successfully');</script>";
        echo "<script>window.location.href='reject_mail.php';</script>";
        exit;
    } else {
        echo "<script>alert('Query Failed')</script>";
    }
};

?>


<?php

include_once "../db_connection.php";


if(isset($_POST['submit2'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $center = $_POST['center'];
    $message = $_POST['message'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    
   

    $query = "INSERT INTO accpt_test (name, email,center,message,time,date) VALUES ('{$name}', '{$email}', '{$center}', '{$message}','{$date}', '{$time}')";
    $sql = mysqli_query($conn,$query);
    if ($sql) {
        $_SESSION['nameeee'] = $name;
        $_SESSION['emailll'] = $email;
        $_SESSION['centerr'] = $center;
        $_SESSION['messagee'] = $message;
        $_SESSION['datee'] = $date;
        $_SESSION['timee'] = $time;
        echo "<script>alert('Request Submit Successfully');</script>";
        echo "<script>window.location.href='accpeted_email.php';</script>";
        exit;
    } else {
        echo "<script>alert('Query Failed')</script>";
    }
};

?>


<?php

// SignUp Php code Starts//


include_once "../db_connection.php";


if(isset($_POST['reject_submit2'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
  
    
   

    $query = "INSERT INTO reject_test (name, email,message) VALUES ('{$name}', '{$email}',  '{$message}')";
    $sql = mysqli_query($conn,$query);
    if ($sql) {
        $_SESSION['reject_namee'] = $name;
        $_SESSION['reject_emaill'] = $email;
        $_SESSION['reject_messagemessagee'] = $message;
    
        echo "<script>alert('Request Submit Successfully');</script>";
        echo "<script>window.location.href='rejected_mail.php';</script>";
        exit;
    } else {
        echo "<script>alert('Query Failed')</script>";
    }
};

?>



<?php

include_once "../db_connection.php";


if(isset($_POST['submit3'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $center = $_POST['center'];
    $result = $_POST['result'];
    

    $query = "INSERT INTO covid_report(name, email,center,result) VALUES ('{$name}', '{$email}', '{$center}', '{$result}')";
    $sql = mysqli_query($conn,$query);
    if ($sql) {
        $_SESSION['nameeeee'] = $name;
        $_SESSION['emaillll'] = $email;
        $_SESSION['centerrr'] = $center;
        $_SESSION['result'] = $result;
        echo "<script>alert('Request Submit Successfully');</script>";
        echo "<script>window.location.href='accpeted_email.php';</script>";
        exit;
    } else {
        echo "<script>alert('Query Failed')</script>";
    }
};

?>


