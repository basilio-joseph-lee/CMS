<?php
//  Author : John Carlo Victoria Dizon BSIT2B SY 2023/2-24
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

      .this::-webkit-scrollbar {
        display: none;  
      }
      

        /* SIDEBAR */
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




    
      
       /* Scrollbar  */
       .table-responsive::-webkit-scrollbar, .todaylist::-webkit-scrollbar {
        width: 4px; 
        margin:2px;
      }

      .table-responsive::-webkit-scrollbar-track,  .todaylist::-webkit-scrollbar-track {
        background: #f1f1f1;
      }


      .table-responsive::-webkit-scrollbar-thumb, .todaylist::-webkit-scrollbar-thumb {
        background: #a2a8d3; 
        border-radius: 5px;
      }

      .table-responsive::-webkit-scrollbar-thumb:hover,  .todaylist::-webkit-scrollbar-thumb:hover {
        background: blue;      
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
  


      /* TABLE */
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


      /* PROFILE */
      .profile-picture img {
          width: 200px;
          height: 200px;
          border-radius: 50%;
          object-fit: cover;
          border: 5px solid #fff;
          box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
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


      /* Hide the file input */
      input[type="file"] {
        display: none;
      }

      .xyz{
        box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
      }
      .navbar{
        box-shadow: rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
      }



      .button-30 {
      align-items: center !important;
      appearance: none !important;
      background-color: #2146BB !important;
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

    select, input{
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 3px 0px, rgba(0, 0, 0, 0.06) 0px 1px 2px 0px !important;
    }
    .button-31 {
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
      align-items: center !important;
      appearance: none !important;
      background-color: brown !important;
      border-radius: 4px !important;
      border-width: 0 !important;   
      box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
      box-sizing: border-box !important;
      color: white !important;
      cursor: pointer !important;
      display: inline-flex !important;
      height: 32px !important;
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
      font-size: 10px !important;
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





    .button-50 {
      align-items: center !important;
      appearance: none !important;
      background-color: brown !important;
      border-radius: 4px !important;
      border-width: 0 !important; 
      box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
      box-sizing: border-box !important;
      color: white !important;
      cursor: pointer !important;
      display: inline-flex !important;
      height: 32px !important;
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
      font-size: 10px !important;
    }

    .button-50:focus {
      box-shadow: #D6D6E7 0 0 0 1.5px inset, rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset;
    }

    .button-50:hover {
      box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset;
      transform: translateY(-2px);
    }

    .button-50:active {
      box-shadow: #D6D6E7 0 3px 7px inset;
      transform: translateY(2px);
    }


    
  

  </style>
</head>
<body>







<!--------------------START OF TOAST CONTAINER------------------------->
<?php
if (isset($_SESSION['staffmsg'])) {
$staffmsg = $_SESSION['staffmsg'];
displayToast($staffmsg);
}


function displayToast($staffmsg) {
echo '<div class="toast-container shadow ">

        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast" style="height:150px" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false" style="background-color:#393e46; color:white;"> 

                <div class="toast-header" style="background-color:#27296d; color:white;">
                    <strong class="me-auto">CMS Notification:</strong>
                    <button type="button" class="btn-close bg-light" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>

                <div class="toast-body  p-2" style="font-size:20px">
                    '.$staffmsg.'
                </div>
            </div>
        </div>
      </div>';

}

?>
<?php
 unset($_SESSION['staffmsg']);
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

<!--------------------END OF TOAST CONTAINER------------------------->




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


          <a class="nav-link link" href="admin.php">  <i class="fa-solid fa-chart-simple"></i><span>Dashboard</span></a>

          <a class="nav-link link " href="statistics.php">
          <i class="fa-solid fa-table"></i>
            <span>Monitoring</span></a>
          
          <a class="nav-link link   position-relative" href="inventory.php">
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



          <a class="nav-link link active" href="staff.php"><i class="fa-solid fa-user-doctor"></i><span>Staff</span></a>
          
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

<!--------------------END OF SIDEBAR ------------------------->








<!--------------------START OF CONTAINER RIGHT------------------------->
    <div class="col   content p-0 container-fluid">
    <div class="this" style="overflow-y:scroll;height:100vh">

      <nav class="navbar   navbar-expand-lg sticky-top " style="background-color: white;">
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



<!--------------------START  BOX TOP------------------------->
<div class="d-flex justify-content-between mb-4 mt-3 mx-3 align-items-center"> 
         <ul class="nav nav-pills" id="pills-tab" role="tablist">

            <li class="nav-item" role="presentation">
              <a class="nav-link active p-0 mx-2" id="pills-staff-tab" data-bs-toggle="pill" data-bs-target="#pills-staff" href="#" role="tab" aria-controls="pills-staff" aria-selected="true">   Staff      </a>
            </li>

            <li class="nav-item" role="presentation">
              <a class="nav-link  p-0 mx-2" id="pills-archive-tab" data-bs-toggle="pill" data-bs-target="#pills-archive" href="#" role="tab" aria-controls="pills-archive" aria-selected="false"> Disabled</a>
            </li>

            <li class="nav-item" role="presentation">
              <a class="nav-link  p-0 mx-2" id="pills-logs-tab" data-bs-toggle="pill" data-bs-target="#pills-logs" href="#" role="tab" aria-controls="pills-logs" aria-selected="false"> Logs </a>
            </li>

        </ul>


        <button data-bs-toggle="modal"   data-bs-target="#addstaff" class="button-31 btn-sm"><i class="fa-solid fa-user-plus me-2 fw-bold"></i>   New</button>
       
      </div>

      <!--------------------END  BOX TOP------------------------->



      <div class="tab-content" id="pills-tabContent">








     <!--------------------START OF STAFF TAB------------------------->
          <div class="tab-pane fade show active " id="pills-staff" role="tabpanel" aria-labelledby="pills-staff-tab">
          <div  class="mt-3   border   table-responsive  mx-3 " style="height:500px; background-color:white; ">

          <table class="table-hover">
  <thead class="sticky-top text-light ">
    <tr class="mb-4">
      <th scope="col">No.</th>
      <th scope="col">Username</th>
      <th scope="col">Password</th>
      <th scope="col">First Name</th>
      <th scope="col">Surname</th>
      <th scope="col">Gender</th>
      <th scope="col">Position</th>
      <th colspan="2" class="text-center  "  >Action</th>
    </tr>
  </thead>
  <tbody class="table table-striped ">
     

    <?php

    define('ENCRYPTION_KEY', 'CMS2025JCV');
    define('ENCRYPTION_METHOD', 'AES-256-CBC');

    function encryptData($data) {
    $key = hash('sha256', ENCRYPTION_KEY, true); // true to get raw binary data
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length(ENCRYPTION_METHOD));
    $encrypted = openssl_encrypt($data, ENCRYPTION_METHOD, $key, 0, $iv);
    return base64_encode($encrypted . '::' . $iv);
    }
    function decryptData($data) {
    $key = hash('sha256', ENCRYPTION_KEY, true); // true to get raw binary data
    list($encrypted_data, $iv) = explode('::', base64_decode($data), 2);
    if (strlen($iv) !== openssl_cipher_iv_length(ENCRYPTION_METHOD)) {
      throw new Exception("Invalid IV length");
    }
    return openssl_decrypt($encrypted_data, ENCRYPTION_METHOD, $key, 0, $iv);
    }
    
    $sql = "SELECT * FROM users WHERE status='active' AND userID != '{$adminID}'";
    $result = $conn->query($sql);
    while ($rows = $result->fetch_assoc()) {
      $userID = $rows['userID'];
  
      $firstname = $rows['firstname'];
      $lastname = $rows['lastname'];
      $position = $rows['position'];
      $age = $rows['age'];
      $gender = $rows['gender'];
      $birthday = $rows['birthday'];
      $address = $rows['address'];
      $mi = $rows['mi'];
      $avatar = $rows['avatar'];

     
      
      try {
        $username = decryptData($rows['username']);
        $password = decryptData($rows['password']);
      } catch (Exception $e) {
        echo 'Decryption error: ', $e->getMessage();
      }
    
 
  
    ?>
      <tr>

        <td class="ps-2">
           <?php echo $userID; ?>   
        </td>

        <td>  
         <?php echo $username; ?>
        </td>

        <td>  
         <?php echo $password; ?>
        </td>

        <td>
        <?php echo $firstname; ?>
        </td>

        <td> 
            <?php echo $lastname; ?>
        </td>


        <td>    
          <?php echo $gender ; ?>
        </td>

        <td> 
          <?php echo $position ; ?>
        </td>


   
        <td  class="border-start text-center">  
         <button data-bs-toggle="modal" title="VIEW MORE" data-bs-target="#viewmore_<?php echo $userID; ?>" 
         class="btn btn-sm text-dark bg-transparent border-0">
           <i class="fa-solid fa-lg fa-up-right-and-down-left-from-center"></i></button>
        </td>

        <td  class="  text-center">   
          <a class="btn btn-sm text-danger bg-transparent border-0" title="DISABLE"  href="../config/setting.php?disabled=<?php echo $userID; ?>">
            <i class="fa-solid fa-user-slash fa-lg "></i> 
         </a>
        </td>

      </tr>



      
 <!--------------------START OF MODAL UPDATE------------------------->
<div class="modal fade pt-5 " data-bs-backdrop="static" id="viewmore_<?php echo $userID; ?>" style="backdrop-filter: blur(5px);">
  <div class="modal-dialog modal-xl shadow rounded-3 border border-0">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
                      <h3 class="modal-title fs-5" id="staticBackdropLabel">Staff Information</h3>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

      <!-- Modal body -->
      <div class="modal-body">
          <!-- Modal body content start-->
          <form method="POST" action="../config/setting.php" enctype="multipart/form-data">

          
      <input type="hidden" id="userID" name="userID" value="<?php echo $userID; ?>" required>
     
      <div class="row mt-2">


           <!-- NAME -->
           <div class="row">
     
     <div class="col-5">
           <div class="mb-4 form-floating ">
               <input class="form-control"  oninput="convertToUppercase(this)"  onkeypress="preventSpecialCharacters(event)" type="text" id="firstname" placeholder=" " name="firstname" value="<?php echo $firstname; ?>" required>
               <label for="firstname">First Name</label>
           </div>
     </div>


     <div class="col-5">
           <div class="mb-4 form-floating ">
               <input class="form-control"  oninput="convertToUppercase(this)"  onkeypress="preventSpecialCharacters(event)" type="text" id="lastname" placeholder=" " name="lastname" value="<?php echo $lastname; ?>" required>
               <label for="lastname">Last Name</label>
           </div>
     </div>


     <div class="col-2">
           <div class="mb-4 form-floating ">
               <input class="form-control"  oninput="convertToUppercase(this)"  maxlength="1" onkeypress="preventSpecialCharacters(event)" type="text" id="mi" placeholder=" " name="mi" value="<?php echo $mi; ?>" required>
               <label for="mi">Mi.</label>
           </div>
     </div>

  </div>
<!-- NAME -->





      <div class="col-7">

            <div class="mb-4 form-floating ">
              <input class="form-control w-100" onkeypress="preventSpecialCharacters(event)" type="email" id="username" placeholder=" " name="username" value="<?php echo $username; ?>" required>
              <label for="username">Username</label>
            </div>
            <div class="mb-4 form-floating ">
                <input  class="form-control w-100"   onkeypress="preventSpecialCharacters(event)"  type="text" placeholder=" " id="password"  name="password" value="<?php echo $password; ?>" required>
                <label for="password">Password</label>
            </div> 



            <!-- Age Address Birthday -->
            <div class="row">
     
     <div class="col-3">
         <div class="mb-4 form-floating ">
             <input class="form-control" onkeypress="preventSpecialCharacters(event)" type="number" id="age" placeholder=" " name="age" value="<?php echo $age; ?>" required>
             <label for="age">Age</label>
         </div>
        </div>
     
     
        <div class="col-5">
           <div class="mb-4 form-floating ">
               <input class="form-control" type="date" id="birthday" placeholder=" " name="birthday" value="<?php echo $birthday; ?>" required>
               <label for="birthday ms-4">Birthday</label>
           </div>
        </div>
     
        <div class="col-4">
           <div class="mb-4 form-floating ">
                   <select class="form-control" name="gender" id="gender" required>
                       <option value="" disabled>Select Gender</option>
                       <option value="Male" <?php if ($gender == 'Male') echo 'selected'; ?>>Male</option>
                       <option value="Female" <?php if ($gender == 'Female') echo 'selected'; ?>>Female</option>
                   </select>
                   <label for="gender">Gender</label>
           </div>
        </div>
             <!-- Age Address Birthday -->


<!-- ADDRESS -->
        <div class="col-7">
            <div class="mb-4  form-floating  ">
                <input class="form-control" oninput="convertToUppercase(this)"  onkeypress="preventSpecialCharacters(event)" type="text" id="address" placeholder=" " id="address" name="address" value="<?php echo $address; ?>" required>
                <label for="address">Address</label>
            </div>
        </div>
   <!-- ADDRESS -->  

   <!-- POSITION -->
   <div class="col-5">
   <div class="mb-4 form-floating">
                   <select class="form-control  " name="position" id="position" required>
                       <option value="" disabled>Select Position</option>
                       <option value="Clinic Admin" <?php if ($position == 'Clinic Admin') echo 'selected'; ?>>Clinic Admin</option>
                       <option value="School Nurse" <?php if ($position == 'School Nurse') echo 'selected'; ?>>School Nurse</option>
                   </select>
                   <label for="position">Position</label>
           </div>
        </div>
   <!-- POSITION -->  

     </div>
         


      </div>    

      <div class="col-5"> 
              
        <?php
            echo '<div class="profile-picture m-3 justify-content-center d-flex my-4">';
            if($avatar == TRUE) {
                echo '<img id="previewImage'.$userID.'" src="../image/'.$avatar.'" alt="Profile Picture">';
            } else {
                echo '<img id="previewImage'.$userID.'" src="../image/pfp1.jpg" alt="Profile Picture">';
            }
            echo '</div>';
          ?>


<div class="d-flex justify-content-between">
            <div class="file-upload mx-1">
                    <label for="avatar<?php echo $userID;?>" class="button-30   btn-sm" ><i class="fa-solid fa-image me-1"></i>Change</label>
                    <input type="file" name="avatar" value="<?php echo $avatar;?>" id="avatar<?php echo $userID;?>">
            </div>

            <div class="mx-1">  
              <button type="submit" name="update"  class="button-30   btn-sm" ><i class="fa-solid fa-floppy-disk me-1"></i>Update</button>
            </div>

            <div class="mx-1">
            <button type="button" class="button-30  btn-sm"  data-bs-dismiss="modal"><i class="fa-solid fa-arrow-right-to-bracket me-1"></i>Close</button>
            </div>


</div>
       


            
    </div>     
        </div>       
      
     
        </form>

        
        <script>
        function previewAvatar<?php echo $userID; ?>() {
            const avatarInput = document.getElementById('avatar<?php echo $userID; ?>');
            const previewImg = document.getElementById('previewImage<?php echo $userID; ?>');

 
            if (avatarInput.files && avatarInput.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                }

                reader.readAsDataURL(avatarInput.files[0]);
            }
        }

        const avatarInput<?php echo $userID; ?> = document.getElementById('avatar<?php echo $userID; ?>');
        avatarInput<?php echo $userID; ?>.addEventListener('change', previewAvatar<?php echo $userID; ?>);
    </script>


        <?php
          }
          ?>
    
      </div>

    </div>
  </div>
</div>
 <!--------------------END OF MODAL UPDATE------------------------->


      
      

  </tbody>
</table>

 


  </div>
          </div>

  <!--------------------END OF STAFF TAB------------------------->




  
 <!--------------------START OF MODAL INSERT------------------------->
<div class="modal fade pt-5" id="addstaff" data-bs-backdrop="static" style="backdrop-filter: blur(5px);">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
                      <h3 class="modal-title fs-5" id="staticBackdropLabel">New Staff</h3>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

      <!-- Modal body -->
      <div class="modal-body">
          <form method="POST" action="../config/setting.php" enctype="multipart/form-data">
     
          <div class="row">
           <!-- NAME -->
           <div class="row">
     
     <div class="col-5">
           <div class="mb-3 form-floating  ">
               <input class="form-control"  oninput="convertToUppercase(this)"  onkeypress="preventSpecialCharacters(event)" type="text" id="firstname" placeholder=" " name="firstname" required>
               <label for="firstname">First Name</label>
           </div>
     </div>


     <div class="col-5">
           <div class="mb-3 form-floating  ">
               <input class="form-control"  oninput="convertToUppercase(this)"  onkeypress="preventSpecialCharacters(event)" type="text" id="lastname" placeholder=" " name="lastname"   required>
               <label for="lastname">Last Name</label>
           </div>
     </div>


     <div class="col-2">
           <div class="mb-3 form-floating  ">
               <input class="form-control"  oninput="convertToUppercase(this)"  maxlength="1" onkeypress="preventSpecialCharacters(event)" type="text" id="mi" placeholder=" " name="mi"  required>
               <label for="mi">Mi.</label>
           </div>
     </div>

  </div>
<!-- NAME -->





      <div class="col-7">
            <div class="mb-3 form-floating  ">
              <input class="form-control w-100"  onkeypress="preventSpecialCharacters(event)" type="email" id="username" placeholder=" " name="username"  required>
              <label for="username">Username</label>
            </div>
            <div class="mb-3 form-floating  ">
                <input  class="form-control w-100"   onkeypress="preventSpecialCharacters(event)"  type="text" placeholder=" " id="password"  name="password"   required>
                <label for="password">Password</label>
            </div> 



            <!-- Age Address Birthday -->
            <div class="row">
     
              <div class="col-3">
                  <div class="mb-3 form-floating  ">
                      <input class="form-control" onkeypress="preventSpecialCharacters(event)" type="number" id="age" placeholder=" " name="age"  required>
                      <label for="age">Age</label>
                  </div>
                  </div>
     
     
                <div class="col-5">
                  <div class="mb-3 form-floating  ">
                      <input class="form-control" type="date" id="birthday" placeholder=" " name="birthday"   required>
                      <label for="birthday ms-4">Birthday</label>
                  </div>
                </div>
     
                <div class="col-4">
                  <div class="mb-3 form-floating  ">
                          <select class="form-control" name="gender" id="gender" required>
                              <option value="" selected disabled>Select Gender</option>
                              <option value="Male">Male</option>
                              <option value="Female">Female</option>
                          </select>
                          <label for="gender">Gender</label>
                  </div>
                </div>
             <!-- Age Address Birthday -->


              <!-- ADDRESS -->
                      <div class="col-7">
                          <div class="mb-3  form-floating  ">
                              <input class="form-control" oninput="convertToUppercase(this)"  onkeypress="preventSpecialCharacters(event)" type="text" id="address" placeholder=" " id="address" name="address" required>
                              <label for="address">Address</label>
                          </div>
                      </div>
                <!-- ADDRESS -->  

                <!-- POSITION -->
                <div class="col-5">
                <div class="mb-3 form-floating">
                                <select class="form-control  " name="position" id="position" required>
                                    <option value="" disabled selected>Select Position</option>
                                    <option value="Clinic Admin">Clinic Admin</option>
                                    <option value="School Nurse">School Nurse</option>
                                </select>
                                <label for="position">Position</label>
                        </div>
                      </div>
                <!-- POSITION -->  

     </div>
      </div>    

      <div class="col-5"> 
              
  <div class="profile-picture m-3 justify-content-center d-flex my-4">
        
         <img id="previewImage" src="../image/pfp1.jpg" alt="Profile Picture">
    </div>        
         


<div class="d-flex justify-content-end">
         
            <div class="mx-1">  
              <button type="submit" name="insert"  class="button-30   btn-sm" ><i class="fa-solid fa-floppy-disk me-2"></i>Add</button>
            </div>

            <div class="mx-1">
            <button type="button" class="button-30   btn-sm"  data-bs-dismiss="modal"><i class="fa-solid fa-arrow-right-to-bracket me-2"></i>Close</button>
            </div>

</div>         
      </div>     
        </div>         
        </form>
 
     			<!-- Modal body content end-->
    
      </div>



    </div>
  </div>
</div>
 <!--------------------END OF MODAL INSERT------------------------->








 <!--------------------START OF ARCHIVE TAB------------------------->
          <div class="tab-pane fade" id="pills-archive" role="tabpanel" aria-labelledby="pills-archive-tab">
          <div  class="mt-3   border   table-responsive  mx-3 " style="height:500px; background-color:white; ">

          
      <table class="table-hover">
      <thead class="sticky-top text-light">
      <tr>
      <th scope="col" >No.</th>
      <th scope="col">Username</th>
      <th scope="col">Password</th>
      <th scope="col">First Name</th>
      <th scope="col">Surname</th>
      <th scope="col">Position</th>  
      <th class="text-center" scope="col">Action</th>


      </tr>
      </thead>
      <tbody>



      <?php
      $sql = "select * from users where status='inactive' and userID != '{$adminID}' ";
      $result=$conn->query($sql);
      while($rows = $result->fetch_assoc()){
      $userID    = $rows ['userID'];
 
 
      $firstname    = $rows ['firstname'];
      $lastname    = $rows ['lastname'];
      $position    = $rows ['position'];

      try {
        $username = decryptData($rows['username']);
        $password = decryptData($rows['password']);
      } catch (Exception $e) {
        echo 'Decryption error: ', $e->getMessage();
      }


      echo'
      <tr>
      <td class="ps-2">'.$userID.'</td>
      <td>'.$username.'</td>
      <td>'.$password.'</td>
      <td>'.$firstname.'</td>
      <td>'.$lastname.'</td>
      <td>'.$position.'</td>


  
      <td  class="border-start text-center">  

        <a class="btn btn-sm text-primary bg-transparent border-0" title="Enable"  href="../config/setting.php?able='.$userID.'">
        <i class="fa-solid fa-user-check fa-md fw-bold"></i></a>
        </a>


 
      </td>



      </tr>
      ';


      }// while end
      ?>


      </tbody>
      </table>

          </div>
     </div>
 <!--------------------END OF ARCHIVE TAB------------------------->






 <!--------------------START OF LOGS TAB------------------------->
 <div class="tab-pane fade" id="pills-logs" role="tabpanel" aria-labelledby="pills-logs-tab">
 <div  class="mt-3   border   table-responsive  mx-3 " style="height:500px; background-color:white;">

 <table class="table-hover" id="logstable">
      <thead class="sticky-top text-light">
        <tr class="mb-4">
          <th scope="col">Name</th>
          <th scope="col">Surname</th>
          <th scope="col">Username</th>
          <th scope="col">Time In</th>
          <th scope="col">Time Out</th>
          <th scope="col"> <button onclick="exportttToPDF()" class="button-30 fw-bold btn-sm">Export</button></th>
        </tr>
      </thead>

        <tbody >
    
          <?php 
          
          $logsql = "select * from logs order by timeIn DESC";
          $logresult = $conn->query($logsql);
          while($logrows = $logresult->fetch_assoc()){ 
            $userID = $logrows ["userID"];
            $timeIn = $logrows ["timeIn"];
            $timeOut = $logrows ["timeOut"];


            $usersql = "select * from users where  userID = '{$userID}'";
            $userresult = $conn->query ($usersql);
            while ($userrow = $userresult->fetch_assoc()){ 

          
            $firstname = $userrow ["firstname"];
            $lastname = $userrow ["lastname"];

            try {
              $username = decryptData($userrow['username']);
   
            } catch (Exception $e) {
              echo 'Decryption error: ', $e->getMessage();
            }


            echo '
            <tr>
            <td class="ps-2">'.$firstname.'</td>
              <td>'.$lastname.'</td>
              <td>'.$username.'</td>
              <td>'.$timeIn.'</td>
              <td>'.$timeOut.'</td>
              <td></td>
            </tr>
        
              ';
              }

            }
 
          ?>

        </tbody>
      </table>

 

  



      <script>
    function exportttToPDF() {
        const doc = new jsPDF();

        const title = "Staff Logs Report";

        doc.setFontSize(12);
        doc.text(title, 14, 15);

        doc.autoTable({
            html: '#logstable',
            startY: 20,
        });

        doc.save('staff_logs.pdf');
    }
</script>



 </div>
     </div>

 <!--------------------END OF LOGS TAB------------------------->





      </div>

 <!--------------------TAB------------------------->





</div>
      </div>
      </div>
      </div>

 <!--------------------END OF CONTAINER BODY------------------------->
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
