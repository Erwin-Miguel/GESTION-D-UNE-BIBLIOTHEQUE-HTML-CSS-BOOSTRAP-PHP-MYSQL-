<?php
$host = "localhost"; 
$username = "root";
$password = "";
$dbname = "bibliotheque";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

echo "Connexion réussie !";
?>
