<?php
include 'db.php';

$message = "";

// Si l'utilisateur soumet le formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $codeA = $_POST['codeA'];

    // Vérifier que le livre existe
    $check = "SELECT * FROM livre WHERE codeA = '$codeA'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        // Supprimer le livre
        $delete = "DELETE FROM livre WHERE codeA = '$codeA'";
        $conn->query($delete);

        $message = "Livre supprimé avec succès !";
    } else {
        $message = "Aucun livre trouvé avec ce code.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer un livre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Supprimer un livre</h1>

<nav>
    <ul>
        <li><a href="accueil.php">Accueil</a></li>
        <li><a href="listes.php">Liste des livres</a></li>
        <li><a href="ajouter.php">Ajouter un livre</a></li>
        <li><a href="supprimer.php">Supprimer un livre</a></li>
    </ul>
</nav>

<?php if ($message != "") : ?>
    <p><strong><?= $message ?></strong></p>
<?php endif; ?>

<form method="POST">
    <label>Saisir le code du livre :</label>
    <input type="text" name="codeA" required>
    <button type="submit">Supprimer</button>
</form>

</body>
</html>
