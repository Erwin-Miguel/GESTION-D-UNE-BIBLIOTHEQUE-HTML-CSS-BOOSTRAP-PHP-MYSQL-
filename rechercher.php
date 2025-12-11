<?php
include 'db.php';

$motcle = "";
$result = null;

// Recherche lancée ?
if (isset($_GET['motcle'])) {
    $motcle = $_GET['motcle'];

    $sql = "SELECT livre.codeA, titre, pages, domaine,
            CONCAT(nomA, ' ', prenomA) AS auteur
            FROM livre
            JOIN auteur ON livre.codeA = auteur.codeA
            WHERE titre LIKE '%$motcle%'
               OR domaine LIKE '%$motcle%'
               OR nomA LIKE '%$motcle%'
               OR prenomA LIKE '%$motcle%'";

    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rechercher un livre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Rechercher un livre</h1>

<nav>
    <ul>
        <li><a href="accueil.php">Accueil</a></li>
        <li><a href="listes.php">Liste des livres</a></li>
        <li><a href="ajouter.php">Ajouter un livre</a></li>
        <li><a href="rechercher.php">Rechercher un livre</a></li>
    </ul>
</nav>

<form method="GET">
    <label>Mot-clé (titre, auteur, domaine) :</label>
    <input type="text" name="motcle" value="<?= $motcle ?>">
    <button type="submit">Rechercher</button>
</form>

<?php if ($result !== null): ?>
    <h2>Résultats :</h2>

    <?php if ($result->num_rows > 0): ?>
        <table border="1">
            <tr>
                <th>CodeA</th>
                <th>Titre</th>
                <th>Pages</th>
                <th>Domaine</th>
                <th>Auteur</th>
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
    <?php else: ?>
        <p>Aucun résultat trouvé.</p>
    <?php endif; ?>

<?php endif; ?>

</body>
</html>
