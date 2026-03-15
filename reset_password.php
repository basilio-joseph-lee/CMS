<?php

session_start();

$otpcorrect = $_SESSION['otpcorrect'];

if ($otpcorrect == FALSE) {
    header('Location: index.php');
    exit();
}



// Check if token is provided in the URL
if (!isset($_SESSION['token'])) {
    die('Invalid token');
}







include "config/dbcon.php";

// Include PHPMailer library
require 'path/PHPMailer/src/PHPMailer.php';
require 'path/PHPMailer/src/SMTP.php';
require 'path/PHPMailer/src/Exception.php';
include 'plugins/bootstrap.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Check if the token exists in the database
$token = $_SESSION['token'];
$sql = "SELECT * FROM password_reset1 WHERE token = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

// If token is invalid, display error message and stop further execution
if ($result->num_rows == 0) {
    die('Invalid token');
}

// Fetch email from the result set
$row = $result->fetch_assoc();
$email = $row['email'];

// Display password reset form

// Display password reset form
?>
 
	


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="icon" type="image/png" sizes="32x32" href="image/final.jpg">
    <link rel="icon" type="image/png" sizes="16x16" href="image/final.jpg">
    <link rel="stylesheet" type="text/css" href="plugins/index.css">
    <script>
        function validateForm() {
            var password = document.getElementById("password").value;
            var confirm_password = document.getElementById("confirm_password").value;
            
            // Check if passwords match
            if (password !== confirm_password) {
                alert("Passwords do not match");
                return false; // Prevent form submission
            }
            return true; // Allow form submission
        }
    </script>

<style>
	
    body{
        width:100%;
        height:100vh;
        background-color:white;
        background-size:cover;
        background-position:center;
        background-attachment: fixed;
        backdrop-filter:10px;
        
    }
    
    
    /* login form */
    .welcome{
        background-color:white;
        height:550px;
        background-image:url('image/m2.jpg') ;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        box-shadow: rgba(0, 0, 0, 0.25) 0px 54px 55px, rgba(0, 0, 0, 0.12) 0px -12px 30px, rgba(0, 0, 0, 0.12) 0px 4px 6px, rgba(0, 0, 0, 0.17) 0px 12px 13px, rgba(0, 0, 0, 0.09) 0px -3px 5px;
    }
     
    .login{
        background-color:white;
        box-shadow: rgba(0, 0, 0, 0.25) 0px 54px 55px, rgba(0, 0, 0, 0.12) 0px -12px 30px, rgba(0, 0, 0, 0.12) 0px 4px 6px, rgba(0, 0, 0, 0.17) 0px 12px 13px, rgba(0, 0, 0, 0.09) 0px -3px 5px;
    }
    .login h2{
        color: #141010;
      text-shadow: 2px 2px   2px     #680747  ;
         font-size:50px;
    
    }
    
    .content pre{
        word-break: break-all;
    }
     
    .content h6{
        font-size:0.7em;
    }
    .content .icon{
        margin-top:20px;
        justify-content:center;
        font-size: 1.5em;
        display:flex;
      justify-content: space-evenly;
        margin-left:20px;
      color: #ffffff; /* Icon color for the dark background */
      transition: color 0.3s; /* Smooth color transition */
    }
    
    .icon i:hover{
      color: blue;
    }
    
    .content h6, h5, h3{
        text-align:center;
    }
     
    .inputt::placeholder{
        color:#263A56;
    }
    
    .login .signup{
        margin-top:15px;
        display:flex;
        justify-content:center;
    }
    .login .signup a{
        text-decoration:none;
        color:#fff;
        font-weight:700;
    }
    .signup a:hover{
        text-decoration: underline;
    }
    .navv a:hover{
        text-decoration: underline;
    }
    .footer {
                position: fixed;
                bottom: 20px;
                left: 0;
                width: 100%;
                text-align: center;
                color: #555555;
            }
 
</style>
</head>
<body>
 
   
   <!--nav start-->
	   
	 
	<!--nav end-->

<!--body start-->

	 <div class="row justify-content-xxl-center pt-5 m-5 ">
	 
            <div class="col-xxl-2 p-3"></div>
			

            
			<!--page content start-->
	
    <div class="col-xxl-4 py-3 text-white rounded-start-3 welcome">

			   <div class="container mt-5 content pt-5"> 
					
			
			   </div>
               
	</div>
	<!--page content end-->
	
	
	<!--login grid start-->
    <div class="col-xxl-4 py-3  text-white rounded-end-3 shadow-lg login" >
	 <!--log start-->



	    <div class="container mt-3" >

        


			  <h2 class="text-center w-75 m-auto">RESET PASSWORD</h2>
              <form action="config/update_password.php" method="post" onsubmit="return validateForm()">
    <input type="hidden"  name="email" value="<?php echo $email; ?>">
    <input type="hidden" name="token" value="<?php echo $token; ?>">

    <div class="mb-3 mt-5 input text-light">
        <input type="password" id="password" name="password" placeholder="Enter password" class="text-dark form-control border-dark w-75 m-auto   border-bottom border-0  bg-transparent inputt" required>
    </div>

    <div class="mb-3 input text-light">
        <input type="password" id="confirm_password" placeholder="Confirm password" name="confirm_password" class="text-dark form-control border-dark w-75 m-auto   border-bottom border-0  bg-transparent inputt" required>
    </div>

    <div id="password_error" class="text-center fw-bold" style="color: red;"></div>  

    <div class="mb-2 justify-content-center d-flex">
        <button type="submit" class="btn btn-dark w-75 mt-3" disabled>Reset Password</button>
    </div>
</form>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var passwordField = document.getElementById("password");
    var confirmPasswordField = document.getElementById("confirm_password");
    var submitButton = document.querySelector('button[type="submit"]');
    var errorElement = document.getElementById("password_error");

    // Function to validate passwords
    function validatePasswords() {
        var password = passwordField.value;
        var confirm_password = confirmPasswordField.value;

        // Check if passwords match
        if (password !== confirm_password) {
            errorElement.textContent = "Passwords do not match";
            submitButton.disabled = true;
            return;
        }

        // Check if password is weak (example: less than 6 characters)
        if (password.length < 6) {
            errorElement.textContent = "Password is too weak";
            submitButton.disabled = true;
            return;
        }

        // Passwords match and are strong
        errorElement.textContent = "Your Password is Great";
        submitButton.disabled = false;
    }

    // Live validation on input change
    passwordField.addEventListener("input", validatePasswords);
    confirmPasswordField.addEventListener("input", validatePasswords);
});
</script>


                   


                    </div>



	 <!--log end-->
	</div>
	<!--login grid end-->
	
























    <div class="col-xxl-2 p-3"></div>
  </div>
	

						 
<div class="footer">
    CMS SY 23/24   •  John Carlo V. Dizon    •  Aron Sebastian   •  Aaron Avendano   •  Joseph Lee Basilio   •   Joel Dizon
</div>


 
 



	
</body>
</html>
 