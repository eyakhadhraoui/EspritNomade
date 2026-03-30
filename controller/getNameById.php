<?php
    include 'C:\wamp64\www\paquet (3)\config.php';

    function getNameById($id){
        global $con;

        $sql = "SELECT Destination_Name FROM Paquet WHERE id_paquet=?";
        $stmt = mysqli_prepare($con, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $destination_name);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        
        return $destination_name;
    }
?>
