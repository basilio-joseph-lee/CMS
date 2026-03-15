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

  

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Update</title>
    <link rel="stylesheet" type="text/css" href="../plugins/index.css">
</head>
<body>

<?php
 
include '../plugins/bootstrap.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if token, email, password, and confirm_password are provided
    if (!isset($_POST['token']) || !isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        die('Invalid request');
    }

   

    $token = $_POST['token'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
 
    if ($password !== $confirm_password) {
        echo '<script>alert("Passwords do not match");</script>';
    }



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

    
$sql = "SELECT userID, username FROM users";
$result = $conn->query($sql);

 

while ($rows = $result->fetch_assoc()) {
    $db_username = decryptData($rows['username']);
    
    if ($email === $db_username) {
        $userID = $rows['userID'];
        $userpassword = encryptData($_POST['password']);
        
        $sqlUpdate = "UPDATE users SET password = ? WHERE userID = ?";
        $stmt = $conn->prepare($sqlUpdate);
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("si", $userpassword, $userID);
        if ($stmt->execute() === false) {
            die("Execute failed: " . $stmt->error);
        }

       
        $userFound = true;
        break; 
    }
}








 
    if ($stmt->affected_rows > 0) {
        $_SESSION['passwordreset'] = "<b class='mb-3'>Password updated successfully!</b><br>You can now log in with your new password.</p>";
        header("Location: ../index.php");
    } else {
        $_SESSION['passwordreset'] = "<b class='mb-3'>Failed to update password!</b><br> Please try again later.</p>";
        header("Location: ../index.php");
    }
    

    
    $stmt->close();
    $conn->close();
} else {
    header("Location: ../index.php");
    exit;
}
?>

<!-- Other HTML content goes here -->

</body>
</html>
