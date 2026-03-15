<?php
session_start();
include 'plugins/bootstrap.php';
?>

<html>
<head>
  <title>CMS PORTAL</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="plugins/indcss.php">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
	<link rel="icon" type="image/png" sizes="32x32" href="image/final.jpg">
  <link rel="icon" type="image/png" sizes="16x16" href="image/final.jpg">
</head>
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



.welcome{
	background-color:white;
	height:550px;
	background-image:url('image/m2.jpg') ;
	background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
	box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset;
}
 
.login{
	background-color:white;
	box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset;
}
.login h2{
	color: #141010;
  text-shadow: 2px 2px   2px     #680747  ;
	 font-size:40px;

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
  color: #ffffff; 
  transition: color 0.3s; 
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


				.hidden {
					display: none;
				}
				::-webkit-scrollbar {
          display: none; 
      }
</style>
<body>


<?php
if (isset($_SESSION['passwordreset'])) {
$passwordreset = $_SESSION['passwordreset'];

displayToast($passwordreset);

}




function displayToast($passwordreset) {
echo '<div class="toast-container shadow ">

        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast" style="height:180px" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false" style="background-color:#393e46; color:white;"> 

                <div class="toast-header" style="background-color:#27296d; color:white;">
                    <strong class="me-auto">CMS Notification:</strong>
                    <button type="button" class="btn-close bg-light" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>

                <div class="toast-body  p-2" style="font-size:17px">
                    '.$passwordreset.'
                </div>
            </div>
        </div>
      </div>';


}

?>










<script>
document.addEventListener('DOMContentLoaded', function () {
var toastElList = [].slice.call(document.querySelectorAll('.toast'));
var delayBetweenToasts = 3000; 
var maxToasts = 2; 
var currentToastIndex = 0;

function showNextToast() {
    if (currentToastIndex < toastElList.length) {
        var currentToast = new bootstrap.Toast(toastElList[currentToastIndex], {
            autohide: true,
            delay: 5000
        });
        currentToast.show();
        currentToastIndex++;

    
        if (currentToastIndex >= maxToasts) {
            var previousToast = toastElList[currentToastIndex - maxToasts];
            previousToast.classList.add("toast-displaced");
            setTimeout(function () {
                previousToast.style.transform = "translateY(-" + (previousToast.offsetHeight + 16) + "px)";
            }, 10); 
        }


        setTimeout(showNextToast, delayBetweenToasts);
    }
}

showNextToast();
});

</script>




<?php
 unset($_SESSION['passwordreset']);
?>
















   
   <!--nav start-->
	   
	 
	<!--nav end-->

<!--body start-->

	 <div class="row justify-content-xxl-center pt-5 m-5 ">
	 
            <div class="col-xxl-2 p-3"></div>
			
			<!--page content start-->
	
    <div class="col-xxl-4 py-3 text-white rounded-start-3 welcome">
			   <div class="container mt-5 content pt-5"> 
					<center>
			   
					<br><br><br><br><br><br><br><br><br><br><br><br><br> 
			   <h5 style="text-shadow: 1px 1px 1px black; ">Where compassion meets excellence in healthcare.
			   </h6>
				 </center>
			
			   </div>
	</div>
	<!--page content end-->
	
	
	<!--login grid start-->
    <div class="col-xxl-4 py-3  text-white rounded-end-3   login" >
	 <!--log start-->
	    <div class="container mt-1" >

	<div class="px-5 d-flex justify-content-evenly mt-3 ">
				<img src="image/final.jpg" class="mx-2" alt="" style="width:60px;height:60px; border-radius:999px;">

				
				<img src="image/final2.png" class="mx-2" alt="" style="width:60px;height:60px; border-radius:999px;">
	</div>


			  <h2 class="text-center w-75 m-auto mt-3 mb-2">CLINIC MANAGEMENT SYSTEM</h2>


			  
			  <form action="config/login.php"  id="form1"  method="POST">

				
			  
				<div class="mb-3 mt-4 input text-light">
				  <input type="email" 
				  class=" text-dark form-control border-dark w-75 m-auto   border-bottom border-0  bg-transparent inputt"   
				  placeholder="Username:" 
				  name="username">
				</div>
				
				<div class="mb-3 input text-light">
				  <input type="password" 
				  class="text-dark  f-3 form-control border-dark w-75 m-auto bg-transparent border-bottom border-0 inputt"  placeholder=" Password:" name="password">
				</div>
				
		<!--session start-->		
		
				<p style="color:black" class="text-center">
				<?php
				if(isset($_SESSION['msg1'])){
					echo $_SESSION['msg1'];
				}else{
					
				}
				?>
				</p>
				
		<!--session end-->						
	
		<div class="mb-2 justify-content-center d-flex">
					<button type="submit" class="btn btn-dark  w-75 mt-3">LOG IN</button>
		</div>

				
			  </form>



				<form  id="form2" class="hidden" method="POST" action="config/reset_password_handler.php" class="needs-validation"  >
				<div class="mb-3 mt-5 input text-light">
        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>


            <input type="email" class="text-dark  f-3 form-control border-dark w-75 m-auto bg-transparent border-bottom border-0 inputt" id="email"placeholder="Enter username or email"  name="email" required>

            <div class="invalid-feedback">Please enter a valid email address.</div>
        </div>
				</div>

				<div class="mb-2 justify-content-center d-flex">
        <button type="submit" class="btn btn-dark  w-75 mt-3">Reset</button>
				</div>


    </form>

		<div class="mb-3 justify-content-center d-flex">

		<a type="button" class="forgot-password text-black text-center mt-2" id="toggleButton">Forgot password?</a>
 
</div>
			





			 










   </div>
	 <!--log end-->
	</div>
	<!--login grid end-->
	
    <div class="col-xxl-2 p-3"></div>
  </div>
	

						 
<div class="footer" title="  John Carlo V. Dizon    •  Aron Sebastian   •  Aaron Avendano   •  Joseph Lee Basilio   •   Joel Dizon" style="cursor:pointer;">
    CMS SY 23/24   •   LOGIC LEGENDS
</div>


 
 
<script>
  const form1 = document.getElementById('form1');
  const form2 = document.getElementById('form2');
  const toggleButton = document.getElementById('toggleButton');

  toggleButton.addEventListener('click', function() {
    if (form1.classList.contains('hidden')) {
      form1.classList.remove('hidden');
      form2.classList.add('hidden');
      toggleButton.textContent = 'Reset password?';
    } else {
      form1.classList.add('hidden');
      form2.classList.remove('hidden');
      toggleButton.textContent = 'Login';
    }
  });
</script>



	

<!----------------- CMS SYSTEM : MADE BY LOGIC LEGENDS ------------------>
<!----------------- BSIT 2B : SY 2023/2024 ----------------->
<!----------------- AUTHOR/DEVELOPER : JOHN CARLO VICTORIA DIZON ----------------->


</body>
</html>

<?php
session_destroy();
?>