<?php

include 'dbcon.php';
session_start();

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



if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['patientname'])) {

    date_default_timezone_set('Asia/Manila');
    $currentTime = time();
    $newTime = $currentTime + 5;
    $_SESSION['delay'] = $newTime;

    $patient = $_POST['patientname'];
    $patientMiddle = $_POST['patientMiddle'];
    $patientSurname = $_POST['patientSurname'];
  
    $userID = $_POST['userID'];
    $yearsection = $_POST['section'];
    $complain = $_POST['complain'];
    $medicines = $_POST['medicines'];
    $remarks = $_POST['remarks'];
    $datecoded = $_POST['datecoded'];
    $timecoded = $_POST['timecoded'];
    $nursename = $_POST['nurse-name'];
    $nursesurname = $_POST['nurse-surname'];
    $medquantity = $_POST['medquantity'];
    $Role = $_POST['Role'];

    

    $addinfo = $_POST['addinfo'];
    $gender  = $_POST['gender'];
    $studentnum  = $_POST['studentnum'];

    $time = $datecoded." ".$timecoded;
    $staff = $nursename." ".$nursesurname;

    if (isset($medicines)) {
        $invCheckSql = "SELECT quantity FROM inventory WHERE medicineName = '$medicines'";
        $invCheckResult = mysqli_query($conn, $invCheckSql);
        if ($invCheckResult) {
            $invCheckRow = mysqli_fetch_assoc($invCheckResult);
            $availableQuantity = $invCheckRow['quantity'];

            if($medicines == "NO MED GIVEN"){

            }else{
            if ($availableQuantity >= $medquantity) {
  
                $invsql = "UPDATE inventory SET quantity = quantity - $medquantity WHERE medicineName = '$medicines'";
                $invresult = $conn->query($invsql);
            } else {
          
                $_SESSION['toastmsgdone'] = "<b  style='font-size:16px;'> Warning:</b><br><span style='font-size:14px;'><b>Patient data failed to record.</b><br> Insufficient quantity of $medicines in inventory.</span>";
                $_SESSION['toastmsgdonecolor'] = "red";
                $_SESSION['msgerror'] = "<b>Warning:</b><br> Insufficient quantity of $medicines in inventory.";
                header('location: ../users/findrecord.php');

                if (isset($_SESSION['msgerror'])){
                    $title = "$medicines stock report.";
                    $status = "unread";
                    $msgerror = $_SESSION['msgerror'];
                    $sql = "INSERT INTO notification  (message, title,status, timeinserted) VALUES ('$msgerror','$title','$status', NOW())";
                    $result = $conn->query($sql);
                }
                
                exit(); 
            }
        }


        } else {
         
            $_SESSION['toastmsgdone'] = "Error: Unable to fetch inventory data.";
            $_SESSION['toastmsgdonecolor'] = "red";
            header('location: ../users/findrecord.php');
            exit();
        }
    }

  
    $sql = "INSERT INTO medical_records (patientName, patientMiddle, patientSurname, yearSection, complain, medicines, remarks, nurseName, quantity, timeIn, studentnum, gender, addinfo, utype) VALUES ('$patient', '$patientMiddle', '$patientSurname', '$yearsection', '$complain', '$medicines', '$remarks', '$staff', '$medquantity', '$time', '$studentnum', '$gender', '$addinfo','$Role')";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        $_SESSION['toastmsgdone'] = " <b  style='font-size:18px;'>Patient data successfully recorded!</b><br>

                                      <span style='font-size:14px;'><b>Patient Name : </b>".$patient." ".$patientMiddle." ".$patientSurname."  <br>  
                                      <b>Encoder Name: </b> ".$staff." </span>";

                                      $_SESSION['toastmsgdonecolor'] = "blue";


        $lastInsertedId = mysqli_insert_id($conn);

        $todayComplaintCount = 0;
        $yesterdayComplaintCount = 0;

        $complain = mysqli_real_escape_string($conn, $complain);

        date_default_timezone_set('Asia/Manila');
        $todayDate = date("Y-m-d");

        if($todayDate == $datecoded){

        $todayCountQuery = "SELECT COUNT(*) AS count FROM medical_records WHERE complain = '$complain' AND DATE(timeIn) = '$todayDate'";
        $todayCountResult = mysqli_query($conn, $todayCountQuery);

   

        if ($todayCountResult) {
            $todayCountRow = mysqli_fetch_assoc($todayCountResult);
            $todayComplaintCount = $todayCountRow['count'];
        } else {
            die('Error retrieving today\'s count: ' . mysqli_error($conn));
        }

        $yesterdayDate = date("Y-m-d", strtotime("-1 day"));

        $yesterdayCountQuery = "SELECT COUNT(*) AS count FROM medical_records WHERE complain = '$complain' AND DATE(timeIn) = '$yesterdayDate'";
        $yesterdayCountResult = mysqli_query($conn, $yesterdayCountQuery);

        if ($yesterdayCountResult) {
            $yesterdayCountRow = mysqli_fetch_assoc($yesterdayCountResult);
            $yesterdayComplaintCount = $yesterdayCountRow['count'];
        } else {
            die('Error retrieving yesterday\'s count: ' . mysqli_error($conn));
        }

       
        echo "Today's Complaint Count: " . $todayComplaintCount;

        if ($todayComplaintCount >= 10 && $todayComplaintCount <= 15) {
            $_SESSION['todayComplaintCount'] = $todayComplaintCount;
            $_SESSION['complainnow'] = $complain;
            $_SESSION['yesterdayComplaintCount'] = $yesterdayComplaintCount;

            $_SESSION['toastcolor'] = "yellow";
            $_SESSION['color'] = "yellow";

            $_SESSION['toastmessage'] = "The number of patients with <b>".$complain."</b> has reached <b>".$todayComplaintCount."</b> today. Please review the current patient analytics and initiate appropriate measures for monitoring and intervention.";

            $_SESSION['message'] = "The number of patients with <b>".$complain."</b> has reached <b>".$todayComplaintCount."</b> today. Please review the current patient analytics and initiate appropriate measures for monitoring and intervention.";
        } else if ($todayComplaintCount >= 15 && $todayComplaintCount <= 19) {
            $_SESSION['todayComplaintCount'] = $todayComplaintCount;
            $_SESSION['complainnow'] = $complain;
            $_SESSION['yesterdayComplaintCount'] = $yesterdayComplaintCount;

            $_SESSION['toastcolor'] = "orange";
            $_SESSION['color'] = "orange";

            $_SESSION['toastmessage'] = "The number of patients with <b>".$complain."</b> has increased to <b>".$todayComplaintCount."</b> today. Immediate action is required to investigate the cause of this escalation and implement necessary interventions to manage patient care effectively.";

            $_SESSION['message'] = "The number of patients with <b>".$complain."</b> has increased to <b>".$todayComplaintCount."</b> today. Immediate action is required to investigate the cause of this escalation and implement necessary interventions to manage patient care effectively.";


        } else if ($todayComplaintCount >= 20) {
            $_SESSION['todayComplaintCount'] = $todayComplaintCount;
            $_SESSION['complainnow'] = $complain;
            $_SESSION['yesterdayComplaintCount'] = $yesterdayComplaintCount;

            $_SESSION['toastcolor'] = "red"; 
            $_SESSION['color'] = "red"; 

            $_SESSION['toastmessage'] = "The number of patients with <b>".$complain."</b> has surged to <b>".$todayComplaintCount."</b> today. This situation demands urgent attention and swift action to address potential impacts on patient safety and system performance. Activate crisis protocols and engage relevant stakeholders for immediate resolution.";

            $_SESSION['message'] = "The number of patients with <b>".$complain."</b> has surged to <b>".$todayComplaintCount."</b> today. This situation demands urgent attention and swift action to address potential impacts on patient safety and system performance. Activate crisis protocols and engage relevant stakeholders for immediate resolution.";

        }
    }

        if (isset($medicines) and $medicines != 'NO MED GIVEN') {
            $lowStockThreshold = 10;
            $invCheckSql = "SELECT quantity FROM inventory WHERE medicineName = '$medicines'";
            $invCheckResult = mysqli_query($conn, $invCheckSql);
            if ($invCheckResult) {
                $invCheckRow = mysqli_fetch_assoc($invCheckResult);
                $availableQuantity = $invCheckRow['quantity'];
                if ($availableQuantity >= 11 && $availableQuantity <= 15) {

                    $_SESSION['warning'] = 3;
                    
                    $_SESSION['toastmsgerror'] = "
                    <b  style='font-size:18px;'>Warning:</b> <br>
                    <span style='font-size:14px;'>  Low stock of <b>$medicines</b>.<br>  
                     Remaining quantity: <b>$availableQuantity</b>.                  
                    </span>";

                    $_SESSION['msgerror'] = "
                    <b>Warning:</b> <br>
                     Low stock of <b>$medicines</b>.<br>  
                     Remaining quantity: <b>$availableQuantity</b>.                  
                   ";

                    $_SESSION['colors'] = "yellow";



                } else if ($availableQuantity >= 6 && $availableQuantity <= 10) {

                    $_SESSION['warning'] = 2;

                    $_SESSION['toastmsgerror'] = "
                    <b  style='font-size:18px;'>Warning:</b> <br>
                    <span style='font-size:14px;'>  Low stock of <b>$medicines</b>.<br>  
                     Remaining quantity: <b>$availableQuantity</b>.                  
                    </span>";

                    $_SESSION['msgerror'] = "
                    <b>Warning:</b><br>
                        Low stock of <b>$medicines</b>.<br>
                        Remaining quantity: <b>$availableQuantity</b>.             
                    ";
                    $_SESSION['colors'] = "orange";

                } else if ($availableQuantity >= 0 && $availableQuantity <= 5) {
                    $_SESSION['warning'] = 1;

                    $_SESSION['toastmsgerror'] = "
                    <b  style='font-size:18px;'>Warning:</b> <br>
                    <span style='font-size:14px;'>  Low stock of <b>$medicines</b>.<br>  
                     Remaining quantity: <b>$availableQuantity</b>.                  
                    </span>";

                    $_SESSION['msgerror'] = "
                    <b>Warning:</b><br>
                    Low stock of <b>$medicines</b>.<br>
                    Remaining quantity: <b>$availableQuantity</b>.                
               ";
                    $_SESSION['colors'] = "red";

                }
            }
        }


        if (isset($_SESSION['msgerror'])){
            $title = "$medicines stock report.";
            $status = "unread";
            $msgerror = $_SESSION['msgerror'];
            $sql = "INSERT INTO notification  (message, title,status, timeinserted) VALUES ('$msgerror','$title','$status', NOW())";
            $result = $conn->query($sql);
        }


        if (isset($_SESSION['message'])) {
            $title = "$complain patient report";
            $status = "unread";
            $message = $_SESSION['message'];
            $sql = "INSERT INTO notification (message, title,status, timeinserted) VALUES ('$message','$title','$status', NOW())";
            $result = $conn->query($sql);

        }



        header('location: ../users/findrecord.php');
        
    } else {
        echo "Error: " . mysqli_error($conn);
       
    }
} else {
    header('location: ../users/findrecord.php');
    
}

mysqli_close($conn);
?>
