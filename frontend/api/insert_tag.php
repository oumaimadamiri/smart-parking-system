<?php
include '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tagid = $_POST["tagid_insert"];
    $nom = $_POST["nom_insert"];
    $existant = 'non';
    // Utilisez une requête SQL INSERT INTO pour insérer les données dans la base de données
    $sql = "INSERT INTO tags (tagid, nom, existant) VALUES ('$tagid', '$nom', '$existant')";

    if ($conn->query($sql) === TRUE) {
        header("Location: gestion.php?message=l'insertion du tag avec succès");
    } else {
        header("Location: gestion.php?message=Erreur lors de l'insertion du tag: ") . $conn->error;
    }

    $conn->close();
}
?>
