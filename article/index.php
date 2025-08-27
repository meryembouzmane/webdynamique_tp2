<?php
session_start();

require_once('../DB/connex.php');

$utilisateur_id = $_SESSION['id'];

$sql = "SELECT forum.id id, titre, date_publication FROM forum WHERE utilisateur_id = '$utilisateur_id'";
$result = mysqli_query($connex, $sql);

?>

<?php
$title = "Mes articles";
require_once('../header/index.php');
?>
<h1>Mes articles</h1>
<table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Date de publication</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php 
        foreach($result as $row){
            ?>
       
        <tr>
            <td><?=$row['titre'];?></td>
            <td><?=$row['date_publication'];?></td>
            <td><a href="../article-open/index.php?id=<?= $row['id'];?>" class="btn">Ouvrir</a></td>
        </tr>
        <?php 
         }
        ?>
    </tbody>
</table>
<?php
require_once('../footer/index.php');
?>