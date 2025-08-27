<?php

$servername = "localhost:3306";
$username = "root";
$password = "admin";

$connex = mysqli_connect($servername, $username, $password, "forum_maisonneuve");

if (mysqli_connect_error()) {
    echo "Erreur de connexion : " . mysqli_connect_error();
    exit();
}

mysqli_set_charset($connex, "utf8");

?>