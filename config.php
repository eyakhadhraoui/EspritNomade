
<?php
// Establish database connection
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
?>

