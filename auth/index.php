<?php

session_start();

require_once('../DB/connex.php');

foreach($_POST as $key=>$value){
    $$key= mysqli_real_escape_string($connex, $value);
  }


$sql = "SELECT * FROM utilisateur WHERE nom_utilisateur = '$nom_utilisateur'";

$result = mysqli_query($connex, $sql);


$count = mysqli_num_rows($result);
if($count == 1){


    $utilisateur = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $dbmot_de_passe = $utilisateur['mot_de_passe'];

    if(password_verify($mot_de_passe, $dbmot_de_passe)){

    session_regenerate_id();
    $_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR']);
    $_SESSION['id'] = $utilisateur['id'];
    $_SESSION['nom'] = $utilisateur['nom'];

    header('location:../article/index.php');
    }else{
      header('location:../login/index.php?msg=2');
     }

}else{
    header('location:../login/index.php?msg=1');
}
?>