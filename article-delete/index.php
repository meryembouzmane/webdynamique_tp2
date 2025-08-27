<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header('location:../article/index.php');
  
}

require_once('../DB/connex.php');

$utilisateur_id = $_SESSION['id'];
$id = mysqli_real_escape_string($connex, $_POST['id']);


$sql = "DELETE FROM forum WHERE id = '$id' AND utilisateur_id = '$utilisateur_id'";

if (mysqli_query($connex, $sql)) {
    header('location:../article/index.php');

} else {
    echo mysqli_error($connex);
}
?>