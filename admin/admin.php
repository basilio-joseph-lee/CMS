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

      li{
        font-size:13px;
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

     
      .circle-div {
        text-align: center;
        width: 50px;
        height: 27px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
      }
      .circle-div:hover {

      }

      .circle-div .number {
        font-size: 25px;
        font-weight: bold;
        margin-bottom: 10px;
      }

      .navbar{
        box-shadow: rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
      }


      .circle-div2 {
        box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
        text-align: center;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background-color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
      }
      

      .circle-div2 .number {
        font-size: 30px;
        font-weight: bold;
        margin-bottom: 10px;
      }

      

    

       /* Scrollbar Month */
       .monthlist::-webkit-scrollbar {
        width: 4px;
        margin:2px;
      }

      .monthlist::-webkit-scrollbar-track {
        background: #f1f1f1;
      }

      .monthlist::-webkit-scrollbar-thumb {
        background: #a2a8d3; 
        border-radius: 5px; 
        
      }

      .monthlist::-webkit-scrollbar-thumb:hover {
        background: blue;     
      }



      
      
         /* Scrollbar Week */
       .weeklist::-webkit-scrollbar, .todaylist::-webkit-scrollbar {
        width: 4px; 
        margin:2px;
      }

      .weeklist::-webkit-scrollbar-track,  .todaylist::-webkit-scrollbar-track {
        background: #f1f1f1; 
      }

      .weeklist::-webkit-scrollbar-thumb, .todaylist::-webkit-scrollbar-thumb {
        background: #a2a8d3;
        border-radius: 5px; 
      }

      .weeklist::-webkit-scrollbar-thumb:hover,  .todaylist::-webkit-scrollbar-thumb:hover {
        background: blue;        
      }



      /* Modal Scrollbar */
      .modal-body::-webkit-scrollbar {
        width: 4px; 
        margin:2px;
      }

       .modal-body::-webkit-scrollbar-track {
        background: #f1f1f1; 
      }

        .modal-body::-webkit-scrollbar-thumb {
        background: #a2a8d3; 
        border-radius: 5px; 
      }

       .modal-body::-webkit-scrollbar-thumb:hover {
        background: blue;      
      }

      .form-select {
      padding: 10px 20px;
      border-radius: 5px;
      background-color: #ecf0f1;
      box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
      border: none;
      appearance: none; 
      -webkit-appearance: none; 
      background-image: url(' '); 
      background-repeat: no-repeat;
      width:100px;
    }

    .form-select:focus {
      outline: none;
      background-color: #fff;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    .btn-submit {
      background-color: #4CAF50;
      color: white;
      border: none;
      cursor: pointer;
    }

    .btn-submit:hover {
      background-color: darkgray;
    }


    /* TOAST */
    .toast-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
      }
      .toast-body,  .toast{    
        <?php
          if(isset($_SESSION['color'])){
            $color = $_SESSION['color'];   
            echo'background-color: white; 
            color: black;';
          }else{
            echo'background-color: #e3e3e3; 
                color: black;';
          }   
        ?> 
      }

     .toast-header{
      <?php
        if(isset($_SESSION['color'])){
          $color = $_SESSION['color'];   
            echo'background-color: '.$color.';
            color: black; ';  

        }else{
          echo'background-color: #a2a8d3; color: black; ';
        }
      ?>
      }

      .toast {
        font-size: 20px;
        height: 260px;
        width: 430px;
      }

      .toast-displaced{
            transition: transform 0.6s ease-in-out;
 
      }

      .newscard, .weektoday, .monthdash{
        box-shadow: rgba(0, 0, 0, 0.4) 0px 2px 4px, rgba(0, 0, 0, 0.3) 0px 7px 13px -3px, rgba(0, 0, 0, 0.2) 0px -3px 0px inset;
      }

      .this::-webkit-scrollbar {
          display: none; 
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
        width: 100%; /* Full width of the link */
      }

      .nav2 .nav-link.active,
      .nav2 .nav-link:hover {
        color: #4CAF50; 
        background-color: transparent; 
      }
  </style>
</head>
<body>








<div class="container-fluid">
  <div class="row">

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


          <a class="nav-link link active" href="admin.php">  <i class="fa-solid fa-chart-simple"></i><span>Dashboard</span></a>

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



 



 

 

<!--------------------START OF NOTIFICATION CONTAINER------------------------->
      <div class="container-fluid ">
      <div class="row p-1 px-2">
  <div class="col-6">

<!--------------------START OF CONTAINER BOX------------------------->
  <div class="    mt-4 rounded" style="height:100%;">




       <!-- NEWS START -->
    <?php
      $messages = array();


      if (isset($_SESSION['message'])) {
          $message = $_SESSION['message'];
          $messages[] = array('content' => $message);
      }

      if (isset($_SESSION['msgerror'])) {
          $msgerror = $_SESSION['msgerror'];
          $messages[] = array('content' => $msgerror);
      }

    ?>

       <div class="col-md-12  newscard m-auto p-3  container-fluid rounded-1   m-0"  style="font-size:15px; height:195px; background-color:#fff0a5;">
 
          <div class="container-fluid">
                <div class="row">
                      <div class="col-2 ">
                        <?php
                        if (isset($_SESSION['msgerror']) || isset($_SESSION['message'])) {
                          echo '
                          <div class="d-flex justify-content-center ">
                              <i class="fa-solid fa-triangle-exclamation fs-1  my-5 text-danger"></i>   
                          </div>
                          ';
                        }else{
                          echo '
                          <div class="d-flex justify-content-center ">
                              <i class="fa-solid fa-people-group fs-1  my-5 text-success"></i>   
                          </div>
                          ';
                        }
                        ?>
                      </div>

                      <div class="col-10  text-dark">
                          <div class="border-bottom border-secondary">
                          <?php
                        if (isset($_SESSION['msgerror']) || isset($_SESSION['message'])) {
                          echo '
                          <h6>Emergency</h6>
                          ';
                        }else{
                          echo '
                          <h6>Good Day</h6>
                          ';
                        }
                        ?>
                          </div>
                      
                          <div class="message-container mt-1">
                            
                          </div>
                      </div>

                      
                </div>
            </div>
      </div>

      
    <script>
        var messages = <?php echo json_encode($messages); ?>;
        var container = document.querySelector(".message-container");
        var currentMessageIndex = 0;
        
        function showMessage() {
            if (messages.length > 0) {
                container.innerHTML = messages[currentMessageIndex]['content'];
                currentMessageIndex = (currentMessageIndex + 1) % messages.length;
            } else {
                container.innerHTML = "<h6>Welcome to the Clinic Management System!</h6>  Together, let's optimize healthcare delivery and elevate patient experiences.<br> Happy to have you on board!</b>";
            }
            setTimeout(showMessage, 3000);  
        }

        showMessage(); 
    </script>
       <!-- NEWS END -->





 
            
 
            

                
                
<!-- THIS WEEK  START-->
 
<?php
date_default_timezone_set('Asia/Manila');
$startOfWeek = date('Y-m-d', strtotime('last Monday'));
$endOfWeek = date('Y-m-d', strtotime('next Sunday'));

$sqlTopComplaintsWeekly = "SELECT complain, COUNT(*) AS total_patients FROM medical_records WHERE timeIn BETWEEN '$startOfWeek 00:00:00' AND '$endOfWeek 23:59:59' and archive !='yes' GROUP BY complain ORDER BY total_patients DESC LIMIT 40";
$resultTopComplaintsWeekly = $conn->query($sqlTopComplaintsWeekly);

$sqlTotalPatientsWeekly = "SELECT COUNT(*) AS total FROM medical_records WHERE timeIn BETWEEN '$startOfWeek 00:00:00' AND '$endOfWeek 23:59:59' and archive !='yes'";
$resultTotalPatientsWeekly = $conn->query($sqlTotalPatientsWeekly);
$totalPatients = 0; 

if ($resultTotalPatientsWeekly->num_rows > 0) {
    $row = $resultTotalPatientsWeekly->fetch_assoc();
    $totalPatients = $row['total'];
}
?>


<div class="row border-3 weektoday m-auto mt-3 rounded-2" style="background-color: white; height:389px">
    <h4 class="text-center mt-2">Top Complaints</h4>
    <hr>
    <div class="col-md-6    container-fluid border-end border-3 border-secondary">

<div class="d-flex justify-content-between mb-1">
<span class="text-center fw-bold ms-2" style="font-size: 14px;" title="Monday to Sunday">This Week</span>
<span class="text-center">Total : <b><?php echo $totalPatients;?></b></span>
</div>

<div class="mb-2 pt-0" style="background-color:black; height:2px">&nbsp;</div>

        <div class="table-responsive rounded-2 weeklist bg-light   p-1" style="height:260px;">
            <ul class="list-group">
                <?php
                if ($resultTopComplaintsWeekly->num_rows > 0) {
                    while ($row = $resultTopComplaintsWeekly->fetch_assoc()) {
                        $complaint = $row['complain'];
                        $totalPatients = $row['total_patients'];
                        echo '
                        <li class="text-dark fw-bold list-group-item d-flex justify-content-between align-items-center">
                            ' . $complaint . '
                            <span class="badge bg-primary rounded-pill">' . $totalPatients . '</span>
                        </li>';
                    }
                } else {
                    echo '<li class="list-group-item text-dark fw-bold">No data available</li>';
                }
                ?>
            </ul>
        </div>
        <br>
    </div>
 
<!-- THIS WEEK  END-->









<?php 
 $sqlTopComplaintsDaily = "SELECT complain, COUNT(*) AS total_patients FROM medical_records WHERE DATE(timeIn) = CURDATE() and archive !='yes' GROUP BY complain ORDER BY total_patients DESC LIMIT 40";
 $resultTopComplaintsDaily = $conn->query($sqlTopComplaintsDaily);


 $sqlTotalPatientsToday = "SELECT COUNT(*) AS total FROM medical_records WHERE DATE(timeIn) = CURDATE() and archive !='yes'";
 $resultTotalPatientsToday = $conn->query($sqlTotalPatientsToday);
 $totalPatientsToday = 0; 

 if ($resultTotalPatientsToday->num_rows > 0) {
     $row = $resultTotalPatientsToday->fetch_assoc();
     $totalPatientsToday = $row['total'];
 }

?>

    <div class="col-md-6    container-fluid border-start border-3 border-secondary">

<div class="d-flex justify-content-between mb-1">
<span class="text-center fw-bold ms-2" style="font-size: 14px;">Today</span>
<span class="text-center">Total : <b><?php echo $totalPatientsToday;?></b></span>
</div>


<div class="mb-2 pt-0" style="background-color:black; height:2px">&nbsp;</div>


            <div class="table-responsive rounded-2 bg-light weeklist   p-1" style="height:260px;">
                  <ul class="list-group">
                  <?php if ($resultTopComplaintsDaily->num_rows > 0) {
                while ($row = $resultTopComplaintsDaily->fetch_assoc()) {
                    $complaint = $row['complain'];
                    $totalPatients = $row['total_patients'];
                    echo '
                    <li class="list-group-item text-dark fw-bold d-flex justify-content-between align-items-center">
                        ' . $complaint . '
                        <span class="badge bg-primary rounded-pill">' . $totalPatients . '</span>
                    </li>';
                }
            } else {
                echo '<li class="list-group-item  text-dark fw-bold">No data available</li>';
            }
            ?>
                         
                  </ul>
                             </div>
                         <br>
                     </div>
<!-- TODAY END-->
                  </div>
              </div>  
          </div> 
       













       
       



  <div class="col-6">
    
      <div class="   mt-4 rounded container-fluid monthdash" style="background-color: white;height:600px; ">
  
      
             <div class="col-12">
                  <div class="row py-3">
                  <div class="col-md-5 container-fluid  py-2">
     
            <form id="monthform" class="d-flex justify-content-center" method="POST" action="../config/search.php">
                  <div class="m-2">
                 <select class="form-select  fw-bold" name="year" required>         
                    <?php
                    $sql = "SELECT DISTINCT YEAR(timeIn) AS year FROM medical_records";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {

                        

                            $year = $row["year"];

                          if($_SESSION['year']){
                            $yearselect = $_SESSION["year"];
                          } 

                          if($year == $yearselect){
                            echo '<option class="m-2" value="' . $year . '" selected>' . $year . '</option>';
                          } else{
                            echo '<option class="m-2" value="' . $year . '">' . $year . '</option>';
                          }


                        }
                    }
                    ?>
                </select>
              </div>

      

              <div class="m-2">
                  <select class="form-select  fw-bold" name="month" required>    
                         <option value="" selected disabled>Month:</option>       
                     <?php
                      $sql = "SELECT DISTINCT MONTH(timeIn) AS month FROM medical_records group by timeIn desc";
                      $result = $conn->query($sql);
                      if ($result->num_rows > 0) {
                          while ($row = $result->fetch_assoc()) {
                              $monthNum = $row["month"];
                              $monthName = date("M", mktime(0, 0, 0, $monthNum, 10));

                          
                                echo '<option class="m-2" value="' . $monthNum . '">' . $monthName . '</option>';
                          
                          }
                      }
                    ?>
                  </select>
              </div>

                        <input type="hidden" name="dashmonth">      
            </form>


<script>
    document.querySelector('select[name="month"]').addEventListener('change', function() {
        document.getElementById('monthform').submit();
    });
</script>



<?php

if (isset($_SESSION['month']) && isset($_SESSION['year'])) {
    $selectedMonth = $_SESSION['month'];
    $selectedYear = $_SESSION['year'];
} else {
    $selectedMonth = date('n');
    $selectedYear = date('Y');
}

$selectedMonthName = date('F', mktime(0, 0, 0, $selectedMonth, 1));
$selectedMonthYear = $selectedMonthName . ' ' . $selectedYear;


$firstDayOfMonth = date('Y-m-01', strtotime($selectedYear . '-' . $selectedMonth . '-01'));

$lastDayOfMonth = date('Y-m-t', strtotime($selectedYear . '-' . $selectedMonth . '-01'));

$sqlMonthPatients = "SELECT COUNT(*) AS month_patients  FROM medical_records WHERE  archive !='yes' and timeIn BETWEEN '$firstDayOfMonth' AND '$lastDayOfMonth'";
$resultMonthPatients = $conn->query($sqlMonthPatients);
$rowMonthPatients = $resultMonthPatients->fetch_assoc();
$monthPatients = $rowMonthPatients['month_patients'];

echo '
         <h4 class="text-center pb-2 text-dark mt-2">'.$selectedMonthName.' Patients</h4> 
            <center>
              <div class="circle-div2  bg-light text-dark ">   
                  <div class="number">'.$monthPatients.'</div>            
              </div> 
            </center>
        </div>               
';
?>





  <div class="col-md-6 p-2 bg-light border rounded container-fluid">

      <?php

      echo '<h5  class="mb-2">'.$selectedMonthName.' Complain Ranking </h5>

      <div class="table-responsive rounded-2 monthlist" style="height:150px;">
      <ul class="list-group">';


          $selectedMonth = isset($_SESSION['month']) ? $_SESSION['month'] : date('m');

          $sqlTopComplaintsMonthly = "SELECT complain, COUNT(*) AS total_patients FROM medical_records WHERE  archive !='yes' and MONTH(timeIn) = '$selectedMonth' AND YEAR(timeIn) = YEAR(NOW()) GROUP BY complain ORDER BY total_patients DESC LIMIT 10";
          $resultTopComplaintsMonthly = $conn->query($sqlTopComplaintsMonthly);

          if($resultTopComplaintsMonthly -> num_rows > 0) {
          while ($row = $resultTopComplaintsMonthly->fetch_assoc()) {
              $complaint = $row['complain'];
              $totalPatients = $row['total_patients'];

              echo '<li class="bg-light text-dark fw-bold list-group-item d-flex justify-content-between align-items-center">' .
                  $complaint .
                  '<span class="badge bg-primary rounded-pill">' . $totalPatients . '</span>' .
                  '</li>';
          }
        }else{
          echo '<li class="list-group-item  text-dark fw-bold">No data available</li>';
        }
  
          ?>                              
                   </ul>
              </div>
          </div>
      </div>        
  </div>
            





            <div class="col-md-12 container-fluid">

            <?php
$selectedMonth = isset($_SESSION['month']) ? $_SESSION['month'] : date('m');
$selectedYear = isset($_SESSION['year']) ? $_SESSION['year'] : date('Y');

$sqlTopComplains = "SELECT complain, COUNT(*) AS total_count FROM medical_records WHERE  archive !='yes' and YEAR(timeIn) = $selectedYear AND MONTH(timeIn) = $selectedMonth GROUP BY complain ORDER BY total_count DESC LIMIT 10";

$resultTopComplains = $conn->query($sqlTopComplains);

$xValues = [];
$yValues = [];

if ($resultTopComplains) {
    if ($resultTopComplains->num_rows > 0) {
        while ($row = $resultTopComplains->fetch_assoc()) {
            $xValues[] = $row['complain'];
            $yValues[] = $row['total_count'];
        }
    } else {
        // Handle case when no data is returned
    }
} else {
    echo "Error executing SQL query: " . $conn->error;
}

unset($_SESSION['year']);
unset($_SESSION['month']);
?>


  <h5 class="text-center mb-3"><?php echo $selectedMonthName;?> Complain Report</h5>

        <canvas class=" rounded container-fluid bg-light border" id="myChart" style="width:100%;max-width:500px"></canvas>
   <script>

const xValues = <?php echo json_encode($xValues); ?>;
const yValues = <?php echo json_encode($yValues); ?>;
const barColors = ["blue", "green", "red", "orange", "brown", "purple", "pink", "gray", "cyan", "magenta"];


const xArray = <?php echo json_encode($xValues); ?>;
const yArray = <?php echo json_encode($yValues); ?>;

const ctx = document.getElementById('myChart').getContext('2d');
const myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: xArray,
        datasets: [{
            label: 'Complains Count',
            data: yArray,
            backgroundColor: barColors.slice(0, xValues.length),
        }]
    },
    options: {
        legend: {display: false},
        title: {
            display: true,
           
        }
    }
});


   </script>
        

            </div>
            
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


<!----------------- CMS SYSTEM : MADE BY LOGIC LEGENDS ------------------>
<!----------------- BSIT 2B : SY 2023/2024 ----------------->
<!----------------- AUTHOR/DEVELOPER : JOHN CARLO VICTORIA DIZON ----------------->

</body>
</html>
