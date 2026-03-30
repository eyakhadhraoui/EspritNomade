
<?php


// Inclure le fichier de configuration
include 'C:\wamp64\www\paquet (3)\config.php';
include '../../controller/getNameById.php';

$servername = "localhost"; // Change this if your database server is different
$username = "root";
$password = "";
$database = "espritnomade";

// Create connection
$con = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Vérifier si le formulaire de recherche est soumis
if(isset($_POST['search'])) {
    // Récupérer les valeurs du formulaire
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];

    // Requête SQL pour rechercher la réservation en fonction du prénom et du nom
    $sql = "SELECT * FROM reservation WHERE prenom = '$prenom' AND nom = '$nom'";

    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Afficher les détails de la réservation si une correspondance est trouvée
        while($row = mysqli_fetch_assoc($result)) {
            echo "First Name: " . $row["prenom"]. "<br>";
            echo "Last Name: " . $row["nom"]. "<br>";
            echo "Email: " . $row["adresse_mail"]. "<br>";
            echo "Phone Number: " . $row["numero_telephone"]. "<br>";
            echo "Number of Guests: " . $row["nombre_personne"]. "<br>";
            echo "Date: " . $row["date"]. "<br>";
            echo "Destination: " . $row["destination"]. "<br>";
            echo "<br>";
        }
    } else {
        // Si aucune correspondance n'est trouvée, afficher un message approprié
        echo "No reservation found for the provided first name and last name.";
    }
}

// Vérifier si l'identifiant du paquet est défini dans l'URL
if(isset($_GET['idPaquet'])) {
    $idPaquet = $_GET['idPaquet'];
} else {
    // Gérer le cas où l'identifiant du paquet n'est pas défini dans l'URL
   // echo "Error: idPaquet parameter is not set!";
    exit;
}


if(isset($_POST['send'])){
    if(isset($_POST['prenom']) &&
    isset($_POST['nom']) &&
        isset($_POST['adresse_mail']) &&
        isset($_POST['numero_telephone']) &&
        isset($_POST['nombre_personne']) &&
        isset($_POST['date']) &&
        isset($_POST['destination']) &&
        isset($_GET['idPaquet']) &&
        $_POST['prenom'] != "" &&
        $_POST['nom'] != "" &&
        $_POST['adresse_mail'] != "" &&
        $_POST['numero_telephone'] != "" &&
        $_POST['nombre_personne'] != "" &&
        $_POST['date'] != "" &&
        $_POST['destination'] != "" && 
        $_GET['idPaquet']
        ){
            extract($_POST);

            $sql = "INSERT INTO reservation (prenom, nom, adresse_mail, numero_telephone, nombre_personne, date, destination,id_paquet) VALUES ('$prenom', '$nom', '$adresse_mail', '$numero_telephone', '$nombre_personne','$date','$destination','$idPaquet')";
           if(mysqli_query($con, $sql)){
                session_start();
                $_SESSION['message'] = "Reservation added successfully!";
                header("location:indexR.php");
                exit;
            } else {
                session_start();
                $_SESSION['message'] = "Failed to add reservation. Please try again.";
                header("location:addReservation.php");
                exit;
            }
        } else {
            session_start();
            $_SESSION['message'] = "Please fill in all the fields.";
            header("location:addReservation.php");
            exit;
        }
    }
    
?>



<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <title>WoOx Travel Reservation Page</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-woox-travel.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>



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
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    max-width: 900px;
    margin: 0 auto;
}

.reservation-info,
.reservation-form {
    flex: 1;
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
    margin-bottom: 30px; /* Augmentation de l'espacement après le titre */
    text-align: left;
    font-family: 'Indie Flower', cursive;
    color: #ff80b3; /* Rose pastel */
    text-shadow: 1px 1px 1px rgba(0, 0, 0, 0.2); /* Légère ombre portée */
    background-color: #cce0ff; /* Bleu pastel pour le surlignage */
    padding: 10px; /* Espacement intérieur pour le surlignage */
    border-radius: 8px; /* Coins arrondis pour le surlignage */
    display: inline; /* Assure que le surlignage s'ajuste à la taille du texte */
}

.narrow-form {
    max-width: 700px; /* Vous pouvez ajuster cette valeur selon vos besoins */
    margin: 0 auto; /* Pour centrer le formulaire horizontalement */
    left: 0;
}

form.search-form {
    width: 300px;
    margin: 0 auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

form.search-form label {
    display: block;
    margin-bottom: 10px;
}

form.search-form input[type="text"] {
    width: 100%;
    padding: 8px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

form.search-form input[type="submit"] {
    width: 100%;
    background-color: #007bff;
    color: white;
    padding: 10px 0;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

form.search-form input[type="submit"]:hover {
    background-color: #45a049;
}

.error {
    color: #ff0000;
    margin-top: 5px;
}


.search-form-container {
    position:absolute;
    top: 50%;
    right: 0;
    transform: translateY(-50%);
}
.search-form-container {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    max-width: 900px;
    margin: 0 auto;
}
.contact-info {
    margin-top: 40px;
    display: flex;
    justify-content: space-between;
}

.contact-method {
    display: flex;
    align-items: center;
    width: 30%;
}

.contact-icon {
    width: 50px;
    height: 50px;
    margin-right: 20px;
}

.contact-icon img {
    width: 100%;
    height: 100%;
}

.contact-details {
    flex: 1;
}

.contact-info h2 {
    font-size: 24px;
    margin-bottom: 10px;
    color: #333;
}

.contact-info p {
    font-size: 16px;
    margin-bottom: 5px;
    color: #666;
}

/* Ajouter une marge en haut et en bas de la phrase */
.reservation-info h2 {
    margin: 20px 0;
}




</style>

  </head>

  


<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->
    <!-- Navbar & Hero Start -->
    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="" class="navbar-brand p-0">
                <h1 class="text-primary m-0"><i class="fa fa-map-marker-alt me-3"></i>Esprit Nomade</h1>
                <!-- brahim -->
                <!-- <img src="img/logo.png" alt="Logo"> -->
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="indexP.php" class="nav-item nav-link ">Home</a>
                    <a href="about.html" class="nav-item nav-link">About</a>
                    <a href="service.html" class="nav-item nav-link">Services</a>
                    <a href="indexR.php" class="nav-item nav-link active">Book now</a>
                    <!-- <a href="reservationDetails.php" class="nav-item nav-link">Reservation Details</a> -->



                    

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                        <div class="dropdown-menu m-0">
                            <a href="destination.html" class="dropdown-item">Destination</a>
                            <a href="booking.html" class="dropdown-item">Booking</a>
                            <a href="team.html" class="dropdown-item">Travel Guides</a>
                            <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                            <a href="404.html" class="dropdown-item">404 Page</a>
                        </div>
                    </div>
                    <a href="contact.html" class="nav-item nav-link">Contact</a>
                </div>
                <a href="" class="btn btn-primary rounded-pill py-2 px-4">Register</a>
            </div>
        </nav>

        <div class="container-fluid bg-primary py-5 mb-5 hero-header">
            <div class="container py-5">
                <div class="row justify-content-center py-5">
                    <div class="col-lg-10 pt-lg-5 mt-lg-5 text-center">
                        <h1 class="display-3 text-white mb-3 animated slideInDown">Enjoy Your Vacation With Us</h1>
                        <p class="fs-4 text-white mb-4 animated slideInDown">Tempor erat elitr rebum at clita diam amet diam et eos erat ipsum lorem sit</p>
                        <div class="position-relative w-75 mx-auto animated slideInDown">
                            <input class="form-control border-0 rounded-pill w-100 py-3 ps-4 pe-5" type="text" placeholder="Eg: Thailand">
                            <button type="button" class="btn btn-primary rounded-pill py-2 px-4 position-absolute top-0 end-0 me-2" style="margin-top: 7px;">Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->
     <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="" class="navbar-brand p-0">
                <h1 class="text-primary m-0"><i class="fa fa-map-marker-alt me-3"></i>Esprit Nomade</h1>
                <img src="C:\wamp64\www\paquet (3)\view\front_office\img\logo.png" alt="">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="indexP.php" class="nav-item nav-link ">Home</a>
                    <a href="about.html" class="nav-item nav-link">About</a>
                    <a href="service.html" class="nav-item nav-link">Services</a>
                    <a href="indexR.php" class="nav-item nav-link active">Book now</a>
                  <!--  <a href="reservationDetails.php" class="nav-item nav-link">Reservation Details</a> -->
                    <a href="contact.html" class="nav-item nav-link">Contact</a>
                </div>
                <a href="" class="btn btn-primary rounded-pill py-2 px-4">Register</a>
            </div>
        </nav>






<!-- Ajoutez le formulaire ici -->

    <div class="reservation-form narrow-form">
        <!-- Formulaire de réservation -->
        <form action="" method="post" name="reservationForm" onsubmit="return validateForm()">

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
                          <option value="4">4</option>
                          <option value="5">5</option>

                      </select>
                      <label for="Number" class="form-label">Check In Date</label>
                    <input type="date" name="date" class="date" required>
                    <br>
                    <label for="chooseDestination" class="form-label">Choose Your Destination</label>
                      <select name="destination" class="form-select" aria-label="Default select example" id="chooseCategory" onChange="this.form.click()">
                        <option selected><?php echo getNameById($_GET['idPaquet']); ?></option>

                      </select>

            <input type="submit" value="Make Your Reservation now" name = "send">

            <script>
    function validateForm() {
    // Récupérer les valeurs des champs du formulaire
    var prenom = document.forms["reservationForm"]["prenom"].value;
    var nom = document.forms["reservationForm"]["nom"].value;
    var adresse_mail = document.forms["reservationForm"]["adresse_mail"].value;
    var numero_telephone = document.forms["reservationForm"]["numero_telephone"].value;
    var nombre_personne = document.forms["reservationForm"]["nombre_personne"].value;
    var date = document.forms["reservationForm"]["date"].value;

    // Liste des erreurs
    var errors = [];

    // Validation du prénom
    if (!/^[a-zA-Z]+$/.test(prenom)) {
        errors.push("Le prénom ne doit contenir que des lettres.");
    }

    // Validation du nom
    if (!/^[a-zA-Z]+$/.test(nom)) {
        errors.push("Le nom ne doit contenir que des lettres.");
    }

    // Valider l'adresse e-mail
    var emailRegex = /^\w+@[a-zA-Z_]+?\.[a-zA-Z]{2,3}$/;
    if (!emailRegex.test(adresse_mail)) {
        errors.push("Veuillez saisir une adresse e-mail valide.");
    }

    // Valider le numéro de téléphone
    var phoneRegex = /^[+]?[0-9]{1,3}[-]?[0-9]{1,14}$/;
    if (!phoneRegex.test(numero_telephone)) {
        errors.push("Veuillez saisir un numéro de téléphone valide.");
    }

    // Valider le nombre de personnes
    if (isNaN(nombre_personne) || nombre_personne.trim() === '') {
        errors.push("Veuillez saisir un nombre valide pour le nombre de personnes.");
    }

   
// Valider la date
var today = getCurrentDate(); // Obtenir la date d'aujourd'hui
var selectedDate = new Date(date);

// Vérifier si la date sélectionnée est aujourd'hui ou ultérieure
if (selectedDate < today) {
    errors.push("La date de début doit être aujourd'hui ou ultérieure.");
}

// La fonction getCurrentDate reste inchangée
function getCurrentDate() {
    var today = new Date();
    var day = String(today.getDate()).padStart(2, '0');
    var month = String(today.getMonth() + 1).padStart(2, '0');
    var year = today.getFullYear();
    var currentDate = year + '-' + month + '-' + day;
    return currentDate;
}
    // Afficher les erreurs s'il y en a
    if (errors.length > 0) {
        alert(errors.join("\n"));
        return false; // Le formulaire n'est pas valide
    }

    return true; // Le formulaire est valide
}

</script>
    </form>
    </div>

 
<!-- Modifier le formulaire pour rechercher une réservation par nom et prénom -->
<div class="search-form-container">

<form action="affichageReservation.php" method="get" class="search-form" onsubmit="return validateNameFields()">

    <label for="prenom">First Name:</label>
    <input type="text" name="prenom" required><br>
    <label for="nom">Last Name:</label>
    <input type="text" name="nom" required><br>
    <input type="submit" name="make_reservation" value="Search Reservation">

    <script>
        function validateNameFields() {
    // Récupérer les valeurs des champs du formulaire
    var prenom = document.forms["reservationForm"]["prenom"].value;
    var nom = document.forms["reservationForm"]["nom"].value;

    // Liste des erreurs
    var errors = [];

    // Validation du prénom
    if (!/^[a-zA-Z]+$/.test(prenom)) {
        errors.push("Le prénom ne doit contenir que des lettres.");
    }

    // Validation du nom
    if (!/^[a-zA-Z]+$/.test(nom)) {
        errors.push("Le nom ne doit contenir que des lettres.");
    }

    // Afficher les erreurs s'il y en a
    if (errors.length > 0) {
        alert(errors.join("\n"));
        return false; // Le formulaire n'est pas valide
    }

    return true; // Le formulaire est valide
}

    </script>
</form>
</div>


  





  <div class="more-info reservation-info">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 col-sm-6">
          <div class="info-item">
            <i class="fa fa-phone"></i>
            <h4>Make a Phone Call</h4>
            <a href="#">+123 456 789 (0)</a>
          </div>
        </div>
        <div class="col-lg-4 col-sm-6">
          <div class="info-item">
            <i class="fa fa-envelope"></i>
            <h4>Contact Us via Email</h4>
            <a href="#">company@email.com</a>
          </div>
        </div>
        <div class="col-lg-4 col-sm-6">
          <div class="info-item">
            <i class="fa fa-map-marker"></i>
            <h4>Visit Our Offices</h4>
            <a href="#">Adresse. 1, 2 rue André Ampère - 2083 - Pôle Technologique - El Ghazala.</a>
          </div>
        </div>
      </div>
    </div>
  </div>

   <!-- Footer Start -->
   <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Company</h4>
                    <a class="btn btn-link" href="">About Us</a>
                    <a class="btn btn-link" href="">Contact Us</a>
                    <a class="btn btn-link" href="">Privacy Policy</a>
                    <a class="btn btn-link" href="">Terms & Condition</a>
                    <a class="btn btn-link" href="">FAQs & Help</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Contact</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>123 Street, New York, USA</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@example.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Gallery</h4>
                    <div class="row g-2 pt-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/package-1.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/package-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/package-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/package-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/package-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="img/package-1.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Newsletter</h4>
                    <p>Dolor amet sit justo amet elitr clita ipsum elitr est.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control border-primary w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">Your Site Name</a>, All Right Reserved.

                        <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                        Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <div class="footer-menu">
                            <a href="">Home</a>
                            <a href="">Cookies</a>
                            <a href="">Help</a>
                            <a href="">FQAs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

   <!-- Back to Top -->
   <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

   <!-- JavaScript Libraries -->
   <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

  </body>

</html>
