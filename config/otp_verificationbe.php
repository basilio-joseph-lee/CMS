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



if(isset ($_POST['email']) && isset ($_POST['otp'])){

$token = $_POST['token'];
$email = $_POST['email'];
$submittedOtp = $_POST['otp'];

$sql = "SELECT * FROM password_reset1 WHERE email = ? ORDER BY id DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($submittedOtp == $row['otp']) {
        $_SESSION['token'] = $token;
        $_SESSION['otpcorrect'] = TRUE;
        header('Location: ../reset_password.php');
    } else {
        $_SESSION['token'] = $token;
        header('Location: ../otp_verification.php');
        $_SESSION['incorrect'] = 'Incorrect OTP.';
    }
} else {
    $_SESSION['token'] = $token;
    header('Location: ../otp_verification.php');
    $_SESSION['incorrect'] = 'No OTP found for this email.';
}
}
?>