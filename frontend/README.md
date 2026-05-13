# Documentation Frontend

Interface web de gestion et de supervision du système de parking.

## Architecture

L'application suit une structure professionnelle claire pour séparer les responsabilités :

- **`public/`** : Dossier racine du serveur web. C'est ici que l'utilisateur accède à l'application.
  - `index.php` : Tableau de bord principal (statistiques).
  - `dashboard.php` : Gestion des tags RFID.
  - `history.php` : Historique des entrées/sorties avec filtrage.
  - `status.php` : État en temps réel des places de parking.
  - `login.php` : Page d'authentification.
  - **`assets/`** : Ressources statiques (CSS, JS, Images).

- **`api/`** : Points d'accès pour les requêtes AJAX et la manipulation des données (séparés de l'interface utilisateur).
- **`config/`** : Configuration globale. `database.php` contient les identifiants de connexion MySQL.
- **`auth/`** : Fichiers liés à l'authentification (déconnexion, etc.).

## Installation
Veillez à ce que le document root de votre serveur web (Apache ou Nginx) pointe vers le répertoire `frontend/public/` afin d'isoler l'API et la configuration du répertoire publiquement accessible.
