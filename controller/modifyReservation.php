<?php
include 'C:\wamp64\www\paquet (3)\config.php';

$servername = "localhost";
$username = "root";
$password = "";
$database = "espritnomade";

$con = mysqli_connect($servername, $username, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id'])) {
    $id_reservation = $_GET['id'];

    $sql = "SELECT * FROM reservation WHERE id_reservation = ?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_reservation);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $prenom = $row['prenom'];
        $nom = $row['nom'];
        $adresse_mail = $row['adresse_mail'];
        $numero_telephone = $row['numero_telephone'];
        $nombre_personne = $row['nombre_personne'];
        $date = $row['date'];
        $destination = $row['destination'];
    } else {
        echo "Reservation not found.";
        exit;
    }
} else {
    echo "Invalid request.";
    exit;
}

if (isset($_POST['update'])) {
    $id_reservation = $_POST['id_reservation'];
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $adresse_mail = $_POST['adresse_mail'];
    $numero_telephone = $_POST['numero_telephone'];
    $nombre_personne = $_POST['nombre_personne'];
    $date = $_POST['date'];
    $destination = $_POST['destination'];

    // Validate inputs
    if (empty($prenom) || empty($nom) || empty($adresse_mail) || empty($numero_telephone) || empty($nombre_personne) || empty($date) || empty($destination)) {
        echo "Please fill in all the fields.";
        exit;
    }

    // Update reservation
    $sql = "UPDATE reservation SET prenom=?, nom=?, adresse_mail=?, numero_telephone=?, nombre_personne=?, date=?, destination=? WHERE id_reservation=?";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, "ssssissi", $prenom, $nom, $adresse_mail, $numero_telephone, $nombre_personne, $date, $destination, $id_reservation);
    if (mysqli_stmt_execute($stmt)) {
        echo "Reservation updated successfully!";
        exit;
    } else {
        echo "Failed to update reservation. Please try again.";
        exit;
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>WoOx Travel Modify Reservation Page</title>
    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-woox-travel.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">
    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />
    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <!-- Inclusion de votre fichier CSS -->
    <link rel="stylesheet" href="style.css">
    <!-- Inclusion de Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">


    <style>
        .reservation-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .reservation-form {
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #f9f9f9;
        }

        .reservation-form input[type="text"],
        .reservation-form input[type="email"],
        .reservation-form select,
        .reservation-form textarea {
            width: calc(100% - 20px);
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .reservation-form input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 12px 20px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
            display: block;
            margin: 20px auto;
        }

        .reservation-form input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .reservation-form h2 {
            font-size: 24px;
            margin-bottom: 30px;
            /* Augmentation de l'espacement après le titre */
            text-align: left;
            font-family: 'Indie Flower', cursive;
            color: #ff80b3;
            /* Rose pastel */
            text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.2);
            /* Légère ombre portée */
            background-color: #cce0ff;
            /* Bleu pastel pour le surlignage */
            padding: 0.3em 0.6em;
            /* Légère expansion */
            border-radius: 0.25em;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="reservation-container">
                    <div class="reservation-form">
                        <h2>Modifier une réservation</h2>
                        <!-- Form for modifying a reservation -->
                        <form action="" method="POST">
                            <div class="form-group">
                                <label for="prenom">Your First Name :</label>
                                <input type="text" class="form-control" id="prenom" name="prenom" value="<?php echo $prenom; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="nom">Your Last Name :</label>
                                <input type="text" class="form-control" id="nom" name="nom" value="<?php echo $nom; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="adresse_mail">E-mail Address :</label>
                                <input type="email" class="form-control" id="adresse_mail" name="adresse_mail" value="<?php echo $adresse_mail; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="numero_telephone">Your Phone Number :</label>
                                <input type="text" class="form-control" id="numero_telephone" name="numero_telephone" value="<?php echo $numero_telephone; ?>" required>
                            </div>
                            <div class="form-group">
        <label for="nombre_personne">Nombre de personnes :</label>
        <select name="nombre_personne" class="form-select" aria-label="Default select example" id="chooseGuests" onChange="this.form.click()">
            <option value="<?php echo $nombre_personne; ?>" selected><?php echo $nombre_personne; ?></option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>

        </select>
    </div>
                            <div class="form-group">
                                <label for="date">Check In Date :</label>
                                <input type="date" class="form-control" id="date" name="date" value="<?php echo $date; ?>" required>
                            </div>
                            <div class="form-group">
        <label for="destination">Choisissez votre destination :</label>
        <select name="destination" class="form-select" aria-label="Default select example" id="chooseCategory" onChange="this.form.click()">
            <option value="<?php echo $destination; ?>" selected><?php echo $destination; ?></option>
            <option value="CARIBBEAN">CARIBBEAN</option>
            <option value="SWITZERLAND">SWITZERLAND</option>
        </select>
    </div>
                            <input type="hidden" name="id_reservation" value="<?php echo $id_reservation; ?>">
                            <button type="submit" class="btn btn-primary" name="update">Mettre à jour</button>
                        </form>
                        <!-- End of form -->
                    </div>
                </div>
            </div>
        </div>









    </div>
</body>

</html>
