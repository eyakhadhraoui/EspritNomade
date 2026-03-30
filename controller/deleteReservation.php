<?php
      $id_reservation = $_GET['id'];
      include 'C:\wamp64\www\paquet (3)\config.php';
      $sql = "DELETE FROM `reservation` WHERE id_reservation = $id_reservation ";
      if(mysqli_query($con, $sql)){
        header("location:showReservation.php?message=DeleteSuccess");
      }else {
        
        header("location:showReservation.php?message=DeleteFail");
      }
?>
