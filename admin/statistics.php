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
       
      /*Sidebar*/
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

      select, input, .radio{
        box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
      }

      .btn-submit {
        background-color: #4CAF50;
        color: white;
        border: none;
        cursor: pointer;
        height: 37px;
        font-size: 14px;
      }

      .btn-submit:hover {
        background-color: darkgray;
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
        width: 100%; /* Full width of the link */
      }

      .nav-pills .nav-link.active,
      .nav-pills .nav-link:hover {
        color: #2146BB; 
        background-color: transparent; 
      }

      .medoption {
        display: none;
      }

      .highlighted {
          background-color: #FAEAB1 ;
          color:black;
      }

    

      table {
        width: 100%;
        border-collapse: collapse;
        font-size:14px !important;
      }

      th, td {
          text-align: center;
          padding: 12px;
      }

      th{
        background-color: #2146BB !important;
        color:white !important;
        padding: 12px;
      }

      tr:nth-child(even) {
          background-color: #fde9df;
      }
     

      
      .xyz{
        box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
      }
      .navbar{
        box-shadow: rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
      }


      .button-30 {
        align-items: center;
        appearance: none;
        background-color: #FCFCFD;
        border-radius: 4px;
        border-width: 0;
        box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
        box-sizing: border-box;
        color: #36395A;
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
     
     
               <a class="nav-link link  " href="admin.php">  <i class="fa-solid fa-chart-simple"></i><span>Dashboard</span></a>
     
               <a class="nav-link link active" href="statistics.php">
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
     
           <nav class="navbar   navbar-expand-lg sticky-top  " style="background-color: white;">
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




<!--------------------START OF  CONTAINER BODY------------------------->
      <div class="container-fluid">
<div class="row p-1 px-2">
  <div class="col-md-12 m-auto" >

 


  
<!--------------------START OF  CONTAINER BOX------------------------->
  <div class="container-fluid mt-4 p-0    rounded-2 table-responsive  xyz" style="height:600px; background-color:white;">
  
<div class="d-flex justify-content-between mb-4 mt-3 mx-3 align-items-center"> 
    <ul class="nav nav-pills" id="pills-tab" role="tablist">

        <li class="nav-item ms-1" role="presentation">
          <a class="nav-link p-1 me-3
          <?php
              if(isset($_SESSION['MEDTRUE'])){
                echo'';
              }else{
                echo'active';
              } 
          ?>
          " id="pills-complain-tab" data-bs-toggle="pill" data-bs-target="#pills-complain" href="#" role="tab" aria-controls="pills-complain" aria-selected="true">Complain</a>
        </li>

        <li class="nav-item" role="presentation">
          <a class="nav-link p-1
          <?php
          if(isset($_SESSION['MEDTRUE'])){
            echo'active';
          }else{
            echo'';
          }
          ?>
          " id="pills-medicine-tab" data-bs-toggle="pill" data-bs-target="#pills-medicine" href="#" role="tab" aria-controls="pills-medicine" aria-selected="false">Medicine</a>
        </li>
        </ul>

  


        <!--------------------START OF COMPLAIN OPTION------------------------->
        <div class="compoption">

     <form method="post" action="../config/search.php" id="usercomp" >
  <div class="form-group " >
    <select name="userTypecomp"   class="form-control btn btn-warning rounded-0 fw-bold  w-auto d-inline-block">
      <option value="STUDENT" <?php if (isset($_SESSION['userTypecomp']) && $_SESSION['userTypecomp'] == 'STUDENT') echo 'selected'; ?>>Student</option>
      <option value="EMPLOYEE" <?php if (isset($_SESSION['userTypecomp']) && $_SESSION['userTypecomp'] == 'EMPLOYEE') echo 'selected'; ?>>Employee</option>
      <option value="BOTH" <?php if (isset($_SESSION['userTypecomp']) && $_SESSION['userTypecomp'] == 'BOTH') echo 'selected'; ?>>Both</option>
    </select>
  
  </div>
</form>

<script>
    document.querySelector('select[name="userTypecomp"]').addEventListener('change', function() {
        document.getElementById('usercomp').submit();
    });
    </script> 
    
        <form class="d-flex justify-content-center" id="comp" method="POST" action="../config/search.php">
        <div class="mx-2">
                 <select class="form-select  fw-bold" name="year" required>        
                    <?php
                    $sql = "SELECT DISTINCT YEAR(timeIn) AS year FROM medical_records";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $year = $row["year"];
                            if($_SESSION['comyear']){
                              $yearselect = $_SESSION["comyear"];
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

      

              <div class="mx-2">
              <select class="form-select fw-bold" name="months" required>
             
                <?php
                $sql = "SELECT DISTINCT MONTH(timeIn) AS month FROM medical_records group by timeIn desc";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $monthNum = $row["month"];
                        $monthName = date("M", mktime(0, 0, 0, $monthNum, 1));

 
                        if($monthNum == $_SESSION['commonth']){
                          echo '<option class="m-2" value="' . $monthNum . '" selected>' . $monthName . '</option>';
                        } else{
                          echo '<option class="m-2" value="' . $monthNum . '">' . $monthName . '</option>';
                        }
                  



                    }
                }
                ?>
            </select>

              </div>
              <input type="hidden" name="comp">

            
      </form>

          <div class="ms-2 p-0 d-flex justify-content-end">
            <button onclick="exportCom()" class="btn  button-30  fw-bold"><i class="fa-solid fa-head-side-cough me-2"></i>Export</button>
          </div>

          <script>
    document.querySelector('select[name="months"]').addEventListener('change', function() {
        document.getElementById('comp').submit();
    });
    </script>
  </div>
    <!--------------------END OF COMPLAIN OPTION------------------------->







    <!--------------------START OF MEDICINE OPTION------------------------->
  <div class="medoption">

  <form method="post" action="../config/search.php" id="usermed" >
  <div class="form-group " >
    <select name="userType" id="userType" class="form-control btn btn-warning rounded-0 fw-bold  w-auto d-inline-block">
      <option value="STUDENT" <?php if (isset($_SESSION['userType']) && $_SESSION['userType'] == 'STUDENT') echo 'selected'; ?>>Student</option>
      <option value="EMPLOYEE" <?php if (isset($_SESSION['userType']) && $_SESSION['userType'] == 'EMPLOYEE') echo 'selected'; ?>>Employee</option>
      <option value="BOTH" <?php if (isset($_SESSION['userType']) && $_SESSION['userType'] == 'BOTH') echo 'selected'; ?>>Both</option>
    </select>
  
  </div>
</form>

<script>
    document.querySelector('select[name="userType"]').addEventListener('change', function() {
        document.getElementById('usermed').submit();
    });
    </script>

  <form class="d-flex justify-content-center" id="med" method="POST" action="../config/search.php">
        <div class="mx-2">
                 <select class="form-select  fw-bold" name="year" required>
                  
                    <?php
                    $sql = "SELECT DISTINCT YEAR(timeIn) AS year FROM medical_records order by timeIn desc";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $year = $row["year"];
                            if($_SESSION['medyears']){
                              $yearselect = $_SESSION["medyears"];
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

      

              <div class="mx-2">   

              <select class="form-select fw-bold" name="month" required>    
          
    <?php
    $sql = "SELECT DISTINCT MONTH(timeIn) AS month FROM medical_records";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $monthNum = $row["month"];
            $monthName = date("M", mktime(0, 0, 0, $monthNum, 10)); 


            if($monthNum == $_SESSION['medmonths']){
              echo '<option class="m-2" value="' . $monthNum . '" selected>' . $monthName . '</option>';
            } else{
              echo '<option class="m-2" value="' . $monthNum . '">' . $monthName . '</option>';
            }
                   
        }
    }
    ?>
</select>

              </div>
          <input type="hidden" name="med">
              
      </form>

      <script>
    document.querySelector('select[name="month"]').addEventListener('change', function() {
        document.getElementById('med').submit();
    });
    </script>



      <div class="ms-2 p-0 d-flex justify-content-end">
          <button onclick="exportMed()" class="btn  button-30  fw-bold"><i class="fa-solid fa-tablets me-2"></i>Export</button>
      </div>
   
  </div>
    <!--------------------END OF MEDICINE OPTION------------------------->

  </div>


   






      <div class="tab-content" id="pills-tabContent">

         <!--------------------START OF COMPLAIN TAB------------------------->
          <div class="tab-pane fade show 
          
          <?php
          if(isset($_SESSION['MEDTRUE'])){
            echo'fade';
          }else{
            echo'active';
          }
          
          ?>
          
          
          " id="pills-complain" role="tabpanel" aria-labelledby="pills-complain-tab" >

 <div  class="mt-3   border   table-responsive  mx-3 " style="height:500px; background-color:white; ">


          <?php 

if (isset($_SESSION['commonth']) && isset($_SESSION['comyear'])) {
    $comMonth = $_SESSION['commonth'];
    $comYear = $_SESSION['comyear'];
} else {
    $comMonth = date('m');
    $comYear = date('Y');
}

$numDaysInMonth = cal_days_in_month(CAL_GREGORIAN, $comMonth, $comYear);

$columnHeaders = array();
for ($day = 1; $day <= $numDaysInMonth; $day++) {
    $columnHeaders[] = $day; 
}
$monthlyTotalHeader = date('M', mktime(0, 0, 0, $comMonth, 1)) . ": $comYear";



$userTypecomp = $_SESSION['userTypecomp'] ?? 'STUDENT';

$sql2 = "SELECT complain, DAY(timeIn) AS day, COUNT(*) AS total_count
        FROM medical_records 
        WHERE archive != 'yes' and MONTH(timeIn) = $comMonth 
        AND YEAR(timeIn) = $comYear  
        ";

if ($userTypecomp !== 'BOTH') {
    $sql2 .= " AND utype = '$userTypecomp'";
}

$sql2 .= " GROUP BY complain, DAY(timeIn)";

//  $sql = "SELECT complain, DAY(timeIn) AS day, COUNT(*) AS total_count FROM medical_records WHERE MONTH(timeIn) = $comMonth AND YEAR(timeIn) = $comYear GROUP BY complain, DAY(timeIn)";


$result = $conn->query($sql2);

      $monthlyTotals = array();
      $overallMonthlyTotal = 0; 
      while ($row = $result->fetch_assoc()) {
          $complaint = $row['complain'];
          $day = $row['day'];
          $count = $row['total_count'];

          if (!isset($monthlyTotals[$complaint])) {
              $monthlyTotals[$complaint] = array_fill(1, $numDaysInMonth, 0);
          }

          $monthlyTotals[$complaint][$day] = $count;
      }

      echo '<table class="text-center  table-sm" id="complaintable">
      <thead class="sticky-top" ><tr><th >Complain</th>';

      foreach ($columnHeaders as $header) {
          echo "<th>$header</th>";
      }
      echo "<th style='background-color:#021E7C !important;'>$monthlyTotalHeader</th>"; 
      echo '</tr></thead>
      <tbody>';

      foreach ($monthlyTotals as $complaint => $usage) {
          echo "<tr><td class='text-start ps-3 fw-600'>$complaint</td>";
          $monthlySum = array_sum($usage); 
          $overallMonthlyTotal += $monthlySum; 
          for ($day = 1; $day <= $numDaysInMonth; $day++) {
              echo "<td>{$usage[$day]}</td>";
          }
          echo "<td class='fw-bold'>$monthlySum</td>"; 
          echo "</tr>";
      }


        echo '<tr class="border-top border-bottom   "><td class="bg-light text-dark border-end " colspan="' . ($numDaysInMonth + 1) . '"><strong>Total</strong></td><td class="table-success fw-bold">' . $overallMonthlyTotal . '</td></tr>';
        echo '</tbody></table>';
        ?>

</div>
          
          </div>

    <!--------------------END OF COMPLAIN TAB------------------------->









    <!--------------------START OF MEDICINE TAB------------------------->
          <div class="tab-pane  <?php
          if(isset($_SESSION['MEDTRUE'])){
            echo'active';
          }else{
            echo'fade';
          }
          
          unset($_SESSION['MEDTRUE']);
          ?>" 
          id="pills-medicine" role="tabpanel" aria-labelledby="pills-profile-tab">

          <div  class="mt-3   border   table-responsive  mx-3 " style="height:500px; background-color:white; ">
    

          <?php 
if (isset($_SESSION['medmonths']) && isset($_SESSION['medyears'])) {
    $displayMonth = $_SESSION['medmonths'];
    $displayYear = $_SESSION['medyears'];
} else {
    $displayMonth = date('m');
    $displayYear = date('Y');
}

$numDaysInMonth = cal_days_in_month(CAL_GREGORIAN, $displayMonth, $displayYear);

$columnHeaders = array();
for ($day = 1; $day <= $numDaysInMonth; $day++) {
    $columnHeaders[] = $day; 
}
$medmonthlyTotalHeader = date('M', mktime(0, 0, 0, $displayMonth, 1)) . ": $displayYear"; 

$userType = $_SESSION['userType'] ?? 'STUDENT';

$sql = "SELECT medicines, DAY(timeIn) AS day, SUM(quantity) AS total_quantity 
        FROM medical_records 
        WHERE archive != 'yes' and MONTH(timeIn) = $displayMonth 
        AND YEAR(timeIn) = $displayYear 
        AND medicines <> 'NO MED GIVEN'";

if ($userType !== 'BOTH') {
    $sql .= " AND utype = '$userType'";
}

$sql .= " GROUP BY medicines, DAY(timeIn)";

 




$result = $conn->query($sql);


$monthlyTotals = array();
$overallMonthlyTotal = 0; 
while ($row = $result->fetch_assoc()) {
    $medicine = $row['medicines'];
    $day = $row['day'];
    $quantity = $row['total_quantity'];

    if (!isset($monthlyTotals[$medicine])) {
        $monthlyTotals[$medicine] = array_fill(1, $numDaysInMonth, 0);
    }

    $monthlyTotals[$medicine][$day] = $quantity;
}


echo '<table id="medicinetable" class="table-sm"><thead>

<tr class="sticky-top"><th class="table-success">Medicines</th>';

foreach ($columnHeaders as $header) {
    echo "<th class='table-success  '>$header</th>";
}
echo "<th style='background-color:#290050 !important;'>$medmonthlyTotalHeader</th>";
echo '</tr></thead><tbody>';

foreach ($monthlyTotals as $medicine => $usage) {
    echo "<tr><td class='text-start ps-4 fw-600'>$medicine</td>";
    $monthlySum = array_sum($usage); 
    $overallMonthlyTotal += $monthlySum; 
    for ($day = 1; $day <= $numDaysInMonth; $day++) {
        echo "<td>{$usage[$day]}</td>";
    }
    echo "<td class='fw-bold'>$monthlySum</td>"; 
    echo "</tr>";
}

echo '<tr class="border-top border-bottom  "><td  class="bg-light text-dark border-end  " colspan="' . ($numDaysInMonth + 1) . '"><strong>Total</strong></td><th style="background-color:white !important; color:black !important;">' . $overallMonthlyTotal . '</th></tr>';


echo '</tbody></table>';


?>






</div>
</div>
    <!--------------------END OF MEDICINE TAB------------------------->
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
    document.addEventListener("DOMContentLoaded", function() {
        const compOption = document.querySelector('.compoption');
        const medOption = document.querySelector('.medoption');

        function showMedOption() {
            compOption.style.display = 'none';
            medOption.style.display = 'flex';
        }

        function showCompOption() {
            compOption.style.display = 'flex';
            medOption.style.display = 'none';
        }

        const complainLink = document.querySelector('#pills-complain-tab');
        const medicineLink = document.querySelector('#pills-medicine-tab');

        complainLink.addEventListener('click', function() {
            showCompOption();
        });

        medicineLink.addEventListener('click', function() {
            showMedOption();
        });

 
        if (complainLink.classList.contains('active')) {
            showCompOption();
        } else {
            showMedOption();
        }
    });
</script>






<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script>
   function exportMed() {
    const doc = new jsPDF();

    const title = "<?php echo $medmonthlyTotalHeader; 

    if(isset($_SESSION['userType']) && $_SESSION['userType'] == 'EMPLOYEE'){
      echo ' Employee';
    }else if(isset($_SESSION['userType']) && $_SESSION['userType'] == 'STUDENT'){
      echo ' Student';
    }else if(isset($_SESSION['userType']) && $_SESSION['userType'] == 'BOTH'){
      echo ' Employee & Student';
    }else{
      echo ' Student';
    }
    
    
    ?> Medicines Report";

    doc.setFontSize(12);
    doc.text(title, 14, 15); 

    doc.autoTable({
        html: '#medicinetable',
        styles: {
            cellPadding: 0.7,
            fontSize: 8,
        },
        headStyles: {
            fillColor: [51, 122, 183],
            textColor: 255,
            fontSize: 8,
        },
        startY: 20,
    });
    doc.save('<?php echo $medmonthlyTotalHeader;  if(isset($_SESSION['userType']) && $_SESSION['userType'] == 'EMPLOYEE'){
      echo ' Employee';
    }else if(isset($_SESSION['userType']) && $_SESSION['userType'] == 'STUDENT'){
      echo ' Student';
    }else if(isset($_SESSION['userType']) && $_SESSION['userType'] == 'BOTH'){
      echo ' Employee & Student';
    }else{
      echo ' Student';
    }?> Medicines.pdf');
}

</script>
<script>
    function exportCom() {
        const doc = new jsPDF();

        const title = "<?php echo $monthlyTotalHeader; 
        if(isset($_SESSION['userTypecomp']) && $_SESSION['userTypecomp'] == 'EMPLOYEE'){
      echo ' Employee';
    }else if(isset($_SESSION['userTypecomp']) && $_SESSION['userTypecomp'] == 'STUDENT'){
      echo ' Student';
    }else if(isset($_SESSION['userTypecomp']) && $_SESSION['userTypecomp'] == 'BOTH'){
      echo ' Employee & Student';
    }else{
      echo ' Student';
    }
    
    
    ?> Complaints Report";

     
        doc.setFontSize(12);
        doc.text(title, 14, 15); 


        doc.autoTable({
            html: '#complaintable',
            styles: {
                cellPadding: 0.7,
                fontSize: 8,
            },
            headStyles: {
                fillColor: [51, 122, 183],
                textColor: 255,
                fontSize: 8,
            },
            startY: 20,
        });

        doc.save('<?php echo $monthlyTotalHeader; if(isset($_SESSION['userTypecomp']) && $_SESSION['userTypecomp'] == 'EMPLOYEE'){
      echo ' Employee';
    }else if(isset($_SESSION['userTypecomp']) && $_SESSION['userTypecomp'] == 'STUDENT'){
      echo ' Student';
    }else if(isset($_SESSION['userTypecomp']) && $_SESSION['userTypecomp'] == 'BOTH'){
      echo ' Employee & Student';
    }else{
      echo ' Student';
    }?> Complain.pdf');
    }
</script>


<script>
    const table = document.getElementById("complaintable");

    table.addEventListener("mouseover", function(event) {
        const target = event.target;
        if (target.tagName === "TD") {
            const rowIndex = target.parentNode.rowIndex;
            const cellIndex = target.cellIndex;

            target.style.backgroundColor = "#416D19";
            target.style.color = "white";

            if (cellIndex !== 0) {
                for (let cell of table.rows[rowIndex].cells) {
                    if (cell.tagName === "TD") {
                        cell.classList.add("highlighted");
                    }
                }
            }

            if (cellIndex !== 0) {
                for (let row of table.rows) {
                    if (row.cells[cellIndex].tagName === "TD") {
                        row.cells[cellIndex].classList.add("highlighted");
                    }
                }
            }
        }
    });

    table.addEventListener("mouseout", function() {
        for (let row of table.rows) {
            for (let cell of row.cells) {
                if (cell.tagName === "TD") {
                    cell.style.backgroundColor = "";
                    cell.style.color = "";
                    cell.classList.remove("highlighted");
                }
            }
        }
    });
</script>



<script>
    const table2 = document.getElementById("medicinetable");

    table2.addEventListener("mouseover", function(event) {
        const target = event.target;
        if (target.tagName === "TD") {
            const rowIndex = target.parentNode.rowIndex;
            const cellIndex = target.cellIndex;

            target.style.backgroundColor = "#416D19";
            target.style.color = "white";

            if (cellIndex !== 0) {
                for (let cell of table2.rows[rowIndex].cells) {
                    if (cell.tagName === "TD") {
                        cell.classList.add("highlighted");
                    }
                }
            }

            if (cellIndex !== 0) {
                for (let row of table2.rows) {
                    if (row.cells[cellIndex].tagName === "TD") {
                        row.cells[cellIndex].classList.add("highlighted");
                    }
                }
            }
        }
    });

    table2.addEventListener("mouseout", function() {
        for (let row of table2.rows) {
            for (let cell of row.cells) {
                if (cell.tagName === "TD") {
                    cell.style.backgroundColor = "";
                    cell.style.color = "";
                    cell.classList.remove("highlighted");
                }
            }
        }
    });
</script>

<? 
unset ($_SESSION['userType']);
?>


<!----------------- CMS SYSTEM : MADE BY LOGIC LEGENDS ------------------>
<!----------------- BSIT 2B : SY 2023/2024 ----------------->
<!----------------- AUTHOR/DEVELOPER : JOHN CARLO VICTORIA DIZON ----------------->
</body>
</html>
