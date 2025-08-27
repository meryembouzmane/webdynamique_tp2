<?php
session_start();
require_once('DB/connex.php');

$sql = "SELECT forum.*, utilisateur.nom AS auteur 
        FROM forum 
        INNER JOIN utilisateur ON forum.utilisateur_id = utilisateur.id 
        ORDER BY forum.date_publication DESC";
$result = mysqli_query($connex, $sql);

$title = "Forum";
require_once('header/index.php');
?>
<h1>Forum</h1>
<table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Date</th>
            <th>Auteur</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= ($row['titre']); ?></td>
            <td><?= ($row['date_publication']); ?></td>
            <td><?= ($row['auteur']); ?></td>
            <td>
                <a href="article-open/index.php?id=<?= $row['id']; ?>">Afficher</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<?php require_once('footer/index.php'); ?>