# Documentation Backend

Ce dossier contient les scripts Python destinés à s'exécuter sur un Raspberry Pi pour la gestion matérielle du système de parking.

## Architecture

- **`src/main.py`** : Script principal qui lance les différents threads (gestion des entrées/sorties, affichage LCD, gestion des LEDs/places).
- **`src/core/`** : Logique métier. `entry_exit.py` gère le flux d'entrée et de sortie des véhicules (RFID, barrière, mise à jour en BDD).
- **`src/hardware/`** : Interfaces de bas niveau.
  - `buzzer.py` : Contrôle des alertes sonores.
  - `lcd.py` : Affichage sur les écrans LCD I2C.
  - `servo.py` : Commande du servomoteur (barrière).
- **`src/database/`** : `database.py` contient les requêtes SQL et `db_connection.py` gère la connexion.
- **`src/utils/`** : Fonctions d'aide (date, heure).

## Dépendances requises
Les dépendances peuvent être installées via le fichier `requirements.txt` :

```bash
pip install -r requirements.txt
```

Les principales librairies utilisées sont :
- `RPi.GPIO`
- `mfrc522`
- `spidev`
- `RPLCD`
- `mysql-connector-python`

*Note : Ces scripts nécessitent d'être exécutés avec les permissions appropriées (généralement root) pour accéder au GPIO.*
