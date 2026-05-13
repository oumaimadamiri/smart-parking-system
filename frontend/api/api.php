<?php
include "../config/database.php" ;

$query = "SELECT * FROM statut";
$result = $conn->query($query);

$places = array();
while ($row = $result->fetch_assoc()) {
    $places[$row['place']] = $row['etat'];
}

// Retournez les données au format JSON
header('Content-Type: application/json');
echo json_encode($places);

$conn->close();
?>