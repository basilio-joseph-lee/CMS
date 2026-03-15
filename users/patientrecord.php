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


    .table-responsive::-webkit-scrollbar-track,  .todaylist::-webkit-scrollbar-track {
      background: transparent; 
    }

  
    .table-responsive::-webkit-scrollbar-thumb, .todaylist::-webkit-scrollbar-thumb {
      background: green; 
      border-radius: 5px; 
    }

    .table-responsive::-webkit-scrollbar-thumb:hover,  .todaylist::-webkit-scrollbar-thumb:hover {
      background: yellow; 
    }


      /* Nav Styles */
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
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border:   solid #fff;
        box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset;
    }

    .profile-details {
        margin-top: 12px;
    }

    .profile-name {
        font-size: 26px;
        color: black;
     
    }


    .profile-info {
        letter-spacing: 2px;
        font-size: 20px;
        color: #444;
        margin-bottom: 0px;
    }


    .profile-info b{
        letter-spacing: 2px;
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

    /* Table Styles */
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
    
        background-color: white !important;
        color:black !important;
        border-bottom: 2px solid;
    }

    tr:nth-child(even) {
      background-color: #c9fdd7;
    }


    thead {
      position: sticky;
      top: 0;
      background-color: white;
      color:black;
    }

    tbody tr:hover {
      background-color: #ddd;
    }
    .wholeinterface{
      box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
    }
    .logs{
      box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
    }
    .navbar{
        box-shadow: rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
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

   


    .formrecord.active,
    .formrecord:hover {
      color: green !important; 
      font-weight: bold;
    }

 
    .formrecord:not(.active) {
      color: lightgray; 
      font-weight: bold;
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
  </style>
</head>
<body>



<!--------------------START OF TOAST NOTIFICATION------------------------->
<?php

if (isset($_SESSION['updateuserinfo'])) {
$updateuserinfo = $_SESSION['updateuserinfo'];
displayToast($updateuserinfo);
}


function displayToast($updateuserinfo) {
echo '<div class="toast-container shadow ">

        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast" style="height:150px" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false" style="background-color:#393e46; color:white;"> 

                <div class="toast-header" style="background-color:#27296d; color:white;">
                    <strong class="me-auto">CMS Notification:</strong>
                    <button type="button" class="btn-close bg-light" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>

                <div class="toast-body  p-2" style="font-size:20px">
                    '.$updateuserinfo.'
                </div>
            </div>
        </div>
      </div>';

}

?>
<?php
 unset($_SESSION['updateuserinfo']);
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
     
     
     
     
     
     
     
     
     
           <!--------------------START OF CONTENT------------------------->
     
         <div class="col   content p-0 container-fluid">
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


      
           <!------------START OF NOTIFICATION CONTAINER------------------------->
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
           <!------------END OF NOTIFICATION CONTAINER------------------------->






           <!------------START OF CONTAINER BODY ------------------------->
      <div class="container-fluid">
<div class="row p-1 px-2">
  <div class="col-md-12 m-auto" >


             <!------------START OF CONTAINER BOX------------------------->
      <div class="mt-4 container-fluid p-0 wholeinterface rounded-2 table-responsive mt-4" style="height:600px; background-color:white">


<div class="row container-fluid">


      <div class="col-md-4 justify-content-center">



      <a href="findrecord.php" class="btn btn-30 my-2 btn-light text-success"><i class="fa-solid fa-arrow-left" title="back"></i></a>

      <div class="profile-card">
        <div class=" align-items-center">

        <?php

if(isset($_SESSION['studentnum'])){
  $studentnum = $_SESSION['studentnum'];
  $patientMiddle = $_SESSION['patientMiddle'];
  $patientName = $_SESSION['patientName'];
  $patientSurname = $_SESSION['patientSurname'];
  $yearSection = $_SESSION['patientyr'];
  $gender = $_SESSION['gender'];
  $utype = $_SESSION['utype'];
  $patient = $patientName.' '.$patientMiddle.' '.$patientSurname;


  $studentnum = $conn->real_escape_string($studentnum); 
  $sql = "SELECT * FROM medical_records WHERE  studentnum = '{$studentnum}' and  patientName = '{$patientName}' and patientMiddle = '{$patientMiddle}' and patientSurname = '{$patientSurname}'  ";
  $result = $conn->query($sql);

      if($gender=="FEMALE"){  
        echo'
        <div class="profile-picture ">
        <center><img id="previewImage" src="../image/female.jfif" alt="Profile Picture"></center>
        
        </div>
        
        ';
      }else if($gender=="MALE"){
      echo'
      <div class="profile-picture ">
      <center><img id="previewImage" src="../image/male.jfif" alt="Profile Picture"></center>

      </div>';
      }
    }
    ?>


  </div>
</div>

<hr>

<div class="tab-content container mb-4" id="pills-tabContent">



  <div class="container tab-pane fade show active mx-3" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">




            <div class="profile-details">
           
           
            <div class="border-dark   p-2 rounded-2">
            <h4 class="  py-1 border-bottom border-2  border-dark"><?php echo$patient;?></h4>
         
            <div class="d-flex align-items-center justify-content-between" >
              <p class="fw-bold text-success" style="font-size:10px;"><?php echo$yearSection;?></p>

              <button class="btn btn-success  btn-sm rounded-circle"  style="font-size:10px;" data-bs-toggle="modal" data-bs-target="#editpatientdata"><i class="fa-solid fa-user-pen  rounded-circle"  ></i></button>

 

<!-- Modal -->
<div class="modal fade" id="editpatientdata" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success  text-light">
        <h5 class="modal-title" id="staticBackdropLabel"  style="font-size:12px;">Patient Info</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       
      <form class="row g-3" action="../config/inventory.php" method="POST">

      <input type="hidden" name="reference" value="<?php echo $studentnum; ?>">

  <div class="col-md-5">
    <label  class="form-label fw-bold text-success" style="font-size:12px;">Surname:</label>
    <input type="text" class="form-control" oninput="convertToUppercase(this)" name="surname" value="<?php echo$patientSurname;?>">
  </div>
  <div class="col-md-5">
    <label  class="form-label fw-bold text-success" style="font-size:12px;">Firstname:</label>
    <input type="text" class="form-control" oninput="convertToUppercase(this)" name="fname"  value="<?php echo$patientName;?>">
  </div>
  <div class="col-md-2">
    <label  class="form-label fw-bold text-success" style="font-size:12px;">MI:</label>
    <input type="text" class="form-control" maxlength="1" oninput="convertToUppercase(this)" name="miname" value="<?php echo$patientMiddle;?>">
  </div>
  <div class="col-md-12">
    <label  class="form-label fw-bold text-success" id="studentnumLabel" style="font-size:12px;">ID Number:</label>
    <input type="text" class="form-control"  name="studentnum"  value="<?php echo $studentnum; ?>" oninput="recordsame(this)">
</div>



 


 
  <div class="col-md-6">
    <label  class="form-label fw-bold text-success" style="font-size:12px;">Role:</label>
    <select  class="form-select" name="role">

      <option value="EMPLOYEE" <?php if ($utype == "EMPLOYEE"){ echo"selected";} ?>>EMPLOYEE</option>
      <option value="STUDENT" <?php if ($utype == "STUDENT"){ echo"selected";} ?>>STUDENT</option>
    </select>
  </div>

  <div class="col-md-6">
    <label  class="form-label fw-bold text-success" style="font-size:12px;">Gender:</label>
    <select  class="form-select" name="gender">
    <option value="MALE" <?php if ($gender == "MALE"){ echo"selected";} ?>>MALE</option>
    <option value="FEMALE" <?php if ($gender == "FEMALE"){ echo"selected";} ?>>FEMALE</option>
    </select>
  </div>
 



      </div>
      <div class="modal-footer">
      <div class="fw-bold text-success" id="messageParagraph">
    <?php
    $sqlTotalPatientsToday = "SELECT COUNT(*) AS total FROM medical_records WHERE DATE(timeIn) = CURDATE()";
    $resultTotalPatientsToday = $conn->query($sqlTotalPatientsToday);
    $totalPatientsToday = 0;

    if ($resultTotalPatientsToday->num_rows > 0) {
        $row = $resultTotalPatientsToday->fetch_assoc();
        $totalPatientsToday = $row['total'];
    }
    
    ?>
</div>

<?php
// Fetch all student numbers
$sql = "SELECT studentnum FROM medical_records where studentnum != '{$studentnum}'";
$result = $conn->query($sql);

$studentnums = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $studentnums[] = strtoupper($row["studentnum"]); 
    }
}
?>





        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"  style="font-size:12px;">Close</button>
        <button type="submit" id="savebuttonss" name="userIFedit" class="btn btn-primary" style="font-size:12px;">Save</button>
</form>

<script>
function recordsame(input) {
    var inputValue = input.value.toUpperCase(); 
    var studentnums = <?php echo json_encode($studentnums); ?>;
    var messageParagraph = document.getElementById("messageParagraph");
    var submitButton = document.getElementById("savebuttonss");

    if (studentnums.includes(inputValue)) {
        messageParagraph.textContent = "Student number already exists.";
        submitButton.disabled = true;
        submitButton.style.display = "none";
    } else {
        messageParagraph.textContent = "";
        submitButton.disabled = false;
        submitButton.style.display = "block";
    }
}
</script>
      </div>
    </div>
  </div>
</div>
              
            </div>
       
          
            <p class="profile-info"> <b style="font-size:10px">Number:</b> <br> <span class="badge bg-success"><?php echo$studentnum;?></span></p>

            <p class="profile-info"> <b style="font-size:10px">Category:</b><br>  <span class="badge bg-success"><?php echo$utype;?></span></p>

            <p class="profile-info"> <b style="font-size:10px">Gender:</b><br>  <span class="badge bg-success"><?php echo$gender;?></span> </p>

            </div>
            </div>


</div>







</div>
</div>



      <div class="col-md-8">
 




<nav class="my-2">
  <div class="nav nav-tabs" id="nav-tab" role="tablist">

  <button class="nav-link formrecord active" id="nav-record-tab" data-bs-toggle="tab" data-bs-target="#nav-record" type="button" role="tab" aria-controls="nav-record" aria-selected="false" style="font-size:15px;"><i class="fa-solid fa-clipboard-user"></i></button>

    <button class="nav-link formrecord" id="nav-form-tab" data-bs-toggle="tab" data-bs-target="#nav-form" type="button" role="tab" aria-controls="nav-form" aria-selected="true" style="font-size:15px;"><i class="fa-solid fa-notes-medical"></i></button>

 

  </div>
</nav>




 





<div class="tab-content" id="nav-tabContent ">

<!-- form start -->
  <div class="tab-pane fade" id="nav-form" role="tabpanel" aria-labelledby="nav-form-tab">
    
  <div class="container p-0 rounded-0  table-responsive  " style="height:500px; min-height:340px">
  <form  action="../config/uploadpatient.php" method="POST" id="signatureForm" onsubmit="return validateDatalistInput()">
<div class="container-fluid row g-3 m-auto">
      
 





        <input type="hidden" class="form-control" name="patientname" id="patientname" value="<?php echo $patientName;?>" placeholder="First Name:" oninput="convertToUppercase(this)" onkeypress="preventSpecialCharacters(event)" required style="">
     

        <input type="hidden" class="form-control" name="patientSurname" id="patientSurname" value="<?php echo $patientSurname;?>" placeholder="Surname:" oninput="convertToUppercase(this)" onkeypress="preventSpecialCharacters(event)" required>
 


        <input type="hidden" class="form-control" onkeypress="preventSpecialCharacters(event)" maxlength="1" value="<?php echo $patientMiddle;?>" name="patientMiddle" id="patientMiddle" placeholder="MI:" oninput="convertToUppercase(this)">

        
        <input type="hidden" class="form-control" onkeypress="preventSpecialCharacters(event)" value="<?php echo $gender;?>" maxlength="1" name="gender"     oninput="convertToUppercase(this)" required>
    
        

        
        <input type="hidden" class="form-control" onkeypress="preventSpecialCharacters(event)" value="<?php echo $studentnum;?>" maxlength="1" name="studentnum"     oninput="convertToUppercase(this)" required>

        <input type="hidden" class="form-control" onkeypress="preventSpecialCharacters(event)" value="<?php echo $utype;?>" maxlength="1" name="Role"     oninput="convertToUppercase(this)" required>
 





<div class="col-md-12"> 
<div class="row"> 

<div class="col-md-8 my-3">
    <div class="form-floating">
        <input type="text" class="form-control" onkeypress="preventSpecialCharacters(event)" list="health_conditions" placeholder="Chief Complain" name="complain" required>
        <label for="complain">Chief Complain</label>
    </div>
</div>

<div class="col-md-4 my-3">
<div class="form-floating">
        <select class="form-select " name="remarks" id="remarks" required>
        <option selected disabled ></option>
            <option value="Rest in">Rest In</option>
            <option value="Advised go home">Advised to go home</option>
            <option value="Request go Home">Requested to go Home</option>
            <option value="Reffered to hospital">Reffered to hospital</option>
            <option value="Med given, back to class.">Med given, back to class.</option>
          
        </select>
        <label for="remarks">Remarks</label>
    </div>
</div>
 




<div class="col-md-9 my-3">
    <div class="form-floating">
        <input type="text" autocomplete="off" onkeypress="preventSpecialCharacters(event)" class="form-control" list="medications" id="medicines" placeholder="Medication Given:" name="medicines" required>
        <label for="medicines">Medication Given</label>
    </div>
</div>

<div class="col-md-3 my-3"  >
    <div class="form-floating" id="quantity-div">
        <select class="form-select" name="medquantity" id="medquantity" required>
        <option selected disabled ></option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="3">4</option>
            <option value="3">5</option>
        </select>
        <label for="medquantity">Quantity</label>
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

    document.getElementById('signatureForm').addEventListener('submit', function(e) {
    var input = document.getElementById('medicinesInput').value;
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
        document.getElementById('medicinesInput').setCustomValidity('Invalid data');
        document.getElementById('medicinesInput').reportValidity();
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


 




 
<div class="col-md-6 my-3">
    <div class="form-floating">
        <input type="text" class="form-control" onkeypress="preventSpecialCharacters(event)" list="section" 
        <?php
        $lastYearSection = "";
        $sqllastYearSection = "SELECT yearSection FROM medical_records WHERE studentnum = '{$studentnum}' AND patientName = '{$patientName}' AND patientMiddle = '{$patientMiddle}' AND patientSurname = '{$patientSurname}' ORDER BY timeIn DESC LIMIT 1";
        $resultlastYearSection = $conn->query($sqllastYearSection);

        if ($resultlastYearSection->num_rows > 0) {
            $rowlastYearSection = $resultlastYearSection->fetch_assoc();
            $lastYearSection = $rowlastYearSection['yearSection'];
            echo 'value="'.$lastYearSection.'"';
        }
        ?> 
        placeholder="Grade and Section / Employee No." name="section" id="sectionInput" required>
        <label for="section">Grade and Section / Staff Member</label>
    </div>
</div>

<div class="col-md-6 my-3">
    <div class="form-floating">
        <input type="text" onkeypress="preventSpecialCharacters(event)" class="form-control"  placeholder="Additional Info (Optional)" name="addinfo" value=" "  >
        <label for="medicines">Additional Info (Optional)</label>
    </div>
</div>
<!-- Bootstrap Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true" style="backdrop-filter: blur(5px); ">
    <div class="modal-dialog" style="margin-top:140px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalLabel">CMS Message</h5>
              
            </div>
            <div class="modal-body">
                Are you sure you want to update the patient grade and section / staff member?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelChange" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmChange">Confirm</button>
            </div>
        </div>
    </div>
</div>

<script>
    var originalValue = "<?php echo $lastYearSection; ?>";

    document.getElementById('sectionInput').addEventListener('change', function() {
        var currentValue = this.value;

        if (currentValue !== originalValue) {
            var confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'), {
                backdrop: 'static',
                keyboard: false
            });

            var confirmButton = document.getElementById('confirmChange');
            var cancelButton = document.getElementById('cancelChange');
            var sectionInput = this;

            confirmButton.onclick = function() {
                originalValue = sectionInput.value;
                confirmationModal.hide();
            };

            cancelButton.onclick = function() {
                sectionInput.value = originalValue;
                confirmationModal.hide();
            };

            confirmationModal.show();
        }
    });
</script>

</div>
</div>

 
<hr>

<div class="col-md-3 my-3">
    <div class="form-floating">
        <input class="form-control  " type="date" name="datecoded" id="datecoded" value="<?php date_default_timezone_set('Asia/Manila'); echo date('Y-m-d'); ?>" required>
        <label for="datecoded">Date:</label>
    </div>
</div>


<div class="col-md-3 my-3">
    <div class="form-floating">
        <input class="form-control  " type="time" name="timecoded" id="timecoded" value="<?php
        date_default_timezone_set('Asia/Manila'); echo date('H:i'); ?>" required>
        <label for="timecoded">Time:</label>
    </div>
</div>


<div class="col-md-6 my-3  "><p id="error-message" class="p-2 fw-bold"  style="color: red;"> </p></div>




<div class="col-md-11 my-4"> 
<?php 
if(isset($_SESSION['userID'])){
    echo '
    <input type="hidden" value="'.$userID.'" name="userID">
    <input type="hidden" value="'.$firstname.'" name="nurse-name">
    <input type="hidden" value="'.$lastname.'" name="nurse-surname">

    <div class="d-flex justify-content-end align-items-center">
 
        <h6 class="me-5"><strong><i class="fa-solid   fw-bold fa-user-doctor me-2"></i>  </strong> '.$firstname.' '.$lastname.'</h6>
     
         ';
}
?>

 
    <button class="btn button-30 ms-3 fw-bold" type="submit">SAVE</button>
</div>
</div>
</div>
</form>
</div>      
          </div>
<!-- FORM end -->
       
<!-- record start -->
  <div class="tab-pane fade show active" id="nav-record" role="tabpanel" aria-labelledby="nav-record-tab">

  <div class=" container p-0 rounded-0   table-responsive  " style="height:500px; min-height:340px">

  <form method="POST"  action="../config/search.php" id="patientyear">


  <div class="input-group">
   
  <select name="patientyr" id="" class="btn     rounded-0  fw-bold " style="font-size:12px; margin:0px !important; width:70%; background-color:#bad8b6;">
  <?php 
      $formsql = "SELECT DISTINCT yearSection FROM medical_records WHERE studentnum = '{$studentnum}' AND archive != 'yes'  ORDER BY timeIn DESC";
      $resform = $conn->query($formsql);

      if ($resform->num_rows > 0) {
          while($rowform = $resform->fetch_assoc()){
              $section = $rowform['yearSection'];

              $selected = isset($_SESSION['patientyr']) && $_SESSION['patientyr'] == $section ? 'selected' : '';
                    
              echo '
              
              <option   style="font-size:16px;" class="text-dark" value="' . $section . '" ' . $selected . ' >' . $section . '</option>';
        

          }
      }
  ?>
  </select>
  <input type="hidden" name="choosedate" value=" ">
  </form>

<!-- Button trigger modal -->
<button type="button" class="btn text-light fw-bold"   data-bs-toggle="modal" data-bs-target="#updatefolder" style="width:30%;background-color:#07A65D;font-size:12px;">
  Edit Folder
</button>

<!-- Modal -->
<div class="modal fade" id="updatefolder" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-light">
        <h5 class="modal-title" id="staticBackdropLabel"  class="text-success" style="font-size:12px;">Edit Section Folder </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

<!--  -->
<form method="POST"  action="../config/search.php" id="patientyear">
 
<input type="hidden" name="studentnumber" value="<?php echo $_SESSION['studentnum'];?>">
<input type="hidden" name="updateusersection" value=" ">

<p class="text-success" style="font-size:12px;">Section you want to update:</p>
<div class="col-md-12 my-3">
    <div class="form-floating">
<select name="patientyr" id="" class="form-control" style="font-size:12px; margin:0px !important;">
  <?php 
      $formsql = "SELECT DISTINCT yearSection FROM medical_records WHERE studentnum = '{$studentnum}' AND patientName = '{$patientName}' AND patientMiddle = '{$patientMiddle}' AND patientSurname = '{$patientSurname}' AND archive != 'yes' ORDER BY timeIn DESC";
      $resform = $conn->query($formsql);

      if ($resform->num_rows > 0) {
          while($rowform = $resform->fetch_assoc()){
              $section = $rowform['yearSection'];

              $selected = isset($_SESSION['patientyr']) && $_SESSION['patientyr'] == $section ? 'selected' : '';

              echo '<option   style="font-size:16px;" class="text-dark" value="' . $section . '" ' . $selected . ' >' . $section . '</option>';
        

          }
      }
  ?>
  </select>
      <label for="patientyr">Grade and Section / Staff Member</label>
  </div>
</div>
<hr>
<p class="text-success" style="font-size:12px;">Change it into:</p>
<div class="col-md-12 my-3">
    <div class="form-floating">
        <input type="text" class="form-control" onkeypress="preventSpecialCharacters(event)"  list="section" placeholder="Grade and Section / Employee No." name="section" required>
        <label for="section">Grade and Section / Staff Member</label>
    </div>
</div>
        <!-- ... -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"  style="font-size:12px;">Close</button>
        <button class="btn-primary rounded-0 btn" type="submit" name="editfolder"  style="font-size:12px;">Save</button>
      </div>
    </div>
  </div>
</div>




</div>



  
</form>
<script>
    document.querySelector('select[name="patientyr"]').addEventListener('change', function() {
        document.getElementById('patientyear').submit();
    });
 </script>

<table class="table-hover ">
    <thead class="sticky-top     " style="z-index:1;">
<tr class="mb-4" style="font-size:12px;">


<th scope="col">Date</th>
<th scope="col">Complain</th>
<th scope="col">Medicine</th>
<th scope="col">Qty</th>
<th scope="col">Action</th>
<th scope="col">  <button type="button" class="btn text-success" data-bs-toggle="modal" data-bs-target="#archiverecords">
<i class="fa-solid fa-box-archive"></i>  </button> </th>
</tr>
</thead>

<tbody>


<?php


if(isset($_SESSION['studentnum'])){

  if(isset($_SESSION['patientyr'])){
    $queryitem =  $_SESSION['patientyr'];
  }else{
    $queryitem =  $lastYearSection;
  }
  
  $studentnum = $_SESSION['studentnum'];
  $patientMiddle = $_SESSION['patientMiddle'];
  $patientName = $_SESSION['patientName'];
  $patientSurname = $_SESSION['patientSurname'];
  $yearSection = $_SESSION['patientyr'];
  $gender = $_SESSION['gender'];

  $patient = $patientName.' '.$patientMiddle.' '.$patientSurname;


  $studentnum = $conn->real_escape_string($studentnum); 
  $sql = "SELECT * FROM medical_records WHERE  studentnum = '{$studentnum}' and  patientName = '{$patientName}' and patientMiddle = '{$patientMiddle}' and patientSurname = '{$patientSurname}'  and yearSection = '{$queryitem}' and archive != 'yes' order by timeIn desc";
  $resulttable = $conn->query($sql);

if($resulttable->num_rows>0){

  while ($rowtable = $resulttable->fetch_assoc()) {
    $patientID = $rowtable["patientID"];
    $patientName = $rowtable["patientName"];
    $patientMiddle = $rowtable["patientMiddle"];
    $patientSurname = $rowtable["patientSurname"];
    $patient = $patientName . ' ' . $patientMiddle . ' ' . $patientSurname;
    $yearSection = $rowtable["yearSection"];
    $studentnum = $rowtable["studentnum"];
    $gender = $rowtable["gender"];
    $complain = $rowtable["complain"];
    $medicines = $rowtable["medicines"];
  
    $datetime = $rowtable["timeIn"];
    $date = (new DateTime($datetime))->format('Y-m-d');
    $time = (new DateTime($datetime))->format('H:i:s'); // Extracts the time part
  
    $timeIn = date("M j, Y g:i A", strtotime($rowtable["timeIn"]));
  
    $quantity = $rowtable["quantity"];
    $addinfos = $rowtable["addinfo"];
    $remarks = $rowtable["remarks"];
    $nurseName = $rowtable["nurseName"];
  
    if ($addinfos == " " or $addinfos == "") {
      $addinfo = "...";
    } else {
      $addinfo = $rowtable["addinfo"];
    }
  
    echo '
    <tr>
      <td>' . $timeIn . '</td>
      <td>' . $complain . '</td>
      <td>' . $medicines . '</td>
      <td>' . $quantity . '</td>
      <td><a href="../config/search.php?patientID=' . $patientID . '&archivestudent=' . $studentnum . '&medicines=' . $medicines . '&quantity=' . $quantity . '&section=' . $yearSection . '" class="btn"><i class="fa-solid fa-trash"></i></a></td>
      <td>
        <button type="button" class="btn text-success" data-bs-toggle="modal" data-bs-target="#patient' . $patientID . '">
          <i class="fa-solid fa-pen-to-square"></i>
        </button>
      </td>
    </tr>
  
    <!-- Modal -->
    <div class="modal fade" id="patient' . $patientID . '" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true" style="backdrop-filter: blur(5px);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-success text-light">
            <h4 class="modal-title " id="staticBackdropLabel" class="text-success" style="font-size:12px;">Record</h4>
          </div>
          <div class="modal-body">
            <form action="../config/inventory.php" method="POST" id="signatureForm2" onsubmit="return validateDatalistInput2()">
              <input type="hidden" value="' . $patientID . '" name="patientref">
              <input type="hidden" value="' . $quantity . '" name="currentquantity">
              <input type="hidden" value="' . $medicines . '" name="currentmed">
  
              <div class="row">
                <div class="col-md-12 my-3">
                  <div class="form-floating">
                    <input type="text" class="form-control" onkeypress="preventSpecialCharacters(event)" list="health_conditions" placeholder="Chief Complain" name="complain" value="' . $complain . '" required>
                    <label for="complain" class="fw-bold text-success" style="font-size:12px;">Chief Complain</label>
                  </div>
                </div>
  
                <div class="input-group mb-3">
                  <label class="input-group-text fw-bold text-success" for="remarks" style="font-size:12px;">Category : ' . $remarks . '</label>
                  <select class="form-select" name="remarks" id="remarks" required>
                    <option selected value="' . $remarks . '">...</option>
                    <option value="Rest in">Rest In</option>
                    <option value="Advised go home">Advised to go home</option>
                    <option value="Request go Home">Requested to go Home</option>
                    <option value="Referred to hospital">Referred to hospital</option>
                    <option value="Med given, back to class.">Med given, back to class.</option>
                  </select>
                </div>
  
                <div class="col-md-12 my-3">
                  <div class="form-floating">
                    <input type="text" autocomplete="off" onkeypress="preventSpecialCharacters(event)" class="form-control" list="medications" id="medicines2' . $patientID . '" placeholder="Medication Given:" value="' . $medicines . '" name="medicines" required>
                    <label for="medicines2' . $patientID . '" class="fw-bold text-success" style="font-size:12px;">Medication Given</label>
                  </div>
                </div>
  
                <div class="col-md-12 my-3" id="quantity-div2' . $patientID . '">
                  <div class="input-group">
                    <label class="input-group-text fw-bold text-success" for="remarks" style="font-size:12px;">Qty : ' . $quantity . '</label>
                    <select class="form-select" name="medquantity" id="medquantity2' . $patientID . '" required>
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                      <option value="4">4</option>
                      <option value="5">5</option>
                    </select>
                  </div>
                </div>
  
                <input type="hidden" name="medquantity" id="hidden-medquantity2' . $patientID . '" value="0">
  
                <script>
                  function checkMedicineValue' . $patientID . '() {
                    var medicineValue = document.getElementById("medicines2' . $patientID . '").value;
                    var quantityDiv = document.getElementById("quantity-div2' . $patientID . '");
                    var medquantity = document.getElementById("medquantity2' . $patientID . '");
                    var hiddenMedquantity = document.getElementById("hidden-medquantity2' . $patientID . '");
  
                    if (medicineValue === "NO MED GIVEN") {
                      quantityDiv.style.display = "none";
                      medquantity.disabled = true;
                      hiddenMedquantity.disabled = false;
                      hiddenMedquantity.value = 0; // Set hidden quantity to 0
                    } else {
                      quantityDiv.style.display = "block";
                      medquantity.disabled = false;
                      hiddenMedquantity.disabled = true;
                    }
                  }
  
                  document.getElementById("medicines2' . $patientID . '").addEventListener("input", checkMedicineValue' . $patientID . ');
  
                  // Run the function on page load to set the correct initial state
                  window.addEventListener("DOMContentLoaded", checkMedicineValue' . $patientID . ');
                </script>
  
                <div class="col-md-6 my-3">
                  <div class="form-floating">
                    <input class="form-control" type="date" name="datecoded" id="datecoded" value="' . $date . '" required>
                    <label for="datecoded" class="fw-bold text-success" style="font-size:12px;">Date:</label>
                  </div>
                </div>
  
                <div class="col-md-6 my-3">
                  <div class="form-floating">
                    <input class="form-control" type="time" name="timecoded" id="timecoded" value="' . $time . '" required>
                    <label for="timecoded" class="fw-bold text-success" style="font-size:12px;">Time:</label>
                  </div>
                </div>
  
                <div class="col-md-6 my-3">
                  <div class="form-floating">
                    <input type="text" class="form-control" onkeypress="preventSpecialCharacters(event)" list="section" placeholder="Grade and Section / Employee No." value="' . $yearSection . '" name="section" required>
                    <label for="section" style="font-size:12px;" class="text-success fw-bold">Grade and Section / Staff Member</label>
                  </div>
                </div>
  
                <div class="col-md-6 my-3">
                  <div class="form-floating">
                    <input type="text" onkeypress="preventSpecialCharacters(event)" class="form-control" placeholder="Additional Info (Optional)" name="addinfo" value="' . $addinfos . '">
                    <label for="medicines" class="fw-bold text-success" style="font-size:12px;">Additional Info (Optional)</label>
                  </div>
                </div>
              </div>
          </div>
  
          <div class="modal-footer">
            <button type="button" class="btn btn-success" data-bs-dismiss="modal" style="font-size:12px;">Close</button>
            <button type="submit" class="btn btn-primary" style="font-size:12px;">Save</button>
          </form>
          </div>
        </div>
      </div>
    </div>


    <script>
    document.getElementById("medicines2' . $patientID . '").addEventListener("input", function() {
        var input = this.value;
        var list = document.getElementById("medications").options;
        var valid = false;

        for (var i = 0; i < list.length; i++) {
            if (input === list[i].value) {
                valid = true;
                break;
            }
        }

        if (!valid) {
            this.setCustomValidity("Invalid data");
            this.reportValidity();
        } else {
            this.setCustomValidity("");
        }
    });

    document.getElementById("signatureForm2").addEventListener("submit", function(e) {
    var input = document.getElementById("medicinesInput").value;
    var list = document.getElementById("medications").options;
    var valid = false;

    for (var i = 0; i < list.length; i++) {
        if (input === list[i].value) {
            valid = true;
            break;
        }
    }

    if (!valid) {
        e.preventDefault();
        document.getElementById("medicinesInput").setCustomValidity("Invalid data");
        document.getElementById("medicinesInput").reportValidity();
    }
});

</script>
    <!-- Modal -->';
}
}
}
 
?>

</tbody>
</table>





<!-- staart -->

<div class="modal fade" id="archiverecords" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true"  style="backdrop-filter: blur(5px);">
    <div class="modal-dialog modal-xl">
      <div class="modal-content">
        <div class="modal-header bg-success text-light">
          <h4 class="modal-title " id="staticBackdropLabel" class="text-success" style="font-size:12px;">Record</h4>
        
        </div>
        <div class="modal-body">

        <table class="table-hover ">
    <thead class="sticky-top     " style="z-index:1;">
<tr class="mb-4" style="font-size:12px;">


<th scope="col">Date</th>
<th scope="col">Complain</th>
<th scope="col">Medicine</th>
<th scope="col">Qty</th>
<th scope="col">Action</th>

</tr>
</thead>

<tbody>

        <?php


if(isset($_SESSION['studentnum'])){

 
  
  $studentnum = $_SESSION['studentnum'];
  $patientMiddle = $_SESSION['patientMiddle'];
  $patientName = $_SESSION['patientName'];
  $patientSurname = $_SESSION['patientSurname'];
  $yearSection = $_SESSION['patientyr'];
  $gender = $_SESSION['gender'];

  $patient = $patientName.' '.$patientMiddle.' '.$patientSurname;


  $studentnum = $conn->real_escape_string($studentnum); 
  $sql = "SELECT * FROM medical_records WHERE  studentnum = '{$studentnum}' and  patientName = '{$patientName}' and patientMiddle = '{$patientMiddle}' and patientSurname = '{$patientSurname}'   and archive = 'yes' order by timeIn desc";
  $resulttable = $conn->query($sql);

if($resulttable->num_rows>0){

while ($rowtable = $resulttable->fetch_assoc()){
  $patientID = $rowtable["patientID"];
  $patientName = $rowtable["patientName"];
  $patientMiddle = $rowtable["patientMiddle"];
  $patientSurname = $rowtable["patientSurname"];
  $patient = $patientName . ' ' . $patientMiddle . ' ' . $patientSurname;
  $yearSection = $rowtable["yearSection"];
  $studentnum = $rowtable["studentnum"];
  $gender = $rowtable["gender"];
  $complain = $rowtable["complain"];
  $medicines = $rowtable["medicines"];


$datetime = $rowtable["timeIn"];
$date = (new DateTime($datetime))->format('Y-m-d');
$time = (new DateTime($datetime))->format('H:i:s'); // Extracts the time part



  $timeIn = date("M j, Y g:i A", strtotime($rowtable["timeIn"]));
  
  $quantity = $rowtable["quantity"];
  $addinfos = $rowtable["addinfo"];
  $remarks = $rowtable["remarks"];
  $nurseName = $rowtable["nurseName"];

  if($addinfos==" " or $addinfos==""){
    $addinfo = "...";
  }else{
    $addinfo = $rowtable["addinfo"];
  }


  echo'
    
  <tr>
  
 
  <td>'.$timeIn.'</td>


  <td>'.$complain.'</td>


  <td>'.$medicines.'</td>

 
  <td>'.$quantity.'</td>

  <td><a href="../config/search.php?patientID=' . $patientID . '&restorestudent=' . $studentnum . '&medicines=' . $medicines . '&quantity=' . $quantity . '&section='.$yearSection.'" class="btn"><i class="fa-solid fa-trash-arrow-up"></i></a></td>
 

 
  ';
}
}
}
 
unset($_SESSION['patientrecord']);
 
?>

</tbody>
</table>
        </div>  
        <div class="modal-footer">



  <button type="button" class="btn btn-success" data-bs-dismiss="modal" style="font-size:12px;">Close</button>
 
</form>
</div>
</div>
</div>
</div>
<!-- end -->
        

              </div>
            </div>
<!-- record end -->
        </div>
      </div>
    </div>
</div>
             </div>
          </div>
      <!-- CONTAINER TABLE END -->
    </div>
  </div>
</div>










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



<!----------------- CMS SYSTEM : MADE BY LOGIC LEGENDS ------------------>
<!----------------- BSIT 2B : SY 2023/2024 ----------------->
<!----------------- AUTHOR/DEVELOPER : JOHN CARLO VICTORIA DIZON ----------------->
</body>
</html>
