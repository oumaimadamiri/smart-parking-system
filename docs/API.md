# 📡 Documentation de l'API REST

Ce document décrit les endpoints PHP fournis par l'application frontend (`frontend/api/`) pour communiquer avec la base de données de manière asynchrone (AJAX/Fetch).

Toutes les requêtes retournent des données et ne gèrent pas d'affichage HTML.

---

## 1. Récupération de l'état des places
**Endpoint :** `api.php`
**Méthode :** `GET`

Retourne l'état actuel de chaque place de parking (occupé ou disponible).

**Réponse (JSON) :**
```json
{
  "PLACE1": "occupe",
  "PLACE2": "disponible",
  "PLACE3": "disponible"
}
```

---

## 2. Statistiques du Tableau de bord
**Endpoint :** `api_home.php`
**Méthode :** `GET`

Retourne les statistiques globales calculées depuis la base de données.

**Réponse (JSON) :**
```json
{
  "capacite": "3",
  "dispo": "1",
  "occupees": 2,
  "entrees_jour": "15",
  "entrees_semaine": "105",
  "entrees_mois": "450",
  "total_entrees": "1500"
}
```

---

## 3. Ajout d'un tag RFID
**Endpoint :** `insert_tag.php`
**Méthode :** `POST`

Permet d'enregistrer un nouveau badge RFID dans le système. Ce script redirige vers la page `dashboard.php` avec un message de succès ou d'erreur dans l'URL.

**Paramètres attendus (Form Data) :**
- `tagid_insert` (Int) : L'identifiant numérique unique du tag RFID.
- `nom_insert` (String) : Le nom du propriétaire du véhicule (max 30 char).
- `existant_insert` (String) : L'état d'existence (`oui` ou `non`).

---

## 4. Mise à jour d'un tag RFID
**Endpoint :** `update_tag.php`
**Méthode :** `POST`

Met à jour les informations d'un tag existant. Ce script redirige vers la page `dashboard.php`.

**Paramètres attendus (Form Data) :**
- `tag_id` (Int) : L'ID interne en base de données de la ligne à modifier.
- `tagid_update` (Int) : Le nouvel ID du tag RFID.
- `nom_update` (String) : Le nouveau nom.
- `existant_update` (String) : Le nouvel état d'existence.

---

## 5. Suppression d'un tag RFID
**Endpoint :** `delete_tag.php`
**Méthode :** `POST`

Supprime un tag de la base de données. Ce script redirige vers la page `dashboard.php`.

**Paramètres attendus (Form Data) :**
- `tag_id` (Int) : L'ID interne en base de données du tag à supprimer.
