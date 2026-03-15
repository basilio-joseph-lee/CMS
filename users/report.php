<?php
include '../config/dbcon.php';
include 'userlist.php';

// Restriction
$Staff =  $_SESSION['Staff'];
$activeOn =  $_SESSION['activeOn'];

if ($Staff == FALSE || $activeOn == FALSE) {      
   header("location: ../index.php");
}

if (isset($_SESSION['logID'])) {      
  $firstname =  $_SESSION['firstname'];
  $lastname =  $_SESSION['lastname'];
  $userID =  $_SESSION['userID'];
  $logID =  $_SESSION['logID'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CMS</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script>
  <link rel="icon" type="image/png" sizes="32x32" href="../image/final.jpg">
  <link rel="icon" type="image/png" sizes="16x16" href="../image/final.jpg">
  <style>
    
    body{
      background-color: #ffe9e3;
    }


    /* START OF SIDE BAR */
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
    .table-responsive::-webkit-scrollbar {
      width: 4px;
    }

    .table-responsive::-webkit-scrollbar-track {
      background: transparent; 
    }

    .table-responsive::-webkit-scrollbar-thumb {
      background: lightgray; 
      border-radius: 5px; 
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
      background: brown;
    }





    select, input, .radio{
      box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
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

      /* Table  */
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
        background-color: #07A65D !important;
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
  <div class="container-fluid ">
    <div class="row">


    <!--------------------START OF SIDE BAR------------------------->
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
     
     
     
     
                <a class="nav-link link" href="findrecord.php"><i class="fa-solid fa-magnifying-glass-plus"></i><span>Patient Records</span></a>
     
               <a class="nav-link link" href="record.php">  <i class="fa-solid fa-hospital-user"></i><span>Admission Records</span></a>
     
               <a class="nav-link link active" href="report.php"><i class="fa-solid fa-book-medical"></i></i><span>Patient Reports</span></a>
     
    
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
     <!--------------------END OF LOG OUT MODAL------------------------->
     
               
             </nav>
           </div>
         </div>
     
     <!--------------------END OF SIDE BAR------------------------->
     
     
     
     
     
     
     
     
         <div class="col this  content p-0 container-fluid">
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
   


   <!--------------------START OF NOTIFICATION CANVAS------------------------->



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

<!--------------------END OF NOTIFICATION CANVAS------------------------->

    



        


 <!--------------------START OF CONTAINER BODY------------------------->
<div class="container-fluid ">
    <div class="row p-1 px-2">
        <div class="col-md-12 m-auto" >


    



  <!--------------------START OF CONTENT BOX------------------------->
<div class="container-fluid mt-4 p-0  rounded-2 table-responsive  xyz" style="height:600px; background-color:white;">



<!--------------------START OF BUTTONS------------------------->
      <div class="d-flex mb-4 mt-3 mx-3 justify-content-between">

        <div class="d-flex">
            <div class="">
                <select id="toggleOption" class="form-select w-100 fw-bold">
                  <option value="daily" selected>Daily</option>
                  <option value="monthly">Monthly</option>
                </select>
              </div>

              <div id="form1" class="form-container">
                <form class="d-flex" id="dayform" method="POST" action="../config/search.php">
                  <select class="form-select mx-3 fw-bold  " name="dailysearch" >
                  <option value="" selected disabled>Choose</option>
                    <?php
                      $sql = "SELECT DISTINCT timeIn FROM medical_records where  archive !='yes'  ORDER BY timeIn DESC";
                      $result = $conn->query($sql);
                      $unique_dates = array(); 

                      if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                          $timeIn = $row["timeIn"];
                          $date = date("M - d - Y", strtotime($timeIn));
                          if (!in_array($date, $unique_dates)) {  
                            $unique_dates[] = $date;
                            echo '<option value="'.$timeIn.'">'.$date.'</option>';
                          }
                        }
                      }
                    ?>
                  </select>
                </form>
              </div>

              <div id="form2" class="form-container" style="display: none;">
                <form class="d-flex" method="POST" id="monthform" action="../config/search.php">
                  <select class="form-select mx-3 fw-bold  " name="monthlysearch">
                    <option value="" selected disabled>Choose</option>
                    <?php
                      $sql = "SELECT DISTINCT DATE_FORMAT(timeIn, '%Y-%m') AS month_year FROM medical_records ORDER BY month_year DESC";
                      $result = $conn->query($sql);
                      $unique_months = array(); 

                      if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                          $month_year = $row["month_year"];
                
                          $formatted_month_year = date("M - Y", strtotime($month_year));
                          echo '<option value="'.$month_year.'">'.$formatted_month_year.'</option>';
                        }
                      }
                    ?>
                  </select>     
                </form>
              </div>


</div>


<script>
    document.getElementById('monthform').addEventListener('change', function() {
        document.getElementById('monthform').submit();
    });
</script> 
<script>
    document.getElementById('dayform').addEventListener('change', function() {
        document.getElementById('dayform').submit();
    });
</script> 



<?php
if(isset($_SESSION['dailysearch'])){
    $dailysearch = $_SESSION['dailysearch'];
    $datesearch_date = date("Y-m-d", strtotime($dailysearch));
    $month_name = date("F", strtotime($datesearch_date));
    $day = date("d", strtotime($datesearch_date));
    $year = date("Y", strtotime($datesearch_date));

    $sql = "SELECT * FROM medical_records WHERE  archive !='yes' and DATE(timeIn) = '{$datesearch_date}' ORDER BY timeIn DESC";
    $result = $conn->query($sql);
} elseif(isset($_SESSION['monthlysearch'])){
    $monthlysearch = $_SESSION['monthlysearch'];
    $monthsearch_date = date("Y-m", strtotime($monthlysearch));
    $month_name = date("F", strtotime($monthsearch_date));
    $year = date("Y", strtotime($monthsearch_date));

    $sql = "SELECT * FROM medical_records WHERE  archive !='yes' and DATE_FORMAT(timeIn, '%Y-%m') = '{$monthsearch_date}' ORDER BY timeIn DESC";
    $result = $conn->query($sql);
} else {
  $current_date = date("Y-m-d"); // Get the current date in the format YYYY-MM-DD

  $sql = "SELECT * FROM medical_records WHERE  archive !='yes' and DATE(timeIn) = '$current_date' ORDER BY timeIn DESC";
 
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $latest_date = date("F d Y", strtotime($row['timeIn']));
        $latest_dateshow = date("F d Y", strtotime($row['timeIn']));
        $result->data_seek(0);
    } else {
        $latest_date = date("F_d_Y");
    }
}
?>


<div>

<button class="btn border-0 p-0 text-dark   fs-5 me-4" readonly>
        <?php 
        if(isset($month_name) && isset($day) && isset($year)){
            echo $month_name . " " . $day . " " . $year;
        } elseif(isset($month_name) && isset($year)){
            echo $month_name . " " . $year;
        } elseif(isset($latest_dateshow)) {
            echo $latest_dateshow;
        } else { 
          $today = date("F j, Y", strtotime("today"));
          echo $today;
        }
        ?></button>  
        <button onclick="exportToPDF()" class="btn button-30   rounded-2 fw-bold ">Export</button>
</div>
    </div>
<!--------------------END OF BUTTONS------------------------->






    
    

<div   class="mt-3   border  table-responsive  mx-3 " style="height:500px; background-color:white; ">

          <!-- TABLE START -->
          <table class="table-hover " id="monthtable">
        <thead class="sticky-top text-light" style="z-index:1">
            <tr>
            <th scope="col">Name</th>
        <th scope="col">Yr/Sec</th>
        <th scope="col">ID  </th>
        <th scope="col">Time In</th>
        <th scope="col">Complain</th>
        <th scope="col">Medicine</th>
        <th scope="col">Qty</th>
        <th scope="col">Remarks</th>  
        <th scope="col"> </th> 
            </tr>
        </thead>
        <tbody>
            <?php
        
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()){
                  $patientID = $row["patientID"];
    $patientName = $row["patientName"];
    $patientMiddle = $row["patientMiddle"];
    $patientSurname = $row["patientSurname"];
    $patient = $patientName . ' ' . $patientMiddle . ' ' . $patientSurname;
    $yearSection = $row["yearSection"];
    $studentnum = $row["studentnum"];
    $gender = $row["gender"];
    $complain = $row["complain"];
    $medicines = $row["medicines"];
    $timeIn = date("M j, Y g:i A", strtotime($row["timeIn"]));
    $quantity = $row["quantity"];
    $addinfos = $row["addinfo"];
    $remarks = $row["remarks"];
    $nurseName = $row["nurseName"];

    if($addinfos==" " or $addinfos==""){
      $addinfo = "...";
    }else{
      $addinfo = $row["addinfo"];
    }



    echo'
    
    <tr">
    <td data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="Tooltip on right">'.$patient.'</td>
    <td>'.$yearSection.'</td>
    <td>'.$studentnum.'</td>
    <td>'.$timeIn.'</td>


    <td>
    


'.$complain.'




    </td>

  
    <td>'.$medicines.'</td>
  
   
    <td>'.$quantity.'</td>
    <td>'.$remarks.'</td>
 
    <td> 
    <!-- Button trigger modal -->
    <button type="button" class="btn text-success" data-bs-toggle="modal" data-bs-target="#patient'.$patientID.'">
    <i class="fa-solid fa-up-right-and-down-left-from-center"></i>
    </button>
    
    </td> 

    </tr>
    

    <!-- Modal -->
    <div class="modal fade" id="patient'.$patientID.'" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true"  style="backdrop-filter: blur(5px);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h3 class="modal-title fs-5" id="staticBackdropLabel">Other Details</h3>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            
          <ol class="list-group  ">
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw-bold">Patient:</div>
              '.$patient.' 
            </div>
     
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw-bold">Yr/Sec:</div>
              '.$yearSection.'
            </div>
     
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw-bold">Nurse:</div>
              '.$nurseName.'
            </div>
     
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-start">
            <div class="ms-2 me-auto">
              <div class="fw-bold">Note:</div>
              '.$addinfo.'
            </div>
     
          </li>
         
        </ol>



          </div>
          <div class="modal-footer">
          <div>ID : '.$studentnum.'</div>
            <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
     
          </div>
        </div>
      </div>
    </div>

 
    <!-- Modal -->
    ';
                }
            }else{
              echo'
              <tr><td colspan="9" class="text-center">No Data</td></tr>
              ';
            }
            unset($_SESSION['datesearch']);
            unset($_SESSION['dailysearch']);
            unset($_SESSION['monthlysearch']);
            ?>
        </tbody>
    </table>
          <!-- TABLE END -->
          </div>
          </div>
        </div>
        </div>
        </div>
        <script>
   function exportToPDF() {
    const doc = new jsPDF();
    const title = "<?php 
        if (isset($month_name) && isset($day) && isset($year)) {
            echo $month_name . ' ' . $day . ', ' . $year; 
        } elseif (isset($month_name) && isset($year)) {
            echo $month_name . ' ' . $year; 
        } elseif (isset($latest_date)) {
            echo $latest_date; 
        } else {
            echo 'Report';
        }
    ?> Patient Report";

    doc.setFontSize(12);
    doc.text(title, 14, 15);

    // Hide elements with class 'no-export'
    document.querySelectorAll('.no-export').forEach(function(element) {
        element.style.display = 'none';
    });

    doc.autoTable({
        html: '#monthtable',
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

    // Show elements with class 'no-export'
    document.querySelectorAll('.no-export').forEach(function(element) {
        element.style.display = '';
    });

    <?php if(isset($month_name) && isset($day) && isset($year)) { ?>
        doc.save('<?php echo $month_name . "_" . $day . "_" . $year; ?>_table.pdf');
    <?php } elseif(isset($month_name) && isset($year)) { ?>
        doc.save('<?php echo $month_name . "_" . $year; ?>_table.pdf');
    <?php } elseif(isset($latest_date)) { ?>
        doc.save('<?php echo $latest_date; ?>_table.pdf');
    <?php } else { ?>
        doc.save('table.pdf');
    <?php } ?>
}

</script>


<!-- CONTAINER END -->


      </div>
    </div>
  </div>





  <script>
    document.getElementById('toggleOption').addEventListener('change', function() {
      var option = this.value;
      var form1 = document.getElementById('form1');
      var form2 = document.getElementById('form2');
      
      if (option === 'daily') {
        form1.style.display = 'block';
        form2.style.display = 'none';
      } else if (option === 'monthly') {
        form1.style.display = 'none';
        form2.style.display = 'block';
      }
    });
  </script>
</body>


<!----------------- CMS SYSTEM : MADE BY LOGIC LEGENDS ------------------>
<!----------------- BSIT 2B : SY 2023/2024 ----------------->
<!----------------- AUTHOR/DEVELOPER : JOHN CARLO VICTORIA DIZON ----------------->


</html>
