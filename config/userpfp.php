<?php
session_start(); // Start the session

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





if(isset($_POST['adminupdate'])){
  date_default_timezone_set('Asia/Manila');

    $currentTime = time();
    $newTime = $currentTime + 5;
    $_SESSION['delay'] = $newTime;

  $userID  = $_POST['userID'];
  $username  = $_POST['username'];
  $firstname  = $_POST['firstname'];
  $lastname  = $_POST['lastname'];
  $age  = $_POST['age'];
  $birthday  = $_POST['birthday'];
  $address  = $_POST['address'];
  $mi  = $_POST['mi'];
  $gender  = $_POST['gender'];
  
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
    $_SESSION['adminuimsg'] = "<div class=\"alert alert-danger\"><strong>Error!</strong> This email is unavailable.</div>";

    header("location: ../admin/user.php");
    exit();

 
   
}else{

  $username = encryptData($_POST['username']);

  $sql = "update users 
        set username='{$username}', firstname='{$firstname}', 
        lastname='{$lastname}', mi='{$mi}', age='{$age}', 
        gender='{$gender}' , birthday='{$birthday}' , address='{$address}' where userID='{$userID}' ";



$result = $conn->query($sql);

if($result=TRUE){
  $_SESSION['adminuimsg'] =  "<div class=\"alert alert-primary\"><strong> $firstname  $lastname </strong> updated successfully.</div>";
  header("location: ../admin/user.php");
}
}

}  




if(isset($_POST['adminsave'])) {
  date_default_timezone_set('Asia/Manila');

  $currentTime = time();
  $newTime = $currentTime + 5;
  $_SESSION['delay'] = $newTime;

  $avatar = $_FILES['avatar']['name'];
  $target_dir = "../image/";
  $target_file = $target_dir . basename($_FILES["avatar"]["name"]);
  move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file);


  $check_sql = "SELECT * FROM users WHERE userID = ?";
  $check_stmt = $conn->prepare($check_sql);
  $check_stmt->bind_param("s", $_POST['userID']);
  $check_stmt->execute();
  $result = $check_stmt->get_result();
  $row = $result->fetch_assoc();

  if ($row) {

      $update_sql = "UPDATE users SET avatar = ? WHERE userID = ?";
      $update_stmt = $conn->prepare($update_sql);
      $update_stmt->bind_param("ss", $avatar, $_POST['userID']);

      if ($update_stmt->execute()) {
          $_SESSION['adminuimsg'] = "Avatar updated successfully";
          header("location: ../admin/user.php");
          exit();
      } else {
        header("location: ../admin/user.php");
        $_SESSION['adminuimsg'] = "Error: " . $update_sql . "<br>" . $conn->error;
      }

      $update_stmt->close();
  } else {
    header("location: ../admin/user.php");
      $_SESSION['adminuimsg'] = "User with userID ".$_POST['userID']." does not exist.";
  }

  $check_stmt->close();
}


if(isset($_POST['adminchangepassword'])) {

  date_default_timezone_set('Asia/Manila');

  $currentTime = time();
  $newTime = $currentTime + 5;
  $_SESSION['delay'] = $newTime;
  $userID = $_POST['userID'];
  $password = $_POST['password'];
  $current = $_POST['current'];
  $newPassword = $_POST['newPassword'];
  $confirmPassword = $_POST['confirmPassword'];


  $sameUsernameQuery = "SELECT * FROM users where userID = '{$userID}'";
  $resUsername = $conn->query($sameUsernameQuery);
  
  while($rows = $resUsername->fetch_assoc()){
  
    $passwordquery = decryptData($rows['password']);
    if ($passwordquery == $current) {
      $sameactive = true;
      break;
    }
  }


  if ($sameactive == true) {

      if ($newPassword === $confirmPassword) {

          $newPasswords = encryptData($_POST['newPassword']);
          $update_sql = "UPDATE users SET password = ? WHERE userID = ?";
          $update_stmt = $conn->prepare($update_sql);
          $update_stmt->bind_param("ss", $newPasswords, $userID);

          if ($update_stmt->execute()) {
              $_SESSION['adminuimsg'] = "Password updated successfully";
              header("location: ../admin/user.php");
              exit();
          } else {
            $_SESSION['adminuimsg'] = "Error: " . $update_sql . "<br>" . $conn->error;
            header("location: ../admin/user.php");
          }

          $update_stmt->close();
      } else {
        header("location: ../admin/user.php");
        $_SESSION['adminuimsg'] = "New password and confirm password do not match.";
      }
  } else {
    header("location: ../admin/user.php");
    $_SESSION['adminuimsg'] = "Current password is incorrect.";
  }

  $check_stmt->close();
}




if(isset($_POST['save'])) {
    $avatar = $_FILES['avatar']['name'];
    $target_dir = "../image/";
    $target_file = $target_dir . basename($_FILES["avatar"]["name"]);
    move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file);

    $check_sql = "SELECT * FROM users WHERE userID = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $_POST['userID']);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $update_sql = "UPDATE users SET avatar = ? WHERE userID = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ss", $avatar, $_POST['userID']);

        if ($update_stmt->execute()) {
            $_SESSION['useruimsg'] = "Avatar updated successfully";
            header("location: ../users/userstaff.php");
            exit();
        } else {
          $_SESSION['useruimsg'] = "Error: " . $update_sql . "<br>" . $conn->error;
          header("location: ../users/userstaff.php");
        }

        $update_stmt->close();
    } else {
        header("location: ../users/userstaff.php");
        $_SESSION['useruimsg'] = "User with userID ".$_POST['userID']." does not exist.";
    }

    $check_stmt->close();
}



if(isset($_POST['update'])){
  date_default_timezone_set('Asia/Manila');

    $currentTime = time();
    $newTime = $currentTime + 5;
    $_SESSION['delay'] = $newTime;

  $userID  = $_POST['userID'];
  $username  = $_POST['username'];
  $firstname  = $_POST['firstname'];
  $lastname  = $_POST['lastname'];
  $age  = $_POST['age'];
  $birthday  = $_POST['birthday'];
  $address  = $_POST['address'];
  $mi  = $_POST['mi'];
  $gender  = $_POST['gender'];
  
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

    $_SESSION['useruimsg'] = "<div class=\"alert alert-danger\"><strong>Error!</strong> This email is unavailable.</div>";

    header("location: ../users/userstaff.php");
    exit();
}else{
  $username = encryptData($_POST['username']);
$sql = "update users 
        set username='{$username}',  firstname='{$firstname}', 
        lastname='{$lastname}', mi='{$mi}', age='{$age}', 
        gender='{$gender}' , birthday='{$birthday}' , address='{$address}' where userID='{$userID}' ";



$result = $conn->query($sql);

if($result=TRUE){
  $_SESSION['useruimsg'] =  "<div class=\"alert alert-primary\"><strong> $firstname  $lastname </strong> updated successfully.</div>";
  header("location: ../users/userstaff.php");
}
}

}  



if(isset($_POST['changepassword'])) {
  $userID = $_POST['userID'];
  $password = $_POST['password'];
  $current = $_POST['current'];
  $newPassword = $_POST['newPassword'];
  $confirmPassword = $_POST['confirmPassword'];


  $sameUsernameQuery = "SELECT * FROM users where userID = '{$userID}'";
  $resUsername = $conn->query($sameUsernameQuery);
  
  while($rows = $resUsername->fetch_assoc()){
  
    $passwordquery = decryptData($rows['password']);
    if ($passwordquery == $current) {
      $sameactive = true;
      break;
    }
  }


  if ($sameactive == true) {

      if ($newPassword === $confirmPassword) {
          $newPasswords = encryptData($_POST['newPassword']);
          $update_sql = "UPDATE users SET password = ? WHERE userID = ?";
          $update_stmt = $conn->prepare($update_sql);
          $update_stmt->bind_param("ss", $newPasswords, $userID);

          if ($update_stmt->execute()) {
              $_SESSION['useruimsg'] = "Password updated successfully";
              header("location: ../users/userstaff.php");
              exit();
          } else {
            $_SESSION['useruimsg'] = "Error: " . $update_sql . "<br>" . $conn->error;
            header("location: ../users/userstaff.php");
          }

          $update_stmt->close();
      } else {
        header("location: ../users/userstaff.php");
        $_SESSION['useruimsg'] = "New password and confirm password do not match.";
      }
  } else {
    header("location: ../users/userstaff.php");
    $_SESSION['useruimsg'] = "Current password is incorrect.";
  }

  $check_stmt->close();
}


$conn->close();




?>