<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statut du Parking</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito', sans-serif;
        }

        body {
            background-color: #E8F1F2;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 360px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            text-align: center;
        }

        .title {
            font-size: 32px;
            font-weight: bold;
            color: #2C3E50;
            margin-bottom: 20px;
        }

        .parking-status {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .parking-space {
            width: 100%;
            height: 80px;
            border: 1px solid #2C3E50;
            border-radius: 10px;
            background-color: #f4f4f4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #2C3E50;
        }

        .disponible {
            background-color: green;
            color: white;
        }

        .occupe {
            background-color: red;
            color: white;
        }

    </style>
</head>
<body>
<div class="sidebar">
    <a href="index.php"><span class="material-icons">home</span></a>
    <a href="status.php"><span class="material-icons">local_parking</span></a>
    <a href="history.php"><span class="material-icons">history</span></a>
    <a href="dashboard.php"><span class="material-icons">settings</span></a>   
</div>
<div class="content">
    <div class="container">
        <h2 class='title'>Statut du Parking</h2>
            <div class = "parking-status">
                <div class="parking-space" id="PLACE1"></div>
                <div class="parking-space" id="PLACE2"></div>
                <div class="parking-space" id="PLACE3"></div>
            </div>
            <script src="assets/js/script.js"></script>
    </div>
</div>

</body>
</html>
