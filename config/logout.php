    
 <?php   
      include "dbcon.php";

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



    
    if(isset($_GET['logID'])){
      $logID = $_GET['logID']; 
      $sql = "update logs set timeOut = NOW() where logID='{$logID}'";
      $result = $conn->query($sql);
      
      if($result){

        header("location: ../index.php");
      }
      
    }

?>