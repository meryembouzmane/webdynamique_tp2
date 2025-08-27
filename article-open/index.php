<?php

if(isset($_GET['id']) && $_GET['id'] !=null) {
require_once('../DB/connex.php');


$id = mysqli_real_escape_string($connex,$_GET['id']) ;
$sql = "SELECT forum.*, utilisateur.nom AS auteur FROM forum 
        INNER JOIN utilisateur ON forum.utilisateur_id = utilisateur.id 
        WHERE forum.id = '$id';";


$result = mysqli_query($connex, $sql);

$count = mysqli_num_rows($result);

      if($count == 1){
        $forum = mysqli_fetch_array($result, MYSQLI_ASSOC);
        }else{
        header('location: ../article/index.php');
} 
} else {
    header('location:../article/index.php');
}

?>

<?php
$title = "Article";
require_once('../header/index.php');
?>
        <h1><?= $forum['titre']; ?></h1>
        <p class="article-content"><?= $forum['article']; ?></p>
        <p class="article-meta"><strong>Publié le :</strong> <?= $forum['date_publication']; ?></p>
        <p class="article-meta"><strong>Auteur :</strong> <?= $forum['auteur']; ?></p>
        <div class="article-actions">
            <?php if (isset($_SESSION['id']) && $_SESSION['id'] == $forum['utilisateur_id']) { ?>
                <a href="../article-edit/index.php?id=<?= $forum['id']; ?>" class="btn2">Modifier</a>
                <form action="../article-delete/index.php" method="post" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $forum['id']; ?>">
                    <input type="submit" value="Supprimer" class="btn1">
                </form>
            <?php } ?> 
        </div>
    <?php
require_once('../footer/index.php');
?>