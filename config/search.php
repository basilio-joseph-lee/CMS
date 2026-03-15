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
// restriction

date_default_timezone_set('Asia/Manila');


$output = '';
$displayedNames = array(); 
$displayedStudentNums = array(); if (isset($_GET['query'])) {
  $query = $_GET['query'];
  $query = $conn->real_escape_string($query);

  // Query to search records based on the query
  $sql = "SELECT subquery.*, counts.record_count, 
  CONCAT(subquery.patientName, ' ', subquery.patientMiddle, ' ', subquery.patientSurname) AS fullName
FROM (
SELECT *,
      ROW_NUMBER() OVER (PARTITION BY studentnum ORDER BY timeIn DESC) AS row_num
FROM medical_records
WHERE (CONCAT(patientName, ' ', patientMiddle, ' ', patientSurname) LIKE '%$query%' 
      OR yearSection LIKE '%$query%' 
      OR studentnum LIKE '%$query%'
      OR patientName LIKE '%$query%'
      OR patientMiddle LIKE '%$query%'
      OR patientSurname LIKE '%$query%')
 AND archive != 'yes'
) AS subquery
JOIN (
SELECT studentnum, COUNT(*) as record_count
FROM medical_records
WHERE archive != 'yes'
GROUP BY studentnum
) AS counts ON subquery.studentnum = counts.studentnum
WHERE subquery.row_num = 1
ORDER BY subquery.timeIn DESC;";




 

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
          $yearSection = $row["yearSection"];
          $recordCount = $row["record_count"];
          $utype = $row["utype"];
          $dateTime = new DateTime($timeIn);
          $timestamp = $dateTime->format('F j, Y ');

          echo '
          <a href="../config/search.php?studentnum=' . urlencode($studentnum) . '&patientName=' . urlencode($patientName) . '&patientMiddle=' . urlencode($patientMiddle) . '&patientSurname=' . urlencode($patientSurname) . '&yearSection=' . urlencode($yearSection) . '&gender=' . urlencode($gender) . '&utype=' . urlencode($utype) . '" class="nav-link">
              <ul class="list-group list-group-horizontal my-1" style="font-size:12px;width:100%;">
                  <li class="list-group-item d-flex p-0 m-0" style="width:100%; background-color:white; color:#004445;">
                      <div class="border-0 fw-bold p-2 m-0" style="width:100%; background-color:#e5fcc2; color:#004445;">' . htmlspecialchars($patient) . '</div>
                      <div class="border-0 fw-bold p-2 m-0" style="width:30%; background-color:#fff59d; color:#004445;">' . htmlspecialchars($yearSection) . '</div>
                      <div class="border-0 fw-bold p-2 m-0" style="width:20%; background-color:#e5fcc2; color:#004445;">' . htmlspecialchars($studentnum) . '</div>
                      <div class="border-0 fw-bold p-2 m-0" style="width:250px; background-color:#fff59d; color:#004445;">' . htmlspecialchars($timestamp) . '</div>
                      <div class="border-0 fw-bold p-2 m-0" style="width:250px; background-color:#f2f4fb; color:#004445;">Records: <span class="badge bg-dark">' . htmlspecialchars($recordCount) . '</span></div>
                  </li>
              </ul>
          </a>';
      }
  } else {

      echo '
      <div class="list-group-item border-0 fw-bold text-center p-2 m-0" style="width:100%; background-color:#e5fcc2; color:#004445;">No Data</div>';
  }
}

echo $output;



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
 



$outputrecord = '';
 

if (isset($_GET['queryrecord'])) {
    $queryrecord = $conn->real_escape_string($_GET['queryrecord']);

    $currentDate = date("Y-m-d"); // Get the current date

    $sql = "SELECT *, CONCAT(patientName, ' ', patientMiddle, ' ', patientSurname) AS fullName 
            FROM medical_records 
            WHERE  archive !='yes' and (CONCAT(patientName, ' ', patientMiddle, ' ', patientSurname) LIKE '%$queryrecord%' 
                    OR yearSection LIKE '%$queryrecord%' 
                    OR studentnum LIKE '%$queryrecord%'
                    OR patientName LIKE '%$queryrecord%'
                    OR patientMiddle LIKE '%$queryrecord%'
                    OR patientSurname LIKE '%$queryrecord%')
                    AND DATE(timeIn) = '$currentDate'";
            
    $_SESSION['querysearch'] = TRUE;

    $result = $conn->query($sql);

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
            $addinfo = "N/A";
          }else{
            $addinfo = $row["addinfo"];
          }   
           
                $outputrecord .= '<tr>';
                $outputrecord .= '<td>' . $patient . '</td>';
                $outputrecord .= '<td>' . $yearSection . '</td>';
                $outputrecord .= '<td>' . $studentnum . '</td>';
                $outputrecord .= '<td>' . $timeIn . '</td>';
                $outputrecord .= '<td>' . $complain . '</td>';
                $outputrecord .= '<td>' . $medicines . '</td>';
                $outputrecord .= '<td>' . $quantity . '</td>';
                $outputrecord .= '<td>' . $remarks . '</td>';
                $outputrecord .= '<td> 
             
                <button type="button" class="btn text-success" data-bs-toggle="modal" data-bs-target="#patient'.$patientID.'">
                <i class="fa-solid fa-up-right-and-down-left-from-center"></i>
                </button>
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
                </td> 
            
                </tr>
                
            
                
            
             
              
                ';

 
              
        }
    } else {
        $outputrecord = '<tr><td colspan="9" class="text-center">No Data</td></tr>';
    }
}
 
echo $outputrecord;










if (isset($_GET['studentnum']) and isset($_GET['patientName']) and isset($_GET['patientMiddle']) and isset($_GET['patientSurname'])) {

  $_SESSION['studentnum'] = $_GET['studentnum'];

  $_SESSION['patientName'] = $_GET['patientName'];

  $_SESSION['patientMiddle'] = $_GET['patientMiddle'];

  $_SESSION['patientSurname'] = $_GET['patientSurname'];
  $_SESSION['gender'] = $_GET['gender'];
 
  $_SESSION['patientyr'] = $_GET['yearSection'];
  $_SESSION['utype'] = $_GET['utype'];

  header('location: ../users/patientrecord.php');
  mysqli_close($conn);
  
  exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['findrecord'])) {
  $_SESSION['findrecord'] = $_POST['findrecord'];
  header('location: ../users/findrecord.php');
  mysqli_close($conn);
  
  exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['choosedate'])) {
  $_SESSION['patientyr'] = $_POST['patientyr'];
  header('location: ../users/patientrecord.php');
  mysqli_close($conn);
  
  exit;
}



if (isset($_POST['updateusersection'])){

  $studentnumber = $_POST['studentnumber'];
  $patientyr = $_POST['patientyr'];
  $section = $_POST['section'];


  $sqlitemup = "update medical_records set yearSection = '{$section}' where studentnum='{$studentnumber}' and yearSection='{$patientyr}'";
  $resultitemup = $conn->query($sqlitemup);
  
  if($resultitemup){
    $_SESSION['patientyr'] = $_POST['section'];
    $_SESSION["updateuserinfo"] = "Item has been successfully archived.";
    header('location: ../users/patientrecord.php');
    exit; 
  }
}


//ARCHVIVE RECORD
if (isset($_GET['archivestudent'])){

  $patientID = $_GET['patientID'];
  $archivestudent = $_GET['archivestudent'];
  $quantity = $_GET['quantity'];
  $medicines = $_GET['medicines'];
  $section = $_GET['section'];
  


  $countRecordsSql = "SELECT COUNT(*) AS count FROM medical_records WHERE studentnum = '{$archivestudent}' AND archive != 'yes' ";
  $resCount = $conn->query($countRecordsSql);
  $countRow = $resCount->fetch_assoc();
  $recordCount = $countRow['count'];

  if ($recordCount <= 1) {
    // If there's only 1 or no record, do not proceed and show error message
    $_SESSION["updateuserinfo"] = "Process failed because there is only one record for this student.";
    header('location: ../users/patientrecord.php');
    exit;
  }

  $sqlitemup = "update medical_records set archive = 'yes' where patientID='{$patientID}' and studentnum='{$archivestudent}'";
  $resultitemup = $conn->query($sqlitemup);
  
  if($resultitemup){



    $rollback = "UPDATE inventory SET quantity = quantity + $quantity WHERE medicineName = '$medicines'";
    $conn->query($rollback);



    $formsql = "SELECT DISTINCT yearSection FROM medical_records WHERE studentnum = '{$archivestudent}' AND archive != 'yes' and patientID != '{$patientID}'  ORDER BY timeIn DESC limit 1";
    $resform = $conn->query($formsql);

    if ($resform->num_rows > 0) {
        while($rowform = $resform->fetch_assoc()){
            $sectionhere = $rowform['yearSection'];

           
        }
    }


    $_SESSION['patientyr'] = $sectionhere;
    $_SESSION["updateuserinfo"] = "Record has been successfully archived.";
    header('location: ../users/patientrecord.php');
    exit; 
  }
}
//ARCHIVE RECORD END

//RESTORE RECORD
if (isset($_GET['restorestudent'])){

  $patientID = $_GET['patientID'];
  $archivestudent = $_GET['restorestudent'];
  $quantity = $_GET['quantity'];
  $medicines = $_GET['medicines'];
  $section = $_GET['section'];
  


if ($medicines == 'NO MED GIVEN'){


  $sqlitemup = "update medical_records set archive = '' where patientID='{$patientID}' and studentnum='{$archivestudent}'";
  $resultitemup = $conn->query($sqlitemup);
  
  if($resultitemup){




    $formsql = "SELECT DISTINCT yearSection FROM medical_records WHERE studentnum = '{$archivestudent}' AND archive != 'yes' and patientID != '{$patientID}'  ORDER BY timeIn DESC limit 1";
    $resform = $conn->query($formsql);

    if ($resform->num_rows > 0) {
        while($rowform = $resform->fetch_assoc()){
            $sectionhere = $rowform['yearSection'];

           
        }
    }


    $_SESSION['patientyr'] = $sectionhere;
    $_SESSION["updateuserinfo"] = "Record has been successfully restored.";
    header('location: ../users/patientrecord.php');
    exit; 
  }

}else{
  //WITH MED
  $stockvalid = "SELECT * FROM inventory WHERE medicineName = '$medicines' AND quantity >= $quantity";
  $resultstockvalid = $conn->query($stockvalid);

  if ($resultstockvalid->num_rows > 0) {

    $sqlitemup = "update medical_records set archive = '' where patientID='{$patientID}' and studentnum='{$archivestudent}'";
    $resultitemup = $conn->query($sqlitemup);
    
    if($resultitemup){
  
  
  
      $rollback = "UPDATE inventory SET quantity = quantity - $quantity WHERE medicineName = '$medicines'";
      $conn->query($rollback);
  
  
  
      $formsql = "SELECT DISTINCT yearSection FROM medical_records WHERE studentnum = '{$archivestudent}' AND archive != 'yes' and patientID != '{$patientID}'  ORDER BY timeIn DESC limit 1";
      $resform = $conn->query($formsql);
  
      if ($resform->num_rows > 0) {
          while($rowform = $resform->fetch_assoc()){
              $sectionhere = $rowform['yearSection'];
  
             
          }
      }
  
  
      $_SESSION['patientyr'] = $sectionhere;
      $_SESSION["updateuserinfo"] = "Record has been successfully restored.";
      header('location: ../users/patientrecord.php');
      exit; 
    }


  }{
    
    $_SESSION["updateuserinfo"] = "Insufficient stock for " . $medicines;
    header('location: ../users/patientrecord.php');
    exit;


  }
 //WITH MED
}


 
}
//RESTORE RECORD END

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
  $_SESSION['search'] = $_POST['search'];
  header('location: ../users/record.php');
  mysqli_close($conn);
  
  exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['dailysearch']) ) {

  $_SESSION['datesearch'] = true;
  $_SESSION['dailysearch'] = $_POST['dailysearch'];

  
  header('location: ../users/report.php');
  mysqli_close($conn);
  exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['monthlysearch']) ) {

  $_SESSION['datesearch'] = true;
  $_SESSION['monthlysearch'] = $_POST['monthlysearch'];

  
  header('location: ../users/report.php');
  mysqli_close($conn);
  exit;
}



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['comp'])) {

   
  $_SESSION['comyear'] = $_POST['year'];
  $_SESSION['commonth'] = $_POST['months'];
  
  header('location: ../admin/statistics.php');
  mysqli_close($conn);
  exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['userTypecomp'])) {

   
  $_SESSION['userTypecomp'] = $_POST['userTypecomp'];
  
  header('location: ../admin/statistics.php');
  mysqli_close($conn);
  exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['med'])) {

  $_SESSION['MEDTRUE'] = TRUE;
  $_SESSION['medyears'] = $_POST['year'];
  $_SESSION['medmonths'] = $_POST['month'];
  
  header('location: ../admin/statistics.php');
  mysqli_close($conn);
  exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['userType'])) {

  $_SESSION['MEDTRUE'] = TRUE;
  $_SESSION['userType'] = $_POST['userType'];
 
  
  header('location: ../admin/statistics.php');
  mysqli_close($conn);
  exit;
}



 

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['dashmonth'])) {

   
  $_SESSION['year'] = $_POST['year'];
  $_SESSION['month'] = $_POST['month'];
  
  header('location: ../admin/admin.php');
  mysqli_close($conn);
  exit;
}

