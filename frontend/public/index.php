<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <title>Statistiques du Parking</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #E8F1F2;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 360px;
            margin: 20px auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .title {
            font-size: 28px;
            font-weight: bold;
            color: #2C3E50;
            text-align: center;
            margin-bottom: 20px;
        }
        h2 {
            font-size: 20px;
            font-weight: bold;
            color: #16A085;
            text-align: center;
            margin-top: 10px;
            margin-bottom: 30px;
            text-transform: uppercase;
            border-bottom: 2px solid #16A085;
            padding-bottom: 5px;
        }

        .stat-box {
            text-align: center;
            margin-bottom: 20px;
        }
        .stat-label {
            font-size: 18px;
            color: #34495E;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #16A085;
        }
    </style>
    <script>
        function update() {
            fetch('../api/api_home.php')
                .then(response => response.json())
                .then(data => { 
                    document.getElementById('capacite').innerText = data.capacite;
                    document.getElementById('dispo').innerText = data.dispo;
                    document.getElementById('occupees').innerText = data.occupees;
                    document.getElementById('entrees_jour').innerText = data.entrees_jour;
                    document.getElementById('entrees_semaine').innerText = data.entrees_semaine;
                    document.getElementById('entrees_mois').innerText = data.entrees_mois;
                    document.getElementById('total_entrees').innerText = data.total_entrees;
                })
                .catch(error => console.error('Erreur de récupération des données:', error));
        }

        window.onload = function() {
            update();
            setInterval(update, 1000); // Rafraîchir toutes les 3 secondes
        }

    </script>
</head>
<body>
    <div class="sidebar">
        <a href="index.php"><span class="material-icons">home</span></a>
        <a href="status.php"><span class="material-icons">local_parking</span></a>
        <a href="history.php"><span class="material-icons">history</span></a>
        <a href="dashboard.php"><span class="material-icons">settings</span></a>   
    </div>
    <div class="container">
        <div class="title">Statistiques du Parking</div>
        <div class="container">
            <h2>Statistiques 1</h2>
            <div class="stat-box">
                <div class="stat-label">Capacité Totale</div>
                <div class="stat-value" id="capacite">0</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Places Disponibles</div>
                <div class="stat-value" id="dispo">0</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Places Occupées</div>
                <div class="stat-value" id="occupees">0</div>
            </div>
        </div>
        <div class="container">
            <h2>Statistiques 2</h2>
            <div class="stat-box">
                <div class="stat-label">Entrées aujourd'hui</div>
                <div class="stat-value" id="entrees_jour">0</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Entrées cette semaine</div>
                <div class="stat-value" id="entrees_semaine">0</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Entrées ce mois</div>
                <div class="stat-value" id="entrees_mois">0</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Total des entrées</div>
                <div class="stat-value" id="total_entrees">0</div>
            </div>
        </div>
    </div>
    
</body>
</html>
