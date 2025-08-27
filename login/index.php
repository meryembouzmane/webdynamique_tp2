<?php

$mesg = null;
if (isset($_GET['msg']) && $_GET['msg'] == 1) {
    $msg = " Veuillez vérifier le nom d’utilisateur !";
} elseif (isset($_GET['msg']) && $_GET['msg'] == 2) {
    $msg = "Veuillez vérifier le mot de passe !";
}
$title = 'Connexion';
require_once('../header/index.php');
?>
        <form action="../auth/index.php" method="post">
            <h1>Login</h1>
            <span class="text-danger"><?= $msg ?></span>
            <label for="nom_utilisateur">Nom d'utilisateur</label>
            <input type="email" name="nom_utilisateur" id="nom_utilisateur">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" name="mot_de_passe" id="mot_de_passe">
            <input type="submit" Value="Se connecter" class="btn">        
        </form>
  <?php
require_once('../footer/index.php');
?>