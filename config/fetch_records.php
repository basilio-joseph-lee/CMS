<?php
session_start();
include 'dbcon.php';


// restriction
$Staff =  $_SESSION['Staff'];
$activeOn =  $_SESSION['activeOn'];

if ($Staff == FALSE) {      
   header("location: ../index.php");
}

if ($activeOn == FALSE) {      
  header("location: ../index.php");
}
?>
<head>
  
  <meta charset="utf-8">
  
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.3/jspdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.13/jspdf.plugin.autotable.min.js"></script> 
    <title>CMS</title>
    <link rel="icon" type="image/png" sizes="32x32" href="../image/final.jpg">
    <link rel="icon" type="image/png" sizes="16x16" href="../image/final.jpg">
  
 <style>
      body{
         background-color: #ffe9e3 !important;
      }

      /* SIDE BAR */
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
        font-size: 24px !important;
        font-weight: bold;
        color: #2c3e50;
      }

       /* BUTTON OR INPUTS BAR */
      select, input, .radio{
        box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px  !important;
      } 

      .button-30 {
      align-items: center !important;
      appearance: none !important;
      background-color: white !important;
      border-radius: 4px !important;
      border-width: 0 !important;
      box-shadow: rgba(0, 0, 0, 0.12) 0px 1px 3px, rgba(0, 0, 0, 0.24) 0px 1px 2px !important;
      box-sizing: border-box !important;
      color: black !important;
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
      font-size: 14px !important;
    }

    .button-30:focus {
      box-shadow: #D6D6E7 0 0 0 1.5px inset, rgba(45, 35, 66, 0.4) 0 2px 4px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset !important;
    }

    .button-30:hover {
      box-shadow: rgba(45, 35, 66, 0.4) 0 4px 8px, rgba(45, 35, 66, 0.3) 0 7px 13px -3px, #D6D6E7 0 -3px 0 inset !important;
      transform: translateY(-2px) !important;
    }

    .button-30:active {
      box-shadow: #D6D6E7 0 3px 7px inset !important;
      transform: translateY(2px) !important;
    }

     


      /* Scrollbar */
     .table-responsive::-webkit-scrollbar {
        width: 4px !important; 
      }

      .table-responsive::-webkit-scrollbar-track {
        background:transparent !important; 
      }

      .table-responsive::-webkit-scrollbar-thumb {
        background: lightgray !important; 
        border-radius: 5px !important; 
      }

      .table-responsive::-webkit-scrollbar-thumb:hover {
        background: brown !important; 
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


      /* Table  */
      table {
        width: 100%;
        border-collapse: collapse !important;
        margin-bottom: 20px !important;
        font-size:14px !important;
      }

      th, td {
        padding: 8px !important;
        text-align: left !important;
      }

      
      th{
        background-color: #07A65D !important;
        color:white !important ;
      }
      

      tr:nth-child(even) {
        background-color: #c9fdd7 !important;
      }

      thead {
        position: sticky !important;
        top: 0 !important;
        background-color: green !important;
      }
      tbody tr:hover {
        background-color: #ddd !important;
      }


      .xyz{
        box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px !important;
      }
      .navbar{
        box-shadow: rgba(0, 0, 0, 0.05) 0px 1px 2px 0px !important;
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
        width: 100% !important; 
      }

      .nav2 .nav-link.active,
      .nav2 .nav-link:hover {
        color: #4CAF50 !important; 
        background-color: transparent !important; 
      }

 
   
  </style>
 </head>



<?php
date_default_timezone_set('Asia/Manila');
$currentDate = date('Y-m-d');
$sql = "SELECT * FROM medical_records WHERE  archive !='yes' and DATE(timeIn) = '$currentDate' order by timeIn desc";
$result = $conn->query($sql);
$_SESSION['querysearch'] = TRUE;
if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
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


?>



 