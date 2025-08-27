<?php
session_start();
require_once('../DB/connex.php');

if (!isset($_SESSION['id'])) {
    header('Location: ../login/index.php');
    exit;
}

if (isset($_GET['id']) && $_GET['id'] != null) {
    $id = mysqli_real_escape_string($connex, $_GET['id']);
    $utilisateur_id = $_SESSION['id'];
    $sql = "SELECT * FROM forum WHERE id = '$id' AND utilisateur_id = '$utilisateur_id'";
    $result = mysqli_query($connex, $sql);
    $count = mysqli_num_rows($result);

    if ($count == 1) {
        $article = mysqli_fetch_array($result, MYSQLI_ASSOC);
        foreach ($article as $key => $value) {
            $$key = $value;
        }
    } else {
        header('location: ../article/index.php');
        exit;
    }
} else {
    header('location: ../article/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = mysqli_real_escape_string($connex, $_POST['titre']);
    $contenu = mysqli_real_escape_string($connex, $_POST['article']);

    $sql = "UPDATE forum SET titre = '$titre', article = '$contenu' WHERE id = '$id' AND utilisateur_id = '$utilisateur_id'";
    if (mysqli_query($connex, $sql)) {
        header("Location: ../article-open/index.php?id=$id");
        exit;
    } else {
        $error = "Erreur lors de la modification.";
    }
}
?>
<?php
$title = "Modifier l'article";
require_once('../header/index.php');
?>
<h1>Modifier l'article</h1>
<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    <input type="hidden" name="id" value="<?= $id; ?>">
    <label for="titre">Titre</label>
    <input type="text" name="titre" id="titre" value="<?= ($titre); ?>" required>
    <label for="article">Article</label>
    <textarea name="article" id="article" rows="8" required><?= ($article); ?></textarea>
    <input type="submit" value="Enregistrer" class="btn2">
</form>
<?php require_once('../footer/index.php'); ?>

