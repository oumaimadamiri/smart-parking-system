<?php
// Connexion à la base de données
include '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $id = intval($_POST['tag_id']);
    $tagid = intval($_POST['tagid_update']);
    $nom = $conn->real_escape_string($_POST['nom_update']);
    $existant = $conn->real_escape_string($_POST['existant_update']);

    // Vérifier que l'ID existe dans la base de données
    $sql_check = "SELECT * FROM tags WHERE id = $id";
    $result_check = $conn->query($sql_check);

    if ($result_check->num_rows > 0) {
        // Préparer et exécuter la requête de mise à jour
        $sql_update = "UPDATE tags SET tagid = $tagid, nom = '$nom', existant = '$existant' WHERE id = $id";

        if ($conn->query($sql_update) === TRUE) {
            header("Location: gestion.php?message=Tag mis à jour avec succès");
        } else {
            header("Location: gestion.php?message=Erreur lors de la mise à jour du tag: ") . $conn->error;
        }
    } else {
        header("Location: gestion.php?message=Tag non trouvé.");
    }

    // Fermer la connexion
    $conn->close();
} else {
    echo "Méthode de requête non valide.";
}
?>
