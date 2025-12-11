<?php
include 'db.php';

$sql = "SELECT livre.codeA, titre, pages, domaine,
        CONCAT(nomA, ' ', prenomA) AS auteur
        FROM livre
        JOIN auteur ON livre.codeA = auteur.codeA";

$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Liste des livres</title>
</head>
<body>
    <h1>Liste des livres</h1>

    <nav>
        <ul>
            <li><a href="accueil.php">Accueil</a></li>
            <li><a href="listes.php">Liste des livres</a></li>
            <li><a href="ajouter.php">Ajouter un livre</a></li>
            <li><a href="supprimer.php">Supprimer un livre</a></li>
            <li><a href="rechercher.php">Rechercher un livre</a></li>
        </ul>
    </nav>

    <table border="1">
        <tr>
            <th>codeA</th>
            <th>titre</th>
            <th>pages</th>
            <th>domaine</th>
            <th>auteur</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) : ?>
        <tr>
            <td><?= $row['codeA'] ?></td>
            <td><?= $row['titre'] ?></td>
            <td><?= $row['pages'] ?></td>
            <td><?= $row['domaine'] ?></td>
            <td><?= $row['auteur'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>
