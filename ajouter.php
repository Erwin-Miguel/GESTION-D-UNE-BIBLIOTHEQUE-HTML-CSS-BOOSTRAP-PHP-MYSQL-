<?php
include 'db.php';

// Récupérer les auteurs existants pour la liste déroulante
$sqlAuteurs = "SELECT codeA, nomA, prenomA FROM auteur";
$auteurs = $conn->query($sqlAuteurs);

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Si un auteur existant est sélectionné
    if (!empty($_POST['auteur_existant'])) {
        $codeA = $_POST['auteur_existant'];
        $nomA = null;
        $prenomA = null;
    } else {
        // Cas d'un nouvel auteur
        $codeA = $_POST['codeA'];
        $nomA = $_POST['nomA'];
        $prenomA = $_POST['prenomA'];

        // Vérifier si l'auteur existe déjà
        $checkAuteur = "SELECT codeA FROM auteur WHERE codeA = '$codeA'";
        $resultAuteur = $conn->query($checkAuteur);

        if ($resultAuteur->num_rows == 0) {
            // Insérer le nouvel auteur
            $sqlAuteur = "INSERT INTO auteur (codeA, nomA, prenomA)
                          VALUES ('$codeA', '$nomA', '$prenomA')";
            $conn->query($sqlAuteur);
        }
    }

    // Récupération des infos du livre
    $titre = $_POST['titre'];
    $pages = $_POST['pages'];
    $domaine = $_POST['domaine'];

    // Insérer le livre
    $sqlLivre = "INSERT INTO livres (codeA, titre, pages, domaine)
                 VALUES ('$codeA', '$titre', '$pages', '$domaine')";

    if ($conn->query($sqlLivre) === TRUE) {
        header("Location: listes.php");
        exit;
    } else {
        echo "Erreur : " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un livre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Ajouter un livre</h1>

<nav>
    <ul>
        <li><a href="accueil.php">Accueil</a></li>
        <li><a href="listes.php">Liste des livres</a></li>
        <li><a href="ajouter.php">Ajouter un livre</a></li>
    </ul>
</nav>

<form method="POST">

    <!-- Liste déroulante auteurs -->
    <label>Auteur existant :</label>
    <select name="auteur_existant">
        <option value="">-- Sélectionner un auteur --</option>

        <?php while ($auteur = $auteurs->fetch_assoc()) : ?>
            <option value="<?= $auteur['codeA'] ?>">
                <?= $auteur['nomA'] . " " . $auteur['prenomA'] ?> (Code : <?= $auteur['codeA'] ?>)
            </option>
        <?php endwhile; ?>
    </select>

    <br><br>

    <h3>Ou ajouter un nouvel auteur :</h3>

    <label>Code Auteur :</label>
    <input type="text" name="codeA"><br><br>

    <label>Nom :</label>
    <input type="text" name="nomA"><br><br>

    <label>Prénom :</label>
    <input type="text" name="prenomA"><br><br>

    <hr><br>

    <label>Titre du livre :</label>
    <input type="text" name="titre" required><br><br>

    <label>Nombre de pages :</label>
    <input type="number" name="pages" required><br><br>

    <label>Domaine :</label>
    <input type="text" name="domaine" required><br><br>

    <button type="submit">Ajouter</button>
</form>

</body>
</html>
