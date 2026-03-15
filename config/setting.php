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


if (isset($_POST['update'])) {
  date_default_timezone_set('Asia/Manila');
  
  $currentTime = time();
  $newTime = $currentTime + 5;
  $_SESSION['delay'] = $newTime;
   
  $userID = $_POST['userID'];

  $firstname = $_POST['firstname'];
  $lastname = $_POST['lastname'];
  $mi = $_POST['mi'];
  $position = $_POST['position'];
  $age = $_POST['age'];
  $birthday = $_POST['birthday'];
  $gender = $_POST['gender'];
  $address = $_POST['address'];
  $username = $_POST['username'];
  $password = $_POST['password'];
 

  $avatar = $_FILES['avatar'];
  $avatarName = $avatar['name'];
  $avatarTmpName = $avatar['tmp_name'];
  $avatarError = $avatar['error'];
  
 
  $avatarDestination = '../image/' . $avatarName;
  move_uploaded_file($avatarTmpName, $avatarDestination);
  


      $sameUsernameQuery = "SELECT * FROM users where userID != '{$userID}'";
      $resUsername = $conn->query($sameUsernameQuery);
      
      while($rows = $resUsername->fetch_assoc()){
      
        $sameusername = decryptData($rows['username']);
        if ($sameusername == $username) {
          $sameactive = true;
          break;
        }
      }


      if ($sameactive == true) {




        $_SESSION['staffmsg'] = "<div class=\"alert alert-danger\"><strong>Error!</strong> This email is unavailable.</div>";
    
        header("location: ../admin/staff.php");
        exit();
    }else{

      $username = encryptData($_POST['username']);
      $password = encryptData($_POST['password']);


  $sql = "UPDATE users SET 
            username = '$username', 
            password = '$password', 
            firstname = '$firstname', 
            lastname = '$lastname', 
            mi = '$mi', 
            position = '$position', 
            age = '$age', 
            birthday = '$birthday', 
            gender = '$gender', 
            address = '$address'";
            
  if ($avatarError === 0) {
      $sql .= ", avatar = '$avatarName'";
  }
  
  $sql .= " WHERE userID = '$userID'";
  
  $result = $conn->query($sql);
  
  if ($result === TRUE) {
      $_SESSION['staffmsg'] = "<div class=\"alert alert-primary\"><strong>$firstname $lastname</strong> updated successfully.</div>";
      header("location: ../admin/staff.php");
      exit();
  } else {
      $_SESSION['staffmsg'] = "<div class=\"alert alert-danger\"><strong>Error!</strong> Failed to update user.</div>";
      header("location: ../admin/staff.php");
      exit();
  }
}
}




if(isset($_GET['updatenotif'])) {
  $updatenotif = $_GET['updatenotif'];
  $sql2 = "update notification set status = 'read' where notifID='{$updatenotif}'";
  $result2 = $conn->query($sql2);
  
  if($result2){
    $_SESSION["archiveyes"] = TRUE;
    echo "<script>window.history.back();</script>";
    exit; 
  }
}

if(isset($_GET['archiveall'])) {
  $archiveall = $_GET['archiveall'];
  $sql2 = "update notification set status = 'read'";
  $result2 = $conn->query($sql2);
  
  if($result2){
    $_SESSION["archiveyes"] = TRUE;
    echo "<script>window.history.back();</script>";
    exit; 
  }
}



  
   if(isset($_GET['disabled'])) {
    $disabled = $_GET['disabled'];
    $sql2 = "update users set status = 'inactive' where userID='{$disabled}'";
    $result2 = $conn->query($sql2);
    
    if($result2){
      $_SESSION['staffmsg'] =  "<div class=\"alert alert-primary\"><strong>Archive</strong> successful.</div>";
      header("location: ../admin/staff.php");
    }

   }


  if(isset($_GET['able'])) {
    $able = $_GET['able'];
	
    $sql3 = "update users set status = 'active' where userID='{$able}'";
    $result3 = $conn->query($sql3);
    if($result3){
      $_SESSION['staffmsg'] =  "<div class=\"alert alert-primary\"><strong>Retrieve</strong> successful.</div>";
      header("location: ../admin/staff.php");
    }

    
  }


	

  if(isset($_POST['insert'])){
    
   
 
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $mi = $_POST['mi']; 
    $position = $_POST['position'];
    $age = $_POST['age'];
    $birthday = $_POST['birthday'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    
   
     

$sameUsernameQuery = "SELECT * FROM users";
$resUsername = $conn->query($sameUsernameQuery);

while($rows = $resUsername->fetch_assoc()){

  $sameusername = decryptData($rows['username']);
  if ($sameusername == $username) {
    $sameactive = true;
    break;
  }
}


if ($sameactive == true) {




    $_SESSION['staffmsg'] = "<div class=\"alert alert-danger\"><strong>Error!</strong> This email is unavailable.</div>";

    header("location: ../admin/staff.php");
    exit();
} else {
    

  $username = encryptData($_POST['username']);
  $password = encryptData($_POST['password']);

 
      $sql = "INSERT INTO users (username, password, firstname, lastname, mi, position, age,  birthday, gender, address, status) VALUES ('$username', '$password', '$firstname', '$lastname', '$mi', '$position', '$age', '$birthday', '$gender', '$address','active')";
        
        $result = $conn->query($sql);

        if ($result) {
          $_SESSION['staffmsg'] =  "<div class=\"alert alert-primary\"><strong> $firstname  $lastname </strong> registered successfully.</div>";
          header("location: ../admin/admin.php");
                header("location: ../admin/staff.php");
            exit();
        
    }
}
  }

	
	
?>