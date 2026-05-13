<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tags</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Nunito', sans-serif;
        }

        body {
            background-color: #E8F1F2;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        .content {
            width: 100%;
            max-width: 400px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 60px;
        }

        h2 {
            font-size: 24px;
            color: #2C3E50;
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            width: 100%;
            margin-bottom: 20px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            width: 100%;
            background: #2C3E50;
            color: #fff;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #34495E;
        }

        .tag-list {
            list-style-type: none;
            padding: 0;
        }

        .tag-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
            background-color: #f9f9f9;
        }

        .tag-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .tag-actions button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 20px;
            padding: 0;
        }

        .tag-actions .delete {
            color: #E74C3C;
        }

        .tag-actions .edit {
            color: #3498DB;
        }

        .edit-form {
            display: none;
            margin-top: 10px;
            width: 100%;
        }

    </style>
    <script>
        function toggleEditForm(id) {
            const form = document.getElementById('edit-form-' + id);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</head>
<body>
    <div class="content">
        <h2>Gestion des Tags</h2>
        <form method="post" action="../api/insert_tag.php">
            <div class="input-group">
                <label for="tagid_insert">ID Tag:</label>
                <input type="number" id="tagid_insert" name="tagid_insert" required>
            </div>
            <div class="input-group">
                <label for="nom_insert">Nom:</label>
                <input type="text" id="nom_insert" name="nom_insert" maxlength="30" required>
            </div>
            <div class="input-group">
                <label for="existant_insert">Existant:</label>
                <input type="text" id="existant_insert" name="existant_insert" required>
            </div>
            <button type="submit">Ajouter</button>
        </form>

        <ul class="tag-list">
            <?php
                include '../config/database.php';
                $sql_select = "SELECT id, tagid, nom, existant FROM tags";
                $result_select = $conn->query($sql_select);

                if ($result_select->num_rows > 0) {
                    while($row = $result_select->fetch_assoc()) {
                        echo "<li>";
                        echo "<div>";
                        echo "<strong>ID:</strong> " . htmlspecialchars($row["tagid"]) . "<br>";
                        echo "<strong>Nom:</strong> " . htmlspecialchars($row["nom"]) . "<br>";
                        echo "<strong>Existant:</strong> " . htmlspecialchars($row["existant"]);
                        echo "</div>";
                        echo "<div class='tag-actions'>";
                        echo "<button class='edit' onclick='toggleEditForm(" . htmlspecialchars($row["id"]) . ")'><span class='material-icons'>edit</span></button>";
                        echo "<form method='post' action='../api/delete_tag.php' style='display:inline;'>
                                <input type='hidden' name='tag_id' value='" . htmlspecialchars($row["id"]) . "'>
                                <button type='submit' class='delete'><span class='material-icons'>delete</span></button>
                              </form>";
                        echo "</div>";
                        echo "<form method='post' action='../api/update_tag.php' id='edit-form-" . htmlspecialchars($row["id"]) . "' class='edit-form'>
                                <div class='input-group'>
                                    <label for='tagid_update_" . htmlspecialchars($row["id"]) . "'>ID Tag:</label>
                                    <input type='number' id='tagid_update_" . htmlspecialchars($row["id"]) . "' name='tagid_update' value='" . htmlspecialchars($row["tagid"]) . "' required>
                                </div>
                                <div class='input-group'>
                                    <label for='nom_update_" . htmlspecialchars($row["id"]) . "'>Nom:</label>
                                    <input type='text' id='nom_update_" . htmlspecialchars($row["id"]) . "' name='nom_update' value='" . htmlspecialchars($row["nom"]) . "' maxlength='30' required>
                                </div>
                                <div class='input-group'>
                                    <label for='existant_update_" . htmlspecialchars($row["id"]) . "'>Existant:</label>
                                    <input type='text' id='existant_update_" . htmlspecialchars($row["id"]) . "' name='existant_update' value='" . htmlspecialchars($row["existant"]) . "' required>
                                </div>
                                <input type='hidden' name='tag_id' value='" . htmlspecialchars($row["id"]) . "'>
                                <button type='submit'>Mettre à jour</button>
                              </form>";
                        echo "</li>";
                    }
                } else {
                    echo "<p>Aucun tag trouvé.</p>";
                }

                $conn->close();
            ?>
        </ul>
    </div>

    <div class="sidebar">
        <a href="index.php"><span class="material-icons">home</span></a>
        <a href="status.php"><span class="material-icons">local_parking</span></a>
        <a href="history.php"><span class="material-icons">history</span></a>
        <a href="dashboard.php"><span class="material-icons">settings</span></a>
    </div>
</body>
</html>