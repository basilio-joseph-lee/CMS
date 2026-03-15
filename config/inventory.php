<?php
session_start();
include "dbcon.php";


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
// For user update
if (isset($_POST['userIFedit'])) {
  // Get posted data and sanitize
  $gender = $conn->real_escape_string($_POST['gender']);
  $role = $conn->real_escape_string($_POST['role']);
  $studentnum = $conn->real_escape_string($_POST['studentnum']);
  $reference = $conn->real_escape_string($_POST['reference']);
  $miname = $conn->real_escape_string($_POST['miname']);
  $fname = $conn->real_escape_string($_POST['fname']);
  $surname = $conn->real_escape_string($_POST['surname']);

  // SQL query to update the medical records
  $sql3 = "UPDATE medical_records SET 
              patientName = '$fname', 
              patientMiddle = '$miname', 
              patientSurname = '$surname', 
              studentnum = '$studentnum', 
              gender = '$gender', 
              utype = '$role' 
          WHERE studentnum = '$reference'";

  // Execute the query
  if ($conn->query($sql3)) {
      // Fetch the latest record for the updated student
      $sql4 = "SELECT * FROM medical_records WHERE studentnum = '$studentnum' ORDER BY patientID DESC LIMIT 1";
      $result4 = $conn->query($sql4);

      if ($result4 && $result4->num_rows > 0) {
          $rowsdata = $result4->fetch_assoc();
          // Store the fetched data in session variables
          $_SESSION["gender"] = $rowsdata['gender'];
          $_SESSION["studentnum"] = $rowsdata['studentnum'];
          $_SESSION["patientName"] = $rowsdata['patientName'];
          $_SESSION["patientMiddle"] = $rowsdata['patientMiddle'];
          $_SESSION["patientSurname"] = $rowsdata['patientSurname'];
          $_SESSION["yearSection"] = $rowsdata['yearSection'];
          $_SESSION["utype"] = $rowsdata['utype'];

          $_SESSION["updateuserinfo"] = "Patient data updated successfully";
      } else {
          $_SESSION["updateuserinfo"] = "Failed fetching updated patient data.";
      }

      echo "<script>window.history.back();</script>";
      exit;
  } else {
      // Handle SQL error
      $_SESSION["updateuserinfo"] = "Failed updating patient data: " . $conn->error;
      echo "<script>window.history.back();</script>";
      exit;
  }
}



// start update                    |||||||||||||||||||||||||||||||||||||||||

if (isset($_POST['patientref'])) {
  // Sanitize inputs
  $remarks = $conn->real_escape_string($_POST['remarks']);
  $complain = $conn->real_escape_string($_POST['complain']);
  $addinfo = $conn->real_escape_string($_POST['addinfo']);
  $datecoded = $conn->real_escape_string($_POST['datecoded']);
  $timecoded = $conn->real_escape_string($_POST['timecoded']);
  $datetime = $datecoded . ' ' . $timecoded;
  $patientref = $conn->real_escape_string($_POST['patientref']);
  $section = $conn->real_escape_string($_POST['section']);


  $upd_qty = $conn->real_escape_string($_POST['medquantity']);
  $upd_med = $conn->real_escape_string($_POST['medicines']);
  $old_qty = $conn->real_escape_string($_POST['currentquantity']);
  $old_med = $conn->real_escape_string($_POST['currentmed']);
 
  
  $no_med = "NO MED GIVEN";

     // not same medicine and not null

      if($upd_med != $old_med and $upd_med != $no_med and $old_med != $no_med){
    

            $stockvalid = "SELECT * FROM inventory WHERE medicineName = '$upd_med' AND quantity >= $upd_qty";
            $resultstockvalid = $conn->query($stockvalid);

            if ($resultstockvalid->num_rows > 0){

                  $bringback = "UPDATE inventory SET quantity = quantity + $old_qty WHERE medicineName = '$old_med'";
                  $resultbringback = $conn->query($bringback);

                  
                  $subbring = "UPDATE inventory SET quantity = quantity - $upd_qty WHERE medicineName = '$upd_med'";
                  $resultsubbring = $conn->query($subbring);

            }else{
              $_SESSION["updateuserinfo"] = "Insufficient stock for " . $upd_med;
              echo "<script>window.history.back();</script>";
              exit;
            }

      } 


    // same medicine and not null
      if($upd_med == $old_med and $upd_med != $no_med and $old_med != $no_med){
        

            $bringback = "UPDATE inventory SET quantity = quantity + $old_qty WHERE medicineName = '$old_med'";
            $resultbringback = $conn->query($bringback);

            if($resultbringback === TRUE){

                      $stockvalid = "SELECT * FROM inventory WHERE medicineName = '$upd_med' AND quantity >= $upd_qty";
                      $resultstockvalid = $conn->query($stockvalid);
          
                      if ($resultstockvalid->num_rows > 0){
          
          
                        $bringback = "UPDATE inventory SET quantity = quantity - $upd_qty WHERE medicineName = '$upd_med'";
                        $resultbringback = $conn->query($bringback);
                
                      }else{

                        
                        $return = "UPDATE inventory SET quantity = quantity - $old_qty WHERE medicineName = '$old_med'";
                        $resultreturn = $conn->query($return);

                        $_SESSION["updateuserinfo"] = "Insufficient stock for " . $upd_med;
                        echo "<script>window.history.back();</script>";
                        exit;
                      }

            }
      }


      // different and updated is null
      if($upd_med != $old_med and $upd_med == $no_med and $old_med != $no_med){

 

        $bringback = "UPDATE inventory SET quantity = quantity + $old_qty WHERE medicineName = '$old_med'";
        $resultbringback = $conn->query($bringback);


      }


    // different and old is null
      if($upd_med != $old_med and $upd_med != $no_med and $old_med == $no_med){
 

        $stockvalid = "SELECT * FROM inventory WHERE medicineName = '$upd_med' AND quantity >= $upd_qty";
        $resultstockvalid = $conn->query($stockvalid);

        if ($resultstockvalid->num_rows > 0){

          $bringback = "UPDATE inventory SET quantity = quantity - $upd_qty WHERE medicineName = '$upd_med'";
          $resultbringback = $conn->query($bringback);
  

        }else{

          $_SESSION["updateuserinfo"] = "Insufficient stock for " . $upd_med;
          echo "<script>window.history.back();</script>";
          exit;
        }


      }



//for finish updating
      $updaterecord = "UPDATE medical_records SET complain = '$complain', remarks = '$remarks', medicines = '$upd_med', quantity =  $upd_qty, addinfo = '$addinfo', timeIn = '$datetime', yearSection = '$section' WHERE patientID = '$patientref'";

      $resultupdate = $conn->query($updaterecord);
    
      if ($resultupdate === TRUE) {
          $_SESSION['patientyr'] = $_POST['section'];
          $_SESSION["updateuserinfo"] = "Patient record updated successfully.";
      } else {
          $_SESSION['patientyr'] = $_POST['section'];
          $_SESSION["updateuserinfo"] = "Failed to update patient record.";
      }
      header('location: ../users/patientrecord.php');
      exit;



    }











// end update                    |||||||||||||||||||||||||||||||||||||||||





































//for inventory 
if(isset($_GET['archivemed'])) {
    $archivemed = $_GET['archivemed'];
    $sql2 = "update inventory set archive = 'archive' where invID='{$archivemed}'";
    $result2 = $conn->query($sql2);
    
    if($result2){
      $_SESSION["inventorymsg"] = "Item has been successfully archived.";
      echo "<script>window.history.back();</script>";
      exit; 
    }
  }

  if(isset($_GET['unarchivemed'])) {
    $unarchivemed = $_GET['unarchivemed'];
    $sql2 = "update inventory set archive = '' where invID='{$unarchivemed}'";
    $result2 = $conn->query($sql2);
    
    if($result2){
      $_SESSION["inventorymsg"] = "Item has been successfully recovered.";
      echo "<script>window.history.back();</script>";
      exit; 
    }
  }


if(isset($_POST['quantity']) && isset($_POST['add'])){
    $invID = $_POST['invID'];
    $medicineName = $_POST['medicineName'];
    $quantity = $_POST['quantity'];
    $firstname =  $_POST['firstname'] ;
    $lastname =  $_POST['lastname'] ;
    $adminID =  $_POST['adminID'] ;
    $basis =  "Add Quantity";
    $quantity2 = '+'.$quantity;

    $updinvsql = "UPDATE inventory SET quantity = quantity + '{$quantity}', lastUpdate = NOW() WHERE invID='{$invID}'";
    $updresult = $conn->query($updinvsql);

    if($updresult){
        $_SESSION['inventorymsg'] = "<strong>".$medicineName."</strong> stock increased.";

        $sql2 = "INSERT INTO medlogs (adminID, firstname, lastname, timeupd, medname, medquantity,basis) 
                 VALUES ('{$adminID}', '{$firstname}', '{$lastname}', NOW(), '{$medicineName}', '{$quantity2}','{$basis}')";

        $updresult2 = $conn->query($sql2);

        header("location: ../admin/inventory.php");
        exit();
    }
}

if(isset($_POST['addmed'])){
    $medicineName = $_POST['medicineName'];
    $quantity = $_POST['quantity'];
    $firstname =  $_POST['firstname'] ;
    $lastname =  $_POST['lastname'] ;
    $adminID =  $_POST['adminID'] ;
    $basis =  "Add Item";

    $sameUsernameQuery = "SELECT * FROM inventory WHERE medicineName = '$medicineName'";
    $resUsername = $conn->query($sameUsernameQuery);
    
    if ($resUsername->num_rows > 0) {
        $_SESSION['inventorymsg'] = "<div class=\"alert alert-primary\"><strong>Failed!</strong> This medicine is already in table.</div>";
        header("location: ../admin/inventory.php");
        exit();
    } else { 
        $sql = "INSERT INTO inventory (medicineName, quantity, lastUpdate) 
                VALUES ('$medicineName', '$quantity', NOW())";
            
        $result = $conn->query($sql);

        if ($result) {
            $sql2 = "INSERT INTO medlogs (adminID, firstname, lastname, timeupd, medname, medquantity,basis) 
                     VALUES ('{$adminID}', '{$firstname}', '{$lastname}', NOW(), '{$medicineName}', '{$quantity}','{$basis}')";

            $updresult2 = $conn->query($sql2);

            $_SESSION['inventorymsg'] = "<div class=\"alert alert-danger\"><strong>".$medicineName."</strong> added into Inventory.</div>";
            header("location: ../admin/inventory.php");
            exit();
        }
    }
}




if(isset($_POST['submed'])){
    $reason = $_POST['reason'];
    $medicineName = $_POST['medicineName'];
    $quantity = $_POST['quantity'];
    $firstname =  $_POST['firstname'] ;
    $lastname =  $_POST['lastname'] ;
    $adminID =  $_POST['adminID'] ;
    $invID =  $_POST['invID'] ;

    $quantity2 = '-'.$quantity;

    $updinvsql = "UPDATE inventory SET quantity = quantity - '{$quantity}', lastUpdate = NOW() WHERE invID='{$invID}'";
    $updresult = $conn->query($updinvsql);

    if($updresult){
        $_SESSION['inventorymsg'] = "<strong>".$medicineName."</strong> stock decreased.";

        $sql2 = "INSERT INTO medlogs (adminID, firstname, lastname, timeupd, medname, medquantity, basis) 
                 VALUES ('{$adminID}', '{$firstname}', '{$lastname}', NOW(), '{$medicineName}', '{$quantity2}','{$reason}')";

        $updresult2 = $conn->query($sql2);

        header("location: ../admin/inventory.php");
        exit();
    }
}
?>
