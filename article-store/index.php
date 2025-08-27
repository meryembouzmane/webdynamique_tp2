<?php
session_start();

if($_SERVER['REQUEST_METHOD'] !="POST") {
    header('location:../article/index.php');
}

require_once('../DB/connex.php');

foreach($_POST as $key=>$value){
    $$key = mysqli_real_escape_string($connex, $value);
}

$utilisateur_id = $_SESSION['id'];

$sql = "INSERT INTO forum (titre, article, date_publication, utilisateur_id) VALUES ('$titre','$article' ,'$date_publication' ,'$utilisateur_id');";


if(mysqli_query($connex, $sql)) {
    header('location:../article/index.php');
} else {
    echo mysqli_error($connex);
}

?>
