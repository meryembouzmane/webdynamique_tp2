
<?php
require_once('../DB/connex.php');

$title = "Création d'un article";
require_once('../header/index.php');
?>
    <form action="../article-store/index.php" method="post">
        <label for="titre">Titre</label>
        <input type="text" name="titre" id="titre">

        <label for="article">Article</label>
        <textarea name="article" id="article" rows="8"></textarea>

        <label for="date_publication">Date de publication</label>
        <input type="date" name="date_publication" id="date_publication">

        <input type="submit" value="Publier" class="btn">
    </form>
<?php
require_once('../footer/index.php');
?>