<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affichage des réservations</title>

    <style>
        /* Style de base pour le tableau */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        /* Style pour l'en-tête du tableau */
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        /* Style pour les lignes impaires du tableau */
        tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        /* Style pour les liens dans le tableau */
        a.btn {
            text-decoration: none;
            color: #fff;
            padding: 8px 16px;
            background-color: #dc3545;
            border-radius: 4px;
        }

        a.btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

<table>
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Number of Guests</th>
            <th>Date</th>
            <th>Destination</th>
            <th>Modifier</th>
        </tr>
    </thead>
    <tbody>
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

        // Vérifier si les paramètres prénom et nom sont définis dans l'URL
        if(isset($_GET['prenom']) && isset($_GET['nom'])) {
            $prenom = $_GET['prenom'];
            $nom = $_GET['nom'];

            // Requête SQL pour rechercher la réservation en fonction du prénom et du nom
            $sql = "SELECT * FROM reservation WHERE prenom = '$prenom' AND nom = '$nom'";

            $result = mysqli_query($con, $sql);

            if (mysqli_num_rows($result) > 0) {
                // Afficher les détails de la réservation si une correspondance est trouvée
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row["prenom"] . "</td>";
                    echo "<td>" . $row["nom"] . "</td>";
                    echo "<td>" . $row["adresse_mail"] . "</td>";
                    echo "<td>" . $row["numero_telephone"] . "</td>";
                    echo "<td>" . $row["nombre_personne"] . "</td>";
                    echo "<td>" . $row["date"] . "</td>";
                    echo "<td>" . $row["destination"] . "</td>";
                    echo "<td><a href='../../controller/modifyReservation.php?id=" . $row['id_reservation'] . "' class='btn btn-danger'>Update</a></td>";

                    echo "</tr>";
                }
            } else {
                // Si aucune correspondance n'est trouvée, afficher un message approprié
                echo "<tr><td colspan='8'>No reservation found for the provided first name and last name.</td></tr>";
            }
        } else {
            // Si les paramètres prénom et nom ne sont pas définis dans l'URL, afficher un message d'erreur
            echo "<tr><td colspan='8'>Error: First name and last name parameters are not set!</td></tr>";
        }

        // Fermer la connexion
        mysqli_close($con);
        ?>
    </tbody>
</table>

</body>
</html>
