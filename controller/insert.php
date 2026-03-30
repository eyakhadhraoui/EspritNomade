

<?php
// include db connection
include 'C:\wamp64\www\paquet (3)\config.php';

if(isset($_POST['Upload'])){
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

    // insert data 

    mysqli_query($con,"INSERT INTO `paquet`( `Destination_Name`, `Price`, `Start_date`, `End_date`, `Image`, `Details`) VALUES ('$Destination_Name','$Price','$Start_date','$End_date','$img_des','$Details')");
    header("location:indexPaquet.php");
}
?>