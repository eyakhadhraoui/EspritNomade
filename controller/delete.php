<?php
include 'C:\wamp64\www\paquet (3)\config.php';
$id_paquet = $_GET['id_paquet'];
mysqli_query($con,"DELETE FROM `paquet` WHERE id_paquet = $id_paquet ");

header('location:indexPaquet.php');
?>




