# SoundReview — Critiques d'albums de musique

Projet web IPSSI (BTC 1re année, sujet « REVIEWEO ») : une plateforme où des critiques publient des avis notés sur des albums, et où les visiteurs lisent, filtrent par genre ou par note, et likent les critiques.

## Technologies
HTML, CSS, Bootstrap 5 (thème sombre façon lecteur de musique) · JavaScript (filtrage dynamique, likes en AJAX) · PHP 7.4 ou plus (PDO) · MySQL / MariaDB · Git / GitHub

## Installation

Prérequis : Git et un serveur local (WAMP sur Windows, MAMP sur Mac, ou XAMPP).

| | WAMP (Windows) | MAMP (Mac) | XAMPP |
|---|---|---|---|
| Dossier du site | `C:\wamp64\www` | `/Applications/MAMP/htdocs` | `C:\xampp\htdocs` |
| phpMyAdmin | http://localhost/phpmyadmin | http://localhost:8888/phpMyAdmin | http://localhost/phpmyadmin |
| Identifiants MySQL | `root` sans mot de passe | `root` / `root` | `root` sans mot de passe |
| Adresse du site | http://localhost/soundreview | http://localhost:8888/soundreview | http://localhost/soundreview |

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

XAMPP : même chose que WAMP, dans `C:\xampp\htdocs`.

### 2. Régler la connexion à la base

Ouvrir `config/database.php` :
- WAMP et XAMPP : rien à changer.
- MAMP : remplacer les deux lignes par
  ```php
  $host = '127.0.0.1;port=8889';
  $pass = 'root';
  ```

`config/database.php` n'est pas envoyé sur GitHub : chacun garde ses propres réglages.

### 3. Créer la base

Dans phpMyAdmin, onglet **Importer**, choisir `sql/soundreview.sql` puis **Exécuter**. Le script crée la base `soundreview` avec des données d'exemple.

### 4. Ouvrir le site

Aller à l'adresse du site (voir le tableau) et recharger avec Ctrl+F5 (Windows) ou Cmd+Maj+R (Mac).

### Mettre à jour

Dans le dossier `soundreview` :
```
git checkout main
git pull
```
Si le fichier `sql/soundreview.sql` a changé, le réimporter dans phpMyAdmin.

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
- `main` est protégée : on n'y pousse jamais directement.
- Une branche par fonctionnalité (`feature/auth`, `feature/crud-critique`, `feature/like-ajax`...), fusionnée par pull request relue.
- Fusion des branches terminées chaque soir.

## Équipe
| Membre | Rôle |
|---|---|
| Membre 1 | BDD (MCD/MLD, SQL), README et slides |
| Membre 2 | Connexion PDO, authentification, responsable Git |
| Membre 3 | CRUD des critiques, tableau de bord |
| Membre 4 | Espace administrateur, chef de projet |
| Membre 5 | Maquette et intégration HTML/CSS/Bootstrap |
| Membre 6 | JavaScript : filtrage dynamique et likes AJAX |

_À compléter avec les prénoms et noms._
