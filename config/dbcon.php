<?php


if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    session_start();
    $Admin = isset($_SESSION['Admin']) ? $_SESSION['Admin'] : false;
    $activeOn = isset($_SESSION['activeOn']) ? $_SESSION['activeOn'] : false;

    if (!$Admin || !$activeOn) {

        session_destroy();
        header("location: ../index.php");
        exit; 
    }
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Clinic";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("not connected" . $conn->connect_error);
}
?>
