<?php
  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\Exception;
  
?>
<?php
session_start();
if(isset($_SESSION['SESSION_EMAIL'])){
    // header('Location: subscribe.php');
  
    // required files
    require 'phpmailer/src/Exception.php';
    require 'phpmailer/src/PHPMailer.php';
    require 'phpmailer/src/SMTP.php';
    
    if (isset($_POST["email"])) {
    
        $mail = new PHPMailer(true);
    
        $email = $_POST["email"];
        $name = $_SESSION['name']; 
    
        $message = "Dear $name,
        
        Welcome to COVID-19 VMS ! We're thrilled to have you on board.
        
        Get ready to receive exciting updates, exclusive offers, and valuable content straight to your inbox.
        
        Feel free to reach out if you have any questions or feedback. We're here to help!
        
        Thank you for subscribing !";
        
    
        try {
    
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'lorem.ipsum.sample.email@gmail.com';
            $mail->Password   = 'tetmxtzkfgkwgpsc';
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;
    
            // Recipients
            $mail->setFrom('lorem.ipsum.sample.email@gmail.com', 'Vaccination Management System');
            $mail->addAddress($_POST["email"]);
            $mail->addReplyTo('lorem.ipsum.sample.email@gmail.com', 'Lorem Ipsum');
    
            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Thank You for Reaching Out!';
            $mail->Body =  "$message";
    
            $mail->send();
            echo "
                <script>
                alert('Message was sent successfully. Thank your for reaching us!');
                window.location.href='hospital.php';
                </script>
            ";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    }
    
}
else{
    $_SESSION['errorMessage'] = 'error';
    $_SESSION['if'] = 'error';
    ?>
    <style>
        /* Modal Container */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
        }

        /* Modal Content/Box */
        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            width: 60%;
            max-width: 500px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Close Button */
        .close {
            color: #aaa;
            float: right;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: #000;
            text-decoration: none;
        }

        /* Modal Header */
        .modal-header {
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        /* Modal Body */
        .modal-body {
            padding: 15px 0;
        }

        /* Modal Footer */
        .modal-footer {
            text-align: right;
        }

        /* Button Styles */
        button {
            padding: 10px 20px;
            background-color: #4F87FB;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #3564D6;
        }
    </style>
</head>
<body>

<!-- Modal HTML -->
<div id="myModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            
            <h2>Login Required</h2>
        </div>
        <div class="modal-body">
            <p>You need to log in first to access this page.</p>
        </div>
        <div class="modal-footer">
            <a href="login.php"><button>Login</button></a>
            <button onclick="redirectToIndex()">OK</button>
        </div>
    </div>
</div>

<script>
    // Show the modal when the page loads
    window.onload = function() {
        var modal = document.getElementById('myModal');
        modal.style.display = "block";
    }

    // Close the modal when the close button is clicked
    function closeModal() {
        var modal = document.getElementById('myModal');
        modal.style.display = "none";
    }

    // Redirect to index.php when the "OK" button is clicked
    function redirectToIndex() {
        window.location.href = 'index.php';
    }
</script>
</body>
</html>
<?php
}
?>


