<?php
// Démarrez ou restaurez une session
session_start();

// Détruire toutes les données de session
session_destroy();

// Redirigez l'utilisateur vers la page de connexion
header("Location: login.php");
exit;
?>
