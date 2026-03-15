<?php

session_start();

if (isset($_GET['token'])  or isset($_SESSION['token']) ) {
 
}else{
  header('location: index.php');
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



if (isset($_GET['token']) ) {
   $token = $_GET['token'];
}else if(isset($_SESSION['token'])){
  $token = $_SESSION['token'];
}else{}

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
<link rel="icon" type="image/png" sizes="32x32" href="image/final.jpg">
  <link rel="icon" type="image/png" sizes="16x16" href="image/final.jpg">
    <meta charset="UTF-8">
    <title>OTP VERIFICATION</title>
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
    .otp-container {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .otp-input {
        width: 40px; /* Adjust the width as needed */
        height: 40px; /* Adjust the height as needed */
        font-size: 20px; /* Adjust the font size as needed */
        text-align: center;
        margin: 0 5px; /* Adjust the margin as needed */
        border: 2px solid #ccc; /* Border color */
        border-radius: 5px; /* Adjust the border radius as needed */
    }

    /* Style for focused input field */
    .otp-input:focus {
        outline: none;
        border-color: #007bff; /* Adjust the color as needed */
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

        


			  <h2 class="text-center w-75 m-auto">OTP VERIFICATION</h2>
                 
                    <form action="config/otp_verificationbe.php"   method="post">


             
                            <input  type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">

                            <input  type="hidden" name="token" value="<?php echo  $token;?>">
           
           

                        
                            <div class="mb-3 mt-5 input text-light d-flex justify-content-center">
                                <input type="text" class="otp-input" maxlength="1" required autofocus>
                                <input type="text" class="otp-input" maxlength="1" required>
                                <input type="text" class="otp-input" maxlength="1" required>
                                <input type="text" class="otp-input" maxlength="1" required>
                                <input type="text" class="otp-input" maxlength="1" required>
                                <input type="text" class="otp-input" maxlength="1" required>
                                <!-- Add more input fields for additional digits as needed -->
                            </div>


                        <!--session start-->		
		
				<p style="color:black" class="text-center">
				<?php
				if(isset($_SESSION['incorrect'])){
					echo $_SESSION['incorrect'];
				}else{
					
				}
				?>
				</p>
				
 
 
<input type="hidden" id="otp" name="otp">

<!-- JavaScript to handle OTP input -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    var otpInputs = document.querySelectorAll(".otp-input");

    // Focus the first input field
    otpInputs[0].focus();

    // Move to the next input field when a character is entered
    otpInputs.forEach(function(input, index) {
        input.addEventListener("input", function() {
            if (this.value.length >= this.maxLength) {
                if (index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
                // Concatenate the values of all input fields and assign to the real OTP input
                var otp = Array.from(otpInputs).map(input => input.value).join("");
                document.getElementById("otp").value = otp;
            }
        });

        // Move to the previous input field when Backspace is pressed and the current field is empty
        input.addEventListener("keydown", function(event) {
            if (event.key === "Backspace" && this.value.length === 0) {
                if (index > 0) {
                    otpInputs[index - 1].focus();
                }
            }
        });
    });
});
</script>


                       <div class="mb-2 justify-content-center d-flex">
                            <button type="submit" class="btn btn-dark  w-75 mt-3">Verify OTP</button>
                        </div>


                    </form>
            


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
 