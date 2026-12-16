# SoundReview : soutenance et démo sur une page

**Groupe [n°]** · [Prénom NOM] ×6 · Plateforme de critiques d'albums de musique

## 1. Le discours (≈ 5 min)

**Introduction.** « Bonjour, nous sommes le groupe [n°] : [noms]. Nous allons vous présenter SoundReview, notre plateforme de critiques d'albums de musique. »

**Contexte.** Projet en mode piscine sur le sujet REVIEWEO : une plateforme de critiques et de notes en ligne. Nous avons choisi les albums de musique, un thème qui nous parle et qui se prête bien aux genres et aux notes.

**Le groupe et le rôle de chacun.**

| Membre | Rôle |
|---|---|
| [Prénom 1] | Base de données (MCD, MLD, script SQL), README et slides |
| [Prénom 2] | Connexion PDO, inscription/connexion, sécurité, responsable Git |
| [Prénom 3] | CRUD des critiques et tableau de bord du critique |
| [Prénom 4] | Espace administrateur, chef de projet |
| [Prénom 5] | Design et intégration HTML/CSS/Bootstrap |
| [Prénom 6] | JavaScript : filtrage dynamique et likes en AJAX |

**Problématique.** Comment permettre à des passionnés de publier et de partager des critiques d'albums, avec des droits différents selon qu'on est simple lecteur, critique ou administrateur, tout en gardant un site sécurisé ?

**Solution.** Un site en PHP et MySQL, au design inspiré d'un lecteur de musique (fond noir, barre latérale, accent vert).

- 3 rôles : utilisateur (lire, filtrer, liker), critique (rédiger, modifier, supprimer ses critiques, tableau de bord), administrateur (tout gérer, modérer, épingler).
- Sécurité : mots de passe chiffrés avec `password_hash`, requêtes préparées PDO contre l'injection SQL, échappement de l'affichage avec `htmlspecialchars`, vérification du rôle en haut de chaque page protégée (`exigerRole`).
- Bonus réalisés : likes en AJAX, épinglage par l'admin, Bootstrap.
- Base imposée respectée, avec deux écarts : la table `likes` (LIKE est un mot réservé) et la colonne `epingle`.

**Conclusion.** Toutes les pages demandées et les bonus fonctionnent. Nous avons appris à nous répartir le travail à 6, à travailler avec Git (une branche par fonctionnalité, pull requests) et à relier le cours (CRUD, sessions, AJAX, MCD/MLD) à un vrai projet. Pistes d'amélioration : commentaires, pagination, vraies pochettes d'albums.

## 2. La démo, page par page

Comptes de test, mot de passe `password123` : **lecteur1** (utilisateur), **vinylvibes** (critique), **admin**.

1. **Accueil** (`index.php`) : grille de cartes avec pochette, note et genres. Les critiques épinglées s'affichent en premier. La recherche et les filtres par genre et par note se mettent à jour en direct, en JavaScript, sans recharger la page.
2. **Page critique** (`critique.php?id=…`) : grande pochette, note, genres, auteur, date et texte complet. Avec un id qui n'existe pas, le site affiche « Critique introuvable ».
3. **Inscription et connexion** : le mot de passe est stocké avec `password_hash`, et on peut se connecter avec son pseudo ou son email (`password_verify`).
4. **Likes** (connecté en lecteur1) : le cœur envoie une requête AJAX à `api/like.php`, qui ajoute ou retire le like et renvoie le nouveau total en JSON. Le compteur change sans rechargement.
5. **Tableau de bord** (connecté en vinylvibes) : mes critiques et mes statistiques, puis créer, modifier et supprimer une critique (CRUD complet). Un critique ne peut modifier que ses propres critiques.
6. **Espace admin** (connecté en admin) : statistiques, gestion de toutes les critiques (modération, suppression), gestion des utilisateurs (changer le rôle, supprimer) et épinglage d'une critique, qu'on voit ensuite remonter en tête de l'accueil.
