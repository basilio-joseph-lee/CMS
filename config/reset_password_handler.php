<?php 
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
require '../path/PHPMailer/src/PHPMailer.php';
require '../path/PHPMailer/src/SMTP.php';
require '../path/PHPMailer/src/Exception.php';
include '../config/dbcon.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

 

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

$email = $_POST['email'];

 
$sql = "SELECT username FROM users";
$result = $conn->query($sql);

if ($result === false) {
  
    die("Database query failed: " . $conn->error);
}

$userFound = false;

while ($rows = $result->fetch_assoc()) {
    $db_username = decryptData($rows['username']);
    
    if ($email === $db_username) {
        $userFound = true;
        break;
    }
}

if ($userFound != true) {
  $_SESSION['passwordreset'] = '<b class="mb-3">Email address not found.</b><br> Please try again.</p>';
  header("location: ../index.php");
  exit;  
} 

 

 
 


$token = bin2hex(random_bytes(32));
$otp = rand(100000, 999999);

$sql = "INSERT INTO password_reset1 (email, token, otp) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $email, $token, $otp );
$stmt->execute();
$stmt->close();

// SMTP configuration
$mail = new PHPMailer(true); 
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';  
$mail->Port = 587; 
$mail->SMTPSecure = 'tls'; 
$mail->SMTPAuth = true;
$mail->Username = 'clinicmanagementsystem0@gmail.com'; 
$mail->Password = 'gxlp xlad zuah jgqf'; 

// Email configuration
$mail->setFrom('aron.sebastian@gmail.com', 'CMS ADMIN'); 
$mail->addAddress($email); 
$mail->Subject = 'Password Reset'; 
$mail->Body = "Here's your OTP $otp To reset your password, click the following link: http://localhost/CMS/otp_verification.php?token=$token"; 

// Send email

try {
    $mail->send();
    $_SESSION['passwordreset'] = "<b class='mb-3'>Instruction sent successfully! </b><br>You can now check your email to reset your password.</p>";
    header("location: ../index.php");

} catch (Exception $e) {
     $_SESSION['passwordreset'] = "<b class='mb-3'>Process Failed: </b><br>
 
     Plsss check your internet connection or your antivirus settings, thank you !!!";
     header("location: ../index.php");
}
?>
</body>
</html>












 