# SoundReview — Critiques d'albums de musique

Projet web IPSSI (BTC 1re année, sujet « REVIEWEO ») : une plateforme où des critiques publient des avis notés sur des albums, et où les visiteurs lisent, filtrent par genre ou par note, et likent les critiques.

## Technologies
HTML, CSS, Bootstrap 5 (thème sombre façon lecteur de musique) · JavaScript (filtrage dynamique, likes en AJAX) · PHP 7.4 ou plus (PDO) · MySQL / MariaDB · Git / GitHub

## Installation (WAMP ou MAMP)

Prérequis : Git et WAMP (Windows) ou MAMP (Mac), démarré.

| | WAMP (Windows) | MAMP (Mac) |
|---|---|---|
| Dossier du site | `C:\wamp64\www` | `/Applications/MAMP/htdocs` |
| phpMyAdmin | http://localhost/phpmyadmin | http://localhost:8888/phpMyAdmin |
| Identifiants MySQL | `root` sans mot de passe | `root` / `root` |
| Adresse du site | http://localhost/soundreview | http://localhost:8888/soundreview |

### 1. Récupérer le projet

WAMP (terminal de VS Code) :
```
cd C:\wamp64\www
git clone https://github.com/elhadjlaminec-jpg/soundreview.git
cd soundreview
copy config\database.example.php config\database.php
```

MAMP (Terminal du Mac) :
```
cd /Applications/MAMP/htdocs
git clone https://github.com/elhadjlaminec-jpg/soundreview.git
cd soundreview
cp config/database.example.php config/database.php
```

Il n'y a rien à modifier dans `config/database.php` : le site trouve tout seul la base de MAMP (port 8889, root/root) ou de WAMP (port 3306, root sans mot de passe).

### 2. Créer la base

Dans phpMyAdmin, onglet **Importer**, choisir `sql/soundreview.sql` puis **Exécuter**. Le script crée la base `soundreview` avec des données d'exemple.

### 3. Ouvrir le site

Aller à l'adresse du site (voir le tableau) et recharger avec Ctrl+F5 (Windows) ou Cmd+Maj+R (Mac).

### Mettre à jour

Dans le dossier `soundreview` :
```
git checkout main
git pull
```
Si le fichier `sql/soundreview.sql` a changé, le réimporter dans phpMyAdmin.

Si vous aviez déjà un `config/database.php` qui ne marche pas, recopiez-le depuis `config/database.example.php` (commande de l'étape 1).

## Comptes de test (mot de passe : `password123`)
| Pseudo | Rôle |
|---|---|
| admin | Administrateur |
| vinylvibes, beatcritic, jazzlover | Critique |
| lecteur1, lecteur2 | Utilisateur |

## Rôles
| Valeur `user.role` | Rôle | Droits |
|---|---|---|
| 1 | Utilisateur | lire, filtrer, liker |
| 2 | Critique | + rédiger, modifier et supprimer ses critiques, tableau de bord |
| 3 | Administrateur | + gérer toutes les critiques et les utilisateurs, modérer, épingler |

## Base de données
MCD et MLD dans `docs/`. Deux écarts avec le schéma imposé : la table `Like` s'appelle `likes` (LIKE est un mot réservé SQL), et `critique.epingle` est ajouté pour le bonus « épingler ».

## Organisation Git
- Un seul dépôt GitHub partagé par le groupe ; El Hadji Lamine CAMARA en est le responsable Git.
- Le code est poussé directement sur la branche `main`.
- Deux pull requests ont été ouvertes au début puis fermées sans fusion.

## Équipe (groupe 4)
| Membre | Rôle |
|---|---|
| El Hadji Lamine CAMARA | Git, connexion PDO, inscription, connexion, sessions et rôles |
| Chehd DEBILI | Base de données : MCD et MLD |
| Ahmed OGBI | CRUD des critiques, tableau de bord |
| Ridwan BELKHATIR | Espace administrateur, modération, épinglage, chef de projet |
| Eva PEROZENI | Maquette et intégration HTML/CSS/Bootstrap |
| Sami TORKHANI | Script SQL, README et JavaScript : filtrage dynamique et likes AJAX |
