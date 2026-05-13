<?php
include "../config/database.php";

// Obtenez le nombre de véhicules entrés aujourd'hui
$query_today = "SELECT COUNT(*) as entrees_jour FROM `vehicules` WHERE DATE(`dateE`) = CURDATE();";
$result_today = $conn->query($query_today);
$row_today = $result_today->fetch_assoc();
$entrees_jour = $row_today['entrees_jour'];

// Obtenez le nombre de véhicules entrés cette semaine
$query_week = "SELECT COUNT(*) as entrees_semaine FROM `vehicules` WHERE YEARWEEK(`dateE`, 1) = YEARWEEK(CURDATE(), 1);";
$result_week = $conn->query($query_week);
$row_week = $result_week->fetch_assoc();
$entrees_semaine = $row_week['entrees_semaine'];

// Obtenez le nombre de véhicules entrés ce mois
$query_month = "SELECT COUNT(*) as entrees_mois FROM `vehicules` WHERE MONTH(`dateE`) = MONTH(CURDATE()) AND YEAR(`dateE`) = YEAR(CURDATE());";
$result_month = $conn->query($query_month);
$row_month = $result_month->fetch_assoc();
$entrees_mois = $row_month['entrees_mois'];

// Obtenez le total des entrées depuis le début
$query_total = "SELECT COUNT(*) as total_entrees FROM `vehicules`;";
$result_total = $conn->query($query_total);
$row_total = $result_total->fetch_assoc();
$total_entrees = $row_total['total_entrees'];

// Obtenez les données de la capacité et de la disponibilité du parking
$query_complet = "SELECT `capacite`, `dispo` FROM `complet`;";
$result_complet = $conn->query($query_complet);

if ($result_complet->num_rows > 0) {
    $row_complet = $result_complet->fetch_assoc();
    $data = array(
        'capacite' => $row_complet['capacite'],
        'dispo' => $row_complet['dispo'],
        'occupees' => $row_complet['capacite'] - $row_complet['dispo'],
        'entrees_jour' => $entrees_jour,
        'entrees_semaine' => $entrees_semaine,
        'entrees_mois' => $entrees_mois,
        'total_entrees' => $total_entrees
    );
    // Retournez les données au format JSON
    header('Content-Type: application/json');
    echo json_encode($data);
} else {
    echo json_encode(array('error' => 'Aucune donnée trouvée'));
}

$conn->close();
?>
