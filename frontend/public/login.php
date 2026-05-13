<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #E8F1F2;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 27px;
            background-color: #E8F1F2;
            margin-bottom: 70px;
        }

        .logo-container {
            margin-bottom: 10px;
        }

        .logo {
            width: 100px;
            height: 100px;
        }

        .title {
            font-size: 32px;
            font-weight: bold;
            color: #2C3E50;
            margin-bottom: 40px;
            margin-top: 40px;
        }

        .form-container {
            width: 100%;
            max-width: 380px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
        }

        .input-field {
            width: 100%;
            height: 50px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 0 15px;
            margin-bottom: 20px;
            font-size: 16px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .button {
            width: 100%;
            height: 50px;
            background-color: #16A085;
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #138f6e;
        }

        .error-message {
            color: red;
            margin-bottom: 10px;
        }

    </style>
</head>
<body>
    <?php
        include '../config/database.php';
        $error_message = "";
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $user = $_POST['user'];
            $mdp = $_POST['mdp'];

            $sql = "SELECT * FROM superviseur WHERE user='$user' AND mdp='$mdp'";
            $result = $conn->query($sql);

            if ($result->num_rows == 1) {
                header("Location: index.php");
                exit();
            } else {
                $error_message = "Nom d'utilisateur ou mot de passe incorrect.";
            }
            $conn->close();
        }
    ?>

    <div class="container">
        <div class="logo-container">
            <img class="logo" src="assets/img/logo.png" alt="logo">
        </div>
        <h1 class="title">Connexion</h1>
        <div class="form-container">
            <?php if (!empty($error_message)) echo "<p class='error-message'>$error_message</p>"; ?>
            <form action="" method="post">
                <input type="text" class="input-field" placeholder="Nom d'utilisateur" name="user" required>
                <input type="password" class="input-field" placeholder="Mot de passe" name="mdp" required>
                <button type="submit" class="button">Se connecter</button>
            </form>
        </div>
    </div>
</body>
</html>
