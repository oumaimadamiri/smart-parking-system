<?php
$db_host = 'localhost';
$db_user = 'root';
$db_mdp = '';
$db_name = 'parking';

$conn = new mysqli($db_host, $db_user, $db_mdp, $db_name);

if ($conn->connect_error) {
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}
?>