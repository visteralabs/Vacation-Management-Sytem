<?php include "header.php" ?>
<?php

if(!(isset($_SESSION['SESSION_EMAIL'])))
{
$_SESSION['errorMessage']="Not Logged In" ;   
    header('Location:index.php');
}
?>
<?php include "links.php" ?>


<?php
include "db_connection.php";

$email = $_SESSION['SESSION_EMAIL'];
$query = "select * from covid_test_report where email ='$email'";
$sql = mysqli_query($conn , $query);
if(mysqli_num_rows($sql) > 0){
    while($rows = mysqli_fetch_assoc($sql)){
        ?>
<head>
   
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 20px;
        color: #333;
    }

    .cont {
        background: white;
        width: 100%;
        max-width: 600px;
        padding: 20px;
        margin: auto;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin-top: 5%;
        margin-bottom: 5%;
    }

    h1 {
        text-align: center;
    }

    .report-section, .result {
        margin-bottom: 15px;
        display: flex;
        flex-wrap: wrap;
    }

    .label {
        width: 100%;
        max-width: 120px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .value, .test-name {
        flex: 1;
    }

    .test-results h2 {
        margin-top: 0;
    }

    .test-outcome {
        font-weight: bold;
    }

    .positive {
        color: red;
    }

    .test-name {
        margin-right: 10px;
    }

    @media (max-width: 768px) {
        .cont {
            padding: 15px;
            margin-top: 10%;
        }

        .label {
            width: 100%;
            max-width: 100%;
            margin-bottom: 5px;
        }

        .report-section {
            flex-direction: column;
        }

        .value, .test-name {
            width: 100%;
            margin-bottom: 10px;
        }

        .test-results h2 {
            font-size: 1.5em;
        }
    }

    @media (max-width: 480px) {
        body {
            padding: 10px;
        }

        .cont {
            padding: 10px;
            margin-top: 15%;
        }

        .test-results h2 {
            font-size: 1.3em;
        }
    }
</style>

</head>
<body>
<section class="page-title-area">
<div class="container">
<div class="page-title-content">
<h2>Covid Report</h2>
<ul>
<li><a href="index.html">Home</a></li>
<li>Covid report</li>
</ul>
</div>
</div>
</section>
    <div class="cont">
    <div class="section-title">

<h2>COVID TEST REPORT</h2>
</div>
        <div class="report-section">
            <div class="label">Name:</div>
            <div class="value"> <?php echo $rows['email']?> </div>
        </div>
        <div class="report-section">
            <div class="label">Mobile No:</div>
            <div class="value"><?php echo $rows['phone']?> </div>
        </div>
        <div class="report-section">
            <div class="label">Gender:</div>
            <div class="value"><?php echo $rows['gender']?> </div>
        </div>
        <div class="report-section">
            <div class="label">Hospital:</div>
            <div class="value"><?php echo $rows['hospital']?> </div>
        </div>
        <div class="report-section">
            <div class="label">Date/Time:</div>
            <div class="value"><?php echo $rows['issue_date']?> </div>
        </div>
     
        <div class="test-results">
        <div class="section-title">

<h2>COVID RESULT</h2>
</div>
            <div class="result">
                <div class="test-name">COVID-19 (RT-PCR):</div>
                <div class="test-outcome positive"><?php echo $rows['covid_result']?> </div>
            </div>
            
        </div>
    </div>
</body>
</html>
<?php
    }
}
else{
    echo "<script>alert('Your Report Was Not Issued');</script>";
    echo "<script>window.location.href='index.php';</script>";
}
?>


<?php include "footer.php" ?>