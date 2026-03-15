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
// restriction

date_default_timezone_set('Asia/Manila');

 
$searchQuery = isset($_GET['query']) ? $_GET['query'] : '';

if ($searchQuery) {
    $searchQuery = $conn->real_escape_string($searchQuery);
    
    $sql = "SELECT * FROM student_info 
    WHERE (student_firstname LIKE '%$searchQuery%' OR student_lastname LIKE '%$searchQuery%') 
    OR CONCAT(student_firstname, ' ', student_lastname) LIKE '%$searchQuery%' 
    OR student_number LIKE '%$searchQuery%' 
    OR student_course LIKE '%$searchQuery%'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Output each result in a table row
            echo '<tr  style="font-size:12px;">
                    <td>' . htmlspecialchars($row["student_number"]) . '</td>
                    <td>' . htmlspecialchars($row["student_firstname"]) . '</td>
                    <td>' . htmlspecialchars($row["student_lastname"]) . '</td>
                    <td>    <button class="select-btn btn btn-success" style="font-size:10px;" 
                              data-number="' . htmlspecialchars($row["student_number"]) . '" 
                              data-firstname="' . htmlspecialchars($row["student_firstname"]) . '" 
                              data-lastname="' . htmlspecialchars($row["student_lastname"]) . '">
                              Select
                      </button></td>
                  </tr>';
        }
    } else {
        echo '<tr><td colspan="5" class="text-center">No Results</td></tr>';
    }
}

$conn->close();
?>
