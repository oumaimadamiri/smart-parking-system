<?php
// Vérifier si l'ID du tag à supprimer est envoyé en POST
if(isset($_POST['tag_id'])) {
    // Inclure le fichier de connexion à la base de données
    include '../config/database.php';
    
    // Récupérer l'ID du tag à supprimer
    $tag_id = $_POST['tag_id'];
    
    // Préparer la requête SQL de suppression
    $sql_delete = "DELETE FROM `tags` WHERE `id` = ?";
    
    // Préparer la requête SQL
    $stmt = $conn->prepare($sql_delete);
    
    // Liaison des paramètres
    $stmt->bind_param("i", $tag_id);
    
    // Exécution de la requête
    if($stmt->execute()) {
        // Redirection vers la page principale ou une autre page après la suppression
        header("Location: gestion.php");
        exit();
    } else {
        // En cas d'échec de la suppression
        echo "Erreur lors de la suppression du tag.";
    }
    
    // Fermer la connexion à la base de données
    $stmt->close();
    $conn->close();
} else {
    // Redirection vers une autre page si l'ID du tag n'est pas fourni
    header("Location: gestion.php");
    exit();
}
?>
