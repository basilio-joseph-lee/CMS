<?php
include '../config/dbcon.php';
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
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="icon" type="image/png" sizes="32x32" href="../image/final.jpg">
  <link rel="icon" type="image/png" sizes="16x16" href="../image/final.jpg">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CMS</title>
</head>
<body>
  

<datalist id="section">
  <option value="BSCE-1">
  <option value="BSCE-2">
  <option value="BSCE-3">
  <option value="BSCE-4">
  <option value="BSCPE-1">
  <option value="BSCPE-2">
  <option value="BSCPE-3">
  <option value="BSCPE-4">
  <option value="ACT-1">
  <option value="ACT-2">
  <option value="ACT-3">
  <option value="BSCS-1">
  <option value="BSCS-2">
  <option value="BSCS-3">
  <option value="BSCS-4">
  <option value="BSIT-I">
  <option value="BSIT-2">
  <option value="BSIT-3">
  <option value="BSIT-4">
  <option value="BLIS-4">
  <option value="BEED-1">
  <option value="BEED-2">
  <option value="BEED-3">
  <option value="BEED-4">
  <option value="BSE-ENGLISH-1">
  <option value="BSE-ENGLISH-2">
  <option value="BSE-ENGLISH-3">
  <option value="BSE-ENGLISH-4">
  <option value="BSE-FILIPINO-1">
  <option value="BSE-FILIPINO-2">
  <option value="BSE-FILIPINO-3">
  <option value="BSE-FILIPINO-4">
  <option value="BSE-MATH-1">
  <option value="BSE-MATH-2">
  <option value="BSE-MATH-3">
  <option value="BSE-MATH-4">
  <option value="BSE-SCIENCE-1">
  <option value="BSE-SCIENCE-2">
  <option value="BSE-SCIENCE-3">
  <option value="BSE-SCIENCE-4">
  <option value="DEVCOM-1">
  <option value="DEVCOM-2">
  <option value="DEVCOM-3">
  <option value="DEVCOM-4">
  <option value="PSYCH-1">
  <option value="PSYCH-2">
  <option value="PSYCH-3">
  <option value="PSYCH-4">
  <option value="BSCRIM-1">
  <option value="BSCRIM-2">
  <option value="BSCRIM-3">
  <option value="BSCRIM-4">
  <option value="BSA-1">
  <option value="BSA-2">
  <option value="BSA-3">
  <option value="BSA-4">
  <option value="BSBA-FM-1">
  <option value="BSBA-FM-2">
  <option value="BSBA-FM-3">
  <option value="BSBA-FM-4">
  <option value="BSBA-MM-1">
  <option value="BSBA-MM-2">
  <option value="BSBA-MM-3">
  <option value="BSBA-MM-4">
  <option value="BSHM-1">
  <option value="BSHM-2">
  <option value="BSHM-3">
  <option value="BSHM-4">
  <option value="Gr. 11 - St. Josaphat">
  <option value="Gr. 11 - St. Lucy of Syracuse">
  <option value="Gr. 11 - St. Margareth">
  <option value="Gr. 11 - St. Vincent de Paul">
  <option value="Gr. 11 - St. Albert the Great">
  <option value="Gr. 11 - Camillus de Lellis">
  <option value="Gr. 11 - St. Benedict">
  <option value="Gr. 11 - St. Luke">
  <option value="Gr. 11 - St. Ferdinand">
  <option value="Gr. 11 - St. Patrick">
  <option value="Gr. 11 - St. Pedro Calungsod">
  <option value="Gr. 11 - Yves">
  <option value="Gr. 11 - St. Sophia">
  <option value="Gr. 11 - St. Gregory the Great">
  <option value="Gr. 11 - St. Ephrem">
  <option value="Gr. 11 - St. Ireneus">
  <option value="Gr. 11 - St. Ephrembow">
  <option value="Gr. 11 - St. Veronica">
  <option value="Gr. 12 - St. John Bosco">
  <option value="Gr. 12 - St. Lawrence">
  <option value="Gr. 12 - St. Louis IX">
  <option value="Gr. 12 - St. Maximillian">
  <option value="Gr. 12 - St. Foillan">
  <option value="Gr. 12 - St. Agatha">
  <option value="Gr. 12 - St. Blaise">
  <option value="Gr. 12 - St. Alphonsus">
  <option value="Gr. 12 - St. Dominic">
  <option value="Gr. 12 - St. Hubert">
  <option value="Gr. 12 - Lorenzo Ruiz">
  <option value="Gr. 12 - St. Christopher">
  <option value="Gr. 12 - St. Sebastian">
  <option value="Gr. 12 - St. Anselm">
  <option value="Gr. 12 - St. Hillary">
  <option value="Gr. 12 - St. Claire">
  <option value="Gr. 12 - St. Martha">
  <option value="Gr. 12 - St. Isidore of Seville">
  
  <option value="K1 - St. Augustine">
  <option value="K2 - St. Monica">
  <option value="K2 - St. Lorenzo Ruiz">
  <option value="Gr. 1 - Mary Help of Christians">
  <option value="Gr. 1 - St. Joseph">
  <option value="Gr. 2 - St. Lucy">
  <option value="Gr. 3 - St. Bartholomew">
  <option value="Gr. 3 - St. Catherine of Alexandria">
  <option value="Gr. 4 - St. Isidore">
  <option value="Gr. 5 - St. Peter">
  <option value="Gr. 6 - St. Anne">
  <option value="Gr. 7 - Jeremiah">
  <option value="Gr. 7 - Jonah">
  <option value="Gr. 7 - Malachi">
  <option value="Gr. 7 - Zechariah">
  <option value="Gr. 8 - Abraham">
  <option value="Gr. 8 - David">
  <option value="Gr. 8 - Isaiah">
  <option value="Gr. 8 - Moses">
  <option value="Gr. 9 - Romans">
  <option value="Gr. 9 - Galatians">
  <option value="Gr. 9 - Ephesians">
  <option value="Gr. 9 - Colossians">
  <option value="Gr. 10 - St. Michael">
  <option value="Gr. 10 - St. Uriel">
  <option value="Gr. 10 - St. Raphael">
  <option value="Gr. 10 - St. Gabriel">
    
  <?php
 
// List of yearSection values from the datalist
$datalistOptions = [
  'BSCE-1', 'BSCE-2', 'BSCE-3', 'BSCE-4',
  'BSCPE-1', 'BSCPE-2', 'BSCPE-3', 'BSCPE-4',
  'ACT-1', 'ACT-2', 'ACT-3',
  'BSCS-1', 'BSCS-2', 'BSCS-3', 'BSCS-4',
  'BSIT-1', 'BSIT-2', 'BSIT-3', 'BSIT-4',
  'BLIS-4',
  'BEED-1', 'BEED-2', 'BEED-3', 'BEED-4',
  'BSE-ENGLISH-1', 'BSE-ENGLISH-2', 'BSE-ENGLISH-3', 'BSE-ENGLISH-4',
  'BSE-FILIPINO-1', 'BSE-FILIPINO-2', 'BSE-FILIPINO-3', 'BSE-FILIPINO-4',
  'BSE-MATH-1', 'BSE-MATH-2', 'BSE-MATH-3', 'BSE-MATH-4',
  'BSE-SCIENCE-1', 'BSE-SCIENCE-2', 'BSE-SCIENCE-3', 'BSE-SCIENCE-4',
  'DEVCOM-1', 'DEVCOM-2', 'DEVCOM-3', 'DEVCOM-4',
  'PSYCH-1', 'PSYCH-2', 'PSYCH-3', 'PSYCH-4',
  'BSCRIM-1', 'BSCRIM-2', 'BSCRIM-3', 'BSCRIM-4',
  'BSA-1', 'BSA-2', 'BSA-3', 'BSA-4',
  'BSBA-FM-1', 'BSBA-FM-2', 'BSBA-FM-3', 'BSBA-FM-4',
  'BSBA-MM-1', 'BSBA-MM-2', 'BSBA-MM-3', 'BSBA-MM-4',
  'BSHM-1', 'BSHM-2', 'BSHM-3', 'BSHM-4',
  'Gr. 11 - St. Josaphat', 'Gr. 11 - St. Lucy of Syracuse', 'Gr. 11 - St. Margareth', 'Gr. 11 - St. Vincent de Paul', 
  'Gr. 11 - St. Albert the Great', 'Gr. 11 - Camillus de Lellis', 'Gr. 11 - St. Benedict', 'Gr. 11 - St. Luke', 
  'Gr. 11 - St. Ferdinand', 'Gr. 11 - St. Patrick', 'Gr. 11 - St. Pedro Calungsod', 'Gr. 11 - Yves', 
  'Gr. 11 - St. Sophia', 'Gr. 11 - St. Gregory the Great', 'Gr. 11 - St. Ephrem', 'Gr. 11 - St. Ireneus', 
  'Gr. 11 - St. Ephrembow', 'Gr. 11 - St. Veronica', 
  'Gr. 12 - St. John Bosco', 'Gr. 12 - St. Lawrence', 'Gr. 12 - St. Louis IX', 'Gr. 12 - St. Maximillian', 
  'Gr. 12 - St. Foillan', 'Gr. 12 - St. Agatha', 'Gr. 12 - St. Blaise', 'Gr. 12 - St. Alphonsus', 
  'Gr. 12 - St. Dominic', 'Gr. 12 - St. Hubert', 'Gr. 12 - Lorenzo Ruiz', 'Gr. 12 - St. Christopher', 
  'Gr. 12 - St. Sebastian', 'Gr. 12 - St. Anselm', 'Gr. 12 - St. Hillary', 'Gr. 12 - St. Claire', 
  'Gr. 12 - St. Martha', 'Gr. 12 - St. Isidore of Seville',
  'K1 - St. Augustine', 'K2 - St. Monica', 'K2 - St. Lorenzo Ruiz',
  'Gr. 1 - Mary Help of Christians', 'Gr. 1 - St. Joseph',
  'Gr. 2 - St. Lucy',
  'Gr. 3 - St. Bartholomew', 'Gr. 3 - St. Catherine of Alexandria',
  'Gr. 4 - St. Isidore',
  'Gr. 5 - St. Peter',
  'Gr. 6 - St. Anne',
  'Gr. 7 - Jeremiah', 'Gr. 7 - Jonah', 'Gr. 7 - Malachi', 'Gr. 7 - Zechariah',
  'Gr. 8 - Abraham', 'Gr. 8 - David', 'Gr. 8 - Isaiah', 'Gr. 8 - Moses',
  'Gr. 9 - Romans', 'Gr. 9 - Galatians', 'Gr. 9 - Ephesians', 'Gr. 9 - Colossians',
  'Gr. 10 - St. Michael', 'Gr. 10 - St. Uriel', 'Gr. 10 - St. Raphael', 'Gr. 10 - St. Gabriel'
];

$optionsString = implode("', '", $datalistOptions);

$sql2 = "SELECT DISTINCT yearSection FROM medical_records WHERE yearSection NOT IN ('$optionsString')";

$result2 = $conn->query($sql2);

if ($result2->num_rows > 0) {
    while ($row2 = $result2->fetch_assoc()) {
        $yearSection = htmlspecialchars($row2["yearSection"]);  
        echo '<option value="' . $yearSection . '"></option>';
    }
}  
?>



</datalist>



<datalist id="medications">
<option value="NO MED GIVEN"> </option>
            <?php
            $sql = "SELECT * FROM inventory where quantity > 0 and archive != 'archive'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $medicineName = htmlspecialchars($row["medicineName"]);
                    $quantity = $row["quantity"];
                    echo '<option value="' . $medicineName . '"> stock : ' . $quantity . '</option>';
                }
            } else {
                echo '<option value="Inventory Empty" disabled>No items available</option>';
            }
            ?>
        </datalist>



<datalist id="health_conditions">
  <option value="Fever">
  <option value="Flu">
  <option value="Headache">
  <option value="Eye Irritation">
  <option value="Nose Bleeding">
  <option value="Cough & Colds">
  <option value="Sore throat">
  <option value="Dysuria">
  <option value="Difficulty Swallowing">
  <option value="Difficulty of Breathing/SOB">
  <option value="Asthma">
  <option value="Epigastric Pain">
  <option value="Hypogastric Pain">
  <option value="Dysmenorrhea">
  <option value="LBM">
  <option value="Stomachache / Abdominal">
  <option value="Vomiting">
  <option value="Allergy Rashes">
  <option value="Body Pain / Body Weakness">
  <option value="Dizziness">
  <option value="Flank Pain">
  <option value="Toothache / Bleeding gums">
  <option value="Physiologic Disorder (Wound)">
  <option value="Physiologic Disorder (Bruise)">
  <option value="Physiologic Disorder (Sprain)">
  <option value="Physiologic Disorder (Skin)">
</datalist>
</body>
</html>