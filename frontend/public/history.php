<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap">
    <title>Historique des Véhicules</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito', sans-serif;
        }

        fieldset {
            border: 1px solid #dddddd;
            border-radius: 5px;
            padding: 10px 20px;
            margin-bottom: 20px;
            background-color: #ffffff;
        }

        legend {
            font-size: 20px;
            font-weight: bold;
            color: #2C3E50;
            padding: 0 10px;
        }


        body {
            background-color: #E8F1F2;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .content {
            width: 100%;
            max-width: 900px;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 80px; /* Espace pour la barre latérale en bas */
        }

        h2 {
            font-size: 28px;
            font-weight: bold;
            color: #2C3E50;
            margin-bottom: 20px;
            text-align: center;
        }

        form .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
            justify-content: center;
        }

        form .filters input,
        form .filters button {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #dddddd;
            border-radius: 5px;
        }

        form .filters button {
            background-color: #16A085;
            color: #ffffff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form .filters button:hover {
            background-color: #1ac698;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table thead {
            background-color: #16A085;
            color: #ffffff;
        }

        table th,
        table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #dddddd;
        }

        table th {
            font-weight: bold;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filters input,
        .filters label {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #dddddd;
            border-radius: 5px;
        }

        .filters input[type="date"] {
            padding: 8px;
        }

        .filters label {
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .filters label:hover {
            background-color: #16A085;
        }

        .filters input[type="radio"] {
            margin-right: 5px;
            cursor: pointer;
        }



        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            font-weight: bold;
            margin: 20px 0;
            font-size: 20px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }

        .divider:not(:empty)::before {
            margin-right: .25em;
        }

        .divider:not(:empty)::after {
            margin-left: .25em;
        }
        /* Styles spécifiques pour les écrans de 640px et moins */
        @media (max-width: 640px) {
            body {
                padding: 10px;
            }

            .content {
                padding: 15px;
                margin-bottom: 60px; /* Ajustement de l'espace en bas pour les petits écrans */
            }

            h2 {
                font-size: 24px;
            }

            form .filters {
                flex-direction: column;
                gap: 5px;
            }

            form .filters input,
            form .filters button {
                font-size: 14px;
                padding: 8px;
            }

            table th,
            table td {
                padding: 8px;
                font-size: 14px;
            }
        }


    </style>
</head>
<body>
<div class="content">
    <h2>Liste des Véhicules</h2>
    
    <form id="filter-form">
    <div class="divider">Filter</div>
            <div class="filters">
                <input type="text" id="filter-id" placeholder="ID">
                <input type="text" id="filter-idv" placeholder="IDV">
                <input type="date" id="filter-dateE" placeholder="Date Entrée">
                <input type="date" id="filter-dateS" placeholder="Date Sortie">
                <input type="number" id="filter-duree" placeholder="Durée">
                <label><input type="radio" name="duree-option" value="min" checked> Min</label>
                <label><input type="radio" name="duree-option" value="max"> Max</label>
                <label><input type="radio" name="duree-option" value="egal"> Égal</label>
            </div>
    </form>
        <div class="divider">Tableau des véhicules</div>
        <div class="table-container">
        <table id="vehicle-table">
            <thead>
                <tr>
                    <th>id</th>
                    <th>idv</th>
                    <th>DE</th>
                    <th>DS</th>
                    <th>D</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include '../config/database.php';
                
                $sql = "SELECT * FROM vehicules";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr data-id='" . $row["id"] . "' data-idv='" . $row["idv"] . "' data-datee='" . $row["dateE"] . "' data-dates='" . $row["dateS"] . "' data-duree='" . $row["duree"] . "'>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "<td>" . $row["idv"] . "</td>";
                        echo "<td>" . $row["dateE"] . " " . $row["heurE"] . "</td>";
                        echo "<td>" . $row["dateS"] . " " . $row["heurS"] . "</td>";
                        echo "<td>" . $row["duree"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Aucun véhicule trouvé.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
</div>
<div class="sidebar">
    <a href="index.php"><span class="material-icons">home</span></a>
    <a href="status.php"><span class="material-icons">local_parking</span></a>
    <a href="history.php"><span class="material-icons">history</span></a>
    <a href="dashboard.php"><span class="material-icons">settings</span></a>   
</div>
<script src="assets/js/filter.js"></script>
</body>
</html>