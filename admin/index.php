<?php 
//  Author : John Carlo Victoria Dizon BSIT2B SY 2023/2-24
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