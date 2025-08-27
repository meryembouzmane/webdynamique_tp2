<?php
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css ">
    <title><?=$title;?></title>
</head>
<body>
    <nav>
        <ul>
             <li><a href="/index.php">Forum</a></li>
            <?php if (isset($_SESSION['id'])) {?>
             <li><a href="../article-create/index.php">Créer un article</a></li>
             <li><a href="../article/index.php">Mes articles</a></li>
              <?php } ?>
        </ul>
        <ul>
            <?php if (!isset($_SESSION['id'])) { ?>
            <li><a href="../user-create/index.php">Inscription</a></li>
            <?php } ?>
            <?php if (isset($_SESSION['nom'])) { ?>
            <li><a href="../logout/logout.php">Déconnexion</a></li>
            <?php }else{ ?>
            <li><a href="../login/index.php">Connexion</a></li>
            <?php } ?>
        </ul>
        
    </nav>
    <main></main>
       <?php if (isset($_SESSION['nom'])) {
        echo '<div class="salut-user"> Salut ' . $_SESSION['nom'] . '</div>';
        }
        ?>