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

$_SESSION['queryitem'] = TRUE;
date_default_timezone_set('Asia/Manila');
    
// Query to get the latest record for each student and count of all records
$sql = "SELECT subquery.*, record_count 
        FROM (
            SELECT *,
                   ROW_NUMBER() OVER (PARTITION BY studentnum ORDER BY timeIn DESC) AS row_num
            FROM medical_records
            WHERE archive != 'yes'
        ) AS subquery
        JOIN (
            SELECT studentnum, COUNT(*) as record_count
            FROM medical_records 
            WHERE archive != 'yes'
            GROUP BY studentnum
        ) AS counts ON subquery.studentnum = counts.studentnum
        WHERE row_num = 1 
        ORDER BY timeIn DESC;";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $patientName = $row["patientName"];
        $patientMiddle = $row["patientMiddle"];
        $patientSurname = $row["patientSurname"];
        $patient = $patientName . ' ' . $patientMiddle . ' ' . $patientSurname;

        $studentnum = $row["studentnum"];
        $gender = $row["gender"];
        $timeIn = $row["timeIn"];
        $utype = $row["utype"];
        $yearSection = $row["yearSection"];
        $recordCount = $row["record_count"];
        $dateTime = new DateTime($timeIn);
        $timestamp = $dateTime->format('F j, Y ');

        // Output the list item
        echo '
        <a href="../config/search.php?studentnum=' . $studentnum . '&patientName=' . $patientName . '&patientMiddle=' . $patientMiddle . '&patientSurname=' . $patientSurname . '&yearSection=' . $yearSection . '&gender=' . $gender . '&utype=' . $utype . '" class="nav-link">
            <ul class="list-group  list-group-horizontal my-1" style="font-size:12px;width:100%;">
                <li class="list-group-item d-flex  p-0 m-0" style="width:100%; background-color:white; color:#004445;">
                    <div class="border-0 fw-bold p-2 m-0" style="width:100%; background-color:#e5fcc2; color:#004445;">' . $patient . '</div>
                    <div class="border-0 fw-bold p-2 m-0" style="width:30%; background-color:#fff59d; color:#004445;">' . $row["yearSection"] . '</div>
                    <div class="border-0 fw-bold p-2 m-0" style="width:20%; background-color:#e5fcc2; color:#004445;">' . $studentnum . '</div>
                    <div class="border-0 fw-bold p-2 m-0" style="width:250px; background-color:#fff59d; color:#004445;">' . $timestamp . '</div>
                    <div class="border-0 fw-bold p-2 m-0" style="width:250px; background-color:#f2f4fb; color:#004445;">Records: <span class="badge bg-dark">' . $recordCount . '</span></div>
                </li>
            </ul>
        </a>';
    }
} else {
    // If no records are found
    echo '
    <div class="list-group-item border-0 fw-bold text-center p-2 m-0" style="width:100%; background-color:#e5fcc2; color:#004445;">No Data</div>';
}

?>
