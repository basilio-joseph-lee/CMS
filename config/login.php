<?php
include "dbcon.php";
session_start();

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

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users";
$result = $conn->query($sql);

$userFound = false;

if ($result->num_rows > 0) {
    while ($rows = $result->fetch_assoc()) {
        $db_username = decryptData($rows['username']);
        $db_password = decryptData($rows['password']);
        
        if ($username === $db_username && $password === $db_password) {
            $userFound = true;
            $userID = $rows['userID'];

            $sql_insert = "INSERT INTO logs (userID, timeIn) VALUES (?, NOW())";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("i", $userID);
            $stmt_insert->execute();
            $logID = $stmt_insert->insert_id;

            $_SESSION['activeOn'] = true;
            $_SESSION['logID'] = $logID;
            $_SESSION['firstname'] = $rows['firstname'];
            $_SESSION['lastname'] = $rows['lastname'];
            $_SESSION['userID'] = $rows['userID'];

            $stats = $rows['status'];

            if ($stats == "inactive") {
                $_SESSION['msg1'] = "User is Disabled";
                header("location: ../index.php");
            } else {
                if ($stats == "active") {
                    if ($rows['position'] == "Clinic Admin") {
                        $_SESSION['Admin'] = true;
                        $_SESSION['Staff'] = true;
                        $_SESSION['Nav'] = true;
                        
                        header("location: ../admin/admin.php");
                        exit();
                    } elseif ($rows['position'] == "School Nurse") {
                        $_SESSION['Staff'] = true;
                        ob_start();
                        echo '
                        <li class="nav-item">
                          <a class="nav-link" href="../users/staff.php">Nurse</a>
                        </li>
                        ';
                        $_SESSION['Nurse'] = ob_get_clean();
                        header("location: ../users/record.php");
                        exit();
                    }
                }
            }
        }
    }
}

if (!$userFound) {
    $_SESSION['msg1'] = "Invalid email or password";
    header("location: ../index.php");
}

$conn->close();

if (!isset($_SESSION['Staff']) || $_SESSION['Staff'] !== true || !isset($_SESSION['activeOn']) || $_SESSION['activeOn'] !== true) {
    header("location: ../index.php");
    exit();
}
?>
