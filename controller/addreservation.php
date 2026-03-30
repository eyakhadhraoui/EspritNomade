<?php
if(isset($_POST['send'])){
    if(isset($_POST['prenom']) &&
    isset($_POST['nom']) &&
        isset($_POST['adresse_mail']) &&
        isset($_POST['numero_telephone']) &&
        isset($_POST['nombre_personne']) &&
        isset($_POST['date']) &&
        isset($_POST['destination']) &&
        $_POST['prenom'] != "" &&
        $_POST['nom'] != "" &&
        $_POST['adresse_mail'] != "" &&
        $_POST['numero_telephone'] != "" &&
        $_POST['nombre_personne'] != "" &&
        $_POST['date'] != "" &&
        $_POST['destination'] != ""


        ){
            include 'C:\wamp64\www\paquet (3)\config.php';
            extract($_POST);

            $sql = " INSERT INTO reservation ( prenom, nom, adresse_mail, numero_telephone, nombre_personne,date,destination) VALUES ('$prenom', '$nom', '$adresse_mail', '$numero_telephone', '$nombre_personne','$date','$destination')";
            if(mysqli_query($con, $sql)){
                header("location:showReservation.php");
            }else {
                header("location:addReservation.php?message=AddFail");
            }
        }else {
            header("location:addReservation.php?message=EmptyFields");
        }
    }
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation</title>
</head>
<body>
   <form action="" method="post">
        <h1> Make Your <em>Reservation</em> Through This <em>Form :</em> </h1>
        <label for="Name" class="form-label">Your First Name</label>
        <input type="text" name="prenom" class="Name" placeholder="Ex. Mohamed " autocomplete="on" required>          
         <label for="Name" class="form-label"> Your Last Name </label>
                      <input type="text" name="nom" class="Name" placeholder="Ex. Rejeb" autocomplete="on" required>
                      <label for="Email" class="form-label"> E-mail Address </label>
                      <input type="email" name="adresse_mail" class="Name" placeholder="Ex. email@gmail.com" autocomplete="on" required>
                      <label for="Number" class="form-label">Your Phone Number</label>
                    <input type="text" name="numero_telephone" class="Number" placeholder="Ex. +xx xxx xxx" autocomplete="on" required>
                     <label for="chooseGuests" class="form-label">Number Of Guests</label>
                      <select name="nombre_personne" class="form-select" aria-label="Default select example" id="chooseGuests" onChange="this.form.click()">
                          <option selected>ex. 3 or 4 or 5</option>
                          <option type="checkbox" name="option1" value="1">1</option>
                          <option value="2">2</option>
                          <option value="3">3</option>
                          <option value="4+">4+</option>
                      </select>
                      <label for="Number" class="form-label">Check In Date</label>
                    <input type="date" name="date" class="date" required>
 <label for="chooseDestination" class="form-label">Choose Your Destination</label>
                      <select name="destination" class="form-select" aria-label="Default select example" id="chooseCategory" onChange="this.form.click()">
                          <option selected>ex. Switzerland, Lausanne</option>
                          <option value="Italy, Roma">Italy, Roma</option>
                          <option value="France, Paris">France, Paris</option>
                          <option value="Engaland, London">Engaland, London</option>
                          <option value="Switzerland, Lausanne">Switzerland, Lausanne</option>
                      </select>

            <input type="submit" value="Make Your Reservation now" name = "send">
            <a class="link back" href="showReservation.php">Annuler</a>

    </form>


   
</body>
</html>