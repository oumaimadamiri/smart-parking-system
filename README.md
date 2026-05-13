<p align="center">
  <img src="frontend/public/assets/img/logo.png" alt="Smart Parking Logo" width="120"/>
</p>

<h1 align="center">🅿️ Système de Parking Intelligent</h1>

<p align="center">
  <strong>Gestion intelligente de parking propulsée par le Raspberry Pi</strong><br/>
  <em>Projet de Fin d'Études — Licence en Mathématiques Appliquées et Informatique</em><br/>
  <em>Faculté des Sciences Aïn Chock, Casablanca</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/python-3.x-blue?logo=python&logoColor=white" alt="Python 3"/>
  <img src="https://img.shields.io/badge/php-8.x-777BB4?logo=php&logoColor=white" alt="PHP 8"/>
  <img src="https://img.shields.io/badge/database-MariaDB-003545?logo=mariadb&logoColor=white" alt="MariaDB"/>
  <img src="https://img.shields.io/badge/hardware-Raspberry%20Pi-C51A4A?logo=raspberrypi&logoColor=white" alt="Raspberry Pi"/>
</p>

---

## 📋 Présentation

Un système IoT complet de gestion de parking qui associe des capteurs physiques à un tableau de bord de supervision web. Le système détecte automatiquement les véhicules, authentifie les conducteurs via des badges RFID, contrôle les barrières d'accès et permet une supervision en temps réel grâce à une interface web moderne et réactive.

### Fonctionnalités Clés

| Fonctionnalité | Description |
|---|---|
| 🚗 **Détection de Véhicules** | Capteurs infrarouges (FC-51) à l'entrée, à la sortie et sur chaque place individuelle |
| 🔑 **Contrôle d'Accès RFID** | Lecteurs RC-522 pour authentifier les badges enregistrés ; alerte sonore en cas d'accès non autorisé |
| 🚧 **Barrières Automatiques** | Servomoteurs de contrôle des barrières synchronisés avec la validation RFID |
| 📺 **Écrans LCD** | Écran d'entrée (capacité et places disponibles), Écran de sortie (durée de stationnement) |
| 🌐 **Tableau de Bord Web** | Statistiques en temps réel, visualisation des places, historique des passages et gestion des tags |
| 🗄️ **Enregistrement en Base de Données** | Historique complet des entrées et sorties des véhicules stocké dans MariaDB / MySQL |

---

## 🏗️ Architecture

```text
┌─────────────────────────────────────────────────────────┐
│                    Raspberry Pi                         │
│                                                         │
│  ┌──────────┐   ┌──────────┐   ┌──────────────────────┐ │
│  │  Porte   │   │  Porte   │   │   Places Parking     │ │
│  │  Entrée  │   │  Sortie  │   │   (3 places)         │ │
│  │          │   │          │   │                      │ │
│  │ • IR     │   │ • IR     │   │ • Capteur IR × 3     │ │
│  │ • RFID   │   │ • RFID   │   │ • Témoin LED × 3     │ │
│  │ • LEDs   │   │ • LEDs   │   │                      │ │
│  │ • Servo  │   │ • Servo  │   │                      │ │
│  │ • LCD    │   │ • LCD    │   │                      │ │
│  └────┬─────┘   └────┬─────┘   └──────────┬───────────┘ │
│       │              │                    │             │
│       └──────────────┼────────────────────┘             │
│                      │                                  │
│              ┌───────▼───────┐                          │
│              │  Cœur Python  │                          │
│              │  (Threading)  │                          │
│              └───────┬───────┘                          │
│                      │                                  │
│              ┌───────▼───────┐     ┌──────────────────┐ │
│              │   Base de     │◄────│   Apache + PHP   │ │
│              │   Données     │     │  Dashboard Web   │ │
│              └───────────────┘     └──────────────────┘ │
└─────────────────────────────────────────────────────────┘
```

### Technologies Utilisées

| Couche | Technologie |
|---|---|
| Contrôle matériel | Python 3, RPi.GPIO, SPI, I2C |
| Lecture RFID | MFRC522 (modules RC-522) |
| Affichage | RPLCD (LCD I2C 16×2) |
| Serveur Web | Apache 2 + PHP (>= 7.x) |
| Base de données | MariaDB / MySQL |
| Interface Web | HTML5, CSS3, JavaScript |
| Système d'exploitation | Raspberry Pi OS |

---

## 📁 Structure du Projet

```text
smart-parking-system/
├── backend/                    # Python — Couche de contrôle matériel (Raspberry Pi)
│   ├── src/
│   │   ├── main.py             # Point d'entrée du système
│   │   ├── core/
│   │   │   └── entry_exit.py   # Logique de gestion des entrées/sorties
│   │   ├── database/
│   │   │   ├── database.py     # Opérations de base de données
│   │   │   └── db_connection.py # Connexion à la base de données
│   │   ├── hardware/
│   │   │   ├── servo.py        # Contrôle du servomoteur de la barrière
│   │   │   ├── buzzer.py       # Retours audio (buzzer)
│   │   │   └── lcd.py          # Contrôle de l'écran LCD
│   │   └── utils/
│   │       └── date_utils.py   # Fonctions utilitaires liées aux dates
│   ├── requirements.txt        # Dépendances Python
│   └── README.md               # Documentation spécifique au backend
│
├── frontend/                   # PHP — Tableau de bord web
│   ├── config/
│   │   └── database.php        # Configuration de la base de données
│   ├── api/                    # Endpoints de l'API REST
│   │   ├── api.php             # GET — État des places
│   │   ├── api_home.php        # GET — Statistiques du dashboard
│   │   ├── insert_tag.php      # POST — Ajouter un tag
│   │   ├── update_tag.php      # POST — Mettre à jour un tag
│   │   └── delete_tag.php      # POST — Supprimer un tag
│   ├── auth/
│   │   └── logout.php          # Fin de session superviseur
│   ├── public/                 # Pages accessibles au public
│   │   ├── index.php           # Tableau de bord principal (Statistiques)
│   │   ├── status.php          # État visuel des places de parking
│   │   ├── history.php         # Historique des passages
│   │   ├── dashboard.php       # Gestion des tags RFID (CRUD)
│   │   ├── login.php           # Page d'authentification
│   │   └── assets/             # Ressources statiques
│   │       ├── css/style.css
│   │       ├── js/script.js, home.js, filter.js
│   │       └── img/logo.png
│   └── README.md               # Documentation spécifique au frontend
│
└── README.md                   # Ce fichier de documentation globale
```

---

## 📦 Matériel Requis

| Composant | Modèle / Détail | Quantité |
|---|---|---|
| Nano-ordinateur | Raspberry Pi | 1 |
| Stockage | Carte Micro SD ≥ 8 Go | 1 |
| Lecteurs RFID | RC-522 (13.56 MHz) | 2 |
| Capteurs de présence | FC-51 (Infrarouge) | 5 |
| Écrans LCD | LCD I2C 16×2 | 2 |
| Actionneurs de barrière | Servomoteur SG90 | 2 |
| Indicateurs | LED (rouge, jaune, verte) | 6 |
| Alerte sonore | Buzzer (actif) | 1 |

---

## 🚀 Installation

### 1. Préparation du Raspberry Pi

Flashez **Raspberry Pi OS**, activez SSH et connectez-le au réseau Wi-Fi.  
Activez également le SPI et l'I2C via la commande :
```bash
sudo raspi-config
# → Interface Options → SPI → Yes
# → Interface Options → I2C → Yes
sudo reboot
```

### 2. Cloner le dépôt

```bash
git clone https://github.com/oumaimadamiri/smart-parking-system.git
cd smart-parking-system
```

### 3. Installer les dépendances Python

```bash
sudo apt update && sudo apt install -y python3 python3-pip
pip3 install -r backend/requirements.txt
```

### 4. Installer Apache, PHP et MySQL/MariaDB

```bash
sudo apt install -y apache2 php libapache2-mod-php php-mysqli mariadb-server
```

### 5. Configurer la Base de Données

Importez votre schéma de base de données et mettez à jour les informations de connexion dans les fichiers suivants :
- `backend/src/database/db_connection.py`
- `frontend/config/database.php`

### 6. Déployer l'interface Web

Configurez votre serveur Apache pour pointer vers le dossier public du projet :
```bash
sudo cp -r frontend/ /var/www/html/parking
sudo chown -R www-data:www-data /var/www/html/parking
sudo systemctl restart apache2
```

Accédez au tableau de bord via le navigateur : `http://<IP_DU_RASPBERRY_PI>/parking/public/login.php`

### 7. Démarrer le système de parking (Hardware)

```bash
cd backend/src
sudo python3 main.py
```

---

## 🔄 Fonctionnement

### Flux d'Entrée
```text
Véhicule détecté (IR) → LED Jaune ON → Attente du badge RFID
  ├─ ✅ Badge valide → LED Verte ON, ouverture barrière, BDD MAJ, écran MAJ
  └─ ❌ Invalide → LED Rouge, alarme sonore
```

### Flux de Sortie
```text
Véhicule détecté (IR) → LED Jaune ON → Attente du badge RFID
  ├─ ✅ Badge valide → LED Verte ON, ouverture barrière, BDD MAJ (durée calculée), écran MAJ
  └─ ❌ Invalide → LED Rouge, alarme sonore
```

---

## 🌐 Tableau de Bord Web

| Page | Description |
|---|---|
| **Connexion (`login.php`)** | Authentification sécurisée du superviseur |
| **Statistiques (`index.php`)** | Statistiques en temps réel (capacité totale, places disponibles, entrées) |
| **Statut (`status.php`)** | Visualisation graphique des places de parking en temps réel |
| **Historique (`history.php`)** | Journal complet d'accès avec options de filtrage et tri |
| **Gestion (`dashboard.php`)** | Ajout, mise à jour et suppression des badges RFID autorisés (CRUD) |

---

## 🗄️ Schéma de la Base de Données

| Table | Description |
|---|---|
| `complet` | Gère la capacité totale et le nombre de places libres |
| `statut` | Enregistre l'état de chaque place en temps réel |
| `tags` | Liste les badges RFID autorisés avec le nom du titulaire |
| `vehicules` | Historique des passages (date, heure d'entrée/sortie, durée) |
| `superviseur` | Stocke les identifiants de l'administrateur |

---

## 👥 Auteurs

| Nom | Rôle |
|---|---|
| **Oumaima Damiri** | Développeur full stack et embedded system |
| **Badr Eddine Abba** | Data engineer et data scientist |
| **Fatima Oumaali** | Développeur full stack |

**Superviseur :** Pr. Sekkaki Abderrahim — Faculté des Sciences Aïn Chock, Casablanca

---

<p align="center">
  Faculté des Sciences Aïn Chock, Casablanca
</p>
