<?php
include '../config/dbcon.php';
session_start();
// restriction
$Admin =  $_SESSION['Admin'];
$activeOn =  $_SESSION['activeOn'];

if ($Admin == FALSE) {      
   header("location: ../index.php");
}

if ($activeOn == FALSE) {      
  header("location: ../index.php");
}
// restriction


if (isset($_SESSION['logID'])) {      
        $firstname =  $_SESSION['firstname'] ;
        $lastname =  $_SESSION['lastname'] ;
        $adminID =  $_SESSION['userID'] ;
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
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script> 
  <link rel="icon" type="image/png" sizes="32x32" href="../image/final.jpg">
  <link rel="icon" type="image/png" sizes="16x16" href="../image/final.jpg">
  <title>CMS</title>

  <style>
      body{
          background-color: #ffe9e3;
      }

       /*SIDEBAR*/
       .sidebar {
        background-color: #2146BB;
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
        color: #2146BB; 
      }

      .sidebar .nav-link.active {
        background-color:#ffe9e3;
        font-weight:bold;
        border-radius: 20px 0 0 20px; 
        margin-left:15px;
        color: #2146BB; 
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
        width: 4px; 
        margin:2px;
      }


      .table-responsive::-webkit-scrollbar-track,  .todaylist::-webkit-scrollbar-track {
        background: #f1f1f1; 
      }

  
      .table-responsive::-webkit-scrollbar-thumb, .todaylist::-webkit-scrollbar-thumb {
        background: lightgray; 
        border-radius: 5px;
      }

      .table-responsive::-webkit-scrollbar-thumb:hover,  .todaylist::-webkit-scrollbar-thumb:hover {
        background: green;       
      }





        

      /* NAVS  */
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
        color: #555; 
        padding: 10px 20px;
        border: none; 
        text-decoration: none;
        position: relative; 
        transition: color 0.3s ease;
      }

      .nav-pills .nav-link {
        font-weight: bold;
        color: #555; 
        padding: 10px 20px;
        border: none; 
        text-decoration: none;
        position: relative; 
        transition: color 0.3s ease; 
      }

      .nav-pills .nav-link::after {
        content: ''; 
        position: absolute;
        left: 0;
        bottom: -2px; 
        width: 0; 
        height: 2px; 
        background-color: #2146BB; 
        transition: width 0.3s ease; 
      }

      .nav-pills .nav-link.active::after,
      .nav-pills .nav-link:hover::after {
        width: 100%; 
      }

      .nav-pills .nav-link.active,
      .nav-pills .nav-link:hover {
        color: #2146BB; 
        background-color: transparent; 
      }

   


  
      .medoption {
        display: none;
      }



    
      /* Table */
      table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        font-size:14px !important;
      }

      th, td {
        padding: 8px;
        text-align: left;
      }

      th{
        background-color: #2146BB !important;
        color:white !important;
      }

      tr:nth-child(even) {
        background-color: #c9fdd7;
      }

      thead {
        position: sticky;
        top: 0;
        background-color: green;
      }

      tbody tr:hover {
        background-color: #ddd;
      }

      .xyz{
        box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
      }
      .navbar{
        box-shadow: rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
      }


      select, input{
        box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
        font-size: 13px !important;
      }

      .button-30 {
        align-items: center;
        appearance: none;
        background-color: #021E7C !important;
        border-radius: 4px;
        border-width: 0;
        box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
        box-sizing: border-box;
        color: #36395A;
        cursor: pointer;
        display: inline-flex;
  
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
        font-size: 13px !important;
        color:white;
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




      .button-31 {
        align-items: center;
        appearance: none;
        background-color: #f95959 !important;
        border-radius: 4px;
        border-width: 0;
        box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
        box-sizing: border-box;
        color: #36395A;
        cursor: pointer;
        display: inline-flex;
        justify-content: center;
        line-height: 1.5;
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
        font-size: 13px !important;
        color:white;
      }

      .button-31:focus {
        box-shadow: #D6D6E7 0 0 0 1.5px inset, rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset;
      }

      .button-31:hover {
        box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset;
        transform: translateY(-2px);
      }

      .button-31:active {
        box-shadow: #D6D6E7 0 3px 7px inset;
        transform: translateY(2px);
      }



      .button-40 {
        align-items: center;
        appearance: none;
        background-color: #2146BB !important;
        border-radius: 4px;
        border-width: 0;
        box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
        box-sizing: border-box;
        color: white !important;
        cursor: pointer;
        display: inline-flex;
        height: 37px;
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
        color:black;
      }

      .button-40:focus {
        box-shadow: #D6D6E7 0 0 0 1.5px inset, rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset;
      }

      .button-40:hover {
        box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset;
        transform: translateY(-2px);
      }

      .button-40:active {
        box-shadow: #D6D6E7 0 3px 7px inset;
        transform: translateY(2px);
      }
      .button-41 {
      align-items: center !important;
      appearance: none !important;
      background-color: green !important;
      border-radius: 4px !important;
      border-width: 0 !important;   
      box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
      box-sizing: border-box !important;
      color: white !important;
      cursor: pointer !important;
      display: inline-flex !important;
      height: 37px !important;
      justify-content: center !important;
      line-height: 1 !important;
      list-style: none !important;
      overflow: hidden !important;
      padding-left: 16px !important;
      padding-right: 16px !important;
      position: relative !important;
      text-align: left !important;
      text-decoration: none !important;
      transition: box-shadow .15s,transform .15s !important;
      user-select: none !important;
      -webkit-user-select: none !important;
      touch-action: manipulation !important;
      white-space: nowrap !important;
      will-change: box-shadow,transform !important;
      font-size: 14px !important;
    }

    .button-41:focus {
      box-shadow: #D6D6E7 0 0 0 1.5px inset, rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset;
    }

    .button-41:hover {
      box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset;
      transform: translateY(-2px);
    }

    .button-41:active {
      box-shadow: #D6D6E7 0 3px 7px inset;
      transform: translateY(2px);
    }
    
      .this::-webkit-scrollbar {
          display: none; 
      }

  </style>
</head>
<body>









<!--------------------START OF TOAST NOTIFICATION------------------------->
<?php

if (isset($_SESSION['inventorymsg'])) {
$inventorymsg = $_SESSION['inventorymsg'];
displayToast($inventorymsg);
}


function displayToast($inventorymsg) {
echo '<div class="toast-container shadow ">

        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast" style="height:150px" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false" style="background-color:#393e46; color:white;"> 

                <div class="toast-header" style="background-color:#27296d; color:white;">
                    <strong class="me-auto">CMS Notification:</strong>
                    <button type="button" class="btn-close bg-light" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>

                <div class="toast-body  p-2" style="font-size:20px">
                    '.$inventorymsg.'
                </div>
            </div>
        </div>
      </div>';

}

?>
<?php
 unset($_SESSION['inventorymsg']);
?>




<script>document.addEventListener('DOMContentLoaded', function () {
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
     
     
               <a class="nav-link link  " href="admin.php">  <i class="fa-solid fa-chart-simple"></i><span>Dashboard</span></a>
     
                <a class="nav-link link " href="statistics.php">
                <i class="fa-solid fa-table"></i>
                  <span>Monitoring</span></a>
               
                 <a class="nav-link link  active position-relative" href="inventory.php">
                 <i class="fa-solid fa-pills"></i>
                 <span>Inventory</span>
                
                   <?php 
                   $sql = "SELECT COUNT(*) AS count_less_than_10 FROM inventory WHERE quantity < 10";
                   $result = $conn->query($sql);
                   $row = $result->fetch_assoc();
                   $count_less_than_10 = $row['count_less_than_10'];  
                   if( $count_less_than_10 <= 10 and $count_less_than_10 !=0 ){         
                   echo  '<sup class="badge bg-danger " style="font-size:10px;">'.$count_less_than_10.'</sup>   ';
                   }else{
     
                   }
                   ?>    
           
               </a>
     
     
     
               <a class="nav-link link " href="staff.php"><i class="fa-solid fa-user-doctor"></i><span>Staff</span></a>
               
               <hr class="border-light">

               <a class="nav-link link" href="../users/findrecord.php"><i class="fa-solid fa-hospital-user"></i><span>Patients</span></a>
          
     
               <hr class="border-light">

               <a class="nav-link link" href="user.php"> <i class="fa-solid fa-user-doctor"></i><span>User Profile</span></a>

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


           <!--------------------END OF SIDEBAR------------------------->




             <!--------------------START OF CONTENT RIGHT------------------------->
     
         <div class="col   content p-0 container-fluid">
         <div class="this" style="overflow-y:scroll;height:100vh">
     
           <nav class="navbar   navbar-expand-lg sticky-top" style="background-color: white;">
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
 <!--------------------END OF NOTIFICATION CONTAINER------------------------->

           












 <!--------------------START OF CONTAINER BODY------------------------->
<div class="container-fluid">
  <div class="row p-1 px-2">
    <div class="col-md-12 m-auto" >



 <!--------------------START OF CONTAINER BOX------------------------->
<div class="container-fluid mt-4 p-0    rounded-2 table-responsive  xyz" style="height:600px; background-color:white;">

<div class="d-flex justify-content-between mb-4 mt-3 mx-3 align-items-center"> 
 
    <ul class="nav nav-pills  " id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="nav-link active p-1 me-2" id="pills-inventory-tab" data-bs-toggle="pill" data-bs-target="#pills-inventory" href="#" role="tab" aria-controls="pills-inventory" aria-selected="true">  Inventory    </a>
        </li>

        <li class="nav-item" role="presentation">
          <a class="nav-link  p-1" id="pills-logs-tab" data-bs-toggle="pill" data-bs-target="#pills-logs" href="#" role="tab" aria-controls="pills-logs" aria-selected="false">   StockLogs </a>
        </li>  
     </ul>

      <div class="">
        <button type="button" class="btn button-41 btn-sm" data-bs-toggle="modal" data-bs-target="#additem">
        <i class="fa-solid fa-plus me-2 fw-bold"></i> New
        </button>
      </div>

 <!--------------------START OF ADD MODAL------------------------->
 <div class="modal fade" id="additem"  data-bs-backdrop="static" style="backdrop-filter: blur(5px);padding-top: 140px !important;">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">

    <div class="modal-header">
                      <h3 class="modal-title fs-5" id="staticBackdropLabel">Add Item</h3>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

      <!-- Modal body -->
      <div class="modal-body">
      <form action="../config/inventory.php" method="POST">


 
           
              <input type="text"  onkeypress="preventSpecialCharacters(event)"  class="form-control  ps-3 my-3" placeholder="Medicine" name="medicineName" Required>    
       
     
              <input type="number" min="1"  onkeypress="preventSpecialCharacters(event)"  class="form-control  my-3" placeholder="Quantity"  name="quantity" Required>    
                     
              <?php echo'<input type="hidden" name="firstname" value="'.$firstname.'">
                        <input type="hidden" name="lastname" value="'.$lastname.'">
                        <input type="hidden" name="adminID" value="'.$adminID.'">';?>   
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
      <button class="btn button-40 me-2    btn-light w-100" name="addmed" type="submit">Add Item</button>
            </form>
      </div>

    </div>
  </div>
</div>
 <!--------------------END OF ADD MODAL------------------------->

</div>

      <div class="tab-content" id="pills-tabContent">




      <!--------------------INVENTORY START------------------------->
          <div class="tab-pane fade show active " id="pills-inventory" role="tabpanel" aria-labelledby="pills-complain-tab">

          <div  class="mt-3   border   table-responsive  mx-3 " style="height:500px; background-color:white; ">
          <div class="modal fade" id="archivemed" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Archive</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
  <!-- sample -->
  
  <?php
 

 
$invsql2 = "SELECT * FROM inventory WHERE archive = 'archive' ORDER BY quantity Asc, invID ASC";
$invresult2 = $conn->query($invsql2);

 

 
?>




<table class="table-hover">
    <thead class="sticky-top">
        <tr class="table-primary text-light">
            <th scope="col">Status</th>
            <th scope="col">Medicine</th>
            <th scope="col">Quantity</th>
            <th scope="col">Last Updated</th>
            <th colspan="1" class="text-center">Actions</th>
           
        </tr>
    </thead>
    <tbody>
        <?php
        if ($invresult2->num_rows > 0) {
            while ($invrows = $invresult2->fetch_assoc()) {
                $invID = $invrows["invID"];
                $medicineName = $invrows["medicineName"];
                $quantity = $invrows["quantity"];
                $lastUpdate = date("M j, Y g:i A", strtotime($invrows["lastUpdate"]));

                if ($quantity == 0) {
                    echo '<tr class="items" style="background-color:#;">';
                    echo '<td class="fw-bold ps-3"><i class="fa-solid p-0 fs-4 fa-circle-exclamation fa-beat-fade" style="color:red"></i></td>';
                } else if ($quantity <= 10) {
                    echo '<tr class="items" style="background-color:#;">';
                    echo '<td class="fw-bold ps-3"><i class="fa-solid p-0 fs-4 fa-circle-exclamation" style="color:orange"></i></td>';
                } else {
                    echo '<tr class="items" style="background-color:#;">';
                    echo '<td class="fw-bold ps-3"><i class="fa-solid fa-circle-check p-0 fs-4" style="color:#8594e4"></i></td>';
                }

                echo '
                    <td class="ps-3">' . $medicineName . '</td>
                    <td>' . $quantity . '</td>
                    <td>' . $lastUpdate . '</td>
                    

                    

                 <td class="border-start text-center">   
          <a type="button" class="btn button-30 me-2 fw-bold btn-danger" title="Archive"  href="../config/inventory.php?unarchivemed=' . $invID . '">
          <i class="fa-solid fa-trash-arrow-up"></i>
         </a>
        </td>


                </tr>';

                 
            }
        } else {
            echo '<tr><td colspan="6" class="text-center">No results found</td></tr>';
        }
        ?>
    </tbody>
</table>

 

  

  <!-- sample -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
          
          <?php
$recordsPerPage = 8;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$sortOrder = isset($_GET['sort']) ? $_GET['sort'] : 'ASC';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$startFrom = ($page - 1) * $recordsPerPage;

$searchCondition = $search ? "WHERE medicineName LIKE '%$search%' AND archive != 'archive'" : 'WHERE archive != "archive"';
$invsql = "SELECT * FROM inventory $searchCondition ORDER BY quantity $sortOrder, invID ASC LIMIT $startFrom, $recordsPerPage";
$invresult = $conn->query($invsql);

$totalRecordsSql = "SELECT COUNT(*) AS total FROM inventory $searchCondition";
$totalRecords = $conn->query($totalRecordsSql)->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $recordsPerPage);


// Determine the new sort order for the button
$newSortOrder = ($sortOrder == 'ASC') ? 'DESC' : 'ASC';
?>

<div class="d-flex justify-content-between">
<div>
<!-- Sort Order Button -->
<form method="GET" action="">
    <div class="form-group">
        <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
        <input type="hidden" name="page" value="<?php echo $page; ?>">
        <button type="submit" name="sort" value="<?php echo $newSortOrder; ?>" class="btn btn-light rounded-0">
            <?php echo ($sortOrder == 'ASC') ? 'Descending' : 'Ascending'; ?>
        </button>
    </div>
</form>

</div>
 
<!-- archive items -->
<div class="d-flex">


<!-- Button trigger modal -->
<button type="button" class="btn btn-primary rounded-0 btn-warning" data-bs-toggle="modal" data-bs-target="#archivemed">
<i class="fa-solid fa-box-archive"></i>
</button>








<!-- Search Form -->
<form method="GET" action="">
    <div class="form-group d-flex">
        <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search Medicine" class="form-control rounded-0 border-0">
        <input type="hidden" name="page" value="1">
        <button type="submit" class="btn btn-primary rounded-0">Search</button>
        <a href="?page=1&sort=<?php echo $sortOrder; ?>" class="btn btn-light rounded-0"><i class="fa-solid fa-delete-left"></i></a>
    </div>
</form>
</div>
</div>

<table class="table-hover">
    <thead class="sticky-top">
        <tr class="table-primary text-light">
            <th scope="col">Status</th>
            <th scope="col">Medicine</th>
            <th scope="col">Quantity</th>
            <th scope="col">Last Updated</th>
            <th colspan="3" class="text-center">Actions</th>
           
        </tr>
    </thead>
    <tbody>
        <?php
        if ($invresult->num_rows > 0) {
            while ($invrows = $invresult->fetch_assoc()) {
                $invID = $invrows["invID"];
                $medicineName = $invrows["medicineName"];
                $quantity = $invrows["quantity"];
                $lastUpdate = date("M j, Y g:i A", strtotime($invrows["lastUpdate"]));

                if ($quantity == 0) {
                    echo '<tr class="items" style="background-color:#;">';
                    echo '<td class="fw-bold ps-3"><i class="fa-solid p-0 fs-4 fa-circle-exclamation fa-beat-fade" style="color:red"></i></td>';
                } else if ($quantity <= 10) {
                    echo '<tr class="items" style="background-color:#;">';
                    echo '<td class="fw-bold ps-3"><i class="fa-solid p-0 fs-4 fa-circle-exclamation" style="color:orange"></i></td>';
                } else {
                    echo '<tr class="items" style="background-color:#;">';
                    echo '<td class="fw-bold ps-3"><i class="fa-solid fa-circle-check p-0 fs-4" style="color:#8594e4"></i></td>';
                }

                echo '
                    <td class="ps-3">' . $medicineName . '</td>
                    <td>' . $quantity . '</td>
                    <td>' . $lastUpdate . '</td>
                    <td class="border-start text-center">
                        <button type="button" class="btn button-30 me-2 fw-bold btn-success" data-bs-toggle="modal" data-bs-target="#itemadd' . $invID . '">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </td>
                    <td class="border-start text-center">
                        <button type="button" class="btn button-30 me-2 fw-bold btn-success" data-bs-toggle="modal" data-bs-target="#item' . $invID . '">
                            <i class="fa-solid fa-minus"></i>
                        </button>
                    </td>

                    

                 <td class="border-start text-center">   
          <a type="button" class="btn button-31 me-2 fw-bold btn-danger" title="Archive"  href="../config/inventory.php?archivemed=' . $invID . '">
          <i class="fa-solid fa-trash"></i>
         </a>
        </td>


                </tr>';

                echo '
                    <!--------------------START OF MINUS MODAL------------------------->
                    <div class="modal fade" data-bs-backdrop="static" id="item' . $invID . '" style="backdrop-filter: blur(5px);padding-top: 140px !important;">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h3 class="modal-title fs-5" id="staticBackdropLabel">Deduct Medicine</h3>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="../config/inventory.php" method="POST">
                                        <input type="text" onkeypress="preventSpecialCharacters(event)" class="form-control ps-3 my-3" placeholder="Reason" name="reason" required>
                                        <input type="number" onkeypress="preventSpecialCharacters(event)" class="form-control my-3" max="' . $quantity . '" placeholder="Quantity" name="quantity" required>
                                        <input type="hidden" name="firstname" value="' . $firstname . '">
                                        <input type="hidden" name="lastname" value="' . $lastname . '">
                                        <input type="hidden" name="adminID" value="' . $adminID . '">
                                        <input type="hidden" name="medicineName" value="' . $medicineName . '">
                                        <input type="hidden" name="invID" value="' . $invID . '">
                                </div>
                                <div class="modal-footer">
                                    <button class="btn button-40 me-2 btn-light w-100" name="submed" type="submit">Done</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--------------------END OF MINUS MODAL------------------------->';

                echo '
                    <!--------------------START OF ADD MODAL------------------------->
                    <div class="modal fade" data-bs-backdrop="static" id="itemadd' . $invID . '" style="backdrop-filter: blur(5px);padding-top: 140px !important;">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h3 class="modal-title fs-5" id="staticBackdropLabel">Add Stock</h3>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form class="d-flex w-100 justify-content-center" action="../config/inventory.php" method="POST">
                                        <input type="hidden" name="medicineName" value="' . $medicineName . '">
                                        <input type="hidden" name="invID" value="' . $invID . '">
                                        <input type="hidden" name="firstname" value="' . $firstname . '">
                                        <input type="hidden" name="lastname" value="' . $lastname . '">
                                        <input type="hidden" name="adminID" value="' . $adminID . '">
                                        <input onkeypress="preventSpecialCharacters(event)" class="form-control w-100 me-2 px-1" min="1" type="number" name="quantity" placeholder="Quantity" required>
                                </div>
                                <div class="modal-footer">
                                    <button class="btn button-40 me-2 btn-light w-100" type="submit" name="add">Done</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--------------------END OF ADD MODAL------------------------->';
            }
        } else {
            echo '<tr><td colspan="6" class="text-center">No results found</td></tr>';
        }
        ?>
    </tbody>
</table>

<!--------------------START OF PAGINATION BTN------------------------->
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center">
        <?php
        for ($i = 1; $i <= $totalPages; $i++) {
            echo '<li class="page-item ' . ($i == $page ? 'active' : '') . '"><a class="page-link" href="?page=' . $i . '&sort=' . $sortOrder . '&search=' . urlencode($search) . '">' . $i . '</a></li>';
        }
        ?>
    </ul>
</nav>


<!--------------------END OF PAGINATION BTN------------------------->

</div>
          </div>

    <!--------------------INVENTORY END------------------------->












    <!--------------------START OF STOCKLOGS------------------------->
          <div class="tab-pane fade" id="pills-logs" role="tabpanel" aria-labelledby="pills-profile-tab">

          <div  class="mt-3   border   table-responsive  mx-3 " style="height:500px; background-color:white; ">

          <table class="table-hover">
      <thead class="sticky-top text-light">
        <tr class="mb-4">
          <th scope="col">User #</th>
          <th scope="col">Name</th>
          <th scope="col">Time</th>
          <th scope="col">Medicine</th>
          <th scope="col">Quantity</th>
          <th scope="col">Basis</th>
        </tr>
      </thead>

        <tbody >
          <?php 
          
          $logsql = "select * from medlogs order by timeupd DESC";
          $logresult = $conn->query($logsql);
          while($logrows = $logresult->fetch_assoc()){ 
            $userID = $logrows ["adminID"];
            $firstname = $logrows ["firstname"];
            $lastname = $logrows ["lastname"];
            $timeupd = date("M j, Y g:i A", strtotime($logrows["timeupd"]));
            $medname = $logrows ["medname"];
            $medquantity = $logrows ["medquantity"];
            $basis = $logrows ["basis"];

            echo '
            <tr>
              <td class="ps-4">'.$userID.'</td>
              <td>'.$firstname.' '.$lastname.'</td>
              <td>'.$timeupd.'</td>
              <td>'.$medname.'</td>
              <td>'.$medquantity.'</td>
              <td>'.$basis.'</td>
            </tr>
            
            
            ';
            }        
          
          ?>


        </tbody>
      </table>
      </div>   
     </div>
    <!--------------------END OF STOCKLOGS------------------------->
    </div>
 </div>
 </div>

</div>
      </div>
          <!--------------------END OF CONTAINER BOX------------------------->
    </div>
  </div>
</div>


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
