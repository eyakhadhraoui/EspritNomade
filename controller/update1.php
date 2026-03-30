<?php
include 'C:\wamp64\www\paquet (3)\config.php';
if(isset($_POST['Update'])){
    $id_paquet = $_POST['id_paquet'];
    $Destination_Name = $_POST['Destination_Name'];
    $Start_date = $_POST['Start_date'];
    $End_date = $_POST['End_date'];
    $Details = $_POST['Details'];
    $Price = $_POST['Price'];
    $Image = $_FILES['Image'];
    $img_loc = $_FILES['Image']['tmp_name'];
    $img_name = $_FILES['Image']['name'];
    $img_des = "uploadImage/".$img_name;
    move_uploaded_file($img_loc,'uploadImage/'.$img_name); 

    mysqli_query($con,"UPDATE `paquet` SET `Destination_Name`='$Destination_Name',`Price`='$Price',`Start_date`='$Start_date',`End_date`='$End_date',`Image`='$img_des',`Details`=' $Details' WHERE id_paquet = $id_paquet ");
    header("location:indexPaquet.php");

}
?>