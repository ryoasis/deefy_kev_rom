# Deefy — Mini-projet Développement Web S3

Binôme : PASHO Kevin — FANARA Romain

Application en ligne : https://webetu.iutnc.univ-lorraine.fr/www/e40022u/deefy/index.php

## Installation

1. Importer `deefy.sql` dans la base MySQL (phpMyAdmin > Importer).
2. Créer `config/db.ini` en suivant `config/db.ini.md` et renseigner les identifiants de la base.
3. Donner les droits d'écriture au serveur web sur le dossier `audio/` (upload des fichiers mp3).

## Tableau de bord

|   N°  | Fonctionnalité                                          | Action / Fichiers               | Répatition |\
|   1   | Mes playlists                                           | `?action=my-playlists`          |   Romain   |\
|   2   | Afficher une playlist *(devient la playlist courante)   | `?action=display-playlist&id=N` |   Kevin    |\
|   3   | Ajouter une piste à la playlist courante                | `?action=add-track`             |   Romain   |\
| 3 bis | Upload du fichier MP3 de la piste                       | `?action=add-track`             |   Kevin    |\
|   4   | Créer une playlist vide                                 | `?action=add-playlist`          |   Romain   |\
|   5   | Afficher la playlist courante                           | `?action=playlist`              |   Kevin    |\
|   +   | Modèle, autoloader, dispatcher, actions, menu           | `src/`, `index.php`             |   Kevin    |\
|   +   | Script SQL, repository, mise en page                    | `deefy.sql`, `DeefyRepository`  |   Romain   |\

## Sécurité

- Requêtes SQL préparées (PDO) contre l'injection SQL.
- Données saisies filtrées avec `filter_var()` contre l'injection XSS.
- Upload limité aux fichiers `.mp3` de type `audio/mpeg`, renommés avec `uniqid()`.
- Fichier de configuration BD hors dépôt git.
