# SoundReview — Critiques d'albums de musique

Projet web IPSSI (BTC 1re année, sujet « REVIEWEO ») : une plateforme où des critiques publient des avis notés sur des albums, et où les visiteurs lisent, filtrent par genre ou par note, et likent les critiques.

## Technologies
HTML, CSS, Bootstrap 5 (thème sombre) · JavaScript (filtrage dynamique, likes en AJAX) · PHP 8 (PDO) · MySQL / MariaDB · Git / GitHub

## Installation (XAMPP / WAMP / MAMP)
1. Cloner le dépôt dans `htdocs` (XAMPP) ou `www` (WAMP) : `git clone <url-du-repo> soundreview`
2. Importer `sql/soundreview.sql` dans phpMyAdmin (onglet Importer).
3. Copier `config/database.example.php` en `config/database.php` et adapter les identifiants.
4. Ouvrir http://localhost/soundreview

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
