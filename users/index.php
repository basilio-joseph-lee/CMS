<?php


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

?>