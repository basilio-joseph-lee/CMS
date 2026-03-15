<?php
include '../config/dbcon.php';
include 'userlist.php';


// restriction
$Staff =  $_SESSION['Staff'];
$activeOn =  $_SESSION['activeOn'];

if ($Staff == FALSE) {      
   header("location: ../index.php");
}

if ($activeOn == FALSE) {      
  header("location: ../index.php");
}
// restriction



        
if (isset($_SESSION['logID'])) {      
  $firstname =  $_SESSION['firstname'] ;
  $lastname =  $_SESSION['lastname'] ;
  $userID =  $_SESSION['userID'] ;
  $logID =  $_SESSION['logID'] ;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script> 
  <link rel="icon" type="image/png" sizes="32x32" href="../image/final.jpg">
  <link rel="icon" type="image/png" sizes="16x16" href="../image/final.jpg">
  
  <title>CMS</title>

  <style>
   
    body{
      background-color: #ffe9e3;
    }
       
  /* Sidebar */
  .sidebar {
        background-color: #07A65D;
        height: 100vh;
        padding-top: 20px;
      }

      .sidebar .link {
        color: #fff;
        padding: 10px 20px;
        display: flex;
        align-items: center;
        transition: background-color 0.3s, transform 0.3s;
      }
  
      .sidebar .nav-link {
        font-size:14px;
      }
      .sidebar .link i {
        margin-right: 10px;
        width: 24px;
        text-align: center;
      }

      .sidebar .link span {
        flex-grow: 1;
      }
      

      .sidebar .link:hover {
        background-color: #ffe9e3;
        transform: translateX(5px);
        border-radius: 20px 0 0 20px; 
        margin-left:15px;
        color: #07A65D; 
      }

      .sidebar .nav-link.active {
        background-color:#ffe9e3;
        font-weight:bold;
        border-radius: 20px 0 0 20px; 
        margin-left:15px;
        color: #07A65D; 
      }

      .sidebar nav {
        min-width: 220px;
        width:100%;
        padding: 0;
        margin: 0;
      }

 



    .navbar-brand {
      font-size: 24px;
      font-weight: bold;
      color: #2c3e50;
    }





    
      
    /* Scrollbar */
    .table-responsive::-webkit-scrollbar, .todaylist::-webkit-scrollbar {
      width: 3px;
      margin:2px;
    }

    .table-responsive::-webkit-scrollbar-track, .todaylist::-webkit-scrollbar-track {
      background: transparent; 
    }

    .table-responsive::-webkit-scrollbar-thumb, .todaylist::-webkit-scrollbar-thumb {
      background: green;
      border-radius: 5px; 
    }

    .table-responsive::-webkit-scrollbar-thumb:hover,  .todaylist::-webkit-scrollbar-thumb:hover {
      background: yellow;     
    }

     

    .nav-pills {
      display: flex;
      justify-content: start;
      list-style: none;
      padding: 0;
    }
    .nav-pills .nav-item {
      margin-right: 10px;
    }
    .nav-pills .nav-link {
      background-color: #dce775;
      color: #fff;
      padding: 10px 20px;
      border-radius: 20px;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }
    .nav-pills .nav-link.active,
    .nav-pills .nav-link:hover {
      background-color: #8bc34a;
    }



    .medoption {
      display: none;
    }

    
    .profile-card {
        border-radius: 15px;
        padding: 30px;
        width: 80%;
        margin: 0 auto;
    }

    .profile-picture img {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #fff;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
    }

    .profile-details {
        margin-top: 30px;
    }

    .profile-name {
        font-size: 32px;
        color: #455d7a;
        margin-bottom: 18px;
    }
    

    .profile-info {
        letter-spacing: 2px;
        font-family: Arial;
        font-size: 19px;
        color: #444;
        margin-bottom: 10px;
    }


    .profile-info b{
      letter-spacing: 2px;
        font-family: Arial;
        font-size: 22px;
        color: #402a23;
        margin-bottom: 10px;
    }

    .profile-pic-btn {
      background-color: black; 
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

  
    .profile-pic-btn:hover {
      background-color: black; 
    }



    input[type="file"] {
      display: none;
    }

    
    .wholeinterface{
      box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
    }
    .navbar{
        box-shadow: rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
    }
   
    body::-webkit-scrollbar {
      display: none; 
    }

   
    body {
      scrollbar-width: none; 
      -ms-overflow-style: none;
    }

    

     .toggle-button {
        color:white;
        padding: 8px 16px;
        border: none;
        background-color: lightgreen;
        cursor: pointer;
      }

      .toggle-button.active {
        background-color: #07A65D;
      }

      #records {
        margin-top: 10px;
      }

      .nav2 {
      display: flex;
      justify-content: start;
      list-style: none;
      padding: 0;
      }
      .nav2 .nav-item {
        margin-right: 10px;
      }
      
      .nav2 .nav-link {
        color: #555; 
        padding: 10px 20px;
        border: none; 
        text-decoration: none;
        position: relative; 
        transition: color 0.3s ease; 
        background-color: transparent;
      }
      .nav2 .nav-link {
        font-weight: bold;
        color: #555; 
        padding: 10px 20px;
        border: none; 
        text-decoration: none;
        position: relative; 
        transition: color 0.3s ease; 
      }

      .nav2 .nav-link::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -2px; 
        width: 0; 
        height: 2px; 
        background-color: #4CAF50; 
        transition: width 0.3s ease; 
      }

      .nav2 .nav-link.active::after,
      .nav2 .nav-link:hover::after {
        width: 100%; 
      }

      .nav2 .nav-link.active,
      .nav2 .nav-link:hover {
        color: #4CAF50; 
        background-color: transparent; 
      }
      
      .button-30 {
        align-items: center;
        appearance: none;
        background-color: green !important;
        border-radius: 4px;
        border-width: 0;
        box-shadow: rgba(45, 35, 66, 0.4) 0 2px 4px,rgba(45, 35, 66, 0.3) 0 7px 13px -3px,#D6D6E7 0 -3px 0 inset;
        box-sizing: border-box;
        color: white !important;
        cursor: pointer;
        display: inline-flex;
        height: 32px;
        justify-content: center;
        line-height: 1;
        list-style: none;
        overflow: hidden;
        padding-left: 16px;
        padding-right: 16px;
        position: relative;
        text-align: left;
        text-decoration: none;
        transition: box-shadow .15s,transform .15s;
        user-select: none;
        -webkit-user-select: none;
        touch-action: manipulation;
        white-space: nowrap;
        will-change: box-shadow,transform;
        font-size: 14px;
      }

      .button-30:focus {
        box-shadow: #D6D6E7 0 0 0 1.5px inset, rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset;
      }

      .button-30:hover {
        box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset;
        transform: translateY(-2px);
      }

      .button-30:active {
        box-shadow: #D6D6E7 0 3px 7px inset;
        transform: translateY(2px);
      }
      .this::-webkit-scrollbar {
          display: none; 
      }
      li:hover{
        box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset;
        transform: translateY(-2px);

      }
          /* TOAST NOTIF */
          .toast-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
      }

      .toast {
        font-size: 20px;
        height: 260px;
        width: 430px;
      }

      .toast-displaced {
        transition: transform 0.6s ease-in-out;
      }

  </style>
</head>
<body>


<!--------------------START OF TOAST NOTIFICATION------------------------->
<?php
  if (isset($_SESSION['toastmessage'])) {

        $message = $_SESSION['toastmessage'];
        $yesterdayComplaintCount = $_SESSION['yesterdayComplaintCount'];
        $complainnow = $_SESSION['complainnow'];
        $todayComplaintCount = $_SESSION['todayComplaintCount'];
        $color = $_SESSION['toastcolor'];
        
        displayToast($message, $yesterdayComplaintCount, $complainnow, $todayComplaintCount, $color);     
  }
  

  

if (isset($_SESSION['toastmsgdone'])) {
  $msgerror = $_SESSION['toastmsgdone'];
  $toastmsgdonecolor = $_SESSION['toastmsgdonecolor'];
  echo '<div class="toast-container shadow">
          <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
              <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false" style="background-color: '.$toastmsgdonecolor.';
              color:white ;"> 
                  <div class="toast-header" style="background-color: '.$toastmsgdonecolor.';
                  color:white ;">
                      <strong class="me-auto">CMS Notification:</strong>
                      <button type="button" class="btn-close bg-light" data-bs-dismiss="toast" aria-label="Close"></button>
                  </div>
                  <div class="toast-body text-dark" style="background-color: '.$toastmsgdonecolor.';
                  color:white ;">


                      <div class="alert alert-primary my-2 ">
                      <strong><i class="fa-solid fa-circle-check"></i> </strong>'.$msgerror.'
                    </div>

                  </div>
              </div>
          </div>
        </div>';
  }


  
  
  function displayToast($msgerror, $yesterdayComplaintCount, $complainnow, $todayComplaintCount, $color) {
  echo ' 
  <div class="toast-container shadow">
      <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
          <div class="toast notice" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false" style="background-color: white;
          color: black;"> <!-- Added data-autohide="false" to prevent auto hiding -->
              <div class="toast-header" style="background-color: '.$color.';
              color: black;">
  
                  <strong class="me-auto">CMS Notification:</strong>
                  <button type="button" class="btn-close bg-light" data-bs-dismiss="toast" aria-label="Close"></button>
              </div>
              <div class="toast-body" style="background-color: white;
              color: black;">
                  <p class="mb-3 fs-6">'.$msgerror.'</p>
                  <div class="d-flex mx-2">
                      <div class="me-3">
                          <i class="fa-solid fa-triangle-exclamation fs-1" style="color:'.$color.'"></i>
                      </div>
                      <div>
                          <h6 class="mb-1">Today Census : <b>'.$todayComplaintCount.'</b></h6>
                          <h6 class="mb-1">Yesterday Census : <b>'.$yesterdayComplaintCount.'</b></h6>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>';
  }
  
  


if (isset($_SESSION['toastmsgerror'])) {
$msgerror = $_SESSION['toastmsgerror'];
echo '<div class="toast-container shadow">
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false" style="background-color: white;
            color: black;"> 
                <div class="toast-header" 
                
                ';

                if(isset($_SESSION['warning'])){
                    if($_SESSION['warning'] == 3){
                      echo'style="background-color:yellow ;color:black ;"';
                    }else if($_SESSION['warning'] == 2){
                      echo'style="background-color:orange; color:black ;"';
                    }else if($_SESSION['warning'] == 1){
                      echo'style="background-color:red ;color:white ;"';
                    }else{
                      echo'style="background-color:#27296d ;color:white ;"';
                    }

                }else{
                  echo'style="background-color:#27296d ;color:white ;"';
                }
      
                echo ';>
                    <strong class="me-auto">CMS Notification:</strong>
                    <button type="button" class="btn-close bg-light" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body text-dark " style="background-color: white;
                color: black;">

                <div class="alert alert-';

                if(isset($_SESSION['warning'])){
                    if($_SESSION['warning'] == 3){
                      echo'warning';
                    }else if($_SESSION['warning'] == 2){
                      echo'danger';
                    }else if($_SESSION['warning'] == 1){
                      echo'danger';
                    }else{
                      echo'primary';
                    }

                }else{
                  echo'primary';
                }          
                
                echo '   my-2 ">
                <i class="fa-solid fa-circle-exclamation me-2"  style="font-size:16px;"></i> '.$msgerror.'
                    </div>

                </div>
            </div>
        </div>
      </div>';


}















?> 
<?php 
   unset($_SESSION['toastmsgdonecolor'])  ;
   unset($_SESSION['toastmsgdone'])  ; 
   unset($_SESSION['toastmsgerror']);
   unset($_SESSION['toastmessage']);
   unset($_SESSION['yesterdayComplaintCount']);
   unset($_SESSION['complainnow']);
   unset($_SESSION['todayComplaintCount']);
   unset($_SESSION['toastcolor']);
   ob_end_flush();
?>



<script>document.addEventListener('DOMContentLoaded', function () {
var toastElList = [].slice.call(document.querySelectorAll('.toast'));
var delayBetweenToasts = 2000; 
var maxToasts = 2; 
var currentToastIndex = 0; 

function showNextToast() {
    if (currentToastIndex < toastElList.length) {
        var currentToast = new bootstrap.Toast(toastElList[currentToastIndex], {
            autohide: true,
            delay: 3000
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

<!--------------------END OF TOAST NOTIFICATION------------------------->

<div class="container-fluid">
  <div class="row">



  <!--------------------START OF SIDEBAR------------------------->
    <div class="col-xxl-auto p-0">
      <div class="sidebar d-flex flex-column align-items-start p-0">
        <nav class="nav flex-column">

        
     <center>
       <div class="rounded-0 nav-link  py-3"  href="userstaff.php">
       <img src="../image/final.jpg" class="rounded-circle border border-light border-4" alt="" style="
       width: 100px;
       height: 100px;
       border-radius: 50%;
       object-fit: cover;
       box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);">
       </div>
    </center>



    <a class="nav-link link  active" href="findrecord.php"><i class="fa-solid fa-magnifying-glass-plus"></i><span>Patient Records</span></a>
     
     <a class="nav-link link " href="record.php">  <i class="fa-solid fa-hospital-user"></i><span>Admission Records</span></a>

          <a class="nav-link link " href="report.php"><i class="fa-solid fa-book-medical"></i></i><span>Patient Reports</span></a>


          <?php
             if(isset($_SESSION['Nav'])){
               $invsql = "SELECT COUNT(*) AS count_less_than_10 FROM inventory WHERE quantity < 10";
               $invresult = $conn->query($invsql);
               $invrow = $invresult->fetch_assoc();
               $count_less_than_10 = $invrow['count_less_than_10']; 
                  
            if($_SESSION['Nav'] != false){
              echo '
              <hr class="border-light">
              <a class="nav-link link position-relative"   href="../admin/admin.php">
              <i class="fa-solid fa-chart-simple"></i>
              <span>Admin Dashboard</span>';
              if( $count_less_than_10 <= 10 and $count_less_than_10 !=0 ){         
                  echo  '<sup class="badge bg-danger " style="font-size:10px;">'.$count_less_than_10.'</sup>   ';
                  }else{

                  }
              echo'</a>';
            }else{

            }
          }
        ?>


    <hr class="border-light">

    <a class="nav-link link" href="userstaff.php"> <i class="fa-solid fa-user-doctor"></i><span>User Profile</span></a>

    <a class="nav-link link" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#exampleModal"><i class="fas fa-sign-out-alt"></i><span>Sign Out</span></a>


  <!--------------------START OF LOGOUT MODAL------------------------->
       <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="backdrop-filter: blur(5px);">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header d-flex justify-content-center " style="height:42px">
                 <i class="fa-solid fa-person-through-window fs-2"></i>
           </div>

           
            <div class="modal-body">
                <h6>Are you sure you want to log out?</h6>
            </div>
            <div class="modal-footer" >

                <button type="button" class="btn fw-bold btn-sm" data-bs-dismiss="modal">CANCEL</button>

                <a type="button" class="btn fw-bold  btn-sm" href="../config/logout.php?logID=<?php echo $logID; ?>" style="box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset; color:green;">SIGN OUT</a>

            </div>
        </div>
    </div>
</div>
<!--------------------END OF LOGOUT MODAL------------------------->

          
        </nav>
      </div>
    </div>










    <div class="col   content p-0 container-fluid" style="">
    <div style="height:100vh">

      <nav class="navbar   navbar-expand-lg sticky-top" style="background-color:white;">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">CLINIC MANAGEMENT SYSTEM</a>
          <div class="d-flex ms-auto">
          <a class="navbar-brand" href="#">       

          
        <button type="button" class="btn btn-primary text-light rounded-circle me-4 position-relative" data-bs-toggle="offcanvas" id="opennotif" data-bs-target="#offcanvasScrolling" aria-controls="offcanvasScrolling">
        <i class="fa-solid fa-bell  fs-6"></i>
              <?php 
              $sqlnotifnum = "SELECT COUNT(*) AS countnotif FROM notification  where status='unread'";
              $resultnotifnum = $conn->query($sqlnotifnum);

              if ($resultnotifnum ->num_rows > 0) {
                $notifrow = $resultnotifnum->fetch_assoc();
                $countnotif = $notifrow['countnotif']; 

                  if( $countnotif >= 1 ){
                      echo'  <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    '.$countnotif.'
                    </span>';
                  }else{
                    echo'';
                  }
              }
              ?>      
              </button>

            <img  src="../image/final2.png"  alt="final" style="width:40px;" class="rounded-pill mx-2  shadow"> 
            </a> 
          </div>
        </div>  
      </nav>


      <!--------------------START OF NOTIFICATION CONTAINER------------------------->
    <?php 
    if(isset($_SESSION["archiveyes"])){
      ?>
      <script>
      document.addEventListener("DOMContentLoaded", function() {
          var button = document.getElementById("opennotif");
          function triggerButton() {
              button.click(); 
          }
          triggerButton();
      });
      </script>
    <?php
    }
    ?> 
   

  <div class="offcanvas offcanvas-end border-start border-0" data-bs-scroll="true" data-bs-backdrop="false" tabindex="-1" id="offcanvasScrolling" aria-labelledby="offcanvasScrollingLabel" style="background-color: white; box-shadow: rgb(38, 57, 77) 0px 20px 30px -10px;">

    <div class="offcanvas-header">
        <div class="row">
            <div class="d-flex align-items-center col-md-12 mb-2">
                <button class="btn me-1" data-bs-dismiss="offcanvas"  aria-label="Close"><i class="fa-solid fa-circle-arrow-left"></i></button>
                <h6 class="offcanvas-title" id="offcanvasScrollingLabel">Recent Notifications</h6>
            </div>
            <hr>
            <div class="col-md-12">
            <div class="container-fluid d-flex justify-content-between align-items-center ">
                <ul class="nav nav-pills nav-dark nav2" role="tablist">
                    <li class="nav-item" style="font-size:10px;">
                        <a class="nav-link active" data-bs-toggle="pill" href="#activenotif"><i class="fa-regular fa-bell"></i></a>
                    </li>
                    <li class="nav-item" style="font-size:10px;">
                        <a class="nav-link" data-bs-toggle="pill" href="#trashcan"><i class="fa-solid fa-box-archive"></i></a>
                    </li>
                </ul>
                <a href="../config/setting.php?archiveall='true'" class="btn text-light btn-primary" style="font-size:10px;">Archive All</a>
            </div>
            </div>
        </div>
    </div>

    <div class="offcanvas-body this">
        <div class="tab-content">
            <div id="activenotif" class="container tab-pane active">
            <?php 
              if(isset($_SESSION["archiveyes"])) {
                  echo '
                  <div id="notification" class="alert alert-success" style="font-size:14px;">
                  <strong>  <i class="fa-solid fa-circle-check ms-2"></i>  Success!</strong> notification has been archived.
                  </div>
                  <script>
                      setTimeout(function() {
                          var notification = document.getElementById("notification");
                          notification.parentNode.removeChild(notification);
                      }, 2000);  
                  </script>';
              }
              unset($_SESSION["archiveyes"]);
            ?>

                <div class="accordion" id="accordionExample">
                    <?php
                    date_default_timezone_set('Asia/Manila');
                    function timeAgo($time) {
                        $now = time();
                        $time = strtotime($time); 
                        $difference = $now - $time;
                        if ($difference < 60) {
                            return $difference . " seconds ago";
                        } elseif ($difference < 3600) {
                            $minutes = floor($difference / 60);
                            return $minutes . " minute" . ($minutes > 1 ? "s" : "") . " ago";
                        } elseif ($difference < 86400) {
                            $hours = floor($difference / 3600);
                            return $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
                        } elseif ($difference < 604800) {
                            $days = floor($difference / 86400);
                            return $days . " day" . ($days > 1 ? "s" : "") . " ago";
                        } else {
                            return date("M j, Y", $time);
                        }
                    }
                    $sql = "SELECT * FROM notification where status='unread'  ORDER BY timeinserted  DESC LIMIT 10";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) > 0) {
                        while ($notification = mysqli_fetch_assoc($result)) {
                            $notifID = $notification['notifID'];
                            $title = $notification['title'];
                            $messagenotif = $notification['message'];
                            $notifstatus = $notification['status'];
                            $timeinserted  = $notification['timeinserted'];
                            $formattedTime = timeAgo($timeinserted);
                            echo '
                            <div class="accordion-item mb-2" style="font-size:12px !important;">
                                <h2 class="accordion-header" id="flush-headingOne'.$notifID.'" >
                                    <button class="accordion-button collapsed shadow" style="background-color:wheat !important; height:60px" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne'.$notifID.'" aria-expanded="false" aria-controls="flush-collapseOne"  >
                                    
                                        <a href="../config/setting.php?updatenotif='.$notifID.'" class="btn text-dark me-2" style="font-size:15px;"><i class="fa-solid fa-trash-can"></i></a>

                                        <div class="d-flex justify-content-between flex-column" >
                                            <h6 class="w-100" style="font-size: 14px;">'.$title.'</h6> 
                                            <h6 class="text-secondary" style="font-size: 10px;">'.$formattedTime.'</h6>
                                        </div>
                                    </button>
                                </h2>
                                <div id="flush-collapseOne'.$notifID.'" style="background-color:wheat !important;" class="shadow accordion-collapse collapse" aria-labelledby="flush-headingOne'.$title.'" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">'.$messagenotif.'</div>
                                </div>
                            </div>';
                        }
                    } else {
                        echo "<h3 class='text-center p-3'>Notification is empty</h3>";
                    }
                    ?>
                </div>
            </div>
            <div id="trashcan" class="container tab-pane fade">
                <div class="accordion" id="accordionExample">
                    <?php
                    $sql1 = "SELECT * FROM notification where status='read'  ORDER BY timeinserted  DESC";
                    $result1 = mysqli_query($conn, $sql1);
                    if (mysqli_num_rows($result1) > 0) {
                        while ($notifications = mysqli_fetch_assoc($result1)) {
                            $notifIDs = $notifications['notifID']; 
                            $titles = $notifications['title'];
                            $messagenotifs = $notifications['message'];
                            $notifstatus = $notifications['status'];
                            $timeinserted  = $notifications['timeinserted'];
                            $formattedTimes = timeAgo($timeinserted);
                            echo '
                            <div class="accordion-item mb-2" style="font-size:12px !important;">
                                <h2 class="accordion-header" id="flush-headingOnes'.$notifIDs.'" >
                                    <button class="accordion-button collapsed shadow" style="background-color:silver !important; height:60px" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOnes'.$notifIDs.'" aria-expanded="false" aria-controls="flush-collapseOne">
                                        <div class="d-flex justify-content-between flex-column" >
                                            <h6 class="w-100" style="font-size: 14px;">'.$titles.'</h6> 
                                            <h6 class="text-secondary" style="font-size: 10px;">'.$formattedTimes.'</h6>
                                        </div>
                                    </button>
                                </h2>
                                <div id="flush-collapseOnes'.$notifIDs.'" style="background-color:silver !important;" class="shadow accordion-collapse collapse" aria-labelledby="flush-headingOne'.$titles.'" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">'.$messagenotifs.'</div>
                                </div>
                            </div>';
                        }
                    } else {
                        echo "<h3 class='text-center p-3'>Notification is empty</h3>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>












<!--------------------START OF CONTAINER BODY------------------------->
      <div class="container-fluid">
<div class="row p-1 px-2">
  <div class="col-md-12 m-auto">


  <!--------------------START OF CONTENT BOX FIRST------------------------->
      <div id="oldrecord" class="container-fluid p-2 wholeinterface rounded-2 table-responsive mt-4" style="height:600px; background-color:white">

<div class="row g-3 m-auto">


<div class="col-md-5 d-flex justify-content-between align-items-center">
              <div class="d-flex">
                <h4>Patient Records</h4>
              </div>

              <div class="d-flex"> 
                <button id="toggleOption" class="toggle-button active" data-value="oldrecords">Records</button>
                <button id=" " class="toggle-button " data-value="newrecords">Add New</button>
              </div>
</div>

<div class="col-md-1"></div>

    <div class="col-md-6">
        <center>
          <input type="text" id="searchInput" class="form-control" placeholder="Search...">
        </center>
    </div>



<div class="col-md-12">

  <div id="searchResults" class="container-fluid p-2 border border rounded-2 table-responsive mt-4" style="height:470px; background-color:white">
  <?php 
      unset($_SESSION['queryitem']);
      

      if (!isset($_SESSION['queryitem'])) {
        date_default_timezone_set('Asia/Manila');
    
        // Query to get the latest record for each student and count of all records
        $sql = "SELECT subquery.*, record_count 
        FROM (
            SELECT *,
                   ROW_NUMBER() OVER (PARTITION BY studentnum ORDER BY timeIn DESC) AS row_num
            FROM medical_records
            WHERE archive != 'yes'
        ) AS subquery
        JOIN (
            SELECT studentnum, COUNT(*) as record_count
            FROM medical_records 
            WHERE archive != 'yes'
            GROUP BY studentnum
        ) AS counts ON subquery.studentnum = counts.studentnum
        WHERE row_num = 1 
        ORDER BY timeIn DESC;";

        
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $patientName = $row["patientName"];
                $patientMiddle = $row["patientMiddle"];
                $patientSurname = $row["patientSurname"];
                $patient = $patientName . ' ' . $patientMiddle . ' ' . $patientSurname;
    
                $studentnum = $row["studentnum"];
                $gender = $row["gender"];
                $timeIn = $row["timeIn"];
                $utype = $row["utype"];
                $yearSection = $row["yearSection"];
                $recordCount = $row["record_count"];
                $dateTime = new DateTime($timeIn);
                $timestamp = $dateTime->format('F j, Y ');
    
                // Output the list item
                echo '
                <a href="../config/search.php?studentnum=' . $studentnum . '&patientName=' . $patientName . '&patientMiddle=' . $patientMiddle . '&patientSurname=' . $patientSurname . '&yearSection=' . $yearSection . '&gender=' . $gender . '&utype=' . $utype . '" class="nav-link">
                    <ul class="list-group  list-group-horizontal my-1" style="font-size:12px;width:100%;">
                        <li class="list-group-item d-flex  p-0 m-0" style="width:100%; background-color:white; color:#004445;">
                            <div class="border-0 fw-bold p-2 m-0" style="width:100%; background-color:#e5fcc2; color:#004445;">' . $patient . '</div>
                            <div class="border-0 fw-bold p-2 m-0" style="width:30%; background-color:#fff59d; color:#004445;">' . $row["yearSection"] . '</div>
                            <div class="border-0 fw-bold p-2 m-0" style="width:20%; background-color:#e5fcc2; color:#004445;">' . $studentnum . '</div>
                            <div class="border-0 fw-bold p-2 m-0" style="width:250px; background-color:#fff59d; color:#004445;">' . $timestamp . '</div>
                            <div class="border-0 fw-bold p-2 m-0" style="width:250px; background-color:#f2f4fb; color:#004445;">Records: <span class="badge bg-dark">' . $recordCount . '</span></div>
                        </li>
                    </ul>
                </a>';
            }
        } else {
            // If no records are found
            echo '
            <div class="list-group-item border-0 fw-bold text-center p-2 m-0" style="width:100%; background-color:#e5fcc2; color:#004445;">No Data</div>';
        }
    }
    ?>
  </div>

     <script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');

    searchInput.addEventListener('input', function() {
        const searchQuery = searchInput.value.trim();

        if (searchQuery !== '') {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', '../config/search.php?query=' + encodeURIComponent(searchQuery), true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    searchResults.innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        } else {
          const xhr = new XMLHttpRequest();
            xhr.open('GET', '../config/fetch_list.php', true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    searchResults.innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }
    });
});
</script>
</div>

  
 
      
         
 
</div>

      </div>
 <!--------------------END OF CONTAINER BOX FIRST------------------------->

 <script>
    function validateDatalistInput() {
        const input = document.querySelector('input[name="medicines"]');
        const options = document.querySelectorAll('#medications option');
        const errorMessage = document.getElementById('error-message');
        let valid = false;
        for (const option of options) {
            if (input.value === option.value) {
                valid = true;
                break;
            }
        }
        if (!valid) {
            errorMessage.textContent = 'Please select a valid medication from the list.';
            input.value = '';
            return false;
        }
        errorMessage.textContent = ''; // Clear the error message if valid
        return true;
    }
</script>

 <!--------------------START OF CONTAINER BOX SECOND ------------------------->
   <div id="newrecord" class="container-fluid p-2 wholeinterface rounded-2 table-responsive mt-4" style="height:600px; background-color:white;display:none;">
 
<div class="row g-3 m-auto" > 
<!--------------------FIRST ROW START -------------------------> 
    <div class="col-md-5 d-flex justify-content-between align-items-center">

        <div class="d-flex"><h4>Medical Form</h4></div>

        <div class="d-flex">
        <button id="" class="toggle-button " data-value="oldrecords">Records</button>
        <button id="toggleOption2" class="toggle-button active" data-value="newrecords">Add New</button>
        </div>
      

    </div>



    <div class="col-md-7">
    </div>


  <!--SEARCH Student Number FUNCTION START-->

  


    <div class="col-md-4 pt-2">
    <div class="form-floating">
    <input type="text" id="studentSearchInput" placeholder="Search for students..." class="form-control" />
        <label for="studentSearchInput" class="text-success fw-bold" style="font-size:12px;">Search for students...</label>
    </div>
</div>

    <div class="col-md-8 pt-2" >
    <div id="studentSearchResults" class="container-fluid p-2 border border rounded-2 table-responsive " style="height:100px; background-color:white">
        <table class="table table-striped table-hover" style="font-size:12px;">
            <tbody>
                <?php 
                // PHP code for initial data loading
                unset($_SESSION['queryitem']);
                
                if (!isset($_SESSION['queryitem'])) {
              
                        echo '<tr><td colspan="5" class="text-center">Search Results</td></tr>';
                    
                }
                ?>
            </tbody>
        </table>
    </div>
</div>





<script>
        document.addEventListener("DOMContentLoaded", function() {
            const studentSearchInput = document.getElementById('studentSearchInput');
            const studentSearchResults = document.querySelector('#studentSearchResults tbody'); // Target tbody

            studentSearchInput.addEventListener('input', function() {
                const searchQuery = studentSearchInput.value.trim();

                if (searchQuery !== '') {
                    const xhr = new XMLHttpRequest();
                    xhr.open('GET', '../config/student_search.php?query=' + encodeURIComponent(searchQuery), true);
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === 4 && xhr.status === 200) {
                            studentSearchResults.innerHTML = xhr.responseText; // Update tbody only
                            attachSelectButtons(); // Attach event listeners after updating the table
                        }
                    };
                    xhr.send();
                } else {
                    // Load the default list when the input is empty
                    const xhr = new XMLHttpRequest();
                    xhr.open('GET', '../config/fetch_student_list.php', true);
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === 4 && xhr.status === 200) {
                            studentSearchResults.innerHTML = xhr.responseText; // Update tbody only
                            attachSelectButtons(); // Attach event listeners after updating the table
                        }
                    };
                    xhr.send();
                }
            });

            function attachSelectButtons() {
    const buttons = document.querySelectorAll('.select-btn');

    buttons.forEach(button => {
        // Initialize button state
        button.textContent = 'Select'; // Ensure all buttons start as unselected

        button.addEventListener('click', function() {
            const studentNumber = this.getAttribute('data-number');
            const studentFirstName = this.getAttribute('data-firstname');
            const studentLastName = this.getAttribute('data-lastname');
            const inputNumber = document.getElementById('studentnum');
            const inputFirstName = document.getElementById('patientname');
            const inputLastName = document.getElementById('patientSurname');
            
            // Check if this button is already selected
            const isSelected = this.textContent === 'Selected';

            // Deselect all buttons
            buttons.forEach(btn => {
                btn.textContent = 'Select';
            });

            // If this button was not selected, select it
            if (!isSelected) {
                inputNumber.value = studentNumber;
                inputFirstName.value = studentFirstName;
                inputLastName.value = studentLastName;
                this.textContent = 'Selected';
            } else {
                // If this button was already selected, clear the inputs
                inputNumber.value = '';
                inputFirstName.value = '';
                inputLastName.value = '';
            }
        });
    });
}

        });
    </script>


<!--Auto Matic Select --> 


  <!--SEARCH Student Number FUNCTION END-->


<hr>



 <!--------------------FIRST ROW END ------------------------->
 <form class="row g-3 m-auto"  action="../config/uploadpatient.php" method="POST" id="signatureForm" onsubmit="return validateDatalistInput()">


 <!--------------------SECOND ROW START ------------------------->
<div class="col-md-3 my-2">
    <div class="form-floating">
        <input type="text" class="form-control" name="patientSurname" id="patientSurname" placeholder="Surname:" oninput="convertToUppercases(this)" onkeypress="preventSpecialCharacters(event)" required>
        <label for="patientSurname"  class="fw-bold text-secondary" style="font-size:12px;">Surname:</label>
    </div>
</div>

<div class="col-md-4 my-2">
    <div class="form-floating">
        <input type="text" class="form-control" name="patientname" id="patientname" placeholder="First Name:" oninput="convertToUppercases(this)" onkeypress="preventSpecialCharacters(event)" required style="">
        <label for="patientname" class="fw-bold text-secondary" style="font-size:12px;">First Name:</label>
    </div>
</div>

<div class="col-md-1 my-2">
    <div class="form-floating">
        <input type="text" class="form-control" onkeypress="preventSpecialCharacters(event)" maxlength="1" name="patientMiddle" id="patientMiddle" placeholder="MI:" oninput="convertToUppercases(this)">
        <label for="patientMiddle" class="fw-bold text-secondary" style="font-size:12px;">MI:</label>
    </div>
</div>

<div class="col-md-1 my-2">
</div>



<div class="col-md-3 my-2">
<div class="container-fluid">
  <div class="form-floating">
  <h6 class="my-2 text-secondary fw-bold text-secondary"  style="font-size:12px;" >Gender:</h6>
        <div class="form-check form-check-inline">
            <input class="form-check-input border-dark" type="radio" name="gender" id="male" value="MALE" required>
            <label class="form-check-label" for="male">Male</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input border-dark" type="radio" name="gender" id="female" value="FEMALE" required>
            <label class="form-check-label" for="female">Female</label>
        </div>
    </div>
    </div>
</div>
 <!--------------------SECOND ROW END ------------------------->


 <!--------------------THIRD ROW START ------------------------->



<div class="col-md-3 my-3">
    <div class="form-floating">
        <input type="text" class="form-control" onkeypress="preventSpecialCharacters(event)"  list="section" placeholder="Grade and Section / Employee No." name="section" required>
        <label for="section" class="fw-bold text-secondary" style="font-size:12px;">Grade and Section / Staff Member</label>
    </div>
</div>

<div class="col-md-3 my-3">
<div class="form-floating">
        <select class="form-select " name="remarks" id="remarks" required>
        <option selected disabled ></option>
            <option value="Rest in">Rest In</option>
            <option value="Advised go home">Advised to go home</option>
            <option value="Request go Home">Requested to go Home</option>
            <option value="Reffered to hospital">Reffered to hospital</option>
            <option value="Med given, back to class.">Med given, back to class.</option>
          
        </select>
        <label for="remarks" class="fw-bold text-secondary" style="font-size:12px;">Remarks</label>
    </div>
</div>

<div class="col-md-2 my-3">
<div class="form-floating">
        <select class="form-select " name="Role" id="role" required>
        <option selected disabled ></option>
        <option value="STUDENT">Student</option>
        <option value="EMPLOYEE">Employee</option>     
        </select>
        <label for="Role"  class="fw-bold text-secondary" style="font-size:12px;">Category</label>
    </div>
</div>


<div class="col-md-1 my-3"></div>






<div class="col-md-3 my-3"> 
  <div class="form-floating">
        <input type="text"  class="form-control" name="studentnum" id="studentnum" placeholder="Student Number:" oninput="recordsame(this)"      required>
        <label for="studentnum"  class="fw-bold text-secondary" style="font-size:12px;">ID Number</label>
    </div>
</div>
 <!--------------------THIRD ROW END ------------------------->






 <!--------------------FOURTH ROW START ------------------------->
<div class="col-md-3 my-3">
    <div class="form-floating">
        <input type="text" class="form-control" onkeypress="preventSpecialCharacters(event)" list="health_conditions" placeholder="Chief Complain" name="complain" required>
        <label for="complain"  class="fw-bold text-secondary" style="font-size:12px;">Chief Complain</label>
    </div>
</div>




<div class="col-md-4 my-3">
    <div class="form-floating">
        <input type="text" autocomplete="off" onkeypress="preventSpecialCharacters(event)" class="form-control" list="medications" id="medicines" placeholder="Medication Given:" name="medicines" required>
        <label for="medicines" class="fw-bold text-secondary" style="font-size:12px;">Medication Given</label>
    </div>
</div>

<div class="col-md-1 my-3"  >
    <div class="form-floating" id="quantity-div">
        <select class="form-select" name="medquantity" id="medquantity" required>
        <option selected disabled ></option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="3">4</option>
            <option value="3">5</option>
        </select>
        <label for="medquantity" class="fw-bold text-secondary" style="font-size:12px;">Quantity</label>
    </div>
</div>

<input type="hidden" name="medquantity" id="hidden-medquantity" value="">

<script>
    document.getElementById('medicines').addEventListener('input', function() {
        var input = this.value;
        var list = document.getElementById('medications').options;
        var valid = false;

        for (var i = 0; i < list.length; i++) {
            if (input === list[i].value) {
                valid = true;
                break;
            }
        }

        if (!valid) {
            this.setCustomValidity('Invalid data');
            this.reportValidity();
        } else {
            this.setCustomValidity('');
        }
    });

    document.querySelector('form').addEventListener('submit', function(e) {
        var input = document.getElementById('medicines').value;
        var list = document.getElementById('medications').options;
        var valid = false;

        for (var i = 0; i < list.length; i++) {
            if (input === list[i].value) {
                valid = true;
                break;
            }
        }

        if (!valid) {
            e.preventDefault();
            document.getElementById('medicines').setCustomValidity('Invalid data');
            document.getElementById('medicines').reportValidity();
        }
    });
</script>
<script>
    document.getElementById('medicines').addEventListener('input', function () {
        var medicineValue = this.value;
        var quantityDiv = document.getElementById('quantity-div');
        var medquantity = document.getElementById('medquantity');
        var hiddenMedquantity = document.getElementById('hidden-medquantity');

        if (medicineValue === "NO MED GIVEN") {
            quantityDiv.style.display = 'none';
            medquantity.disabled = true;
            hiddenMedquantity.disabled = false;
        } else {
            quantityDiv.style.display = 'block';
            medquantity.disabled = false;
            hiddenMedquantity.disabled = true;
        }
    });
</script>


<div class="col-md-1 my-3">

</div>

<div class="col-md-3 my-3">
    <div class="form-floating">
        <input type="text" onkeypress="preventSpecialCharacters(event)" class="form-control"  placeholder="Additional Info (Optional)" name="addinfo" value=" "  >
        <label for="medicines" class="fw-bold text-secondary" style="font-size:12px;">Additional Info (Optional)</label>
    </div>
</div>
 <!--------------------FOURTH ROW END ------------------------->







 <!--------------------FIFTH ROW START ------------------------->
<div class="col-md-2 my-3">
    <div class="form-floating">
        <input class="form-control  " type="date" name="datecoded" id="datecoded" value="<?php date_default_timezone_set('Asia/Manila'); echo date('Y-m-d'); ?>" required>
        <label for="datecoded" class="fw-bold text-secondary" style="font-size:12px;">Date:</label>
    </div>
</div>


<div class="col-md-2 my-3">
    <div class="form-floating">
        <input class="form-control" type="time" name="timecoded" id="timecoded" value="<?php
        date_default_timezone_set('Asia/Manila'); echo date('H:i'); ?>" required>
        <label for="timecoded" class="fw-bold text-secondary" style="font-size:12px;">Time:</label>
    </div>
</div>


<div class="col-md-4 my-3 d-flex justify-content-center align-items-center">
 

  <div class="alert alert-success w-100"  >
  <div class="fw-bold text-success " id="messageParagraph">
    <?php
    
$sqlTotalPatientsToday = "SELECT COUNT(*) AS total FROM medical_records WHERE DATE(timeIn) = CURDATE()";
$resultTotalPatientsToday = $conn->query($sqlTotalPatientsToday);
$totalPatientsToday = 0; // Initialize total patients for today

if ($resultTotalPatientsToday->num_rows > 0) {
    $row = $resultTotalPatientsToday->fetch_assoc();
    $totalPatientsToday = $row['total'];
}
echo "Today Patients : " . $totalPatientsToday;
    ?>
 
 </div>
</div>

</div>




<div class="col-md-4 my-1 d-flex justify-content-center align-items-center " >
        <?php 
        if(isset($_SESSION['userID'])){
            echo '
            <input type="hidden" value="'.$userID.'" name="userID">
            <input type="hidden" value="'.$firstname.'" name="nurse-name">
            <input type="hidden" value="'.$lastname.'" name="nurse-surname">

            <div class="d-flex justify-content-end align-items-center">
          
            <h6 class="me-2" style="font-size:10px;color:gray"><strong><i class="fa-solid   fw-bold fa-user-doctor me-2"></i>  </strong> '.$firstname.' '.$lastname.'</h6>
        
            ';
        }
        ?>


            <button class="btn button-30 ms-3 fw-bold" id="savebutton" type="submit">Save</button>
        </div>
 <!--------------------FIFTH ROW END ------------------------->





</form>
</div>
</div>

 

<script>
document.querySelectorAll('.toggle-button').forEach(function(button) {
  button.addEventListener('click', function() {
    var option = this.getAttribute('data-value');
    var oldrecord = document.getElementById('oldrecord');
    var newrecord = document.getElementById('newrecord');
    
    

    if (option === 'oldrecords') {
      oldrecord.style.display = 'block';
      newrecord.style.display = 'none';
    } else if (option === 'newrecords') {
      oldrecord.style.display = 'none';
      newrecord.style.display = 'block';
    }
  });
});


</script>


          </div>
 </div>
          </div>
    </div>
  </div>
</div>
 

 

<script>

    function previewAvatar() {
        const avatarInput = document.getElementById('avatar');
        const previewImg = document.getElementById('previewImage');
        if (avatarInput.files && avatarInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
            }
            reader.readAsDataURL(avatarInput.files[0]);
        }
    }

    window.addEventListener('DOMContentLoaded', function() {
        const avatarInput = document.getElementById('avatar');
        avatarInput.addEventListener('change', previewAvatar);
    });
</script>

<?php 
$sql = "select * from medical_records";
$result = $conn->query($sql);

$studentnums = []; 

if ($result->num_rows > 0) {
    while ($rows = $result->fetch_assoc()) {
        $studentnums[] = $rows["studentnum"]; 
    }
}


$sqlTotalPatientsToday = "SELECT COUNT(*) AS total FROM medical_records WHERE DATE(timeIn) = CURDATE()";
$resultTotalPatientsToday = $conn->query($sqlTotalPatientsToday);
$totalPatientsToday = 0; 

if ($resultTotalPatientsToday->num_rows > 0) {
    $row = $resultTotalPatientsToday->fetch_assoc();
    $totalPatientsToday = $row['total'];
}
?>


<script>
function recordsame(input) {
    var inputValue = input.value.toUpperCase();
    var studentnums = <?php echo json_encode($studentnums); ?>;
    var todaypatients = "<?php echo $totalPatientsToday;?>";
    var messageParagraph = document.getElementById("messageParagraph");
    var submitButton = document.getElementById("savebutton");

    if (studentnums.includes(inputValue)) {
        messageParagraph.textContent = "This patient already has a record. Go to the old record.";
        submitButton.disabled = true;  
        submitButton.style.display = "none";  
    } else {
        messageParagraph.textContent = "Today Patients: " + todaypatients;  
        submitButton.disabled = false;  
        submitButton.style.display = "block";  
    }
}
</script>


 

<script>
        function convertToUppercase(input) {
            input.value = input.value.toUpperCase();
            
        }
</script>


<script>
function preventSpecialCharacters(event) {
    var charCode = event.keyCode || event.which;
    var charStr = String.fromCharCode(charCode);
    var specialCharacters = /[~`!#$%\^&*+=\-\[\]\\';,/{}|\\":<>\?]/;
    if (specialCharacters.test(charStr)) {
        event.preventDefault();
    }
}
</script>



<script>
function convertToUppercases(input) {
    var inputValue = input.value.toUpperCase();
    input.value = inputValue; 
}
</script>




<script>
function preventSpecialCharacters(event) {
    var charCode = event.keyCode || event.which;
    var charStr = String.fromCharCode(charCode);
    var specialCharacters = /[~`!#$%\^&*+=\-\[\]\\';,/{}|\\":<>\?]/;
    if (specialCharacters.test(charStr)) {
        event.preventDefault();
    }
}
</script>




<!----------------- CMS SYSTEM : MADE BY LOGIC LEGENDS ------------------>
<!----------------- BSIT 2B : SY 2023/2024 ----------------->
<!----------------- AUTHOR/DEVELOPER : JOHN CARLO VICTORIA DIZON ----------------->

</body>
</html>
