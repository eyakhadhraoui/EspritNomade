<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, intial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<style>
    input{
        margin: 10px;
    }
</style>
</head>
<body>

<?php

include 'C:\wamp64\www\paquet (3)\config.php';
$id_paquet = $_GET['id_paquet'];
$Record = mysqli_query($con,"SELECT * FROM `paquet` WHERE id_paquet = $id_paquet");
$data = mysqli_fetch_array($Record);

?>


<center>
        <div class="main">
        <form action="update1.php" method="POST" enctype="multipart/form-data">
            <label for="">Destination_Name:</label>
            <input type="text" value="<?php  echo $data['Destination_Name'] ?>" name="Destination_Name"><br>
            <label for="">Start_date:</label>
            <input type="text" value="<?php  echo $data['Start_date'] ?>" name="Start_date" id_paquet=""><br>
            <label for="">End_date:</label>
            <input type="text" value="<?php  echo $data['End_date'] ?>" name="End_date" id_paquet=""><br>
            <label for="">Details: </label>
            <input type="text" value="<?php  echo $data['Details'] ?>" name="Details" id_paquet=""><br>
            <label for="">Price: </label>
            <input type="text"  value="<?php  echo $data['Price'] ?>" name="Price" id_paquet=""><br>
            <label for="">Image:</label>
            <td><input type="file"  name="Image" value="<?php  echo $data['Image'] ?>"><img src="<?php  echo $data['Image'] ?>"width = '200px'  height = '70px' alt=""></td><br>
                 <input type= "hidden" name="id_paquet" value="<?php  echo $data['id_paquet'] ?>">
            <button type="submit" name="Update" class = 'btn btn-danger m-2'>Update</button>


        </form>
    </div>
        </center>

    <!-- update code -->


</html>