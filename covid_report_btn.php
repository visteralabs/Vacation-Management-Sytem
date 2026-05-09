
<?php
session_start();
if(isset($_SESSION['SESSION_EMAIL'])){
    header('Location: covid_report.php');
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