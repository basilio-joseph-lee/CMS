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

  <link rel="icon" type="image/png" sizes="32x32" href="../image/final.jpg">
  <link rel="icon" type="image/png" sizes="16x16" href="../image/final.jpg">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script> 
  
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




     
      /* NAV */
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
        background-color: #2146BB;
        color: #fff;
        padding: 10px 20px;
        border-radius: 20px;
        text-decoration: none;
        transition: background-color 0.3s ease;
      }
      .nav-pills .nav-link.active,
      .nav-pills .nav-link:hover {
        background-color: #021E7C;
      }


  
      .medoption {
        display: none;
      }


      
    /* PROFILE */
      .profile-card {
          border-radius: 15px;
          padding: 30px;
          width: 80%;
          margin: 0 auto;
      }

      .profile-picture img {
          width: 150px;
          height: 150px;
          border-radius: 50%;
          object-fit: cover;
          border: 5px solid #fff;
          box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
      }

      .profile-details {
          margin-top: 30px;
      }

      .profile-name {
          font-size: 25px;
          color: #455d7a;
          margin-bottom: 18px;
      } 

      .profile-info {
          letter-spacing: 2px;
          font-family: Arial;
          font-size: 14px;
          color: #444;
          margin-bottom: 10px;
      }

      .profile-info b{
        letter-spacing: 2px;
          font-family: Arial;
          font-size: 10px !important;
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


      .btn-submit {
        background-color: #2146BB;
        color: white;
        border: none;
        cursor: pointer;
        width: 75px;
        border-radius: 8px;
        font-size: 12px;
        transition: background-color 0.3s ease;
      }

      .btn-submit:hover {
        background-color: #021E7C;
        color: white;  
      }


      input[type="file"] {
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
      .wholeinterface{
        box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
      }
      .navbar{
        box-shadow: rgba(0, 0, 0, 0.05) 0px 1px 2px 0px;
      }
      .logs{
        box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px;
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





<!--------------------START OF NOTIFICATION TOAST------------------------->
<?php

if (isset($_SESSION['adminuimsg'])) {
$adminuimsg = $_SESSION['adminuimsg'];

displayToast($adminuimsg);
}

function displayToast($adminuimsg) {
echo '<div class="toast-container shadow ">

        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
            <div class="toast" style="height:150px" role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false" style="background-color:#393e46; color:white;"> 

                <div class="toast-header" style="background-color:#27296d; color:white;">
                    <strong class="me-auto">CMS Notification:</strong>
                    <button type="button" class="btn-close bg-light" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>

                <div class="toast-body  p-2" style="font-size:20px">
                    '.$adminuimsg.'
                </div>
            </div>
        </div>
      </div>';

}

?>
<?php
 unset($_SESSION['adminuimsg']);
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
<!--------------------END OF NOTIFICATION TOAST------------------------->



<div class="container-fluid">
  <div class="row">


  <!--------------------START OF SIDEBAR ------------------------->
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
     
     
     
               <a class="nav-link link " href="staff.php"><i class="fa-solid fa-user-doctor"></i><span>Staff</span></a>
     
               <hr class="border-light">
               
               <a class="nav-link link" href="../users/findrecord.php"><i class="fa-solid fa-hospital-user"></i><span>Patients</span></a>
          
     
               <hr class="border-light">

               <a class="nav-link link active" href="user.php"> <i class="fa-solid fa-user-doctor"></i><span>User Profile</span></a>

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




     

<!--------------------START OF CONTAINER RIGHT------------------------->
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
<!--------------------START OF NOTIFICATION CONTAINER------------------------->







 <!--------------------START OF   CONTAINER BODY------------------------->
      <div class="container-fluid">
        <div class="row p-1 px-2">
          <div class="col-md-12 m-auto" >


<!--------------------START OF CONTAINER BOX------------------------->
      <div class="container-fluid p-0 wholeinterface rounded-2 table-responsive mt-4" style="height:600px; background-color:white">



<div class="row container-fluid">
      <div class="col-md-5 justify-content-center">
        
      <div class="profile-card">
        <div class="d-flex align-items-center">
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



    $sql = "select * from users where userID = '{$adminID}'";
    $result = $conn->query($sql);
    if($result->num_rows > 0) {
        while($rows = $result->fetch_assoc()) {
            $userID = $rows['userID'];


              
      try {
        $username = decryptData($rows['username']);
        $password = decryptData($rows['password']);
      } catch (Exception $e) {
        echo 'Decryption error: ', $e->getMessage();
      }


            $firstname = $rows['firstname'];
            $lastname = $rows['lastname'];
            $position = $rows['position'];
            $age = $rows['age'];
            $gender = $rows['gender'];
            $avatar = $rows['avatar'];
            $address = $rows['address'];
            $birthday = $rows['birthday'];
            $mi = $rows['mi'];

            echo '<div class="profile-picture me-3">';
            if($avatar == TRUE) {
                echo '<img id="previewImage" src="../image/'.$avatar.'" alt="Profile Picture">';
            } else {
                echo '<img id="previewImage" src="../image/pfp1.jpg" alt="Profile Picture">';
            }
            echo '</div>';

            echo'<div class="profile-actions">
            <form class="d-flex" action="../config/userpfp.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="userID" value='.$userID.'>
                <input type="hidden" name="firstname" value='.$firstname.'>
    
                <div class="file-upload mx-1">
                    <label for="avatar" class="btn btn-submit btn-sm">Choose</label>
                    <input type="file" name="avatar" id="avatar">
                </div>
    
                <button class="btn btn-submit mx-1  btn-sm" type="submit" name="adminsave">Save</button>
            </form>
        </div>
        </div>';?>

        
</div>
        <div class="dropdown justify-content-end d-flex">

    <button class="btn btn-transparent dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="fa-solid fa-gear"></i>  
    </button>
  

          <div class="dropdown-menu border-0 " aria-labelledby="dropdownMenuButton">
                <ul class="nav nav-pills  m-3 d-flex flex-row" id="pills-tab" role="tablist">
                    <li class="nav-item " role="presentation">
                      <button class="nav-link shadow active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true"><i class="fa-regular fa-user"></i></button>
                    </li>

                    <li class="nav-item " role="presentation">
                      <button class="nav-link shadow" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-password" type="button" role="tab" aria-controls="pills-password" aria-selected="false"><i class="fa-solid fa-key"></i></button>
                    </li>

                    
                    <li class="nav-item " role="presentation">
                      <button class="nav-link shadow" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-details" type="button" role="tab" aria-controls="pills-details" aria-selected="false">    <i class="fa-solid fa-circle-info"></i></button>
                    </li>
          
              </ul>
          </div>
</div>

<hr>

<div class="tab-content container mb-4" id="pills-tabContent">


  <div class="container tab-pane fade show active mx-3" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab"> 

  <?php
            echo '<div class="profile-details ">';
            echo '<h2 class="profile-name">'.$firstname.' '.$mi.' '.$lastname.'</h2>';
            echo '<p class="profile-info">Username:   <span class="badge bg-primary">'.$username.'</span></p>';
            echo '<p class="profile-info">Position:  <span class="badge bg-primary"> '.$position.'</span></p>';
            echo '<p class="profile-info">Age:   <span class="badge bg-primary">'.$age.'</span></p>';
            echo '<p class="profile-info">Gender:   <span class="badge bg-primary">'.$gender.'</span></p>';
            echo '<p class="profile-info">Birthdate:   <span class="badge bg-primary">'.$birthday.'</span></p>';      
            echo '<p class="profile-info">Address:   <span class="badge bg-primary">'.$address.'</span></p>';                
            echo '</div>';
        }
    }
    ?>
   
</div>


<div class="container tab-pane fade show  mx-3" id="pills-details" role="tabpanel" aria-labelledby="pills-home-tab"> 

<form method="POST"  action="../config/userpfp.php">

   <h6 class="text-center mb-2">User Information</h6>




      <input type="hidden" id="userID" name="userID" value="<?php echo $userID; ?>" required>
     
 
<div class=" mb-1 border-bottom border-2">
      <input class="form-control w-100    border-0 bg-transparent" onkeypress="preventSpecialCharacters(event)" type="text" id="username" placeholder=" " name="username" value="<?php echo $username; ?>" required>
   </div> 
   
   <center><sup class="mb-3 text-center text-secondary w-100  border-0 bg-transparent"  for="username"  style="font-size:9px">Username</sup>
   </center>
   
 

<!-- NAME -->
   <div class="row">

      <div class="col-5">
            <div class="mb-1 border-bottom border-2">
                <input class="form-control    border-0 bg-transparent" oninput="convertToUppercase(this)" onkeypress="preventSpecialCharacters(event)"  type="text" id="firstname" placeholder=" " name="firstname" value="<?php echo $firstname; ?>" required>
                
            </div>
            <center><sup class="mb-3 bg-transparent text-secondary"  style="font-size:9px" for="firstname">Name</sup>
   </center>
      </div>


      <div class="col-5">
            <div class="mb-1  border-bottom border-2">
                <input class="form-control   border-0 bg-transparent" oninput="convertToUppercase(this)" onkeypress="preventSpecialCharacters(event)"  type="text" id="lastname" placeholder=" " name="lastname" value="<?php echo $lastname; ?>" required>
               
            </div>
            <center><sup class="mb-3 bg-transparent text-secondary"  style="font-size:9px" for="lastname">Surname</sup>
            </center>
        
      </div>


      <div class="col-2">
      <div class="mb-1  border-bottom border-2">
                <input class="form-control   border-0 bg-transparent" maxlength="1" oninput="convertToUppercase(this)" onkeypress="preventSpecialCharacters(event)"  type="text" id="mi" placeholder=" " name="mi" value="<?php echo $mi; ?>" required>          
            </div>
            <center><sup class="mb-3 bg-transparent text-secondary"  style="font-size:9px" for="mi">Mi.</sup>
             </center>
      </div>

   </div>
<!-- NAME -->


<div class="row">

<div class="col-3">
<div class="mb-1  border-bottom border-2">
        <input class="form-control   border-0 bg-transparent" onkeypress="preventSpecialCharacters(event)" type="number" id="age" placeholder=" " name="age" value="<?php echo $age; ?>" required>
 
    </div>
    <center><sup class="mb-3 bg-transparent text-secondary"  style="font-size:9px" for="age">Age</sup>
             </center>
   </div>


   <div class="col-5">
   <div class="mb-1  border-bottom border-2">
          <input class="form-control   border-0 bg-transparent" type="date" id="birthday" placeholder=" " name="birthday" value="<?php echo $birthday; ?>" required>
      </div>
      <center><sup class="mb-3 bg-transparent text-secondary"  style="font-size:9px" for="birthday">Birthday</sup>
             </center>
   </div>

   <div class="col-4">
   <div class="mb-1  border-bottom border-2">
              <select class="form-control   border-0 bg-transparent" name="gender" id="gender" required>
                  <option value="" disabled>Select Gender</option>
                  <option value="Male" <?php if ($gender == 'Male') echo 'selected'; ?>>Male</option>
                  <option value="Female" <?php if ($gender == 'Female') echo 'selected'; ?>>Female</option>
              </select>
      </div>
      <center><sup class="mb-3 bg-transparent text-secondary" for="gender"  style="font-size:9px">Gender</sup>
             </center>
   </div>

</div>







<div class="row">
<div class="col-8">
   <div class="mb-1  border-bottom border-2">
        <input class="form-control   border-0 border bg-transparent" oninput="convertToUppercase(this)" onkeypress="preventSpecialCharacters(event)" type="text" id="address" placeholder=" " name="address" value="<?php echo $address; ?>" required>
   </div>
   <center><sup class="mb-3 bg-transparent text-secondary" for="address"  style="font-size:9px">Address</sup>
             </center>
   </div>


   <div class="mb-3 col-4 ">
   <center> <button type="submit" name="adminupdate" class="btn btn-sm mt-3 btn-primary   border-0 text-light">Update</button> </center>
   </div>

</div>


</form>
</div>



    <div class="tab-pane fade container mx-3" id="pills-password" role="tabpanel" aria-labelledby="pills-profile-tab">
      <div class="change-password-section">


        
          <form action="../config/userpfp.php" class=" " method="post">
          <h6 class="text-center mb-4">Change Password</h6> 

            <input type="hidden" name="password" id="password" value='<?php echo $password;?>'>
            <input type="hidden" name="userID" id="userID" value='<?php echo $userID;?>'>

            <div class=" mb-1  ">
              <input type="password"  onkeypress="preventSpecialCharacters(event)"  class="form-control w-100 fw-bold text-center   bg-transparent"  name="current" id="current"  placeholder=" " required>
            </div>
            <center><sup  style="font-size:9px" class="mb-3 text-secondary bg-transparent" for="current">Current Password</sup>
             </center>

         
            <div class=" mb-1 ">
              <input type="password"  onkeypress="preventSpecialCharacters(event)"  class="form-control w-100 fw-bold  text-center  bg-transparent" id="newPassword" name="newPassword" placeholder=" " required>
            </div>

            <center><sup class="mb-3 bg-transparent text-secondary"  style="font-size:9px" for="newPassword">New Password</sup>
             </center>

             <div class=" mb-1   border-3">
              <input type="password"  onkeypress="preventSpecialCharacters(event)"  class="form-control w-100 fw-bold text-center   bg-transparent" id="confirmPassword" name="confirmPassword" placeholder=" " required>
            </div>

            <center><sup  style="font-size:9px" class=" text-secondary mb-3 bg-transparent" for="confirmPassword">Confirm Password</sup>
             </center>

         <div class="justify-content-end d-flex">
            <button type="submit" name="adminchangepassword" class="btn text-light btn-primary btn-sm   border-0 text-success"> Update</button>
            </div>

          </form>
        </div>
    </div>

    
</div>
</div>
 


      <div class="col-md-7">
        <div class="container-fluid px-5">
          <h5 class="text-center my-4">Activity Logs</h5>

      
          
          <div class="logs container p-0 rounded-0   table-responsive  " style="height:480px; min-height:340px">
        
        
            <table class="table-hover text-center">
                <thead class="sticky-top text-light" style="z-index:1;">
            <tr class="mb-4">
            
              <th class="text-center" scope="col">Time In</th>
              <th class="text-center" scope="col">Time Out</th>
            </tr>
      </thead>

        <tbody>
    
          <?php 
          
          $logsql = "select * from logs where userID = '{$adminID}' order by timeIn DESC";
          $logresult = $conn->query($logsql);
          while($logrows = $logresult->fetch_assoc()){ 
            $userID = $logrows ["userID"];
            $timeIn = $logrows ["timeIn"];
            $timeOut = $logrows ["timeOut"];


            $usersql = "select * from users where  userID = '{$adminID}'";
            $userresult = $conn->query ($usersql);
            while ($userrow = $userresult->fetch_assoc()){ 

            $username = $userrow ["username"];
            $firstname = $userrow ["firstname"];
            $lastname = $userrow ["lastname"];


            echo '
            <tr>
         
              <td class="text-center">'.$timeIn.'</td>
              <td class="text-center">'.$timeOut.'</td>
            </tr>
            
            
            ';
            }



           }
          
          
          
          ?>


        </tbody>
            </table>
      
            </div>
          </div>
          </div>
          </div>
    
 




      <!--  -->

            </div>
           </div>
          </div>
       </div>
  <!--------------------END OF CONTAINER BODY------------------------->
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
