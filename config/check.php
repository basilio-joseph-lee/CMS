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

$studentNum = $_GET['studentnum'];
$sql = "SELECT * FROM medical_records WHERE studentnum = '{$studentNum}'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "exists";
} else {
    echo "not_exists";
}
?>